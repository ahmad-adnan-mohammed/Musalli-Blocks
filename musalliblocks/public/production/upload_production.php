<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Musalli Blocks - Production Bulk Upload</title>
  <style>
    body { font-family: system-ui, sans-serif; max-width: 960px; margin: 2rem auto; padding: 0 1rem; color: #1f2937; }
    .card { border: 1px solid #e5e7eb; border-radius: 8px; padding: 1.5rem; background: #fff; }
    .row { display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center; margin-bottom: 1rem; }
    input, button { padding: 0.55rem 0.9rem; border-radius: 6px; border: 1px solid #d1d5db; font-size: 0.95rem; }
    button.primary { background: #2563eb; color: #fff; border-color: #2563eb; cursor: pointer; }
    button.primary:disabled { background: #93c5fd; border-color: #93c5fd; cursor: not-allowed; }
    .info { background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; padding: 0.8rem; border-radius: 6px; margin-top: 1rem; font-size: 0.9rem; }
    .errors { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 0.8rem; border-radius: 6px; margin-top: 1rem; font-size: 0.9rem; }
    .success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 0.8rem; border-radius: 6px; margin-top: 1rem; }
    table { width: 100%; border-collapse: collapse; margin-top: 1rem; font-size: 0.88rem; }
    th, td { border: 1px solid #e5e7eb; padding: 0.5rem 0.7rem; text-align: left; }
    th { background: #f3f4f6; }
  </style>
</head>
<body>
  <h1>Musalli Blocks — Production Bulk Upload</h1>
  <div class="card">
    <div class="row">
      <input type="file" id="csvFile" accept=".csv,text/csv" />
      <button type="button" class="primary" id="uploadBtn" disabled>Upload to Database</button>
    </div>

    <div class="row">
      <label><input type="checkbox" id="dedupeCheck" checked /> Remove duplicate rows inside CSV</label>
      <label><input type="checkbox" id="skipExistingCheck" checked /> Skip rows already in database</label>
    </div>

    <div id="statusBox"></div>
    <div id="previewBox"></div>
  </div>

  <script>
    const csvFile = document.getElementById('csvFile');
    const uploadBtn = document.getElementById('uploadBtn');
    const dedupeCheck = document.getElementById('dedupeCheck');
    const skipExistingCheck = document.getElementById('skipExistingCheck');
    const statusBox = document.getElementById('statusBox');
    const previewBox = document.getElementById('previewBox');

    let rawRows = [];
    let cleanedRows = [];

    function parseCSV(text) {
      const cleanText = text.replace(/^\uFEFF/, '');
      const rows = [];
      let row = [];
      let cell = '';
      let inQuotes = false;

      for (let i = 0; i < cleanText.length; i++) {
        const ch = cleanText[i];
        const next = cleanText[i + 1];

        if (inQuotes) {
          if (ch === '"' && next === '"') {
            cell += '"';
            i++;
          } else if (ch === '"') {
            inQuotes = false;
          } else {
            cell += ch;
          }
        } else {
          if (ch === '"') {
            inQuotes = true;
          } else if (ch === ',') {
            row.push(cell);
            cell = '';
          } else if (ch === '\r' || ch === '\n') {
            if (ch === '\r' && next === '\n') i++;
            row.push(cell);
            if (row.some(v => String(v).trim() !== '')) rows.push(row);
            row = [];
            cell = '';
          } else {
            cell += ch;
          }
        }
      }

      if (cell.length > 0 || row.length > 0) {
        row.push(cell);
        if (row.some(v => String(v).trim() !== '')) rows.push(row);
      }

      if (rows.length < 2) return [];
      const headerRow = rows.shift();
      const headers = headerRow.map(h => String(h).trim());

      return rows.map(r => {
        const obj = {};
        headers.forEach((h, idx) => {
          obj[h] = String(r[idx] ?? '').trim();
        });
        return obj;
      });
    }

    function normalizeProduct(prod) {
      return String(prod ?? '').trim().replace(/-inch\b/gi, '-Inch');
    }

    function normalizeDate(val) {
      const s = String(val ?? '').trim();
      if (/^\d{4}-\d{2}-\d{2}$/.test(s)) return s;
      const dmy = s.match(/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/);
      if (dmy) {
        const [, d, m, y] = dmy;
        return `${y}-${m.padStart(2, '0')}-${d.padStart(2, '0')}`;
      }
      return '';
    }

    function processRows() {
      if (!rawRows.length) return;
      const errors = [];
      const seen = new Set();
      let duplicatesSkipped = 0;

      cleanedRows = [];

      rawRows.forEach((r, idx) => {
        const line = idx + 2;
        const date = normalizeDate(r.production_date);
        const machine = String(r.production_machine ?? '').trim();
        const product = normalizeProduct(r.product);
        const cement = parseFloat(String(r.cement ?? '').replace(/[^\d.]/g, ''));
        const qty = parseInt(r.quantity_produced, 10);
        const notes = String(r.notes ?? '').trim();

        if (!date) {
          errors.push(`Row ${line}: Invalid production_date "${r.production_date ?? ''}".`);
          return;
        }
        if (!machine || machine.length > 40) {
          errors.push(`Row ${line}: production_machine is required (max 40 chars).`);
          return;
        }
        if (!product || product.length > 40) {
          errors.push(`Row ${line}: product is required (max 40 chars).`);
          return;
        }
        if (Number.isNaN(cement) || cement < 0) {
          errors.push(`Row ${line}: Invalid cement value "${r.cement ?? ''}".`);
          return;
        }
        if (Number.isNaN(qty) || qty < 0) {
          errors.push(`Row ${line}: Invalid quantity_produced "${r.quantity_produced ?? ''}".`);
          return;
        }

        const key = `${date}|${machine}|${product}|${cement.toFixed(2)}|${qty}`;
        if (dedupeCheck.checked && seen.has(key)) {
          duplicatesSkipped++;
          return;
        }
        seen.add(key);

        cleanedRows.push({
          production_date: date,
          production_machine: machine,
          product: product,
          cement: cement.toFixed(2),
          quantity_produced: qty,
          notes: notes
        });
      });

      renderPreview(cleanedRows);

      if (errors.length) {
        uploadBtn.disabled = true;
        statusBox.innerHTML = `<div class="errors"><strong>Found ${errors.length} error(s):</strong><ul>${errors.slice(0, 10).map(e => `<li>${e}</li>`).join('')}</ul></div>`;
      } else {
        uploadBtn.disabled = cleanedRows.length === 0;
        statusBox.innerHTML = `<div class="info">
          Parsed <strong>${rawRows.length}</strong> CSV rows &rarr; Ready to upload <strong>${cleanedRows.length}</strong> rows
          ${duplicatesSkipped ? `(${duplicatesSkipped} CSV duplicates removed)` : ''}.
        </div>`;
      }
    }

    function renderPreview(rows) {
      if (!rows.length) { previewBox.innerHTML = ''; return; }
      const cols = ['production_date', 'production_machine', 'product', 'cement', 'quantity_produced', 'notes'];
      previewBox.innerHTML = `
        <table>
          <thead><tr>${cols.map(c => `<th>${c}</th>`).join('')}</tr></thead>
          <tbody>${rows.slice(0, 15).map(r => `<tr>${cols.map(c => `<td>${r[c]}</td>`).join('')}</tr>`).join('')}</tbody>
        </table>`;
    }

    csvFile.addEventListener('change', (e) => {
      const file = e.target.files.item(0);
      if (!file) return;

      const reader = new FileReader();
      reader.onload = (event) => {
        rawRows = parseCSV(event.target.result);
        if (!rawRows.length) {
          statusBox.innerHTML = `<div class="errors">No valid rows found in CSV. Make sure the file has a header row and data rows.</div>`;
          uploadBtn.disabled = true;
          return;
        }
        processRows();
      };
      reader.onerror = () => {
        statusBox.innerHTML = `<div class="errors">Could not read the selected file.</div>`;
      };
      reader.readAsText(file);
    });

    dedupeCheck.addEventListener('change', processRows);

    uploadBtn.addEventListener('click', async () => {
      uploadBtn.disabled = true;
      statusBox.innerHTML = `<div class="info">Uploading ${cleanedRows.length} rows to database...</div>`;

      try {
        const res = await fetch('upload_productionLogic.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            rows: cleanedRows,
            skip_existing: skipExistingCheck.checked
          })
        });
        const data = await res.json();
        if (!res.ok || !data.success) throw new Error(data.error || 'Upload failed');
        statusBox.innerHTML = `<div class="success">
          Done! Inserted <strong>${data.inserted}</strong> new rows into <code>musalli_blocks.production</code>
          ${data.skipped ? `(skipped ${data.skipped} rows that already existed in DB)` : ''}.
        </div>`;
      } catch (err) {
        statusBox.innerHTML = `<div class="errors">Error: ${err.message}</div>`;
        uploadBtn.disabled = false;
      }
    });
  </script>
</body>
</html>

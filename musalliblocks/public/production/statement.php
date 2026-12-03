<?php
require_once "../../includes/layouts/layout-start.php";



if (!function_exists('e')) {
    function e($val): string {
        return htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('isValidDateString')) {
    function isValidDateString(string $date): bool {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }
}

// 1. Read and validate GET date filters
$fromDate = trim((string)($_GET['from_date'] ?? ''));
$toDate   = trim((string)($_GET['to_date'] ?? ''));

if ($fromDate !== '' && !isValidDateString($fromDate)) {
    $fromDate = '';
}
if ($toDate !== '' && !isValidDateString($toDate)) {
    $toDate = '';
}

$isFiltered = ($fromDate !== '' || $toDate !== '');

// 2. Fetch records and build dynamic period label
if ($isFiltered) {
    $sql = "SELECT * FROM production WHERE 1=1";
    $params = [];

    if ($fromDate !== '') {
        $sql .= " AND production_date >= :from_date";
        $params['from_date'] = $fromDate;
    }

    if ($toDate !== '') {
        $sql .= " AND production_date <= :to_date";
        $params['to_date'] = $toDate;
    }

    $sql .= " ORDER BY production_date DESC, id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($fromDate !== '' && $toDate !== '') {
        $periodLabel = date('M d, Y', strtotime($fromDate)) . ' – ' . date('M d, Y', strtotime($toDate));
    } elseif ($fromDate !== '') {
        $periodLabel = 'From ' . date('M d, Y', strtotime($fromDate));
    } else {
        $periodLabel = 'Up to ' . date('M d, Y', strtotime($toDate));
    }
} else {
    $stmt = $pdo->query("
        SELECT *
        FROM production
        ORDER BY production_date DESC, id DESC
        LIMIT 5
    ");
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $periodLabel = 'Latest 5 Records';
}

// 3. Calculate summary totals
$totalEntries  = count($records);
$totalCement   = array_sum(array_column($records, 'cement'));
$totalQuantity = array_sum(array_column($records, 'quantity_produced'));

$total9Inch = 0;
$total6Inch = 0;

foreach ($records as $row) {
    $prod = (string)($row['product'] ?? '');
    $qty  = (int)($row['quantity_produced'] ?? 0);

    if (stripos($prod, '9-Inch') !== false || stripos($prod, '9"') !== false) {
        $total9Inch += $qty;
    } elseif (stripos($prod, '6-Inch') !== false || stripos($prod, '6"') !== false) {
        $total6Inch += $qty;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Production Statement - Musalli Blocks</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #222;
            margin: 30px;
            font-size: 13px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            border-bottom: 2px solid #198754;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .company-name {
            font-size: 20px;
            font-weight: bold;
            color: #198754;
        }
        .statement-title {
            text-align: right;
        }
        .statement-title h2 {
            margin: 0 0 4px 0;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .summary-box {
            display: flex;
            justify-content: space-between;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 12px 16px;
            margin-bottom: 20px;
        }
        .summary-item span {
            display: block;
            font-size: 11px;
            color: #666;
            text-transform: uppercase;
        }
        .summary-item strong {
            font-size: 16px;
            color: #111;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #198754;
            color: #fff;
            text-align: left;
            padding: 8px 10px;
            font-size: 12px;
        }
        td {
            padding: 8px 10px;
            border-bottom: 1px solid #e0e0e0;
        }
        tr:nth-child(even) td {
            background: #fafafa;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 25px;
            font-size: 11px;
            color: #777;
            text-align: center;
        }
        .no-print {
            margin-bottom: 15px;
            display: flex;
            gap: 8px;
        }
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print">
        <button onclick="window.print()" style="padding:8px 14px; background:#198754; color:#fff; border:none; border-radius:4px; cursor:pointer;">
            Save as PDF / Print
        </button>
        <a href="../index.php?page=productionHistory" style="padding:8px 14px; background:#6c757d; color:#fff; border:none; border-radius:4px; cursor:pointer;">
            Close
        </a>
    </div>

    <div class="header">
        <div>
            <div class="company-name">MUSALLI BLOCKS</div>
            <div>Production Operations Statement</div>
        </div>
        <div class="statement-title">
            <h2>Production Statement</h2>
            <div><strong>Period:</strong> <?= e($periodLabel) ?></div>
            <div><strong>Generated:</strong> <?= date('M d, Y h:i A') ?></div>
        </div>
    </div>

    <div class="summary-box">
        <div class="summary-item">
            <span>Total Entries (Count)</span>
            <strong><?= number_format($totalEntries) ?></strong>
        </div>
        <div class="summary-item">
            <span>Total Cement Used (Bags)</span>
            <strong><?= number_format((float)$totalCement, 1) ?></strong>
        </div>
        <div class="summary-item">
            <span>Total Production (Blocks)</span>
            <strong><?= number_format($totalQuantity) ?></strong>
        </div>
        <div class="summary-item">
            <span>9&quot; Total (Blocks)</span>
            <strong><?= number_format($total9Inch) ?></strong>
        </div>
        <div class="summary-item">
            <span>6&quot; Total (Blocks)</span>
            <strong><?= number_format($total6Inch) ?></strong>
        </div>
    </div>


    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Machine</th>
                <th>Product</th>
                <th class="text-right">Cement (Bags)</th>
                <th class="text-right">Production (Qty)</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($totalEntries > 0): ?>
                <?php foreach ($records as $row): ?>
                    <tr>
                        <td><?= e(date('M d, Y', strtotime($row['production_date']))) ?></td>
                        <td><?= e($row['production_machine']) ?></td>
                        <td><?= e($row['product']) ?></td>
                        <td class="text-right"><?= number_format((float)$row['cement'], 1) ?></td>
                        <td class="text-right"><?= number_format((int)$row['quantity_produced']) ?></td>
                        <td><?= e($row['notes'] ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align:center; color:#777;">No production records found for this period.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        Musalli Blocks &bull; System Generated Production Statement
    </div>

</body>
</html>

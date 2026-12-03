<?php
$pageTitle = "Procurement | Musalli Blocks";
$currentPage = "procurement";

require_once "procurement.logic.php";
?>

<?php if (in_array(($_GET['status'] ?? ''), ['success', 'closed'])): ?>
    <div id="success-alert" class="alert alert-success" role="alert">
        <?= ($_GET['status'] === 'closed') 
            ? 'Material batch marked as finished!' 
            : 'Procurement batch saved successfully!' ?>
    </div>

    <script>
        const url = new URL(window.location);
        url.searchParams.delete('status');
        window.history.replaceState({}, '', url);

        const alertBox = document.getElementById('success-alert');
        if (alertBox) {
            setTimeout(() => {
                alertBox.style.display = 'none';
            }, 3000);
        }
    </script>
<?php endif; ?>

<div class="musalli-card">
    <div class="card-header text-success">
        <h4 class="mb-0">Add Raw Material Procurement</h4>
    </div>

    <div class="card-body">
        <form method="POST">
            <?= csrfField() ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Purchase Date <?= fieldError($errors, "purchase_date") ?></label>
                    <input type="date" class="form-control" name="purchase_date" 
                           value="<?= e($_POST['purchase_date'] ?? date('Y-m-d')) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Raw Material <?= fieldError($errors, "material_type") ?></label>
                    <select class="form-select" id="material_type" name="material_type" onchange="setMaterialDefaults()">
                        <option value="">Select an option</option>
                        <?php foreach ($MATERIAL_TYPES as $mat => $defaultUnit): ?>
                            <option value="<?= e($mat) ?>" 
                                    data-unit="<?= e($defaultUnit) ?>"
                                    <?= (($_POST['material_type'] ?? '') === $mat) ? 'selected' : '' ?>>
                                <?= e($mat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Unit of Measure <?= fieldError($errors, "unit_measure") ?></label>
                    <input type="text" class="form-control" id="unit_measure" name="unit_measure" 
                           placeholder="e.g., Bags, Canter Trips" 
                           value="<?= e($_POST['unit_measure'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Quantity Purchased <?= fieldError($errors, "quantity_purchased") ?></label>
                    <input type="number" step="0.01" class="form-control" id="quantity_purchased" 
                           name="quantity_purchased" placeholder="e.g., 100 or 2" 
                           value="<?= e($_POST['quantity_purchased'] ?? '') ?>" oninput="calculateBulkSavings()">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Piece / Standard Unit Price (₦)</label>
                    <input type="number" step="0.01" class="form-control" id="standard_unit_cost" 
                           name="standard_unit_cost" placeholder="e.g., 12200 (for bulk comparison)" 
                           value="<?= e($_POST['standard_unit_cost'] ?? '') ?>" oninput="calculateBulkSavings()">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Actual Unit Price Paid (₦) <?= fieldError($errors, "unit_cost") ?></label>
                    <input type="number" step="0.01" class="form-control" id="unit_cost" 
                           name="unit_cost" placeholder="e.g., 11700" 
                           value="<?= e($_POST['unit_cost'] ?? '') ?>" oninput="calculateBulkSavings()">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Supplier / Depot</label>
                    <input type="text" class="form-control" name="supplier_name" 
                           placeholder="e.g., Dangote Depot / Sand Tipper Driver" 
                           value="<?= e($_POST['supplier_name'] ?? '') ?>">
                </div>

                <div class="col-md-6 d-flex align-items-end">
                    <div class="alert alert-light border w-100 mb-0 py-2">
                        <strong>Total:</strong> ₦<span id="live_total">0.00</span> &nbsp;|&nbsp;
                        <strong class="text-success">Bulk Saved:</strong> ₦<span id="live_savings">0.00</span> (<span id="live_pct">0</span>%)
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Notes</label>
                    <textarea class="form-control" rows="2" name="notes" placeholder="Waybill number, truck plate, or discount notes"><?= e($_POST['notes'] ?? '') ?></textarea>
                </div>
            </div>

            <?= Button::make([
                "element" => "button",
                "button_type" => "submit",
                "text" => "Save Procurement",
                "type" => "primary",
                "icon" => "bi-floppy",
            ]) ?>
        </form>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center m-4">
    <h2>Raw Material Batches</h2>
    <div class="d-flex align-items-center gap-2">
        <?= Button::make([
            "text" => "View All",
            "type" => "primary",
            "icon" => "bi-arrows-angle-expand",
            "url" => "index.php?page=procurementHistory"
        ]) ?>
    </div>
</div>

<table class="musalli-table">
    <thead>
        <tr>
            <th>Batch</th>
            <th>Date</th>
            <th>Material</th>
            <th>Purchased</th>
            <th>Remaining</th>
            <th>Paid / Unit</th>
            <th>Bulk Saved</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($purchases) > 0): ?>
            <?php foreach ($purchases as $item): ?>
                <tr>
                    <td><strong><?= e($item["batch_code"]) ?></strong></td>
                    <td><?= e($item["purchase_date"]) ?></td>
                    <td><?= e($item["material_type"]) ?></td>
                    <td><?= (float)$item["quantity_purchased"] ?> <?= e($item["unit_measure"]) ?></td>
                    <td>
                        <?php if ((float)$item["quantity_remaining"] > 0): ?>
                            <span class="badge bg-success"><?= (float)$item["quantity_remaining"] ?> left</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Exhausted</span>
                        <?php endif; ?>
                    </td>
                    <td>₦<?= number_format((float)$item["unit_cost"], 2) ?></td>
                    <td class="text-success">
                        <?= ((float)$item["bulk_savings"] > 0) ? '₦' . number_format((float)$item["bulk_savings"], 2) : '-' ?>
                    </td>
                    <td class="d-flex gap-1">
                        <?= Button::make([
                            "text" => "view",
                            "type" => "info",
                            "url" => BASE_URL . "/procurement/view.php?id=" . $item["id"],
                        ]) ?>

                        <?php if ((float)$item["quantity_remaining"] > 0): ?>
                            <form method="POST" class="d-inline" onsubmit="return confirm('Mark this batch as completely finished?');">
                                <?= csrfField() ?>
                                <input type="hidden" name="close_batch_id" value="<?= (int)$item["id"] ?>">
                                <?= Button::make([
                                    "element" => "button",
                                    "button_type" => "submit",
                                    "text" => "Finish",
                                    "type" => "warning",
                                ]) ?>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="8" class="text-center text-muted">
                    No procurement batches recorded yet.
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<script>
function setMaterialDefaults() {
    const select = document.getElementById('material_type');
    const selectedOption = select.options[select.selectedIndex];
    const unitInput = document.getElementById('unit_measure');
    const stdCostInput = document.getElementById('standard_unit_cost');

    if (selectedOption && selectedOption.dataset.unit) {
        unitInput.value = selectedOption.dataset.unit;
    }

    // Auto-fill 12,200 standard piece price when Cement is chosen
    if (select.value === 'Cement' && !stdCostInput.value) {
        stdCostInput.value = '12200';
    } else if (select.value !== 'Cement') {
        stdCostInput.value = '';
    }
    calculateBulkSavings();
}

function calculateBulkSavings() {
    const qty    = parseFloat(document.getElementById('quantity_purchased').value) || 0;
    const actual = parseFloat(document.getElementById('unit_cost').value) || 0;
    const std    = parseFloat(document.getElementById('standard_unit_cost').value) || actual;

    const total   = qty * actual;
    const savings = std > actual ? (std - actual) * qty : 0;
    const pct     = (std > 0 && savings > 0) ? ((std - actual) / std) * 100 : 0;


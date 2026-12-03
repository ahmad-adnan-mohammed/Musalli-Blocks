<?php
$pageTitle = "Production History | Musalli Blocks";
$currentPage = "productionHistory";
require_once "production.logic.php";
?>

<div class="musalli-card mb-2">
<form method="GET" action="">
    <input type="hidden" name="page" value="productionHistory">
    <div class="d-flex align-items-center gap-2">
          <span class="fw-semibold">From</span>
        <input type="date"  class="form-control"  name="from_date"  value="<?= e($fromDate) ?>" required>  
        <span class="fw-semibold">to</span>    
        <input type="date" class="form-control" name="to_date" value="<?= e($toDate) ?>" required>     
           <?php if (!$isFiltered): ?>
    <?= Button::make([
        "element" => "button",
        "button_type" => "submit",
        "text" => "Filter",
        "type" => "primary",
        "icon" => "bi-filter",
    ]) ?>

        
<?php else: ?>
    <?= Button::make([
        "text" => "Reset",
        "type" => "secondary",
        "icon" => "bi-arrow-counterclockwise",
        "url" => "?page=productionHistory",
    ]) ?>
        
              <?= Button::make([
        "button_type" => "submit",
        "text" => "Pdf",
        "type" => "danger",
        "icon" => "bi-filter",
        "url" => "production/statement.php?from_date=" . e($fromDate) . "&to_date=" . e($toDate),
    ]) ?>
        
<?php endif; ?>
    </div>
</form>
</div>

   <table class="musalli-table">

        <thead class="">
            <tr>
                <th>Date</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Cement</th>
                <th>notes</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            
             <?php if (count($assets) > 0): ?>

            <?php foreach ($assets as $asset): ?>

            <tr>
                
                <td><?= htmlspecialchars($asset["production_date"]) ?></td>

                <td><?= htmlspecialchars($asset["product"]) ?></td>

                <td><?= htmlspecialchars($asset["quantity_produced"]) ?></td>
                
                <td><?= htmlspecialchars((float)$asset["cement"]) ?></td>

                <td><?= htmlspecialchars($asset["notes"]) ?></td>

                <td>
                    
                     <?= Button::make([
                         "text" => "view",
                         "type" => "info",
                         "url" => BASE_URL . "/production/view.php?id=" . $asset["id"],
                     ]) ?>
                
                <?= Button::make([
                    "text" => "edit",
                    "type" => "warning",
                    "url" => BASE_URL . "/production/edit.php?id=" . $asset["id"],
                ]) ?>
                                </td>
            </tr>

            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" class="text-center text-muted">
                    No production history.
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
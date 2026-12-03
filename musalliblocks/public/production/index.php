<?php
$pageTitle = "Production | Musalli Blocks";
$currentPage = "production";

require_once "production.logic.php";
?>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger" role="alert">
        <strong>Could not save production:</strong>
        <ul class="mb-0">
            <?php foreach ($errors as $msg): ?>
                <li><?= e($msg) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>


<?php if (($_GET['status'] ?? '') === 'success'): ?>
    <div id="success-alert" class="alert alert-success" role="alert">
        Record saved successfully!
    </div>

    <script>
        // 1. Clean the URL immediately (changes index.php?page=production&status=success -> index.php?page=production)
        const url = new URL(window.location);
        url.searchParams.delete('status');
        window.history.replaceState({}, '', url);

        // 2. Hide the alert box after 3 seconds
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
                    <h4 class="mb-0"> Add Production</h4>
                </div>

                <div class="card-body">
 <form method="POST">
<?= csrfField() ?>
         <div class="row g-3">    
       <div class="col-md-6">
    <label class="form-label">Production Date <?= fieldError($errors, "production_date") ?></label>
    <input type="date" class="form-control" name="production_date" value="<?= e($_POST['purchase_date'] ?? date('Y-m-d')) ?>">
</div>
                            
           
         <div class="col-md-6">
    <label class="form-label">Production Machine <?= fieldError($errors, "production_machine") ?></label>
    <select class="form-select" name="production_machine">
  <option value="">Select an option</option>
        <?php foreach ($ASSET_NAME as $type): ?>
          <option value="<?= e($type) ?>" <?= (($_POST['production_machine'] ?? '') === $type) ? 'selected' : '' ?>> <?= e($type) ?></option>
        <?php endforeach; ?>
    </select>

</div>
                            
          <div class="col-md-4">
    <label class="form-label">Production Type <?= fieldError($errors, "product") ?></label>
    <select class="form-select" name="product" value="<?= e($_POST['product'] ?? '') ?>">
<option value="">Select an option</option>
        <?php foreach ($PRODUCT_TYPES as $type): ?>
            <option value="<?= e($type) ?>" <?= (($_POST['product'] ?? '') === $type) ? 'selected' : '' ?>> <?= e($type) ?></option>
        <?php endforeach; ?>
    </select>
</div>                      
             
             <div class="col-md-4">
 <label class="form-label">Number of Bags <?= fieldError($errors, "cement") ?></label>
    <input type="text" class="form-control" name="cement" value="<?= e($_POST['cement'] ?? '') ?>" placeholder="Bags produced today">
</div>      
                            
             <div class="col-md-4">
    <label class="form-label">Quantity <?= fieldError($errors, "quantity_produced") ?></label>
    <input type="text" class="form-control" name="quantity_produced"   inputmode="numeric" pattern="[0-9]*" 
    placeholder="Quantity produced today" value="<?= e($_POST['quantity_produced'] ?? '') ?>">
</div>     
    
          <div class="mb-3">
    <label class="form-label">Notes</label>

    <textarea
        class="form-control"
        rows="2.5"
        name="notes"></textarea>

</div>
                        </div>
                        
          <?= Button::make([
              "element" => "button",
              "button_type" => "submit",
              "text" => "Save Production",
              "type" => "primary",
              "icon" => "bi-floppy",
          ]) ?>
                            
                            </form>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center m-4">
        <h2>Production History</h2>
    <div class="d-flex align-items-center gap-2">       
        <?= Button::make([
    "text" => "View All",
    "type" => "primary",
    "icon" => "bi-arrows-angle-expand",
    "url" => "index.php?page=productionHistory"
]) ?>
    </div>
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

<script>
    const alertBox = document.getElementById('success-alert');
    if (alertBox) {
        setTimeout(() => {
            alertBox.style.display = 'none';
        }, 3000); // Hides after 3 seconds
    }
</script>

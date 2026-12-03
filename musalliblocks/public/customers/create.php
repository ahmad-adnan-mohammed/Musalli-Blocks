<?php

$pageTitle = "Add Customer | musalli ERP";
$currentPage = 'addcustomers';

require_once "../../includes/layouts/layout-start.php";
require_once "customer.logic.php";

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Generate next customer code
    $stmt = $pdo->query("SELECT COUNT(*) FROM customers");
    $count = $stmt->fetchColumn() + 1;

    $customer_code = "CUS" . str_pad($count, 4, "0", STR_PAD_LEFT);

    $sql = "INSERT INTO customers
            (customer_code, customer_name, contact_person, phone, email, address, city, customer_type, credit_limit, notes)
            VALUES
            (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $customer_code,
        $_POST['customer_name'],
        $_POST['contact_person'],
        $_POST['phone'],
        $_POST['email'],
        $_POST['address'],
        $_POST['city'],
        $_POST['customer_type'],
        $_POST['credit_limit'],
        $_POST['notes'],
        
    ]);

    header("Location: index.php");
    exit;
}
?>

            <div class="card shadow-sm">

                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">➕ Add New Customer</h4>
                </div>

                <div class="card-body">

                    <form method="POST">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Customer Name</label>
                                <input type="text" name="customer_name" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Contact Person</label>
                                <input type="text" name="contact_person" class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control" rows="3"></textarea>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">City</label>
                                <input type="text" name="city" class="form-control">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Customer Type</label>
                                <select name="customer_type" class="form-select">
                                <?php foreach ($CUSTOMER_TYPES as $type): ?>
                                <option value="<?= $type ?>">
                                    <?= $type ?>
                                </option>
                                <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Credit Limit (₦)</label>
                                <input type="number" step="0.01" name="credit_limit" class="form-control" value="0">
                            </div>
                            
                            <div class="mb-3">
                                <label>Notes</label>
                                <textarea name="notes" class="form-control" rows="3" placeholder="Any useful information..."></textarea>
                            </div>

                        </div>

                        <div class="d-flex justify-content-between mt-4">

                            <a href="index.php" class="btn btn-secondary">
                                ← Back
                            </a>
                                 <?= Button::make([
                                    'element'     => 'button',
                                    'button_type' => 'submit',
                                    'text'        => 'Save Customer',
                                    'type'        => 'primary',
                                    'icon'        => 'bi-floppy'
                                ]); ?>
                          
                        </div>

                    </form>

                </div>
            </div>

<?php require_once "../../includes/layouts/layout-end.php";?>
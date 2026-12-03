<?php

$pageTitle = "Edit Customer | musalli ERP";
$currentPage = 'editcustomers';

require_once "../../includes/layouts/layout-start.php";
require_once "customer.logic.php";

if (!isset($_GET['id'])) {
    die("Customer not found.");
}

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
$stmt->execute([$id]);

$customer = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$customer) {
    die("Customer does not exist.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customerName = trim($_POST["customer_name"]);
    $contactPerson = trim($_POST["contact_person"]);
    $phone = trim($_POST["phone"]);
    $email = trim($_POST["email"]);
    $address = trim($_POST["address"]);
    $city = trim($_POST["city"]);
    $customerType = $_POST["customer_type"];
    $creditLimit = $_POST["credit_limit"];
    $status = $_POST["status"];
    $notes = $_POST["notes"];

    $update = $pdo->prepare("
        UPDATE customers
        SET
            customer_name = ?,
            contact_person = ?,
            phone = ?,
            email = ?,
            address = ?,
            city = ?,
            customer_type = ?,
            credit_limit = ?,
            status = ?,
            notes = ?
        WHERE id = ?
    ");

    $update->execute([
        $customerName,
        $contactPerson,
        $phone,
        $email,
        $address,
        $city,
        $customerType,
        $creditLimit,
        $status,
        $notes,
        $id
    ]);

    header("Location: view.php?id=".$id);
    exit;
}
?>


<div class="card shadow">

<div class="card-header bg-warning">

<h3>Edit Customer</h3>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>Customer Name</label>

<input
type="text"
name="customer_name"
class="form-control"
value="<?= htmlspecialchars($customer['customer_name']) ?>"
required>

</div>

<div class="mb-3">

<label>Contact Person</label>

<input
type="text"
name="contact_person"
class="form-control"
value="<?= htmlspecialchars($customer['contact_person']) ?>">

</div>

<div class="mb-3">

<label>Phone</label>

<input
type="text"
name="phone"
class="form-control"
value="<?= htmlspecialchars($customer['phone']) ?>">

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
value="<?= htmlspecialchars($customer['email']) ?>">

</div>

<div class="mb-3">

<label>Address</label>

<textarea
name="address"
class="form-control"><?= htmlspecialchars($customer['address']) ?></textarea>

</div>

<div class="mb-3">

<label>City</label>

<input
type="text"
name="city"
class="form-control"
value="<?= htmlspecialchars($customer['city']) ?>">

</div>

<div class="mb-3">

<label>Customer Type</label>

<select name="customer_type" class="form-select">

<?php foreach ($CUSTOMER_TYPES as $type): ?>

<option
value="<?= $type ?>"
<?= $customer['customer_type'] == $type ? 'selected' : '' ?>>

<?= $type ?>

</option>

<?php endforeach; ?>

</select>

</div>

<div class="mb-3">

<label>Credit Limit</label>

<input
type="number"
name="credit_limit"
class="form-control"
value="<?= $customer['credit_limit'] ?>">

</div>

<div class="mb-3">

<label>Status</label>

<select name="status" class="form-select">

<option value="Active" <?= $customer['status']=="Active"?"selected":"" ?>>Active</option>

<option value="Inactive" <?= $customer['status']=="Inactive"?"selected":"" ?>>Inactive</option>

</select>

</div>
    
<div class="mb-3">

<label>Notes</label>

<textarea
name="notes"
class="form-control"><?= htmlspecialchars($customer['notes']) ?></textarea>

</div>
    
 <?=  
    Button::make([
                'element'     => 'button',
                'button_type' => 'submit',
                'text'=>'Save Changes',
                'type'=>'primary',
                'icon'=>'bi-floppy',
            ]);
            ?>

    <?=  
    Button::make([
                'text'=>'Cancel',
                'type'=>'secondary',
                'url'=> BASE_URL.'/customers/view.php?id='.$customer['id'],
            ]);
            ?>

</form>

</div>

</div>

<?php require_once "../../includes/layouts/layout-start.php";?>
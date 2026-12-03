<?php

$pageTitle = "View Customer | musalli ERP";
$currentPage = 'viewcustomers';

require_once "../../includes/layouts/layout-start.php";
require_once "customer.logic.php";


if(!isset($_GET['id']))
{
    die("Customer not found.");
}

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM customers WHERE id=?");

$stmt->execute([$id]);

$customer = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$customer)
{
    die("Customer does not exist.");
}
?>


<div class="card shadow">

<div class="card-header bg-success text-white">

<h3>

<?= htmlspecialchars($customer['customer_code']) ?>

</h3>

</div>

<div class="card-body">

<table class="table">

<tr>

<th>Customer</th>

<td><?= htmlspecialchars($customer['customer_name']) ?></td>

</tr>

<tr>

<th>Contact Person</th>

<td><?= htmlspecialchars($customer['contact_person']) ?></td>

</tr>

<tr>

<th>Phone</th>

<td><?= htmlspecialchars($customer['phone']) ?></td>

</tr>

<tr>

<th>Email</th>

<td><?= htmlspecialchars($customer['email']) ?></td>

</tr>

<tr>

<th>Address</th>

<td><?= htmlspecialchars($customer['address']) ?></td>

</tr>

<tr>

<th>City</th>

<td><?= htmlspecialchars($customer['city']) ?></td>

</tr>

<tr>

<th>Customer Type</th>

<td><?= htmlspecialchars($customer['customer_type']) ?></td>

</tr>

<tr>

<th>Credit Limit</th>

<td>₦<?= number_format($customer['credit_limit'],2) ?></td>

</tr>

<tr>

<th>Status</th>

<td><?= htmlspecialchars($customer['status']) ?></td>

</tr>
    
<tr>
<th>Notes</th>
    
<td><?= nl2br(htmlspecialchars($customer['notes'])) ?: '-' ?></td>
    
</tr>

</table>

<a href="index.php" class="btn btn-secondary">

← Back

</a>

</div>

</div>

<?php require_once "../../includes/layouts/layout-end.php";?>
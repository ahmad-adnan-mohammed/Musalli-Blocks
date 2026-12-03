<?php
require "../../includes/logic/dashboard.php";

$pageTitle = "Dashboard";

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= $pageTitle ?></title>

<!-- Google Font -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Bootstrap -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

<!-- CSS -->

<link rel="stylesheet" href="../../assets/css/variables.css">

<link rel="stylesheet" href="../../assets/css/layouts/sidebar.css">

<link rel="stylesheet" href="../../assets/css/layouts/topbar.css">

<link rel="stylesheet" href="../../assets/css/pages/dashboard.css">

<link rel="stylesheet" href="../../assets/css/components/card.css">

</head>
 
<body>

<?php require "../../includes/layouts/sidebar.php"; ?>

<div class="main-content">

<?php require "../../includes/layouts/topbar.php"; ?>
      
            <?php

require "../../includes/components/Card.php";
?>

<div class="dashboard-grid">

<?= Card::make([
'title'=>'Production',
'value' => $dashboard['productionValue'],
'subtitle' => $dashboard['productionStatus'],
'footer' => $dashboard['productionMessage'],
]); ?>

<?= Card::make([
'title'=>'Sales Today',
'value'=>'₦189K',
'subtitle'=>'Revenue',
'icon'=>'bi-cash-stack',
'theme'=>'info',
'trend'=>'+8%',
'footer'=>'Today'
]); ?>

<?= Card::make([
'title'=>'Cement',
'value'=>'85',
'subtitle'=>'Bags',
'icon'=>'bi-boxes',
'theme'=>'warning',
'trend'=>'8 Days',
'footer'=>'Remaining'
]); ?>

<?= Card::make([
'title'=>'Deliveries',
'value'=>'3',
'subtitle'=>'Scheduled',
'icon'=>'bi-truck',
'theme'=>'success',
'trend'=>'Today',
'footer'=>'Pending'
]); ?>

<?= Card::make([
'title'=>'Cash',
'value'=>'₦150K',
'subtitle'=>'Received',
'icon'=>'bi-wallet2',
'theme'=>'info',
'trend'=>'+5%',
'footer'=>'Today'
]); ?>

<?= Card::make([
'title'=>'Stock Yard',
'value'=>'1824',
'subtitle'=>'Blocks',
'icon'=>'bi-building',
'theme'=>'danger',
'trend'=>'4 Days',
'footer'=>'Available'
]); ?>

<div class="dashboard-content">

<h2>Dashboard</h2>

<p>🚀 Sprint 004 begins here.</p>

</div>

</div>
      


</div>

</body>

</html>
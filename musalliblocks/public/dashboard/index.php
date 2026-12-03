<?php

$pageTitle = "Dashboard";
$currentPage = 'dashboard';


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
'title'    =>'Cement',
'value'    =>(string)$cementRem,
'subtitle' =>'Bags Remaining',
'icon'     =>'bi-boxes',
'theme'    =>$cementTheme,
'trend'    => $cementDays,
'footer'   =>'Remaining'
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
</div>
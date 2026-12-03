<?php
$pageTitle = "Dashboard";
$currentPage = 'dashboard';

require_once "dashboard.logic.php";
?>

<div class="dashboard-grid">

    <?= Card::make([
        'title'    => 'Production',
        'value'    => $dashboard['productionValue'],
        'subtitle' => $dashboard['productionStatus'],
        'icon'     => 'bi-bricks',
        'theme'    => $dashboard['productionTheme'],
        'footer'   => $dashboard['productionMessage'],
    ]); ?>

    <?= Card::make([
        'title'    => '9" Unit Cost',
        'value'    => $dashboard['unitCost9'],
        'subtitle' => 'Material / Block (60 pcs)',
        'icon'     => 'bi-calculator',
        'theme'    => $dashboard['priceTheme'],
        'trend'    => $dashboard['marginTrend'],
        'footer'   => $dashboard['priceFooter'],
    ]); ?>

    <?= Card::make([
        'title'    => 'Cement',
        'value'    => $dashboard['cementBags'],
        'subtitle' => 'Bags Remaining',
        'icon'     => 'bi-boxes',
        'theme'    => $dashboard['cementTheme'],
        'trend'    => $dashboard['cementDays'],
        'footer'   => 'Bulk Saved: ' . $dashboard['bulkSaved'],
    ]); ?>

    <?= Card::make([
        'title'    => 'Sand Stock',
        'value'    => $dashboard['sandSummary'],
        'subtitle' => 'Sharp / Fine Sand',
        'icon'     => 'bi-minecart-loaded',
        'theme'    => 'info',
        'trend'    => 'Active',
        'footer'   => '1 Canter = 5 bags | 1 HOWO = 100 bags',
    ]); ?>

    <?= Card::make([
        'title'    => 'Sales Today',
        'value'    => '₦189K',
        'subtitle' => 'Revenue',
        'icon'     => 'bi-cash-stack',
        'theme'    => 'info',
        'trend'    => '+8%',
        'footer'   => 'Today'
    ]); ?>

    <?= Card::make([
        'title'    => 'Deliveries',
        'value'    => '3',
        'subtitle' => 'Scheduled',
        'icon'     => 'bi-truck',
        'theme'    => 'success',
        'trend'    => 'Today',
        'footer'   => 'Pending'
    ]); ?>

</div>

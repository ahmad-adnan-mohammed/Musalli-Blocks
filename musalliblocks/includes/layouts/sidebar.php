<aside class="sidebar">

    <div class="sidebar-brand">

        <h2>Musalli Blocks</h2>

        <p>v1.0</p>
    </div>
<?php
$currentPage = $_GET['page'] ?? 'dashboard';

$navItems = [
    'dashboard'   => [
        'label'   => 'Dashboard', 
        'icon'    => 'bi bi-house-door',
        'matches' => ['dashboard']
    ],
    'production'  => [
        'label'   => 'Production',  
        'icon'    => 'bi bi-box-seam',
        'matches' => ['production', 'productionHistory']
    ],
    'inventory'   => [
        'label'   => 'Inventory',  
        'icon'    => 'bi bi-boxes',
        'matches' => ['inventory']
    ],
    'procurement' => [
        'label'   => 'Procurement',
        'icon'    => 'bi bi-cart-check',
        'matches' => ['procurement']
    ],
    'deliveries'  => [
        'label' => 'Deliveries', 
        'icon' => 'bi bi-truck',
        'matches' => ['deliveries']
    ],
    'sales'       => [
        'label' => 'Sales',    
        'icon' => 'bi bi-cash-stack',
        'matches' => ['sales']
    ],
    'finance'     => [
        'label' => 'Finance',
        'icon' => 'bi bi-wallet2',
        'matches' => ['finance']
    ],
    'customers'   => [
        'label' => 'Customers', 
        'icon' => 'bi bi-people',
        'matches' => ['customers']
    ],
    'reports'     => [
        'label' => 'Reports',  
        'icon' => 'bi bi-graph-up',
        'matches' => ['reports']
    ],
    'settings'    => [
        'label' => 'Settings', 
        'icon'  => 'bi bi-gear',
        'matches' => ['settings']
    ],
];
?>
    
    <nav class="sidebar-menu">

         <?php foreach ($navItems as $slug => $item): ?>
        <?php $isActive = in_array($currentPage, $item['matches']) ? 'active' : ''; ?>
        
        <a href="index.php?page=<?= $slug ?>" class="<?= $isActive ?>">
            <i class="bi <?= $item['icon'] ?>"></i>
            <span><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></span>
        </a>
    <?php endforeach; ?>
 
    </nav>

    <div class="sidebar-user">

        <div class="avatar">

            A

        </div>

        <div>

            <strong>Ahmad</strong>

            <small>Administrator</small>

        </div>

    </div>

</aside>
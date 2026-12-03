<?php
require_once "../includes/layouts/layout-start.php";

// 1. Read the clicked sidebar link from $_GET
$page = $_GET['page'] ?? 'dashboard';

$allowedPages = [
    'dashboard'         => 'Dashboard',
    'production'        => 'Production',
    'productionHistory' => 'Production History',
    'inventory'         => 'Inventory',
    'procurement'       => 'Procurement',
    'deliveries'        => 'Deliveries',
    'reports'           => 'Reports',
    'sales'             => 'Sales',
    'finance'           => 'Finance',
    'customers'         => 'Customers',
    'pricing'           => 'Pricing',
    'settings'          => 'Settings',
];

if (!array_key_exists($page, $allowedPages)) {
    $page = 'dashboard';
}

$pageTitle = $allowedPages[$page];
$errors = []; // Store validation errors to display in your form

// 2. Handle POST requests BEFORE outputting any HTML
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Invalid CSRF token. Request blocked.');
    }

    if ($page === 'production') {
        // Load the functions (note the leading slash after __DIR__)
        require_once __DIR__ . '/production/production.logic.php';
        
        // Actually CALL the function
        $result = createProduction($pdo, $_POST);
        
               if ($result['success']) {
            // Redirect to prevent duplicate form submission on refresh
            header("Location: index.php?page=production&status=success");
            exit;
        } else {
            // Pass errors down to the HTML form view
            $errors = $result['errors'];
        }
    }
}
require "../includes/layouts/components/Card.php";
require "../includes/layouts/components/button.php";
require "../logic/dashboard.php";
?>

<div class="main-content">
    
<?php require_once"../includes/layouts/topbar.php";?>
 <?php require_once"../includes/layouts/sidebar.php";?>
    
<div class="page-content"> 
    <?php
    
    // 4. Load the view file (must point to .php files, not folders)
    if($page === 'dashboard'){
        include __DIR__ . '/dashboard/index.php';
         }elseif ($page === 'production') {
            include __DIR__ . '/production/index.php';
        }elseif ($page === 'productionHistory') {
            include __DIR__ . '/production/view.php';
        }elseif ($page === 'procurement') {
            include __DIR__ . '/procurement/index.php';
        } elseif ($page === 'reports') {
            include __DIR__ . '/reports/index.php';
        } else {
            include __DIR__ . '/error.php';
        }
    
    
    
    require_once "../includes/layouts/layout-end.php";
    ?>
<?php
// 1. Latest Production Run & 9" Yield Check (58–62 pcs/bag)
$latestProd = $pdo->query("
    SELECT production_date, product, cement, quantity_produced, total_material_cost 
    FROM production 
    ORDER BY production_date DESC, id DESC LIMIT 1
")->fetch(PDO::FETCH_ASSOC);

$prodValue   = '0';
$prodStatus  = 'No runs yet';
$prodMessage = 'Log today’s production';
$prodTheme   = 'info';

if ($latestProd && (float)$latestProd['cement'] > 0) {
    $qty   = (int)$latestProd['quantity_produced'];
    $bags  = (float)$latestProd['cement'];
    $yield = round($qty / $bags, 1);

    $prodValue  = number_format($qty) . ' pcs';
    $prodStatus = $latestProd['product'] . " ({$yield} / bag)";

    if ($latestProd['product'] === '9-Inch Normal' && ($yield < 58 || $yield > 62)) {
        $prodMessage = "Yield alert: {$yield} pcs/bag (target 58–62)";
        $prodTheme   = 'warning';
    } else {
        $prodMessage = "On target • " . $latestProd['production_date'];
        $prodTheme   = 'success';
    }
}

// 2. Live Raw Material Stock Balances (Cement, Sharp Sand Canter, Fine Sand HOWO)
$stockRows = $pdo->query("
    SELECT material_type, COALESCE(SUM(quantity_remaining), 0) AS rem 
    FROM raw_material_purchases 
    GROUP BY material_type
")->fetchAll(PDO::FETCH_KEY_PAIR);

$cementRem   = (float)($stockRows['Cement'] ?? 0);
$sharpRem    = (float)($stockRows['Sharp Sand'] ?? 0); // Mitsubishi Canter trips
$fineRem     = (float)($stockRows['Fine Sand'] ?? 0);  // HOWO 12-Tyre trips

// Estimate days remaining based on ~8 bags/day average usage
$cementDays  = $cementRem > 0 ? floor($cementRem / 8) . ' Days' : 'Out';
$cementTheme = ($cementRem < 25) ? 'danger' : (($cementRem < 50) ? 'warning' : 'success');

// 3. Live 9-Inch Unit Cost & Price Control (using active FIFO batch prices)
$cemCost = (float)($pdo->query("
    SELECT unit_cost FROM raw_material_purchases 
    WHERE material_type = 'Cement' AND quantity_remaining > 0 
    ORDER BY purchase_date ASC, id ASC LIMIT 1
")->fetchColumn() ?: 11700);

$sharpCost = (float)($pdo->query("
    SELECT unit_cost FROM raw_material_purchases 
    WHERE material_type = 'Sharp Sand' AND quantity_remaining > 0 
    ORDER BY purchase_date ASC, id ASC LIMIT 1
")->fetchColumn() ?: 0);

$fineCost = (float)($pdo->query("
    SELECT unit_cost FROM raw_material_purchases 
    WHERE material_type = 'Fine Sand' AND quantity_remaining > 0 
    ORDER BY purchase_date ASC, id ASC LIMIT 1
")->fetchColumn() ?: 0);

// Cost per bag of cement + 0.20 Canter Sharp Sand + 0.01 HOWO Fine Sand
$costPerBag9Inch = $cemCost + ($sharpCost * 0.20) + ($fineCost * 0.01);
$unitCost9Inch   = $costPerBag9Inch / 60; // Standard 60 pcs/bag yield

// Get active selling price & target margin
$priceInfo = $pdo->query("
    SELECT selling_price, target_margin_pct FROM product_prices 
    WHERE product = '9-Inch Normal' AND is_active = 1 
    ORDER BY effective_date DESC, id DESC LIMIT 1
")->fetch(PDO::FETCH_ASSOC);

$sellPrice9Inch  = $priceInfo ? (float)$priceInfo['selling_price'] : 550.00;
$targetMargin    = $priceInfo ? (float)$priceInfo['target_margin_pct'] : 25.00;
$profitPerBlock  = $sellPrice9Inch - $unitCost9Inch;
$marginPct       = $sellPrice9Inch > 0 ? round(($profitPerBlock / $sellPrice9Inch) * 100, 1) : 0;
$suggestedPrice  = ceil(($unitCost9Inch / (1 - ($targetMargin / 100))) / 10) * 10;

// 4. Total Bulk Savings Earned So Far
$totalBulkSaved = (float)$pdo->query("SELECT COALESCE(SUM(bulk_savings), 0) FROM raw_material_purchases")->fetchColumn();

// Pack into $dashboard array
$dashboard = [
    'productionValue'   => $prodValue,
    'productionStatus'  => $prodStatus,
    'productionMessage' => $prodMessage,
    'productionTheme'   => $prodTheme,
    'cementBags'        => (string)$cementRem,
    'cementDays'        => $cementDays,
    'cementTheme'       => $cementTheme,
    'sandSummary'       => round($sharpRem, 2) . ' Canter / ' . round($fineRem, 2) . ' HOWO',
    'unitCost9'         => '₦' . number_format($unitCost9Inch, 0),
    'marginTrend'       => $marginPct . '% Margin',
    'priceFooter'       => ($marginPct < $targetMargin)
                           ? "Inflation alert: Raise to ₦" . number_format($suggestedPrice, 0)
                           : "Sell: ₦" . number_format($sellPrice9Inch, 0) . " • Profit: ₦" . number_format($profitPerBlock, 0),
    'priceTheme'        => ($marginPct < $targetMargin) ? 'danger' : 'success',
    'bulkSaved'         => '₦' . number_format($totalBulkSaved / 1000, 1) . 'K',
];

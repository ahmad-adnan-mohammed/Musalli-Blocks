<?php

date_default_timezone_set('Africa/Lagos');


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


/*
|--------------------------------------------------------------------------
| Dashboard Business Logic
|--------------------------------------------------------------------------
*/

$currentHour = (int) date('G');

$dashboard = [

    'productionTarget' => 525,

    'productionStatus' => '',

    'productionMessage' => '',

    'productionValue' => '--',

    'productionProgress' => 0

];

/*
|--------------------------------------------------------------------------
| Determine Production Status
|--------------------------------------------------------------------------
*/

if ($currentHour < 7) {

    $dashboard['productionStatus'] = 'Not Started';

    $dashboard['productionMessage'] = 'Production starts at 7:00 AM';

}

elseif ($currentHour >= 7 && $currentHour < 13) {

    $dashboard['productionStatus'] = 'In Progress';

    $dashboard['productionMessage'] = 'Production is currently ongoing';

}

elseif ($currentHour >= 13 && $currentHour < 14) {

    $dashboard['productionStatus'] = 'Awaiting Confirmation';

    $dashboard['productionMessage'] = 'Final block count is being confirmed';

}

else {

    $dashboard['productionStatus'] = 'Completed';

    $dashboard['productionValue'] = 420;

    $dashboard['productionProgress'] = round((420 / 525) * 100);

    $dashboard['productionMessage'] = 'Production completed successfully';

}
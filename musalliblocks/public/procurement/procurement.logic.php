<?php
// Ensure $pdo, csrfField(), verifyCsrf(), fieldError(), e(), and Button are loaded via your router/init
$errors = [];


// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (function_exists('verifyCsrf')) {
        verifyCsrf();
    }

    // Handle "Close / Exhaust Sand Heap" action
    if (isset($_POST['close_batch_id'])) {
        $batchId = (int)$_POST['close_batch_id'];
        $stmt = $pdo->prepare("
            UPDATE raw_material_purchases 
            SET quantity_remaining = 0,
                notes = TRIM(BOTH ' | ' FROM CONCAT(COALESCE(notes, ''), ' | Heap marked finished'))
            WHERE id = ?
        ");
        $stmt->execute([$batchId]);

        header("Location: index.php?page=procurement&status=closed");
        exit;
    }

    // Handle New Procurement Entry
    $purchaseDate = trim($_POST['purchase_date'] ?? '');
    $materialType = trim($_POST['material_type'] ?? '');
    $unitMeasure  = trim($_POST['unit_measure'] ?? '');
    $supplierName = trim($_POST['supplier_name'] ?? '');
    $qty          = (float)($_POST['quantity_purchased'] ?? 0);
    $unitCost     = (float)($_POST['unit_cost'] ?? 0);
    $stdCostInput = (float)($_POST['standard_unit_cost'] ?? 0);
    $notes        = trim($_POST['notes'] ?? '');

    // Validation matching your fieldError() pattern
    if (empty($purchaseDate)) {
        $errors['purchase_date'] = "Purchase date is required.";
    }
    if (empty($materialType) || !array_key_exists($materialType, $MATERIAL_TYPES)) {
        $errors['material_type'] = "Select a valid raw material.";
    }
    if (empty($unitMeasure)) {
        $errors['unit_measure'] = "Unit of measure is required.";
    }
    if ($qty <= 0) {
        $errors['quantity_purchased'] = "Enter a valid quantity greater than 0.";
    }
    if ($unitCost <= 0) {
        $errors['unit_cost'] = "Enter a valid unit cost.";
    }

    if (empty($errors)) {
        $standardCost = ($stdCostInput > 0) ? $stdCostInput : $unitCost;
        $totalCost    = $qty * $unitCost;

        // Auto-generate Batch Code (e.g., CEM-20261202-01)
        $prefixes = [
            'Cement'      => 'CEM',
            'Fine Sand'   => 'FSD',
            'Sharp Sand'  => 'SSD',
            'Stone Dust'  => 'DST',
            'Water/Other' => 'OTH'
        ];
        $prefix   = $prefixes[$materialType] ?? 'MAT';
        $datePart = date('Ymd', strtotime($purchaseDate));

        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM raw_material_purchases WHERE batch_code LIKE ?");
        $countStmt->execute(["{$prefix}-{$datePart}-%"]);
        $seq       = str_pad((string)($countStmt->fetchColumn() + 1), 2, '0', STR_PAD_LEFT);
        $batchCode = "{$prefix}-{$datePart}-{$seq}";

        $sql = "INSERT INTO raw_material_purchases 
                (batch_code, material_type, supplier_name, purchase_date, unit_measure, 
                 quantity_purchased, quantity_remaining, standard_unit_cost, unit_cost, total_cost, notes)
                VALUES 
                (:batch_code, :material_type, :supplier_name, :purchase_date, :unit_measure,
                 :qty, :qty_rem, :std_cost, :unit_cost, :total_cost, :notes)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':batch_code'    => $batchCode,
            ':material_type' => $materialType,
            ':supplier_name' => $supplierName ?: null,
            ':purchase_date' => $purchaseDate,
            ':unit_measure'  => $unitMeasure,
            ':qty'           => $qty,
            ':qty_rem'       => $qty,
            ':std_cost'      => $standardCost,
            ':unit_cost'     => $unitCost,
            ':total_cost'    => $totalCost,
            ':notes'         => $notes ?: null
        ]);

        header("Location: index.php?page=procurement&status=success");
        exit;
    }
}

// Fetch Recent Procurement Batches for the table
$purchases = $pdo->query("
    SELECT * FROM raw_material_purchases 
    ORDER BY purchase_date DESC, id DESC 
    LIMIT 15
")->fetchAll(PDO::FETCH_ASSOC);

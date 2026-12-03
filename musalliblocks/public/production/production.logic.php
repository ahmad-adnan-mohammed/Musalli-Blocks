<?php

function createProduction(PDO $pdo, array $data): array
{
    $validation = validateProduction($data);

    if (!$validation['valid']) {
        return [
            'success' => false,
            'errors' => $validation['errors']
        ];
    }

    $cleanData = $validation['data'];

    try {
        $pdo->beginTransaction();

        // 1. Fetch Mix Ratios for this product (e.g., Fine Sand = 0.2000 Canter trips per bag)
        $ratioStmt = $pdo->prepare("SELECT material_type, trips_per_cement_bag FROM material_mix_ratios WHERE product = ?");
        $ratioStmt->execute([$cleanData['product']]);
        $ratios = $ratioStmt->fetchAll(PDO::FETCH_KEY_PAIR);

        // Build required materials: Cement + Auto-calculated Canter Sand trips
        $materialsNeeded = ['Cement' => (float)$cleanData['cement']];
        foreach ($ratios as $matType => $ratePerBag) {
            $materialsNeeded[$matType] = round((float)$cleanData['cement'] * (float)$ratePerBag, 4);
        }

        // 2. Insert into production table
        $sql = "INSERT INTO production
        (
            production_date,
            production_machine,
            product,
            cement,
            quantity_produced,
            notes
        )
        VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $cleanData['production_date'],
            $cleanData['production_machine'],
            $cleanData['product'],
            $cleanData['cement'],
            $cleanData['quantity_produced'],
            $cleanData['notes']
        ]);
        $productionId = (int)$pdo->lastInsertId();

        // 3. Deduct each raw material from oldest active batches (FIFO)
        $totalMaterialCost = 0.0;

        foreach ($materialsNeeded as $materialType => $qtyRequired) {
            if ($qtyRequired <= 0) continue;

            $remainingToDeduct = $qtyRequired;

            $batchStmt = $pdo->prepare("
                SELECT id, quantity_remaining, unit_cost 
                FROM raw_material_purchases 
                WHERE material_type = ? AND quantity_remaining > 0 
                ORDER BY purchase_date ASC, id ASC 
                FOR UPDATE
            ");
            $batchStmt->execute([$materialType]);
            $batches = $batchStmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($batches as $batch) {
                if ($remainingToDeduct <= 0.0001) break;

                $available = (float)$batch['quantity_remaining'];
                $deduct    = min($available, $remainingToDeduct);
                $cost      = $deduct * (float)$batch['unit_cost'];

                // Reduce batch balance
                $updBatch = $pdo->prepare("UPDATE raw_material_purchases SET quantity_remaining = quantity_remaining - ? WHERE id = ?");
                $updBatch->execute([$deduct, $batch['id']]);

                // Record exact batch link in production_material_usage
                $insUsage = $pdo->prepare("
                    INSERT INTO production_material_usage (production_id, purchase_id, quantity_used, cost_at_production)
                    VALUES (?, ?, ?, ?)
                ");
                $insUsage->execute([$productionId, $batch['id'], $deduct, $cost]);

                $totalMaterialCost += $cost;
                $remainingToDeduct -= $deduct;
            }
            
                        // Roll back if stock in raw_material_purchases is insufficient
            if ($remainingToDeduct > 0.001) {
                $shortBy = round($remainingToDeduct, 3);
                // Attach directly to 'cement' so fieldError($errors, 'cement') always displays it!
                throw new StockException(
                    "Insufficient {$materialType} in stock (short by {$shortBy}). Log a purchase in Procurement first.",
                    'cement'
                );
            }

        }

        // 4. Save calculated material cost back to production record
        $updCost = $pdo->prepare("UPDATE production SET total_material_cost = ? WHERE id = ?");
        $updCost->execute([round($totalMaterialCost, 2), $productionId]);

        $pdo->commit();

        // 5. Check 9-Inch yield benchmark (58–62 pcs/bag)
        $yieldPerBag = $cleanData['quantity_produced'] / $cleanData['cement'];
        $yieldWarning = null;
        if ($cleanData['product'] === '9-Inch Normal' && ($yieldPerBag < 58 || $yieldPerBag > 62)) {
            $yieldWarning = round($yieldPerBag, 1);
        }

        return [
            'success'       => true,
            'errors'        => [],
            'production_id' => $productionId,
            'material_cost' => round($totalMaterialCost, 2),
            'yield_warning' => $yieldWarning
        ];

    } catch (StockException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return [
            'success' => false,
            'errors'  => [$e->getField() => $e->getMessage()]
        ];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return [
            'success' => false,
            'errors'  => ['general' => 'Database error while saving production: ' . $e->getMessage()]
        ];
    }
}

// Small helper exception so stock errors attach cleanly to fieldError($errors, 'cement') or 'general'
class StockException extends Exception
{
    private string $field;
    public function __construct(string $message, string $field = 'general')
    {
        parent::__construct($message);
        $this->field = $field;
    }
    public function getField(): string
    {
        return $this->field;
    }
}

function validateProduction(array $data): array
{
    $errors = [];

    // 1. Validate production date
    $date = trim((string)($data['production_date'] ?? ''));
    $dateObject = DateTime::createFromFormat('!Y-m-d', $date);

    if (!$dateObject || $dateObject->format('Y-m-d') !== $date) {
        $errors['production_date'] = "Please enter a valid production date.";
    }

    // 2. Validate production machine
    $production_machine = trim((string)($data['production_machine'] ?? ''));
    if ($production_machine === '') {
        $errors['production_machine'] = "Please select a machine.";
    }

    // 3. Validate product
    $product = trim((string)($data['product'] ?? ''));
    if ($product === '') {
        $errors['product'] = "Please select a product.";
    }

    // 4. Validate cement (0.5 increments allowed)
    $rawCement = trim((string)($data['cement'] ?? ''));
    $cement = filter_var($rawCement, FILTER_VALIDATE_FLOAT);

    if ($rawCement === '') {
        $errors['cement'] = "Cement cannot be empty.";
    } elseif ($cement === false) {
        $errors['cement'] = "Cement must be a valid number.";
    } elseif ($cement < 0) {
        $errors['cement'] = "Cement cannot be a negative number.";
    } elseif ($cement == 0) {
        $errors['cement'] = "Cement must be greater than zero.";
    } elseif (fmod($cement * 2, 1) != 0) {
        $errors['cement'] = "Cement must be in increments of 0.5 (e.g., 0.5, 1, 1.5).";
    }

    // 5. Validate quantity (whole numbers only)
    $rawQuantity = trim((string)($data['quantity_produced'] ?? ''));
    $quantity = filter_var($rawQuantity, FILTER_VALIDATE_INT);

    if ($rawQuantity === '') {
        $errors['quantity_produced'] = "Quantity cannot be empty.";
    } elseif ($quantity === false) {
        $errors['quantity_produced'] = "Quantity must be a whole number.";
    } elseif ($quantity < 0) {
        $errors['quantity_produced'] = "Quantity cannot be a negative number.";
    } elseif ($quantity == 0) {
        $errors['quantity_produced'] = "Quantity must be greater than zero.";
    }

    // 6. Sanitize note
    $note = trim((string)($data['notes'] ?? ''));

    if (!empty($errors)) {
        return [
            'valid' => false,
            'errors' => $errors
        ];
    }

    return [
        'valid' => true,
        'data' => [
            'production_date' => $date,
            'production_machine' => $production_machine,
            'product' => $product,
            'cement' => $cement,
            'quantity_produced' => $quantity,
            'notes' => $note
        ]
    ];
}


// Helper to verify Y-m-d dates in GET filters
$fromDate   = trim((string)($_GET['from_date'] ?? ''));
$toDate     = trim((string)($_GET['to_date'] ?? ''));
$isFiltered = ($fromDate !== '' || $toDate !== '');

if ($isFiltered) {
    // 1. Validate dates if provided
    if (!isValidDateString($fromDate)) {
        $fromDate = '';
    }
    if (!isValidDateString($toDate)) {
        $toDate = '';
    }

    // 2. Build filtered query (no LIMIT 5)
    $sql = "SELECT * FROM production WHERE 1=1";
    $params = [];

    if ($fromDate !== '') {
        $sql .= " AND production_date >= :from_date";
        $params['from_date'] = $fromDate;
    }

    if ($toDate !== '') {
        $sql .= " AND production_date < DATE_ADD(:to_date, INTERVAL 1 DAY)";
        $params['to_date'] = $toDate;
    }

    $sql .= " ORDER BY production_date DESC, id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $assets = $stmt->fetchAll(PDO::FETCH_ASSOC);

} else {
    // 3. Default view (before Filter is clicked): show latest 7 records
    $stmt = $pdo->query("
        SELECT *
        FROM production
        ORDER BY production_date DESC, id DESC
        LIMIT 7
    ");
    $assets = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

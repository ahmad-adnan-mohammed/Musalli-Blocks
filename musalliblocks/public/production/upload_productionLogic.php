<?php
header('Content-Type: application/json');

$host = '127.0.0.1';
$db   = 'musalli_blocks';
$user = 'root';
$pass = ''; // Set your MariaDB password if needed

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    $payload = json_decode(file_get_contents('php://input'), true);
    $rows = $payload['rows'] ?? [];
    $skipExisting = !empty($payload['skip_existing']);

    if (!is_array($rows) || count($rows) === 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'No rows received.']);
        exit;
    }

    $pdo->beginTransaction();

    $checkStmt = $pdo->prepare(
        "SELECT 1 FROM production 
         WHERE production_date = :d 
           AND production_machine = :m 
           AND product = :p 
           AND cement = :c 
           AND quantity_produced = :q 
         LIMIT 1"
    );

    $insertStmt = $pdo->prepare(
        "INSERT INTO production 
         (production_date, production_machine, product, cement, quantity_produced, notes)
         VALUES (:d, :m, :p, :c, :q, :n)"
    );

    $inserted = 0;
    $skipped = 0;

    foreach ($rows as $row) {
        $params = [
            ':d' => trim((string)$row['production_date']),
            ':m' => mb_substr(trim((string)$row['production_machine']), 0, 40),
            ':p' => mb_substr(trim((string)$row['product']), 0, 40),
            ':c' => number_format((float)$row['cement'], 2, '.', ''),
            ':q' => (int)$row['quantity_produced'],
        ];

        if ($skipExisting) {
            $checkStmt->execute($params);
            if ($checkStmt->fetchColumn()) {
                $skipped++;
                continue;
            }
        }

        $notes = trim((string)($row['notes'] ?? ''));
        $insertStmt->execute($params + [':n' => $notes]);
        $inserted++;
    }

    $pdo->commit();
    echo json_encode([
        'success' => true,
        'inserted' => $inserted,
        'skipped' => $skipped
    ]);

} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

<?php
/** musalli Blocks database connection. Configure credentials for your local XAMPP/server. */

date_default_timezone_set('Africa/Lagos');

$host = getenv('musalli_DB_HOST') ?: '127.0.0.1';
$dbname = getenv('musalli_DB_NAME') ?: 'musalli_blocks';
$username = getenv('musalli_DB_USER') ?: 'root';
$password = getenv('musalli_DB_PASS') ?: '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    error_log('musalli database connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('Database connection failed. Check includes/config/database.php and confirm the musalli_blocks database exists.');
}

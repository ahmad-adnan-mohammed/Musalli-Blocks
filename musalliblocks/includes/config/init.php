<?php

// 1. Load constants and database connection
require_once __DIR__ . '/constants.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/helper.php';

// 2. Safely start the session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 3. Generate CSRF token if missing
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}


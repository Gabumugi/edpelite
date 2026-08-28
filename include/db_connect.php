<?php
// --- ADEPT TRAINING CENTER - DATABASE CONNECTION ---
// Supports both local development and Render.com deployment
// For Render.com, set DATABASE_URL environment variable

$db_host = getenv('DB_HOST') ?: 'localhost';
$db_name = getenv('DB_NAME') ?: 'adept_programs';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') ?: 'root';

// Support for DATABASE_URL (Render.com standard format)
$database_url = getenv('DATABASE_URL');
if ($database_url) {
    $url = parse_url($database_url);
    if ($url) {
        $db_host = $url['host'] ?? 'localhost';
        $db_user = $url['user'] ?? 'root';
        $db_pass = $url['pass'] ?? '';
        $db_name = ltrim($url['path'] ?? '', '/') ?: 'adept_programs';
    }
}

$pdo = null;

if (!class_exists('PDO')) {
    error_log('Database Connection Error: PDO is not available in this PHP environment.');
} elseif (!in_array('mysql', PDO::getAvailableDrivers(), true)) {
    error_log('Database Connection Error: MySQL PDO driver is not installed in this PHP environment.');
} else {
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $dsn = "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4";
        $pdo = new PDO($dsn, $db_user, $db_pass, $options);
    } catch (PDOException $e) {
        error_log('Database Connection Error: ' . $e->getMessage());
        $pdo = null;
    }
}
?>
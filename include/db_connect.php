<?php
// --- ADEPT TRAINING CENTER - LOCAL DATABASE CONNECTION ---
// This project now includes the local SQL export, so the app connects to the
// imported database used for course listings and related pages.

$db_host = 'localhost';
$db_name = 'adept_programs';
$db_user = 'root';
$db_pass = 'root';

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
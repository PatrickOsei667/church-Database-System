<?php
/**
 * config/db.php
 * Central PDO database connection for Church Hub Suite.
 * Include this file at the top of any page that needs database access:
 *      require_once __DIR__ . '/config/db.php';
 * It exposes a ready-to-use $pdo connection object.
 */

// ---- Edit these to match your local MySQL setup ----
$DB_HOST = '127.0.0.1';
$DB_PORT = '3306';
$DB_NAME = 'church_db';
$DB_USER = 'root';
$DB_PASS = '';   // put your MySQL root password here
// ------------------------------------------------------

$dsn = "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // throw exceptions on error
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,          // return rows as assoc arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                     // use real prepared statements
];

try {
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    // In production, log this instead of echoing it directly.
    die('Database connection failed: ' . $e->getMessage());
}

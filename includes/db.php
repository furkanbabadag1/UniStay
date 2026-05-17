<?php
/**
 * Database connection using PDO
 * Connects to MySQL via Docker service hostname
 */

$db_host = 'db';           // Docker service name
$db_name = 'unistay';      // Database name
$db_user = 'unistay_user';
$db_pass = 'unistay_pass';
$db_charset = 'utf8mb4';

$dsn = "mysql:host=$db_host;dbname=$db_name;charset=$db_charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
    $db_status = "✅ Database connection successful (PDO → MySQL '$db_name' on '$db_host')";
} catch (PDOException $e) {
    die("❌ Database connection failed: " . $e->getMessage());
}

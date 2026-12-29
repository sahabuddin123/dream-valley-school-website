<?php
$host = '127.0.0.1';
$db = 'green_future';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $stmt = $pdo->prepare("SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = :db AND TABLE_NAME = 'media'");
    $stmt->execute(['db' => $db]);
    $cols = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Columns in media: \n" . implode(', ', $cols) . "\n";
    echo "Has is_folder? ";
    echo in_array('is_folder', $cols) ? "YES\n" : "NO\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

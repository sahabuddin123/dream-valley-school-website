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
    $stmt = $pdo->query('DESCRIBE media');
    $rows = $stmt->fetchAll();
    echo "media table columns:\n";
    foreach ($rows as $r) {
        echo sprintf("%s\t%s\t%s\n", $r['Field'], $r['Type'], $r['Null']);
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

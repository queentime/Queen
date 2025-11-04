<?php

$host = getenv('DB_HOST') ?: '25RP20279_db';
$db = getenv('DB_NAME') ?: '25rp20279_shareride_db';
$user = getenv('DB_USER') ?: 'shareride';
$pass = getenv('DB_PASS') ?: 'sharerpw';
$charset = 'utf8mb4';


$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
PDO::ATTR_EMULATE_PREPARES => false,
];


try {
$pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
http_response_code(500);
echo "Database connection failed: " . htmlspecialchars($e->getMessage());
exit;
}
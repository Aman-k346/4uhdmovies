<?php
require_once 'config.php';

$host = constant('DB_HOST');
$dbname = constant('DB_NAME');
$username = constant('DB_USER');
$password = constant('DB_PASS');

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connected successfully";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

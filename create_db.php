<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `ulangan_app`");
    echo "Database created successfully or already exists.";
} catch (PDOException $e) {
    echo "DB Error: " . $e->getMessage();
    exit(1);
}

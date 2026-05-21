<?php

$host = 'localhost';
$dbname = 'minimvc';
$username = 'root';
$port = '3307';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;port=$port;charset=utf8",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die('Koneksi database gagal: ' . $e->getMessage());
}
<?php
// config/database.php

$host = 'db';
$dbname = 'db_office_smart';
$username = 'root';
$password = 'root';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Koneksi Database Berhasil!"; 
} catch(PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>
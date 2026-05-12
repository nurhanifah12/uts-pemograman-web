<?php
session_start();
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_ruangan = trim($_POST['nama_ruangan']);
    $kapasitas    = $_POST['kapasitas'];
    $fasilitas    = trim($_POST['fasilitas']);

    // Validasi double data
    $stmtCek = $pdo->prepare("SELECT Id_ruangan FROM m_ruangan WHERE LOWER(Nama_ruangan) = LOWER(?)");
    $stmtCek->execute([$nama_ruangan]);
    
    if ($stmtCek->fetch()) {
        $_SESSION['error'] = "Data Ruangan sudah ada! Tidak diperbolehkan double data.";
        header("Location: /modules/ruangan/index.php");
        exit;
    }

    $stmtInsert = $pdo->prepare("INSERT INTO m_ruangan (Nama_ruangan, Kapasitas, Fasilitas) VALUES (?,?,?)");
    $stmtInsert->execute([$nama_ruangan, $kapasitas, $fasilitas]);

    $_SESSION['success'] = "Data ruangan berhasil ditambahkan!";
    header("Location: /modules/ruangan/index.php");
    exit;
}
header("Location: /modules/ruangan/index.php");
exit;
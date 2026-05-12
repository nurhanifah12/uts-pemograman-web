<?php
session_start();
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_ruangan   = $_POST['id_ruangan'];
    $nama_ruangan = trim($_POST['nama_ruangan']);
    $kapasitas    = $_POST['kapasitas'];
    $fasilitas    = trim($_POST['fasilitas']);

    // Validasi double data (kecuali id yang sedang diedit)
    $stmtCek = $pdo->prepare("SELECT Id_ruangan FROM m_ruangan WHERE LOWER(Nama_ruangan) = LOWER(?) AND Id_ruangan != ?");
    $stmtCek->execute([$nama_ruangan, $id_ruangan]);
    
    if ($stmtCek->fetch()) {
        $_SESSION['error'] = "Nama Ruangan sudah digunakan oleh ruangan lain!";
        header("Location: /modules/ruangan/index.php");
        exit;
    }

    $stmtUpdate = $pdo->prepare("UPDATE m_ruangan SET Nama_ruangan=?, Kapasitas=?, Fasilitas=? WHERE Id_ruangan=?");
    $stmtUpdate->execute([$nama_ruangan, $kapasitas, $fasilitas, $id_ruangan]);

    $_SESSION['success'] = "Data ruangan berhasil diperbarui!";
    header("Location: /modules/ruangan/index.php");
    exit;
}
header("Location: /modules/ruangan/index.php");
exit;

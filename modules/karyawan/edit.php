<?php
session_start();
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_karyawan   = $_POST['id_karyawan'];
    $nik           = trim($_POST['nik']);
    $nama_karyawan = trim($_POST['nama_karyawan']);
    $divisi        = trim($_POST['divisi']);

    // Validasi double data kecuali yang sedang diedit
    $stmtCek = $pdo->prepare("SELECT id_karyawan FROM m_karyawan WHERE (LOWER(nik) = LOWER(?) OR LOWER(nama_karyawan) = LOWER(?)) AND id_karyawan != ?");
    $stmtCek->execute([$nik, $nama_karyawan, $id_karyawan]);
    
    if ($stmtCek->fetch()) {
        $_SESSION['error'] = "NIK atau Nama Karyawan sudah digunakan oleh orang lain!";
        header("Location: /modules/karyawan/index.php");
        exit;
    }

    $stmtUpdate = $pdo->prepare("UPDATE m_karyawan SET nik=?, nama_karyawan=?, divisi=? WHERE id_karyawan=?");
    $stmtUpdate->execute([$nik, $nama_karyawan, $divisi, $id_karyawan]);

    $_SESSION['success'] = "Data karyawan berhasil diperbarui!";
    header("Location: /modules/karyawan/index.php");
    exit;
}
header("Location: /modules/karyawan/index.php");
exit;

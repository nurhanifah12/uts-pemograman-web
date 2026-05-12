<?php
session_start();
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nik           = trim($_POST['nik']);
    $nama_karyawan = trim($_POST['nama_karyawan']);
    $divisi        = trim($_POST['divisi']);

    // Validasi double data (NIK atau Nama)
    $stmtCek = $pdo->prepare("SELECT id_karyawan FROM m_karyawan WHERE LOWER(nik) = LOWER(?) OR LOWER(nama_karyawan) = LOWER(?)");
    $stmtCek->execute([$nik, $nama_karyawan]);
    
    if ($stmtCek->fetch()) {
        $_SESSION['error'] = "Data Karyawan (NIK atau Nama) sudah terdaftar! Tidak diperbolehkan double data.";
        header("Location: /modules/karyawan/index.php");
        exit;
    }

    $stmtInsert = $pdo->prepare("INSERT INTO m_karyawan (nik, nama_karyawan, divisi) VALUES (?,?,?)");
    $stmtInsert->execute([$nik, $nama_karyawan, $divisi]);

    $_SESSION['success'] = "Data karyawan berhasil ditambahkan!";
    header("Location: /modules/karyawan/index.php");
    exit;
}
header("Location: /modules/karyawan/index.php");
exit;

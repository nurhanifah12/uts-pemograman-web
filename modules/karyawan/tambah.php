<?php
session_start();
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nik = trim($_POST['nik']);
    $nama = trim($_POST['nama_karyawan']);
    $divisi = trim($_POST['divisi']);

    // Cek double NIK
    $stmtCek = $pdo->prepare("SELECT id_karyawan FROM m_karyawan WHERE nik = ?");
    $stmtCek->execute([$nik]);
    if ($stmtCek->rowCount() > 0) {
        $_SESSION['error'] = "Gagal! NIK '{$nik}' sudah terdaftar.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO m_karyawan (nik, nama_karyawan, divisi) VALUES (?,?,?)");
        $stmt->execute([$nik, $nama, $divisi]);
        $_SESSION['success'] = "Karyawan {$nama} berhasil ditambahkan!";
    }
    header("Location: /modules/karyawan/index.php");
    exit;
}
header("Location: /modules/karyawan/index.php");
exit;

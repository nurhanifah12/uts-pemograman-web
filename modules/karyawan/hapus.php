<?php
session_start();
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_karyawan'])) {
    $id_karyawan = $_POST['id_karyawan'];

    // Cek apakah karyawan memiliki data peminjaman
    $stmtCek = $pdo->prepare("SELECT id_booking FROM t_booking WHERE id_karyawan = ?");
    $stmtCek->execute([$id_karyawan]);
    if ($stmtCek->fetch()) {
        $_SESSION['error'] = "Karyawan tidak dapat dihapus karena masih terkait dengan data peminjaman!";
        header("Location: /modules/karyawan/index.php");
        exit;
    }

    $stmt = $pdo->prepare("SELECT nama_karyawan, nik FROM m_karyawan WHERE id_karyawan = ?");
    $stmt->execute([$id_karyawan]);
    $data = $stmt->fetch();

    if ($data) {
        $stmtDel = $pdo->prepare("DELETE FROM m_karyawan WHERE id_karyawan = ?");
        $stmtDel->execute([$id_karyawan]);

        $waktuSekarang = date('Y-m-d H:i:s');
        $keterangan = "Admin menghapus data karyawan [{$data['nama_karyawan']} - {$data['nik']}] pada {$waktuSekarang}";
        
        $stmtLog = $pdo->prepare("INSERT INTO t_log_aktivitas (Keterangan) VALUES (?)");
        $stmtLog->execute([$keterangan]);

        $_SESSION['success'] = "Data karyawan berhasil dihapus dan tercatat di Log Aktivitas!";
    } else {
        $_SESSION['error'] = "Data karyawan tidak ditemukan!";
    }
    
    header("Location: /modules/karyawan/index.php");
    exit;
}
header("Location: /modules/karyawan/index.php");
exit;

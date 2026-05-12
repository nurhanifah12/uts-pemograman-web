<?php
session_start();
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_booking'])) {
    $id_booking = $_POST['id_booking'];

    $stmt = $pdo->prepare("SELECT k.nama_karyawan, r.Nama_ruangan, b.tanggal_rapat 
                           FROM t_booking b 
                           JOIN m_karyawan k ON b.id_karyawan = k.id_karyawan 
                           JOIN m_ruangan r ON b.id_ruang = r.Id_ruangan 
                           WHERE b.id_booking = ?");
    $stmt->execute([$id_booking]);
    $data = $stmt->fetch();

    if ($data) {
        $stmtDel = $pdo->prepare("DELETE FROM t_booking WHERE id_booking = ?");
        $stmtDel->execute([$id_booking]);

        $waktuSekarang = date('Y-m-d H:i:s');
        $keterangan = "Admin menghapus peminjaman ruang [{$data['Nama_ruangan']}] atas nama [{$data['nama_karyawan']}] (Jadwal: {$data['tanggal_rapat']}) pada {$waktuSekarang}";
        
        $stmtLog = $pdo->prepare("INSERT INTO t_log_aktivitas (Keterangan) VALUES (?)");
        $stmtLog->execute([$keterangan]);

        $_SESSION['success'] = "Data peminjaman berhasil dihapus dan tercatat di Log Aktivitas!";
    } else {
        $_SESSION['error'] = "Data peminjaman tidak ditemukan!";
    }
    
    header("Location: /index.php");
    exit;
}
header("Location: /index.php");
exit;

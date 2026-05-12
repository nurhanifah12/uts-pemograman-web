<?php
session_start();
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_ruangan'])) {
    $id_ruangan = $_POST['id_ruangan'];

    // Cek apakah ruangan sedang dibooking
    $stmtCek = $pdo->prepare("SELECT id_booking FROM t_booking WHERE id_ruang = ?");
    $stmtCek->execute([$id_ruangan]);
    if ($stmtCek->fetch()) {
        $_SESSION['error'] = "Ruangan tidak dapat dihapus karena masih terkait dengan data peminjaman!";
        header("Location: /modules/ruangan/index.php");
        exit;
    }

    $stmt = $pdo->prepare("SELECT Nama_ruangan FROM m_ruangan WHERE Id_ruangan = ?");
    $stmt->execute([$id_ruangan]);
    $data = $stmt->fetch();

    if ($data) {
        $stmtDel = $pdo->prepare("DELETE FROM m_ruangan WHERE Id_ruangan = ?");
        $stmtDel->execute([$id_ruangan]);

        $waktuSekarang = date('Y-m-d H:i:s');
        $keterangan = "Admin menghapus data ruangan [{$data['Nama_ruangan']}] pada {$waktuSekarang}";
        
        $stmtLog = $pdo->prepare("INSERT INTO t_log_aktivitas (Keterangan) VALUES (?)");
        $stmtLog->execute([$keterangan]);

        $_SESSION['success'] = "Data ruangan berhasil dihapus dan tercatat di Log Aktivitas!";
    } else {
        $_SESSION['error'] = "Data ruangan tidak ditemukan!";
    }
    
    header("Location: /modules/ruangan/index.php");
    exit;
}
header("Location: /modules/ruangan/index.php");
exit;

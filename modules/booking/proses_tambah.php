<?php
session_start();
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal   = $_POST['tanggal_rapat'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $id_ruang  = $_POST['id_ruang'];
    $id_karyawan = $_POST['id_karyawan'];
    $agenda    = trim($_POST['agenda']);

    // Validasi jam tidak terbalik
    if ($jam_selesai <= $jam_mulai) {
        $_SESSION['error'] = "Jam selesai harus lebih besar dari jam mulai!";
        header("Location: /index.php");
        exit;
    }

    // Cek bentrok ruangan
    $stmtCek = $pdo->prepare("
        SELECT b.id_booking, k.divisi, b.Agenda
        FROM t_booking b
        JOIN m_karyawan k ON b.id_karyawan = k.id_karyawan
        WHERE b.id_ruang = ?
          AND b.tanggal_rapat = ?
          AND b.Status = 'Pinjam'
          AND NOT (b.jam_selesai <= ? OR b.jam_mulai >= ?)
    ");
    $stmtCek->execute([$id_ruang, $tanggal, $jam_mulai, $jam_selesai]);
    $bentrok = $stmtCek->fetch(PDO::FETCH_ASSOC);

    if ($bentrok) {
        $_SESSION['error'] = "Maaf, ruangan sudah digunakan oleh Divisi {$bentrok['divisi']} untuk agenda {$bentrok['Agenda']}!";
        header("Location: /index.php");
        exit;
    }

    // Cek double booking karyawan (satu karyawan tidak bisa booking 2 ruangan di waktu bersamaan)
    $stmtCekKary = $pdo->prepare("
        SELECT id_booking FROM t_booking
        WHERE id_karyawan = ?
          AND tanggal_rapat = ?
          AND Status = 'Pinjam'
          AND NOT (jam_selesai <= ? OR jam_mulai >= ?)
    ");
    $stmtCekKary->execute([$id_karyawan, $tanggal, $jam_mulai, $jam_selesai]);
    if ($stmtCekKary->fetch()) {
        $_SESSION['error'] = "Peminjam sudah memiliki booking ruangan di waktu yang sama!";
        header("Location: /index.php");
        exit;
    }

    $stmtInsert = $pdo->prepare("INSERT INTO t_booking (id_karyawan, id_ruang, tanggal_rapat, jam_mulai, jam_selesai, Agenda, Status) VALUES (?,?,?,?,?,?,'Pinjam')");
    $stmtInsert->execute([$id_karyawan, $id_ruang, $tanggal, $jam_mulai, $jam_selesai, $agenda]);

    $_SESSION['success'] = "Peminjaman ruangan berhasil disimpan!";
    header("Location: /index.php");
    exit;
}
header("Location: /index.php");
exit;

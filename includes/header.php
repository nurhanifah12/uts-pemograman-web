<?php
$current_page = basename($_SERVER['PHP_SELF']);
$current_folder = basename(dirname($_SERVER['PHP_SELF']));

$is_booking  = ($current_page == 'index.php' && ($current_folder == 'smart-meeting' || $current_folder == 'html' || $current_folder == 'www')) ? 'active' : '';
$is_ruangan  = ($current_folder == 'ruangan') ? 'active' : '';
$is_karyawan = ($current_folder == 'karyawan') ? 'active' : '';
$is_logs     = ($current_page == 'logs.php') ? 'active' : '';

// Topbar title
if ($is_ruangan) {
    $page_title = "Data Ruangan";
} elseif ($is_karyawan) {
    $page_title = "Data Karyawan";
} elseif ($is_logs) {
    $page_title = "Log Aktivitas";
} else {
    $page_title = "Data Pinjaman";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Smart-Meeting System</title>
<link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<div class="layout">
    
    <!-- TOP NAVIGATION (Since we removed the sidebar) -->
    <div class="top-nav">
        <a href="/index.php" class="nav-item <?= $is_booking ?>">Data Peminjaman</a>
        <a href="/modules/ruangan/index.php" class="nav-item <?= $is_ruangan ?>">Data Ruangan</a>
        <a href="/modules/karyawan/index.php" class="nav-item <?= $is_karyawan ?>">Data Karyawan</a>
        <a href="/logs.php" class="nav-item <?= $is_logs ?>">Log Aktivitas</a>
    </div>

    <!-- BROWSER FRAME (Mockup Aesthetic) -->
    <div class="browser-frame">
        <div class="browser-top">
            <span>A Web Page</span>
            <span style="font-size:18px;">&larr; &rarr; &#x21bb;</span>
            <div class="browser-url">https://localhost<?= $_SERVER['REQUEST_URI'] ?></div>
        </div>
        
        <div class="page-content">
            <!-- Content of each page will go here -->

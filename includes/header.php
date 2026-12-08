<?php
$user = current_user();
$pageTitle = $pageTitle ?? 'Dashboard';
$flash = get_flash();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#142b4a">
    <title><?= e($pageTitle) ?> · LaporSekolah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php if ($user): ?>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="dashboard.php">
            <span class="brand-mark">LS</span>
            <span class="brand-copy"><strong>LaporSekolah</strong><small>Layanan aspirasi sekolah</small></span>
        </a>
        <div class="sidebar-label">MENU UTAMA</div>
        <nav class="side-nav">
            <a class="nav-link <?= active_nav('dashboard.php') ?>" href="dashboard.php"><span class="nav-icon">⌂</span> Dashboard</a>
            <?php if ($user['role'] === 'Pelapor'): ?>
                <a class="nav-link <?= active_nav('complaint_create.php') ?>" href="complaint_create.php"><span class="nav-icon">＋</span> Buat Pengaduan</a>
                <a class="nav-link <?= active_nav('complaints.php') ?>" href="complaints.php"><span class="nav-icon">▤</span> Pengaduan Saya</a>
            <?php else: ?>
                <a class="nav-link <?= active_nav('complaints.php') ?>" href="complaints.php"><span class="nav-icon">▤</span> Data Pengaduan</a>
            <?php endif; ?>
            <?php if ($user['role'] === 'Admin'): ?>
                <div class="sidebar-label nav-spacer">ADMINISTRASI</div>
                <a class="nav-link <?= active_nav('users.php') ?>" href="users.php"><span class="nav-icon">♙</span> Kelola Pengguna</a>
                <a class="nav-link <?= active_nav('categories.php') ?>" href="categories.php"><span class="nav-icon">▦</span> Kategori</a>
            <?php endif; ?>
        </nav>
        <div class="sidebar-bottom">
            <div class="help-card"><span class="help-icon">✦</span><strong>Butuh bantuan?</strong><p>Hubungi petugas sekolah jika ada kendala pada akunmu.</p></div>
            <a class="nav-link <?= active_nav('profile.php') ?>" href="profile.php"><span class="nav-icon">⚙</span> Profil & Keamanan</a>
            <a class="nav-link logout-link" href="logout.php" data-confirm="Keluar dari aplikasi sekarang?"><span class="nav-icon">↪</span> Keluar</a>
        </div>
    </aside>
    <main class="main-area">
        <header class="topbar">
            <button class="icon-button mobile-menu" id="menuToggle" aria-label="Buka menu">☰</button>
            <div class="breadcrumb"><span>LaporSekolah</span><b>/</b><strong><?= e($pageTitle) ?></strong></div>
            <div class="topbar-user">
                <div class="topbar-date"><?= date('l, d M Y') ?></div>
                <div class="avatar"><?= e(strtoupper(substr($user['nama'], 0, 1))) ?></div>
                <div class="user-mini"><strong><?= e($user['nama']) ?></strong><small><?= e($user['role']) ?></small></div>
            </div>
        </header>
        <section class="page-content">
            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>" role="status"><span><?= $flash['type'] === 'success' ? '✓' : '!' ?></span><?= e($flash['message']) ?><button class="alert-close" aria-label="Tutup">×</button></div>
            <?php endif; ?>
<?php else: ?>
<div class="auth-layout">
<?php endif; ?>

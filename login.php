<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (current_user()) redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare('SELECT id, nama, username, password, role FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            unset($user['password']);
            $_SESSION['user'] = $user;
            set_flash('success', 'Selamat datang, ' . $user['nama'] . '!');
            redirect('dashboard.php');
        }
        $error = 'Username atau password tidak sesuai.';
    }
}
$pageTitle = 'Masuk';
require __DIR__ . '/includes/header.php';
?>
<div class="auth-card">
    <div class="auth-brand"><span class="brand-mark">LS</span><span><strong>LaporSekolah</strong><small>Platform pengaduan layanan sekolah</small></span></div>
    <p class="eyebrow">SELAMAT DATANG KEMBALI</p>
    <h1>Masuk ke akunmu</h1>
    <p class="subtitle">Sampaikan aspirasi dan pantau tindak lanjut layanan sekolah dengan mudah.</p>
    <?php if ($error): ?><div class="alert alert-danger"><span>!</span><?= e($error) ?></div><?php endif; ?>
    <?php $flash = get_flash(); if ($flash): ?><div class="alert alert-<?= e($flash['type']) ?>"><span>!</span><?= e($flash['message']) ?></div><?php endif; ?>
    <form class="auth-form" method="post" data-disable-submit>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="form-group"><label for="username">Username</label><input id="username" name="username" autocomplete="username" placeholder="Masukkan username" required autofocus></div>
        <div class="form-group"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan password" required></div>
        <button class="btn btn-primary" type="submit">Masuk ke Dashboard <span>→</span></button>
    </form>
    <div class="auth-demo">
        <strong>AKUN DEMO UNTUK PENGUJIAN</strong>
        <div class="demo-row"><span>Admin</span><code>admin / Admin123!</code></div>
        <div class="demo-row"><span>Petugas</span><code>petugas1 / Petugas123!</code></div>
        <div class="demo-row"><span>Pelapor</span><code>pelapor1 / Pelapor123!</code></div>
    </div>
    <p class="auth-bottom">Belum punya akun? <a href="register.php">Daftar sebagai pelapor</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

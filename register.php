<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (current_user()) redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $nama = trim((string) ($_POST['nama'] ?? ''));
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');
    if ($nama === '' || $username === '' || $password === '' || $confirm === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (strlen($nama) > 100 || !preg_match('/^[a-zA-Z0-9._-]{4,50}$/', $username)) {
        $error = 'Nama terlalu panjang atau format username tidak valid (4–50 karakter, huruf/angka/._-).';
    } elseif (strlen($password) < 8) {
        $error = 'Password minimal 8 karakter.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password belum sama.';
    } else {
        $check = $pdo->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
        $check->execute([$username]);
        if ($check->fetch()) {
            $error = 'Username sudah digunakan. Silakan pilih username lain.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, \'Pelapor\')');
            $stmt->execute([$nama, $username, password_hash($password, PASSWORD_DEFAULT)]);
            set_flash('success', 'Pendaftaran berhasil. Silakan masuk menggunakan akun barumu.');
            redirect('login.php');
        }
    }
}
$pageTitle = 'Daftar Akun';
require __DIR__ . '/includes/header.php';
?>
<div class="auth-card">
    <div class="auth-brand"><span class="brand-mark">LS</span><span><strong>LaporSekolah</strong><small>Platform pengaduan layanan sekolah</small></span></div>
    <p class="eyebrow">REGISTRASI PELAPOR</p>
    <h1>Buat akun baru</h1>
    <p class="subtitle">Pendaftaran terbuka hanya untuk akun Pelapor. Akun Petugas dan Admin dibuat oleh Admin.</p>
    <?php if ($error): ?><div class="alert alert-danger"><span>!</span><?= e($error) ?></div><?php endif; ?>
    <form class="auth-form" method="post" data-disable-submit>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="form-group"><label for="nama">Nama lengkap</label><input id="nama" name="nama" maxlength="100" placeholder="Masukkan nama lengkap" value="<?= e($_POST['nama'] ?? '') ?>" required></div>
        <div class="form-group"><label for="username">Username</label><input id="username" name="username" maxlength="50" placeholder="Contoh: namasiswa12" value="<?= e($_POST['username'] ?? '') ?>" required><small class="help-text">4–50 karakter: huruf, angka, titik, garis bawah, atau tanda hubung.</small></div>
        <div class="form-group"><label for="password">Password</label><input id="password" name="password" type="password" minlength="8" placeholder="Minimal 8 karakter" required></div>
        <div class="form-group"><label for="confirm_password">Ulangi password</label><input id="confirm_password" name="confirm_password" type="password" minlength="8" placeholder="Masukkan ulang password" required></div>
        <button class="btn btn-primary" type="submit">Daftar sebagai Pelapor <span>→</span></button>
    </form>
    <p class="auth-bottom">Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

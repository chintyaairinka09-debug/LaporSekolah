<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
$user = current_user();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $old = (string) ($_POST['current_password'] ?? '');
    $new = (string) ($_POST['new_password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');
    $stmt = $pdo->prepare('SELECT password FROM users WHERE id = ?');
    $stmt->execute([$user['id']]);
    $stored = $stmt->fetchColumn();
    if (!$stored || !password_verify($old, $stored)) {
        $error = 'Password saat ini tidak sesuai.';
    } elseif (strlen($new) < 8) {
        $error = 'Password baru minimal 8 karakter.';
    } elseif ($new !== $confirm) {
        $error = 'Konfirmasi password baru belum sama.';
    } else {
        $update = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
        $update->execute([password_hash($new, PASSWORD_DEFAULT), $user['id']]);
        set_flash('success', 'Password berhasil diperbarui. Gunakan password baru pada login berikutnya.');
        redirect('profile.php');
    }
}
$pageTitle = 'Profil & Keamanan';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading"><div><p class="eyebrow">PENGATURAN AKUN</p><h1>Profil & Keamanan</h1><p class="subtitle">Periksa informasi akun dan ubah password secara berkala.</p></div></div>
<div class="grid content-grid">
    <section class="panel"><div class="panel-head"><div><h2>Informasi Akun</h2><p>Informasi dasar pengguna yang sedang masuk.</p></div></div><div class="panel-body"><div class="detail-meta"><div class="meta-item"><small>Nama Lengkap</small><strong><?= e($user['nama']) ?></strong></div><div class="meta-item"><small>Username</small><strong>@<?= e($user['username']) ?></strong></div><div class="meta-item"><small>Hak Akses</small><strong><span class="role-chip"><?= e($user['role']) ?></span></strong></div></div><hr class="divider"><div class="callout">Jangan membagikan password atau menggunakan akun milik orang lain tanpa izin.</div></div></section>
    <section class="panel"><div class="panel-head"><div><h2>Ubah Password</h2><p>Gunakan password baru minimal 8 karakter.</p></div></div><div class="panel-body"><?php if ($error): ?><div class="alert alert-danger"><span>!</span><?= e($error) ?></div><?php endif; ?><form method="post" data-disable-submit><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="form-group"><label for="current_password">Password saat ini</label><input id="current_password" name="current_password" type="password" required></div><div class="form-group" style="margin-top:13px"><label for="new_password">Password baru</label><input id="new_password" name="new_password" type="password" minlength="8" required></div><div class="form-group" style="margin-top:13px"><label for="confirm_password">Ulangi password baru</label><input id="confirm_password" name="confirm_password" type="password" minlength="8" required></div><button class="btn btn-primary" type="submit" style="width:100%;margin-top:18px">Simpan Password</button></form></div></section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

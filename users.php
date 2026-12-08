<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_role(['Admin']);
$users = $pdo->query('SELECT id, nama, username, role FROM users ORDER BY role, nama')->fetchAll();
$pageTitle = 'Kelola Pengguna';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading"><div><p class="eyebrow">ADMINISTRASI SISTEM</p><h1>Kelola Pengguna</h1><p class="subtitle">Buat akun petugas, atur peran, dan bantu pengguna yang membutuhkan reset password.</p></div><span class="role-chip"><?= count($users) ?> akun terdaftar</span></div>
<div class="grid content-grid">
    <section class="panel"><div class="panel-head"><div><h2>Daftar Akun</h2><p>Role menentukan menu dan hak akses pengguna.</p></div></div>
        <div class="table-wrap"><table><thead><tr><th>Nama / Username</th><th>Role</th><th>Ubah Role</th><th>Reset Password</th></tr></thead><tbody>
        <?php foreach ($users as $account): ?><tr><td><strong><?= e($account['nama']) ?></strong><span class="table-sub">@<?= e($account['username']) ?><?= (int) $account['id'] === (int) current_user()['id'] ? ' · akun kamu' : '' ?></span></td><td><span class="role-chip"><?= e($account['role']) ?></span></td><td>
            <?php if ((int) $account['id'] !== (int) current_user()['id']): ?><form class="inline-form" method="post" action="user_action.php"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="update_role"><input type="hidden" name="id" value="<?= (int) $account['id'] ?>"><select name="role" aria-label="Pilih role"><?php foreach (['Pelapor','Petugas','Admin'] as $role): ?><option value="<?= e($role) ?>" <?= $account['role'] === $role ? 'selected' : '' ?>><?= e($role) ?></option><?php endforeach; ?></select><button class="btn btn-light btn-small" type="submit">Simpan</button></form><?php else: ?><span class="help-text">Tidak dapat diubah</span><?php endif; ?>
        </td><td><form class="inline-form" method="post" action="user_action.php" onsubmit="return confirm('Reset password akun ini?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="reset_password"><input type="hidden" name="id" value="<?= (int) $account['id'] ?>"><input type="password" name="new_password" minlength="8" placeholder="Password baru" aria-label="Password baru" required style="min-width:125px;padding:7px 9px;font-size:10px"><button class="btn btn-outline btn-small" type="submit">Reset</button></form></td></tr><?php endforeach; ?>
        </tbody></table></div>
    </section>
    <aside class="panel"><div class="panel-head"><div><h2>Tambah Pengguna</h2><p>Akun dengan role Petugas/Admin dibuat oleh Admin.</p></div></div><div class="panel-body">
        <form method="post" action="user_action.php" data-disable-submit><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="create">
            <div class="form-group"><label for="nama">Nama lengkap</label><input id="nama" name="nama" maxlength="100" placeholder="Nama pengguna" required></div>
            <div class="form-group" style="margin-top:13px"><label for="username">Username</label><input id="username" name="username" maxlength="50" placeholder="Username baru" required></div>
            <div class="form-group" style="margin-top:13px"><label for="password">Password awal</label><input id="password" name="password" type="password" minlength="8" placeholder="Minimal 8 karakter" required></div>
            <div class="form-group" style="margin-top:13px"><label for="role">Role</label><select id="role" name="role" required><option value="Petugas">Petugas</option><option value="Admin">Admin</option><option value="Pelapor">Pelapor</option></select></div>
            <button class="btn btn-primary" type="submit" style="width:100%;margin-top:18px">＋ Tambah Akun</button>
        </form>
        <hr class="divider"><div class="callout">Gunakan fitur reset password jika pengguna lupa kata sandi. Sampaikan password baru secara pribadi dan minta pengguna menggantinya setelah masuk.</div>
    </div></aside>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_role(['Admin']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('users.php');
verify_csrf();
$action = (string) ($_POST['action'] ?? '');
if ($action === 'create') {
    $nama = trim((string) ($_POST['nama'] ?? ''));
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $role = (string) ($_POST['role'] ?? '');
    if ($nama === '' || strlen($nama) > 100 || !preg_match('/^[a-zA-Z0-9._-]{4,50}$/', $username) || strlen($password) < 8 || !in_array($role, ['Pelapor','Petugas','Admin'], true)) {
        set_flash('danger', 'Data akun tidak valid. Periksa nama, username, password minimal 8 karakter, dan role.');
        redirect('users.php');
    }
    $check = $pdo->prepare('SELECT id FROM users WHERE username = ?');
    $check->execute([$username]);
    if ($check->fetch()) {
        set_flash('danger', 'Username sudah digunakan.');
        redirect('users.php');
    }
    $stmt = $pdo->prepare('INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)');
    $stmt->execute([$nama, $username, password_hash($password, PASSWORD_DEFAULT), $role]);
    set_flash('success', 'Akun ' . $role . ' berhasil ditambahkan.');
} elseif ($action === 'update_role') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $role = (string) ($_POST['role'] ?? '');
    if (!$id || $id === (int) current_user()['id'] || !in_array($role, ['Pelapor','Petugas','Admin'], true)) {
        set_flash('danger', 'Perubahan role tidak valid. Role akun yang sedang digunakan tidak dapat diubah.');
        redirect('users.php');
    }
    $stmt = $pdo->prepare('UPDATE users SET role = ? WHERE id = ?');
    $stmt->execute([$role, $id]);
    set_flash('success', 'Role pengguna berhasil diperbarui.');
} elseif ($action === 'reset_password') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $password = (string) ($_POST['new_password'] ?? '');
    if (!$id || strlen($password) < 8) {
        set_flash('danger', 'Password baru minimal 8 karakter.');
        redirect('users.php');
    }
    $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
    $stmt->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
    set_flash('success', 'Password pengguna berhasil direset.');
} else {
    set_flash('danger', 'Tindakan tidak dikenali.');
}
redirect('users.php');

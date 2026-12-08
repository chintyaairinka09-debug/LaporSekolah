<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_role(['Petugas', 'Admin']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('complaints.php');
verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$status = (string) ($_POST['status'] ?? '');
if (!$id || !in_array($status, ['Baru', 'Diproses', 'Selesai'], true)) {
    set_flash('danger', 'Data status tidak valid.');
    redirect('complaints.php');
}
$stmt = $pdo->prepare('UPDATE complaints SET status = ? WHERE id = ?');
$stmt->execute([$status, $id]);
if ($stmt->rowCount() >= 0) set_flash('success', 'Status pengaduan berhasil diperbarui menjadi ' . $status . '.');
redirect('complaint_detail.php?id=' . $id);

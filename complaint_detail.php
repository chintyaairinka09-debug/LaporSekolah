<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
$user = current_user();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(404); exit('Pengaduan tidak ditemukan.'); }
$sql = 'SELECT c.*, cat.nama_kategori, u.nama AS nama_pelapor, u.username FROM complaints c JOIN categories cat ON cat.id = c.category_id JOIN users u ON u.id = c.user_id WHERE c.id = ?';
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$item = $stmt->fetch();
if (!$item || ($user['role'] === 'Pelapor' && (int) $item['user_id'] !== (int) $user['id'])) {
    http_response_code(404);
    exit('Pengaduan tidak ditemukan atau kamu tidak memiliki akses.');
}
$pageTitle = 'Detail Pengaduan';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading"><div><p class="eyebrow">RINCIAN LAPORAN</p><h1>Detail Pengaduan</h1><p class="subtitle">Nomor laporan: <?= e($item['nomor_pengaduan']) ?></p></div><a class="btn btn-outline" href="complaints.php">← Kembali ke daftar</a></div>
<div class="detail-grid">
    <section class="panel"><div class="panel-head"><div><h2><?= e($item['judul']) ?></h2><p><?= e($item['nama_kategori']) ?> · Dikirim <?= e(format_date($item['tanggal'])) ?></p></div><?= status_badge($item['status']) ?></div><div class="panel-body"><p class="eyebrow">ISI PENGADUAN</p><div class="detail-content"><?= e($item['isi']) ?></div></div></section>
    <aside class="panel"><div class="panel-head"><div><h2>Informasi Laporan</h2><p>Data pengirim dan status saat ini</p></div></div><div class="panel-body"><div class="detail-meta"><div class="meta-item"><small>Nomor Pengaduan</small><strong><?= e($item['nomor_pengaduan']) ?></strong></div><div class="meta-item"><small>Nama Pelapor</small><strong><?= e($item['nama_pelapor']) ?></strong></div><div class="meta-item"><small>Kategori</small><strong><?= e($item['nama_kategori']) ?></strong></div><div class="meta-item"><small>Tanggal Dikirim</small><strong><?= e(format_date($item['tanggal'])) ?></strong></div><div class="meta-item"><small>Status</small><strong><?= status_badge($item['status']) ?></strong></div></div>
    <?php if (in_array($user['role'], ['Petugas', 'Admin'], true)): ?><hr class="divider"><form method="post" action="complaint_status.php" data-disable-submit><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int) $item['id'] ?>"><div class="form-group"><label for="status">Perbarui status</label><select id="status" name="status" required><?php foreach (['Baru','Diproses','Selesai'] as $s): ?><option value="<?= e($s) ?>" <?= $item['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?></select></div><button class="btn btn-primary" style="width:100%;margin-top:12px" type="submit">Simpan Status</button></form><?php else: ?><div class="callout" style="margin-top:17px">Pantau halaman Pengaduan Saya untuk melihat pembaruan status dari petugas sekolah.</div><?php endif; ?></div></aside>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

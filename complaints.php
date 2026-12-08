<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
$user = current_user();
$isReporter = $user['role'] === 'Pelapor';
$status = trim((string) ($_GET['status'] ?? ''));
$search = trim((string) ($_GET['q'] ?? ''));
$allowedStatuses = ['Baru', 'Diproses', 'Selesai'];
$sql = "SELECT c.*, cat.nama_kategori, u.nama AS nama_pelapor FROM complaints c JOIN categories cat ON cat.id = c.category_id JOIN users u ON u.id = c.user_id WHERE 1=1";
$params = [];
if ($isReporter) { $sql .= ' AND c.user_id = ?'; $params[] = $user['id']; }
if (in_array($status, $allowedStatuses, true)) { $sql .= ' AND c.status = ?'; $params[] = $status; }
if ($search !== '') { $sql .= ' AND (c.nomor_pengaduan LIKE ? OR c.judul LIKE ? OR cat.nama_kategori LIKE ? OR u.nama LIKE ?)'; $like = '%' . $search . '%'; array_push($params, $like, $like, $like, $like); }
$sql .= ' ORDER BY c.tanggal DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();
$pageTitle = $isReporter ? 'Pengaduan Saya' : 'Data Pengaduan';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading"><div><p class="eyebrow">MONITORING LAPORAN</p><h1><?= $isReporter ? 'Pengaduan Saya' : 'Data Pengaduan' ?></h1><p class="subtitle"><?= $isReporter ? 'Lihat nomor laporan dan perkembangan penanganan pengaduanmu.' : 'Periksa laporan masuk dan lakukan tindak lanjut sesuai kebutuhan.' ?></p></div><?php if ($isReporter): ?><a class="btn btn-primary" href="complaint_create.php">＋ Buat Pengaduan</a><?php endif; ?></div>
<section class="panel">
    <form class="filter-bar" method="get">
        <div class="form-group"><label for="q">Cari pengaduan</label><input id="q" name="q" value="<?= e($search) ?>" placeholder="Nomor, judul, kategori..."></div>
        <div class="form-group"><label for="status">Filter status</label><select name="status" id="status"><option value="">Semua status</option><?php foreach ($allowedStatuses as $s): ?><option value="<?= e($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?></select></div>
        <button class="btn btn-primary" type="submit">Terapkan Filter</button><a class="btn btn-light" href="complaints.php">Reset</a>
    </form>
    <?php if (!$items): ?><div class="empty-state"><div class="empty-icon">⌕</div><strong>Pengaduan tidak ditemukan</strong><p><?= $search || $status ? 'Coba ubah kata kunci atau filter pencarian.' : 'Belum ada pengaduan yang tercatat.' ?></p><?php if ($isReporter): ?><a class="btn btn-primary btn-small" href="complaint_create.php">Buat Pengaduan</a><?php endif; ?></div>
    <?php else: ?><div class="table-wrap"><table><thead><tr><th>Nomor / Judul</th><?php if (!$isReporter): ?><th>Pelapor</th><?php endif; ?><th>Kategori</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
    <?php foreach ($items as $item): ?><tr><td><span class="table-title"><?= e($item['judul']) ?></span><span class="table-sub"><?= e($item['nomor_pengaduan']) ?></span></td><?php if (!$isReporter): ?><td><?= e($item['nama_pelapor']) ?></td><?php endif; ?><td><?= e($item['nama_kategori']) ?></td><td><?= e(format_date($item['tanggal'])) ?></td><td><?= status_badge($item['status']) ?></td><td><a class="btn btn-light btn-small" href="complaint_detail.php?id=<?= (int) $item['id'] ?>">Detail →</a></td></tr><?php endforeach; ?>
    </tbody></table></div><?php endif; ?>
    <div class="panel-head"><p>Menampilkan <?= count($items) ?> pengaduan.</p></div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
$user = current_user();
$isReporter = $user['role'] === 'Pelapor';
$where = $isReporter ? ' WHERE c.user_id = :uid' : '';
$params = $isReporter ? [':uid' => $user['id']] : [];

$countSql = "SELECT COUNT(*) AS total,
    SUM(c.status = 'Baru') AS baru,
    SUM(c.status = 'Diproses') AS diproses,
    SUM(c.status = 'Selesai') AS selesai
    FROM complaints c{$where}";
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$counts = $countStmt->fetch() ?: ['total' => 0, 'baru' => 0, 'diproses' => 0, 'selesai' => 0];

if ($isReporter) {
    $recentStmt = $pdo->prepare("SELECT c.*, cat.nama_kategori FROM complaints c JOIN categories cat ON cat.id = c.category_id WHERE c.user_id = ? ORDER BY c.tanggal DESC LIMIT 6");
    $recentStmt->execute([$user['id']]);
} else {
    $recentStmt = $pdo->query("SELECT c.*, cat.nama_kategori, u.nama AS nama_pelapor FROM complaints c JOIN categories cat ON cat.id = c.category_id JOIN users u ON u.id = c.user_id ORDER BY c.tanggal DESC LIMIT 6");
}
$recent = $recentStmt->fetchAll();
$categoryCount = (int) $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading">
    <div><p class="eyebrow">RINGKASAN AKTIVITAS</p><h1>Halo, <?= e($user['nama']) ?> 👋</h1><p class="subtitle"><?= $isReporter ? 'Pantau pengaduanmu dan lihat perkembangan penanganannya.' : 'Berikut ringkasan laporan dan aktivitas layanan sekolah.' ?></p></div>
    <?php if ($isReporter): ?><a class="btn btn-primary" href="complaint_create.php">＋ Buat Pengaduan</a><?php else: ?><a class="btn btn-primary" href="complaints.php">Lihat Semua Pengaduan <span>→</span></a><?php endif; ?>
</div>
<div class="grid stats-grid">
    <div class="stat-card"><div class="stat-head"><span>Total Pengaduan</span><span class="stat-icon">▤</span></div><strong class="stat-value"><?= (int) $counts['total'] ?></strong><div class="stat-note">Seluruh laporan yang tercatat</div></div>
    <div class="stat-card yellow"><div class="stat-head"><span>Pengaduan Baru</span><span class="stat-icon">✦</span></div><strong class="stat-value"><?= (int) $counts['baru'] ?></strong><div class="stat-note">Menunggu penanganan</div></div>
    <div class="stat-card"><div class="stat-head"><span>Sedang Diproses</span><span class="stat-icon">↻</span></div><strong class="stat-value"><?= (int) $counts['diproses'] ?></strong><div class="stat-note">Dalam tindak lanjut petugas</div></div>
    <div class="stat-card yellow"><div class="stat-head"><span>Pengaduan Selesai</span><span class="stat-icon">✓</span></div><strong class="stat-value"><?= (int) $counts['selesai'] ?></strong><div class="stat-note">Telah ditindaklanjuti</div></div>
</div>
<div class="grid content-grid">
    <section class="panel">
        <div class="panel-head"><div><h2><?= $isReporter ? 'Pengaduan Terbaru Saya' : 'Pengaduan Terbaru' ?></h2><p><?= $isReporter ? 'Perkembangan laporan yang kamu kirim.' : 'Laporan terbaru yang masuk ke sistem.' ?></p></div><a class="btn btn-outline btn-small" href="complaints.php">Lihat semua</a></div>
        <?php if (!$recent): ?>
            <div class="empty-state"><div class="empty-icon">▤</div><strong>Belum ada pengaduan</strong><p><?= $isReporter ? 'Mulai kirim pengaduan pertamamu melalui tombol Buat Pengaduan.' : 'Belum ada laporan yang masuk ke sistem.' ?></p><?php if ($isReporter): ?><a class="btn btn-primary btn-small" href="complaint_create.php">Buat Pengaduan</a><?php endif; ?></div>
        <?php else: ?>
            <div class="table-wrap"><table><thead><tr><th>Nomor / Judul</th><?php if (!$isReporter): ?><th>Pelapor</th><?php endif; ?><th>Kategori</th><th>Status</th><th>Tanggal</th></tr></thead><tbody>
            <?php foreach ($recent as $item): ?><tr><td><a class="table-title" href="complaint_detail.php?id=<?= (int) $item['id'] ?>"><?= e($item['judul']) ?></a><span class="table-sub"><?= e($item['nomor_pengaduan']) ?></span></td><?php if (!$isReporter): ?><td><?= e($item['nama_pelapor']) ?></td><?php endif; ?><td><?= e($item['nama_kategori']) ?></td><td><?= status_badge($item['status']) ?></td><td><?= e(date('d M Y', strtotime($item['tanggal']))) ?></td></tr><?php endforeach; ?>
            </tbody></table></div>
        <?php endif; ?>
    </section>
    <aside class="panel">
        <div class="panel-head"><div><h2>Akses Cepat</h2><p>Fitur yang sering digunakan</p></div></div>
        <div class="panel-body"><div class="quick-grid">
            <?php if ($isReporter): ?>
                <a class="quick-card" href="complaint_create.php"><span class="quick-icon">＋</span><span><strong>Buat Pengaduan</strong><small>Kirim laporan baru</small></span></a>
                <a class="quick-card" href="complaints.php"><span class="quick-icon">▤</span><span><strong>Pengaduan Saya</strong><small>Pantau status laporan</small></span></a>
            <?php else: ?>
                <a class="quick-card" href="complaints.php"><span class="quick-icon">▤</span><span><strong>Data Pengaduan</strong><small>Periksa semua laporan</small></span></a>
                <?php if ($user['role'] === 'Admin'): ?><a class="quick-card" href="users.php"><span class="quick-icon">♙</span><span><strong>Kelola Pengguna</strong><small>Akun dan hak akses</small></span></a><?php endif; ?>
            <?php endif; ?>
            <a class="quick-card" href="profile.php"><span class="quick-icon">⚙</span><span><strong>Profil</strong><small>Keamanan akun</small></span></a>
            <?php if ($user['role'] === 'Admin'): ?><a class="quick-card" href="categories.php"><span class="quick-icon">▦</span><span><strong>Kategori</strong><small><?= $categoryCount ?> kategori tersedia</small></span></a><?php endif; ?>
        </div>
        <hr class="divider">
        <div class="callout"><strong>Tips penggunaan</strong><br><?= $isReporter ? 'Sampaikan laporan dengan judul yang jelas, pilih kategori yang sesuai, dan tuliskan kronologi secara sopan.' : 'Periksa laporan secara berkala dan perbarui status setelah ada tindak lanjut agar pelapor dapat memantau.' ?></div></div>
    </aside>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

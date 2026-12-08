<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_role(['Admin']);
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string) ($_POST['nama_kategori'] ?? ''));
    if ($name === '' || strlen($name) > 100) {
        $error = 'Nama kategori wajib diisi dan maksimal 100 karakter.';
    } else {
        $check = $pdo->prepare('SELECT id FROM categories WHERE LOWER(nama_kategori) = LOWER(?) LIMIT 1');
        $check->execute([$name]);
        if ($check->fetch()) {
            $error = 'Kategori tersebut sudah tersedia.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO categories (nama_kategori) VALUES (?)');
            $stmt->execute([$name]);
            set_flash('success', 'Kategori baru berhasil ditambahkan.');
            redirect('categories.php');
        }
    }
}
$categories = $pdo->query('SELECT c.id, c.nama_kategori, COUNT(co.id) AS total_pengaduan FROM categories c LEFT JOIN complaints co ON co.category_id = c.id GROUP BY c.id, c.nama_kategori ORDER BY c.nama_kategori')->fetchAll();
$pageTitle = 'Kategori';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading"><div><p class="eyebrow">PENGATURAN DATA</p><h1>Kategori Pengaduan</h1><p class="subtitle">Kelola jenis layanan agar laporan dapat dikelompokkan dengan rapi.</p></div><span class="role-chip"><?= count($categories) ?> kategori</span></div>
<div class="grid content-grid">
    <section class="panel"><div class="panel-head"><div><h2>Daftar Kategori</h2><p>Kategori yang dapat dipilih oleh Pelapor.</p></div></div><div class="table-wrap"><table><thead><tr><th>No.</th><th>Nama Kategori</th><th>Jumlah Pengaduan</th></tr></thead><tbody><?php foreach ($categories as $i => $category): ?><tr><td><?= $i + 1 ?></td><td><strong><?= e($category['nama_kategori']) ?></strong></td><td><?= (int) $category['total_pengaduan'] ?> laporan</td></tr><?php endforeach; ?></tbody></table></div></section>
    <aside class="panel"><div class="panel-head"><div><h2>Tambah Kategori</h2><p>Tambahkan pilihan kategori baru.</p></div></div><div class="panel-body"><?php if ($error): ?><div class="alert alert-danger"><span>!</span><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="form-group"><label for="nama_kategori">Nama kategori</label><input id="nama_kategori" name="nama_kategori" maxlength="100" placeholder="Contoh: Perpustakaan" required></div><button class="btn btn-primary" type="submit" style="width:100%;margin-top:15px">＋ Simpan Kategori</button></form><hr class="divider"><div class="callout">Kategori yang sudah digunakan pada laporan tetap disimpan agar riwayat pengaduan tidak rusak.</div></div></aside>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

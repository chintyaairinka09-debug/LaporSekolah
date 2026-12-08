<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_role(['Pelapor']);
$user = current_user();
$categories = $pdo->query('SELECT id, nama_kategori FROM categories ORDER BY nama_kategori')->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
    $judul = trim((string) ($_POST['judul'] ?? ''));
    $isi = trim((string) ($_POST['isi'] ?? ''));
    if (!$categoryId || $judul === '' || $isi === '') {
        $error = 'Kategori, judul, dan isi pengaduan wajib diisi.';
    } elseif (strlen($judul) > 150) {
        $error = 'Judul maksimal 150 karakter.';
    } elseif (strlen($isi) < 10) {
        $error = 'Isi pengaduan minimal 10 karakter agar mudah dipahami petugas.';
    } else {
        $check = $pdo->prepare('SELECT id FROM categories WHERE id = ?');
        $check->execute([$categoryId]);
        if (!$check->fetch()) {
            $error = 'Kategori yang dipilih tidak ditemukan.';
        } else {
            $number = make_complaint_number($pdo);
            $stmt = $pdo->prepare("INSERT INTO complaints (nomor_pengaduan, user_id, category_id, judul, isi, tanggal, status) VALUES (?, ?, ?, ?, ?, NOW(), 'Baru')");
            $stmt->execute([$number, $user['id'], $categoryId, $judul, $isi]);
            set_flash('success', 'Pengaduan berhasil dikirim. Nomor laporanmu: ' . $number);
            redirect('complaints.php');
        }
    }
}
$pageTitle = 'Buat Pengaduan';
require __DIR__ . '/includes/header.php';
?>
<div class="page-heading"><div><p class="eyebrow">FORMULIR LAYANAN</p><h1>Buat Pengaduan</h1><p class="subtitle">Ceritakan kendala atau masukanmu agar sekolah dapat menindaklanjutinya.</p></div><a href="complaints.php" class="btn btn-outline">← Kembali</a></div>
<?php if ($error): ?><div class="alert alert-danger"><span>!</span><?= e($error) ?></div><?php endif; ?>
<div class="grid content-grid">
    <section class="panel"><div class="panel-head"><div><h2>Informasi Pengaduan</h2><p>Lengkapi informasi berikut dengan jelas dan sopan.</p></div><span class="role-chip">Pelapor</span></div>
        <div class="panel-body"><form method="post" data-disable-submit><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div class="form-grid">
                <div class="form-group full"><label for="category_id">Kategori pengaduan *</label><select name="category_id" id="category_id" required><option value="">Pilih kategori</option><?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>" <?= (string) ($_POST['category_id'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>><?= e($category['nama_kategori']) ?></option><?php endforeach; ?></select></div>
                <div class="form-group full"><label for="judul">Judul pengaduan *</label><input type="text" name="judul" id="judul" maxlength="150" value="<?= e($_POST['judul'] ?? '') ?>" placeholder="Contoh: Keran air di toilet perlu diperbaiki" required></div>
                <div class="form-group full"><label for="isi">Isi / kronologi pengaduan *</label><textarea name="isi" id="isi" placeholder="Jelaskan kejadian, lokasi, dan hal yang perlu ditindaklanjuti..." minlength="10" required><?= e($_POST['isi'] ?? '') ?></textarea><small class="help-text">Jangan mencantumkan kata sandi, nomor pribadi, atau informasi sensitif orang lain.</small></div>
            </div>
            <div class="form-actions"><button class="btn btn-primary" type="submit">Kirim Pengaduan <span>→</span></button><a class="btn btn-light" href="complaints.php">Batal</a></div>
        </form></div>
    </section>
    <aside class="panel"><div class="panel-head"><div><h2>Alur Penanganan</h2><p>Setelah laporan dikirim</p></div></div><div class="panel-body"><div class="info-list"><div class="info-row"><span>01</span><div><strong>Dikirim</strong><br>Laporan tersimpan dan mendapat nomor otomatis.</div></div><div class="info-row"><span>02</span><div><strong>Ditinjau petugas</strong><br>Petugas memeriksa isi dan kategori pengaduan.</div></div><div class="info-row"><span>03</span><div><strong>Diproses</strong><br>Status diperbarui saat laporan ditindaklanjuti.</div></div><div class="info-row"><span>04</span><div><strong>Selesai</strong><br>Kamu dapat memantau hasil penanganan.</div></div></div><hr class="divider"><div class="callout">Gunakan bahasa yang santun dan uraikan masalah berdasarkan fakta agar pengaduan lebih mudah dipahami.</div></div></aside>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

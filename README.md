# LaporSekolah

Aplikasi web pengaduan layanan sekolah berbasis **PHP Native + MySQL/MariaDB** untuk praktik RPL Job 3–5.

## Fitur

- Login multi-user dengan tiga role: Pelapor, Petugas, dan Admin.
- Pendaftaran mandiri untuk Pelapor; role Petugas/Admin hanya dapat dibuat oleh Admin.
- Dashboard dengan ringkasan jumlah pengaduan berdasarkan status.
- Pelapor dapat mengirim pengaduan dan hanya melihat pengaduan miliknya.
- Nomor pengaduan dan tanggal dibuat otomatis.
- Petugas/Admin dapat melihat pengaduan dan memperbarui status: Baru, Diproses, Selesai.
- Pencarian dan filter status pengaduan.
- Admin dapat membuat akun, mengatur role, reset password, dan menambah kategori.
- Pengguna dapat mengganti password sendiri.
- Validasi input, prepared statements PDO, password hashing, session, pembatasan akses role, dan token CSRF.
- Tampilan responsif dengan warna biru tua, kuning lembut, putih krem, abu-abu, font Lexend, serta animasi transisi ringan.

## Persyaratan

- XAMPP dengan Apache dan MySQL/MariaDB aktif.
- PHP 8.1 atau lebih baru (ekstensi PDO MySQL aktif).
- Browser modern.

## Cara instalasi di XAMPP

1. Salin folder `LaporSekolah` ke `C:\xampp\htdocs\`.
2. Buka XAMPP Control Panel, lalu aktifkan **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih tab **Import**, pilih file `setup.sql` yang ada di folder project, lalu klik **Import/Go**.
   - File ini membuat atau menggunakan database `db_pengaduan_sekolah`.
   - Jika tabel dari latihan sebelumnya sudah ada dengan struktur sesuai Job 2, tabel tersebut akan digunakan.
   - Import juga menyiapkan akun demo, kategori, dan dua contoh laporan.
5. Pastikan pengaturan `config/database.php` sesuai instalasi XAMPP. Default XAMPP biasanya username `root` dan password kosong.
6. Buka `http://localhost/LaporSekolah`.

## Akun demo

| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `Admin123!` |
| Petugas | `petugas1` | `Petugas123!` |
| Pelapor | `pelapor1` | `Pelapor123!` |

Setelah mencoba, ganti password demo melalui menu **Profil & Keamanan**. Jangan gunakan password demo untuk akun sungguhan.

## Alur uji Job 3–5

### Job 3 — Login Multi-User

1. Masuk memakai akun Admin, Petugas, dan Pelapor.
2. Pastikan dashboard dan menu berbeda sesuai role.
3. Coba login dengan password yang salah.
4. Logout dan pastikan sesi berakhir.
5. Coba daftar akun baru; akun yang dibuat dari halaman daftar otomatis menjadi Pelapor.

### Job 4 — Fitur Pengaduan dan Pemantauan

1. Masuk sebagai Pelapor dan buat pengaduan baru.
2. Pastikan nomor pengaduan dan tanggal tersimpan otomatis.
3. Masuk sebagai Petugas, buka Data Pengaduan, lalu ubah statusnya.
4. Kembali sebagai Pelapor dan pantau perubahan status.
5. Pastikan Pelapor tidak dapat membuka detail pengaduan milik Pelapor lain.

### Job 5 — Pengujian dan Dokumentasi

1. Uji login/logout untuk seluruh role.
2. Uji tambah pengaduan dan pemantauan status.
3. Uji perubahan status oleh Petugas.
4. Uji pengelolaan akun oleh Admin.
5. Uji pembatasan halaman berdasarkan role.
6. Ambil screenshot halaman login, dashboard tiap role, formulir pengaduan, data pengaduan, detail pengaduan, dan hasil pengujian.
7. Ekspor database `db_pengaduan_sekolah` melalui phpMyAdmin sebagai file `.sql`.

## Catatan penting

- Database project ini menggunakan nama `db_pengaduan_sekolah`, sesuai keputusan project pribadi. Jobsheet guru menuliskan `pengaduan_sekolah`; konfirmasikan kepada guru bila nama database harus sama persis dengan jobsheet.
- Sistem ini menggunakan tabel utama `users`, `categories`, dan `complaints` sesuai struktur minimum jobsheet.
- Pendaftaran publik hanya memberikan role Pelapor. Jangan mengubah kode pendaftaran agar pengguna publik dapat mendaftarkan diri sebagai Admin/Petugas.
- Google Fonts Lexend membutuhkan koneksi internet saat pertama dimuat. Jika internet tidak tersedia, aplikasi memakai fallback font sistem.

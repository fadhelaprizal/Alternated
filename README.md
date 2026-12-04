# SMK Bangun Nusa Bangsa

Website profil sekolah dengan jurusan, artikel, dan dashboard admin berbasis PHP dan MySQL.

## Menjalankan di XAMPP

1. Letakkan folder proyek di `C:\xampp\htdocs\smk-fadel`.
2. Buka XAMPP Control Panel, lalu jalankan **Apache** dan **MySQL**.
3. Kunjungi `http://localhost/smk-fadel/install.php`.
4. Buat akun admin pertama. Setup membuat tabel admin dan artikel (serta database bila belum ada), lalu mengisi tiga artikel pengenalan sekolah. Jika ingin mengimpor struktur dan artikel terlebih dahulu melalui phpMyAdmin, jalankan `database/setup.sql`; skrip ini aman dijalankan ulang dan tidak menghapus tabel yang sudah ada.
5. Login melalui `http://localhost/smk-fadel/admin/login.php`.

Konfigurasi MySQL bawaan memakai host `127.0.0.1`, database `smk_bnb`, username `root`, dan password kosong (konfigurasi XAMPP standar). Jika instalasi MySQL berbeda, atur environment variable `SMK_DB_HOST`, `SMK_DB_NAME`, `SMK_DB_USER`, dan `SMK_DB_PASSWORD` sebelum menjalankan Apache/PHP.

Database `smk_bnb` saat ini berisi tabel `admins` dan `articles` untuk website ini, beserta tiga artikel pengenalan. Tabel lama dalam database tetap dipertahankan. Belum ada akun admin: buat akun pertama melalui halaman setup agar kata sandi admin ditetapkan sendiri dan disimpan menggunakan `password_hash`.

Admin dapat menerbitkan dan menghapus artikel. Formulir dilindungi token CSRF, dan akun admin tidak dapat didaftarkan kembali setelah akun pertama dibuat.

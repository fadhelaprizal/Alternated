<?php
require_once __DIR__ . '/app/bootstrap.php';

$error = '';
$complete = false;
$databaseName = getenv('SMK_DB_NAME') ?: 'smk_bnb';
$host = getenv('SMK_DB_HOST') ?: '127.0.0.1';
$dbUser = getenv('SMK_DB_USER') ?: 'root';
$dbPassword = getenv('SMK_DB_PASSWORD') ?: '';

try {
    $check = db()->query('SELECT COUNT(*) FROM admins')->fetchColumn();
    $complete = (int) $check > 0;
} catch (PDOException $exception) {
    $complete = false;
}

if (!$complete && $_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $adminName = trim((string) ($_POST['name'] ?? ''));
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

    if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) {
        $error = 'Username harus 3–30 karakter dan hanya boleh berisi huruf, angka, atau garis bawah.';
    } elseif (strlen($password) < 12) {
        $error = 'Kata sandi harus memiliki minimal 12 karakter.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Konfirmasi kata sandi tidak cocok.';
    } elseif ($adminName === '') {
        $error = 'Nama admin wajib diisi.';
    } else {
        try {
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $databaseName)) {
                throw new RuntimeException('Nama database pada konfigurasi tidak valid.');
            }
            $server = new PDO(
                "mysql:host={$host};charset=utf8mb4",
                $dbUser,
                $dbPassword,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
            $server->exec("CREATE DATABASE IF NOT EXISTS `{$databaseName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo = db();
            $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(120) NOT NULL,
                username VARCHAR(30) NOT NULL UNIQUE,
                password_hash VARCHAR(255) NOT NULL,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB");
            $pdo->exec("CREATE TABLE IF NOT EXISTS articles (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(180) NOT NULL,
                category VARCHAR(60) NOT NULL,
                excerpt VARCHAR(280) NOT NULL,
                body TEXT NOT NULL,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB");
            $pdo->beginTransaction();
            $insert = $pdo->prepare('INSERT INTO admins (name, username, password_hash) VALUES (?, ?, ?)');
            $insert->execute([$adminName, $username, password_hash($password, PASSWORD_DEFAULT)]);
            if ((int) $pdo->query('SELECT COUNT(*) FROM articles')->fetchColumn() === 0) {
                $article = $pdo->prepare('INSERT INTO articles (title, category, excerpt, body) VALUES (?, ?, ?, ?)');
                $seeds = [
                    [
                        'Selamat datang di SMK Bangun Nusa Bangsa',
                        'Profil sekolah',
                        'Mengenal sekolah vokasi di Karadenan, Cibinong, tempat siswa mengembangkan keterampilan dan karakter.',
                        "SMK Bangun Nusa Bangsa berada di Karadenan, Cibinong, Kabupaten Bogor, Jawa Barat. Sekolah menengah kejuruan ini menjadi ruang bagi siswa untuk belajar, tumbuh, dan menyiapkan diri menghadapi masa depan.\n\nPembelajaran vokasi memberi kesempatan kepada siswa untuk mengenali bidang yang diminati melalui pengetahuan dan praktik. Di samping keterampilan, sikap disiplin, tanggung jawab, dan kemauan untuk terus belajar juga menjadi bekal penting.\n\nMelalui jurusan Teknik Kendaraan Ringan, Teknik Komputer dan Jaringan, serta Akuntansi, siswa dapat mulai membangun dasar kompetensi sesuai minatnya.",
                    ],
                    [
                        'Mengenal tiga pilihan jurusan di SMK BNB',
                        'Info jurusan',
                        'TKR, TKJ, dan Akuntansi menghadirkan jalur belajar vokasi yang berbeda untuk beragam minat.',
                        "Memilih jurusan adalah salah satu langkah awal untuk mengenali minat dan mengembangkan keterampilan. Di SMK Bangun Nusa Bangsa, siswa dapat mengenal tiga bidang keahlian.\n\nTeknik Kendaraan Ringan (TKR) mempelajari dasar perawatan dan perbaikan kendaraan. Teknik Komputer dan Jaringan (TKJ) mengenalkan perangkat komputer, jaringan, dan teknologi digital. Akuntansi membangun pemahaman pencatatan transaksi serta informasi keuangan.\n\nSetiap bidang memiliki tantangan dan peluang belajar yang berbeda. Cari tahu lebih lanjut tentang kegiatan belajar di sekolah untuk menemukan pilihan yang sesuai dengan minatmu.",
                    ],
                    [
                        'Belajar keterampilan untuk masa depan',
                        'Dunia vokasi',
                        'Keterampilan praktik, karakter, dan kebiasaan belajar sepanjang hayat saling melengkapi.',
                        "Dunia kerja dan teknologi terus berubah. Karena itu, belajar di sekolah kejuruan bukan hanya tentang menguasai satu keterampilan, tetapi juga tentang membangun sikap siap belajar dan beradaptasi.\n\nLatihan praktik membantu siswa memahami hubungan antara teori dan pekerjaan nyata. Kerja sama, komunikasi, ketelitian, serta tanggung jawab juga merupakan bagian penting dari proses belajar.\n\nDengan mengembangkan kemampuan tersebut sejak di sekolah, siswa dapat mempersiapkan diri untuk melanjutkan pendidikan, memasuki dunia kerja, maupun merintis langkah lain setelah lulus.",
                    ],
                ];
                foreach ($seeds as $seed) {
                    $article->execute($seed);
                }
            }
            $pdo->commit();
            $complete = true;
        } catch (Throwable $exception) {
            if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $error = 'Setup gagal: ' . $exception->getMessage() . ' Periksa layanan MySQL dan konfigurasi database.';
        }
    }
}
?>
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Setup Admin — SMK BNB</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="admin-body"><main class="auth-wrap"><a class="brand auth-brand" href="index.php"><span class="brand-mark">BNB<span>_</span></span><span class="brand-copy">SMK BANGUN<br><b>NUSA BANGSA</b></span></a><section class="auth-card">
<?php if ($complete): ?>
    <div class="section-kicker"><span>✓</span> / SELESAI</div><h1>Admin siap<br><span>masuk.</span></h1><p>Database dan akun admin berhasil disiapkan. Halaman setup kini terkunci.</p><a class="button button-primary button-full" href="admin/login.php">Masuk ke admin <span>→</span></a>
<?php else: ?>
    <div class="section-kicker"><span>SETUP</span> / ADMIN PERTAMA</div><h1>Mulai dari<br><span>akun admin.</span></h1><p>Siapkan MySQL di XAMPP, lalu buat akun admin pertama. Proses ini hanya dapat dilakukan sekali.</p>
    <?php if ($error !== ''): ?><div class="form-alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="auth-form">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Nama admin<input name="name" required autocomplete="name" value="<?= e((string) ($_POST['name'] ?? '')) ?>"></label>
        <label>Username<input name="username" required minlength="3" maxlength="30" autocomplete="username" value="<?= e((string) ($_POST['username'] ?? '')) ?>"></label>
        <label>Kata sandi <small>(minimal 12 karakter)</small><input type="password" name="password" required minlength="12" autocomplete="new-password"></label>
        <label>Ulangi kata sandi<input type="password" name="confirm_password" required minlength="12" autocomplete="new-password"></label>
        <button class="button button-primary button-full" type="submit">Buat akun admin <span>→</span></button>
    </form>
<?php endif; ?>
</section><a class="auth-back" href="index.php">← Kembali ke situs</a></main></body></html>

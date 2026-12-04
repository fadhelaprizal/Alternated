<?php
require_once __DIR__ . '/app/bootstrap.php';

$articles = [];
$databaseReady = true;
try {
    $articles = db()->query('SELECT id, title, excerpt, category, created_at FROM articles ORDER BY created_at DESC LIMIT 3')->fetchAll();
} catch (PDOException $exception) {
    $databaseReady = false;
}

$programs = [
    ['TKR', 'Teknik Kendaraan Ringan', 'Pelajari perawatan, perbaikan, dan teknologi kendaraan modern.', '01', 'icon-car'],
    ['TKJ', 'Teknik Komputer & Jaringan', 'Bangun fondasi jaringan, perangkat komputer, dan keamanan digital.', '02', 'icon-network'],
    ['AKUNTANSI', 'Akuntansi', 'Kuasai pencatatan keuangan, perpajakan, dan aplikasi bisnis.', '03', 'icon-chart'],
];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#071311">
    <meta name="description" content="SMK Bangun Nusa Bangsa — sekolah vokasi di Karadenan, Cibinong. Siap berkarya, berkarakter, dan melek teknologi.">
    <title>SMK Bangun Nusa Bangsa — Siap Berkarya</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="page-glow" aria-hidden="true"></div>
    <header class="site-header">
        <a class="brand" href="#beranda" aria-label="SMK Bangun Nusa Bangsa">
            <span class="brand-mark">BNB<span>_</span></span>
            <span class="brand-copy">SMK BANGUN<br><b>NUSA BANGSA</b></span>
        </a>
        <button class="menu-toggle" aria-label="Buka navigasi" aria-expanded="false"><span></span><span></span></button>
        <nav class="site-nav" aria-label="Navigasi utama">
            <a href="#tentang">Tentang</a>
            <a href="#jurusan">Jurusan</a>
            <a href="#artikel">Artikel</a>
            <a href="#kontak">Kontak</a>
            <a class="nav-login" href="admin/login.php">Admin <span aria-hidden="true">↗</span></a>
        </nav>
    </header>

    <main>
        <section class="hero" id="beranda">
            <div class="hero-copy reveal">
                <div class="eyebrow"><span class="status-dot"></span> SEKOLAH VOKASI · CIBINONG</div>
                <h1>Masa depan<br>dibangun <span>di sini.</span></h1>
                <p class="hero-description">Belajar keterampilan nyata. Tumbuh dengan karakter. Siap melangkah ke dunia kerja dan masa depan digital.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="#jurusan">Jelajahi jurusan <span>↘</span></a>
                    <a class="text-link" href="#tentang">Kenali sekolah kami <span>→</span></a>
                </div>
                <div class="hero-caption"><span class="caption-line"></span> BELAJAR HARI INI. BERKARYA ESOK HARI.</div>
            </div>
            <div class="hero-visual reveal">
                <div class="image-frame">
                    <div class="image-grid" aria-hidden="true"></div>
                    <img src="assets/images/profil-sekolah.jpeg" alt="Siswa dan siswi SMK Bangun Nusa Bangsa di lingkungan sekolah">
                    <div class="image-scan" aria-hidden="true"></div>
                    <div class="frame-corner corner-one"></div><div class="frame-corner corner-two"></div>
                    <div class="image-label"><span class="status-dot"></span> BNB / COMMUNITY</div>
                    <div class="image-index">01 <span>/ 03</span></div>
                </div>
                <div class="orbit orbit-one" aria-hidden="true"></div>
                <div class="orbit orbit-two" aria-hidden="true"></div>
                <div class="floating-tag"><span>✳</span> LEARN · BUILD · GROW</div>
                <div class="visual-coordinate">06°29' S&nbsp; 106°50' E</div>
            </div>
            <div class="hero-bottom">
                <span>SWIPE UNTUK MENJELAJAH</span><span class="scroll-mark">↓</span>
                <span class="hero-location">KARADENAN, CIBINONG — JAWA BARAT</span>
            </div>
        </section>

        <section class="intro section-pad" id="tentang">
            <div class="section-kicker reveal"><span>01</span> / TENTANG KAMI</div>
            <div class="intro-content reveal">
                <h2>Membuka jalan,<br><span>membangun masa depan.</span></h2>
                <div class="intro-text">
                    <p>SMK Bangun Nusa Bangsa adalah sekolah menengah kejuruan yang hadir untuk menemani generasi muda belajar, berkembang, dan menemukan potensi terbaiknya.</p>
                    <p>Berlokasi di Karadenan, Cibinong, kami menggabungkan pembelajaran vokasi dengan semangat karakter, kreativitas, dan kesiapan menghadapi perubahan zaman.</p>
                    <a class="text-link" href="#kontak">Cari tahu lebih lanjut <span>→</span></a>
                </div>
            </div>
            <div class="values-row reveal">
                <div><span class="value-number">01</span><b>Kompeten</b><small>Belajar dengan praktik nyata</small></div>
                <div><span class="value-number">02</span><b>Berkarakter</b><small>Tumbuh dengan nilai positif</small></div>
                <div><span class="value-number">03</span><b>Siap melangkah</b><small>Bekal untuk masa depan</small></div>
            </div>
        </section>

        <section class="programs section-pad" id="jurusan">
            <div class="section-heading reveal">
                <div><div class="section-kicker"><span>02</span> / PILIH JALANMU</div><h2>Belajar yang kamu<br><span>bisa praktikkan.</span></h2></div>
                <p>Temukan minatmu, asah keterampilan, dan mulai perjalanan menuju profesi impianmu.</p>
            </div>
            <div class="program-grid">
                <?php foreach ($programs as $program): ?>
                    <article class="program-card reveal">
                        <div class="program-card-top"><span><?= e($program[2]) ?></span><span class="program-icon"><?= $program[4] === 'icon-car' ? '⌁' : ($program[4] === 'icon-network' ? '⌘' : '＋') ?></span></div>
                        <div class="program-number"><?= e($program[3]) ?></div>
                        <h3><?= e($program[0]) ?></h3>
                        <h4><?= e($program[1]) ?></h4>
                        <p><?= e($program[2]) ?></p>
                        <a href="#kontak" aria-label="Tanya tentang jurusan <?= e($program[0]) ?>">Tanya jurusan <span>↗</span></a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="quote-band">
            <div class="quote-decoration" aria-hidden="true">BNB</div>
            <div class="quote-inner reveal"><span class="quote-mark">“</span><blockquote>Setiap langkah kecil hari ini adalah awal dari karya besar di masa depan.</blockquote><span class="quote-credit">SEMANGAT KELUARGA BNB</span></div>
        </section>

        <section class="articles section-pad" id="artikel">
            <div class="section-heading reveal">
                <div><div class="section-kicker"><span>03</span> / CERITA & WAWASAN</div><h2>Ruang untuk<br><span>terus bertumbuh.</span></h2></div>
                <a class="text-link" href="admin/login.php">Kelola artikel <span>↗</span></a>
            </div>
            <?php if (!$databaseReady): ?>
                <div class="setup-notice">Artikel dari sekolah akan tampil setelah database disiapkan. <a href="install.php">Mulai setup admin →</a></div>
            <?php elseif (!$articles): ?>
                <p class="empty-articles">Belum ada artikel. Artikel terbaru akan tampil di sini.</p>
            <?php else: ?>
                <div class="article-grid">
                    <?php foreach ($articles as $index => $article): ?>
                        <article class="article-card reveal">
                            <a class="article-image article-image-<?= $index + 1 ?>" href="article.php?id=<?= (int) $article['id'] ?>" aria-label="<?= e($article['title']) ?>">
                                <span class="article-image-code">BNB / JOURNAL</span><span class="article-image-arrow">↗</span>
                            </a>
                            <div class="article-meta"><span><?= e($article['category']) ?></span><span><?= e(date('d M Y', strtotime($article['created_at']))) ?></span></div>
                            <h3><?= e($article['title']) ?></h3><p><?= e($article['excerpt']) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="contact section-pad" id="kontak">
            <div class="contact-panel reveal">
                <div class="contact-copy"><div class="section-kicker"><span>04</span> / MULAI DI SINI</div><h2>Siap mengambil<br><span>langkah pertama?</span></h2><p>Kenali lebih dekat SMK Bangun Nusa Bangsa. Kami menantikan cerita dan semangat belajarmu.</p><a class="button button-primary" href="https://www.google.com/maps/search/?api=1&query=SMK+Bangun+Nusa+Bangsa+Karadenan+Cibinong" target="_blank" rel="noopener noreferrer">Temukan lokasi <span>↗</span></a></div>
                <div class="contact-details"><span class="contact-label">KUNJUNGI KAMI</span><p>Karadenan, Cibinong<br>Kabupaten Bogor, Jawa Barat</p><span class="contact-label">SMK BANGUN NUSA BANGSA</span><span class="contact-coord">ID · BOGOR · 2026</span><div class="contact-symbol">BNB<span>_</span></div></div>
            </div>
        </section>
    </main>
    <footer class="site-footer"><a class="brand" href="#beranda"><span class="brand-mark">BNB<span>_</span></span><span class="brand-copy">SMK BANGUN<br><b>NUSA BANGSA</b></span></a><span>© <?= date('Y') ?> SMK Bangun Nusa Bangsa</span><a href="#beranda">KEMBALI KE ATAS ↑</a></footer>
    <script src="assets/js/main.js" defer></script>
</body>
</html>

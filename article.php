<?php
require_once __DIR__ . '/app/bootstrap.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(404);
    exit('Artikel tidak ditemukan.');
}

try {
    $statement = db()->prepare('SELECT title, category, excerpt, body, created_at FROM articles WHERE id = ? LIMIT 1');
    $statement->execute([$id]);
    $article = $statement->fetch();
} catch (PDOException $exception) {
    http_response_code(503);
    exit('Artikel belum tersedia. Silakan coba kembali nanti.');
}

if (!$article) {
    http_response_code(404);
    exit('Artikel tidak ditemukan.');
}
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="description" content="<?= e($article['excerpt']) ?>"><title><?= e($article['title']) ?> — SMK BNB</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
<header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">BNB<span>_</span></span><span class="brand-copy">SMK BANGUN<br><b>NUSA BANGSA</b></span></a><nav class="site-nav"><a href="index.php#tentang">Tentang</a><a href="index.php#jurusan">Jurusan</a><a href="index.php#artikel">Artikel</a><a class="nav-login" href="admin/login.php">Admin <span>↗</span></a></nav></header>
<main class="article-page">
    <a class="text-link" href="index.php#artikel">← Kembali ke artikel</a>
    <div class="section-kicker"><span><?= e($article['category']) ?></span> / SMK BANGUN NUSA BANGSA</div>
    <h1><?= e($article['title']) ?></h1>
    <div class="article-page-meta"><?= e(date('d F Y', strtotime($article['created_at']))) ?> · KARADENAN, CIBINONG</div>
    <div class="article-page-image"><img src="assets/images/profil-sekolah.jpeg" alt="Foto komunitas SMK Bangun Nusa Bangsa"></div>
    <p class="article-page-excerpt"><?= e($article['excerpt']) ?></p>
    <div class="article-page-body"><?= nl2br(e($article['body'])) ?></div>
</main>
<footer class="site-footer"><a class="brand" href="index.php"><span class="brand-mark">BNB<span>_</span></span><span class="brand-copy">SMK BANGUN<br><b>NUSA BANGSA</b></span></a><span>© <?= date('Y') ?> SMK Bangun Nusa Bangsa</span><a href="index.php#beranda">KEMBALI KE ATAS ↑</a></footer>
</body></html>

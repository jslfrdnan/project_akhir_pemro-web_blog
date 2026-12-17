<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

// Artikel unggulan (terbaru) untuk sorotan utama.
$featured = $pdo->query(
  "SELECT a.*, u.name AS penulis, c.name AS kategori, c.slug AS kategori_slug
   FROM articles a
   JOIN users u ON a.user_id = u.id
   JOIN categories c ON a.category_id = c.id
   WHERE a.status = 'published'
   ORDER BY a.created_at DESC LIMIT 1")->fetch();

// Artikel terbaru (setelah sorotan utama).
$stmt = $pdo->prepare(
  "SELECT a.*, u.name AS penulis, c.name AS kategori, c.slug AS kategori_slug
   FROM articles a
   JOIN users u ON a.user_id = u.id
   JOIN categories c ON a.category_id = c.id
   WHERE a.status = 'published' AND a.id <> ?
   ORDER BY a.created_at DESC LIMIT 4");
$stmt->execute([$featured['id'] ?? 0]);
$latest = $stmt->fetchAll();

// Populer (views terbanyak).
$popular = $pdo->query(
  "SELECT title, slug FROM articles WHERE status='published' ORDER BY views DESC LIMIT 3")->fetchAll();

// Kategori beserta jumlah artikel terbit.
$categories = $pdo->query(
  "SELECT c.name, c.slug, COUNT(a.id) AS jml
   FROM categories c
   LEFT JOIN articles a ON a.category_id = c.id AND a.status = 'published'
   GROUP BY c.id
   ORDER BY c.name")->fetchAll();

// Arsip bulanan.
$archives = $pdo->query(
  "SELECT YEAR(created_at) AS th, MONTH(created_at) AS bl, COUNT(*) AS jml
   FROM articles WHERE status='published'
   GROUP BY th, bl ORDER BY th DESC, bl DESC LIMIT 6")->fetchAll();
$bulan_id = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

$page_title = 'Beranda - UNSRAT Community Blog';
require __DIR__ . '/includes/header.php';
?>

<!-- Hero Full-bleed ala app-dosen-unsrat -->
<section class="hero">
  <h1>UNSRAT <span>BLOG</span></h1>
  <p class="hero-sub">Portal Blog Komunitas Civitas Akademika Universitas Sam Ratulangi</p>

  <div class="hero-search-wrap">
    <form class="hero-search" action="<?= BASE_URL ?>/search.php" method="get">
      <input type="text" name="q" class="hero-search-input"
             placeholder="Cari judul artikel, topik, atau gagasan..."
             autocomplete="off">
      <button type="submit" class="hero-search-btn">
        <?= icon('search') ?> Cari
      </button>
    </form>
  </div>

  <div class="hero-actions">
    <button type="button" id="toggleCategory" class="btn-hero-glass" aria-expanded="false">
      Jelajahi Kategori <?= icon('chevron-down') ?>
    </button>
  </div>
</section>

<!-- Panel Kategori Collapsible (ala Jelajahi Fakultas) -->
<section class="category-explorer" id="categoryWrapper">
  <div class="container">
    <div class="section">
      <h2 class="section-title">Kategori Artikel</h2>
      <div class="faculty-grid">
        <?php foreach ($categories as $c): ?>
          <a href="<?= BASE_URL ?>/category.php?slug=<?= e($c['slug']) ?>" class="faculty-card">
            <div class="icon"><?= icon('book') ?></div>
            <div class="info">
              <h3><?= e($c['name']) ?></h3>
              <div class="count"><?= (int)$c['jml'] ?> artikel terbit</div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<div class="container">
  <?php if ($featured): ?>
  <section class="featured-section">
    <h2 class="section-title">Sorotan Utama</h2>
    <article class="featured-card">
      <div class="featured-media">
        <?php if ($featured['cover_image']): ?>
          <img src="<?= UPLOAD_URL . '/' . e($featured['cover_image']) ?>" alt="<?= e($featured['title']) ?>">
        <?php endif; ?>
      </div>
      <div class="featured-body">
        <div class="featured-badges">
          <span class="chip chip-dark">SOROTAN</span>
          <a class="chip" href="<?= BASE_URL ?>/category.php?slug=<?= e($featured['kategori_slug']) ?>"><?= e($featured['kategori']) ?></a>
        </div>
        <h2><a href="<?= BASE_URL ?>/article.php?slug=<?= e($featured['slug']) ?>"><?= e($featured['title']) ?></a></h2>
        <p class="featured-excerpt"><?= e($featured['excerpt'] ?: excerpt_text($featured['content'], 180)) ?></p>
        <div class="featured-footer">
          <div class="featured-meta">
            <span><?= icon('calendar') ?> <?= e(tanggal_id($featured['created_at'])) ?></span>
            <span><?= icon('user') ?> <?= e($featured['penulis']) ?></span>
          </div>
          <a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>/article.php?slug=<?= e($featured['slug']) ?>">
            Baca Selengkapnya <?= icon('arrow-right') ?>
          </a>
        </div>
      </div>
    </article>
  </section>
  <?php endif; ?>

  <div class="layout">
    <div>
      <div class="section-head">
        <h2 class="section-title">Artikel Terbaru</h2>
        <a class="section-link" href="<?= BASE_URL ?>/archive.php">Lihat Semua <?= icon('arrow-right') ?></a>
      </div>

      <?php if (!$latest): ?>
        <div class="empty-state">
          <span class="empty-icon"><?= icon('file') ?></span>
          <p>Belum ada artikel lainnya.</p>
        </div>
      <?php else: ?>
        <div class="card-grid">
          <?php foreach ($latest as $a) require __DIR__ . '/includes/article-card.php'; ?>
        </div>
      <?php endif; ?>
    </div>

    <aside>
      <div class="widget">
        <h3><?= icon('trending') ?> Populer Saat Ini</h3>
        <?php foreach ($popular as $i => $p): ?>
          <div class="popular-item">
            <span class="popular-rank"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span>
            <a href="<?= BASE_URL ?>/article.php?slug=<?= e($p['slug']) ?>"><?= e($p['title']) ?></a>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="widget">
        <h3><?= icon('tag') ?> Kategori</h3>
        <div class="chip-cloud">
          <?php foreach ($categories as $c): ?>
            <a class="chip" href="<?= BASE_URL ?>/category.php?slug=<?= e($c['slug']) ?>"><?= e($c['name']) ?></a>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="widget">
        <h3><?= icon('archive') ?> Arsip Bulanan</h3>
        <?php foreach ($archives as $ar): ?>
          <a class="archive-row" href="<?= BASE_URL ?>/archive.php?year=<?= (int)$ar['th'] ?>&month=<?= (int)$ar['bl'] ?>">
            <span><?= $bulan_id[(int)$ar['bl']] ?> <?= (int)$ar['th'] ?></span>
            <span class="count"><?= (int)$ar['jml'] ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    </aside>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

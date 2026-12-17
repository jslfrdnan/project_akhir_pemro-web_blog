<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

$q = trim($_GET['q'] ?? '');
$articles = [];
if ($q !== '') {
    $stmt = $pdo->prepare(
      "SELECT a.*, c.name AS kategori FROM articles a
       JOIN categories c ON a.category_id=c.id
       WHERE a.status='published' AND (a.title LIKE ? OR a.content LIKE ?)
       ORDER BY a.created_at DESC");
    $like = '%' . $q . '%';
    $stmt->execute([$like, $like]);
    $articles = $stmt->fetchAll();
}

$page_title = 'Pencarian - UNSRAT Community Blog';
require __DIR__ . '/includes/header.php';
?>
<div class="container">
  <div class="breadcrumb">
    <a href="<?= BASE_URL ?>/index.php">Beranda</a>
    <span class="sep">/</span>
    <strong>Pencarian Artikel</strong>
  </div>

  <div class="page-head">
    <h1>Pencarian Artikel</h1>
    <?php if ($q !== ''): ?>
      <p>Ditemukan <strong><?= count($articles) ?></strong> artikel untuk &ldquo;<strong><?= e($q) ?></strong>&rdquo;.</p>
    <?php else: ?>
      <p>Cari artikel berdasarkan judul atau isi tulisan civitas akademika UNSRAT.</p>
    <?php endif; ?>
  </div>

  <!-- Inline Search Bar (ala app-dosen-unsrat) -->
  <div class="fac-search-wrap">
    <form class="fac-search-form" action="<?= BASE_URL ?>/search.php" method="get">
      <span class="fac-search-icon"><?= icon('search') ?></span>
      <input type="text" name="q" class="fac-search-input"
             placeholder="Ketik kata kunci judul atau isi artikel..."
             value="<?= e($q) ?>" autocomplete="off">
      <button type="submit" class="fac-search-btn">Cari</button>
    </form>
  </div>

  <?php if ($q !== '' && !$articles): ?>
    <div class="empty-state">
      <span class="empty-icon"><?= icon('search') ?></span>
      <p>Tidak ada artikel yang cocok untuk &ldquo;<?= e($q) ?>&rdquo;.</p>
    </div>
  <?php elseif ($articles): ?>
    <div class="card-grid" style="margin-bottom:56px;">
      <?php foreach ($articles as $a) require __DIR__ . '/includes/article-card.php'; ?>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

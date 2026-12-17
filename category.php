<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

$slug = $_GET['slug'] ?? '';
$cat = $pdo->prepare("SELECT * FROM categories WHERE slug=?");
$cat->execute([$slug]);
$category = $cat->fetch();

if (!$category) {
    http_response_code(404);
    $page_title = 'Kategori tidak ditemukan';
    require __DIR__ . '/includes/header.php';
    echo '<div class="container"><div class="empty-state"><span class="empty-icon">' . icon('tag') . '</span><p>Kategori tidak ditemukan.</p></div></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$stmt = $pdo->prepare(
  "SELECT a.*, c.name AS kategori FROM articles a
   JOIN categories c ON a.category_id=c.id
   WHERE a.category_id=? AND a.status='published'
   ORDER BY a.created_at DESC");
$stmt->execute([$category['id']]);
$articles = $stmt->fetchAll();

$page_title = 'Kategori: ' . $category['name'] . ' - UNSRAT Community Blog';
require __DIR__ . '/includes/header.php';
?>
<div class="container">
  <div class="breadcrumb">
    <a href="<?= BASE_URL ?>/index.php">Beranda</a>
    <span class="sep">/</span>
    <strong><?= e($category['name']) ?></strong>
  </div>

  <div class="page-head">
    <h1><?= e($category['name']) ?></h1>
    <p><?= count($articles) ?> artikel terbit dalam kategori ini.</p>
  </div>

  <?php if (!$articles): ?>
    <div class="empty-state">
      <span class="empty-icon"><?= icon('file') ?></span>
      <p>Belum ada artikel di kategori ini.</p>
    </div>
  <?php else: ?>
    <div class="card-grid" style="margin-bottom:56px;">
      <?php foreach ($articles as $a) require __DIR__ . '/includes/article-card.php'; ?>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

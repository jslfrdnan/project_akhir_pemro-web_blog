<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$uid = $_SESSION['user_id'];
$me  = current_user($pdo);

// Statistik milik user.
$stat = $pdo->prepare(
  "SELECT
     SUM(status='published') AS terbit,
     SUM(status='draft')     AS draft,
     COALESCE(SUM(views),0)  AS total_views,
     COUNT(*)                AS total
   FROM articles WHERE user_id = ?");
$stat->execute([$uid]);
$s = $stat->fetch();

// Artikel terbaru milik user.
$arts = $pdo->prepare(
  "SELECT a.*, c.name AS kategori FROM articles a
   JOIN categories c ON a.category_id = c.id
   WHERE a.user_id = ? ORDER BY a.created_at DESC LIMIT 5");
$arts->execute([$uid]);
$articles = $arts->fetchAll();

$page_title = 'Dashboard Saya - UNSRAT Community Blog';
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
  <div class="breadcrumb">
    <a href="<?= BASE_URL ?>/index.php">Beranda</a>
    <span class="sep">/</span>
    <strong>Dashboard Saya</strong>
  </div>

  <div class="page-head page-head-row">
    <div>
      <h1>Dashboard Saya</h1>
      <p>Halo, <strong><?= e($me['name']) ?></strong> &mdash; kelola tulisan dan publikasi Anda di sini.</p>
    </div>
    <a class="btn btn-add" href="<?= BASE_URL ?>/user/article-form.php"><?= icon('plus') ?> Tulis Artikel Baru</a>
  </div>

  <div class="stat-grid">
    <div class="stat-card">
      <div class="top"><span class="ico"><?= icon('file') ?></span></div>
      <div class="num"><?= (int)$s['terbit'] ?></div>
      <div class="lbl">Artikel Terbit</div>
    </div>
    <div class="stat-card">
      <div class="top"><span class="ico"><?= icon('edit') ?></span></div>
      <div class="num"><?= (int)$s['draft'] ?></div>
      <div class="lbl">Draft Tersimpan</div>
    </div>
    <div class="stat-card">
      <div class="top"><span class="ico"><?= icon('eye') ?></span></div>
      <div class="num"><?= number_format((int)$s['total_views'], 0, ',', '.') ?></div>
      <div class="lbl">Total Dibaca</div>
    </div>
  </div>

  <div class="panel" style="margin-bottom:56px;">
    <div class="panel-head">
      <div>
        <h2>Artikel Terbaru Saya</h2>
        <p>Daftar tulisan terbaru yang Anda buat.</p>
      </div>
      <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/user/articles.php">Lihat Semua <?= icon('arrow-right') ?></a>
    </div>
    <?php if (!$articles): ?>
      <div class="empty-state">
        <span class="empty-icon"><?= icon('file') ?></span>
        <p>Belum ada artikel. <a href="<?= BASE_URL ?>/user/article-form.php"><strong>Tulis yang pertama sekarang</strong></a>.</p>
      </div>
    <?php else: ?>
      <div class="table-wrap">
        <table class="data">
          <thead><tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Dibaca</th><th>Tanggal</th><th>Aksi</th></tr></thead>
          <tbody>
          <?php foreach ($articles as $a): ?>
            <tr>
              <td class="t-title"><?= e($a['title']) ?></td>
              <td><span class="chip"><?= e($a['kategori']) ?></span></td>
              <td><span class="badge badge-<?= e($a['status']) ?>"><?= e(ucfirst($a['status'])) ?></span></td>
              <td><?= (int)$a['views'] ?></td>
              <td><?= e(tanggal_id($a['created_at'])) ?></td>
              <td class="actions-cell">
                <a class="btn-action btn-view" title="Lihat" href="<?= BASE_URL ?>/article.php?slug=<?= e($a['slug']) ?>"><?= icon('eye') ?></a>
                <a class="btn-action btn-edit" title="Edit" href="<?= BASE_URL ?>/user/article-form.php?id=<?= (int)$a['id'] ?>"><?= icon('edit') ?></a>
                <form method="post" action="<?= BASE_URL ?>/user/article-delete.php" data-confirm="Yakin hapus artikel ini?" style="display:inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
                  <button class="btn-action btn-delete" title="Hapus" type="submit"><?= icon('trash') ?></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>

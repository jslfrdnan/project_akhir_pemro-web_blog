<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$uid = $_SESSION['user_id'];
$arts = $pdo->prepare(
  "SELECT a.*, c.name AS kategori FROM articles a
   JOIN categories c ON a.category_id = c.id
   WHERE a.user_id = ? ORDER BY a.created_at DESC");
$arts->execute([$uid]);
$articles = $arts->fetchAll();

$page_title = 'Artikel Saya - UNSRAT Community Blog';
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
  <div class="breadcrumb">
    <a href="<?= BASE_URL ?>/index.php">Beranda</a>
    <span class="sep">/</span>
    <a href="<?= BASE_URL ?>/user/dashboard.php">Dashboard Saya</a>
    <span class="sep">/</span>
    <strong>Artikel Saya</strong>
  </div>

  <div class="page-head page-head-row">
    <div>
      <h1>Artikel Saya</h1>
      <p>Semua tulisan yang pernah Anda buat di UNSRAT Community Blog.</p>
    </div>
    <a class="btn btn-add" href="<?= BASE_URL ?>/user/article-form.php"><?= icon('plus') ?> Tulis Artikel Baru</a>
  </div>

  <div class="panel" style="margin-bottom:56px;">
    <?php if (!$articles): ?>
      <div class="empty-state">
        <span class="empty-icon"><?= icon('file') ?></span>
        <p>Belum ada artikel. <a href="<?= BASE_URL ?>/user/article-form.php"><strong>Mulai menulis sekarang</strong></a>.</p>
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

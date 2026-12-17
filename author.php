<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

$id = (int)($_GET['id'] ?? 0);
$tab = ($_GET['tab'] ?? 'artikel') === 'tentang' ? 'tentang' : 'artikel';

$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);
$author = $stmt->fetch();

if (!$author) {
    http_response_code(404);
    $page_title = 'Pengguna tidak ditemukan';
    require __DIR__ . '/includes/header.php';
    echo '<div class="container"><div class="empty-state"><span class="empty-icon">' . icon('user') . '</span><p>Pengguna tidak ditemukan.</p></div></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

// Artikel publik milik penulis (+ jumlah komentar).
$astmt = $pdo->prepare(
  "SELECT a.*, c.name AS kategori,
          (SELECT COUNT(*) FROM comments cm WHERE cm.article_id=a.id AND cm.status='approved') AS jml_komentar
   FROM articles a JOIN categories c ON a.category_id=c.id
   WHERE a.user_id=? AND a.status='published'
   ORDER BY a.created_at DESC");
$astmt->execute([$id]);
$articles = $astmt->fetchAll();

$role_label = ['admin' => 'Administrator', 'dosen' => 'Dosen', 'mahasiswa' => 'Mahasiswa'][$author['role']] ?? 'Civitas Akademika';

$page_title = $author['name'] . ' - UNSRAT Community Blog';
require __DIR__ . '/includes/header.php';
?>

<!-- Full-bleed Profile Header (ala app-dosen-unsrat) -->
<div class="profile-header">
  <div class="profile-header-inner">
    <div class="profile-avatar">
      <?php if ($author['avatar']): ?>
        <img src="<?= UPLOAD_URL . '/' . e($author['avatar']) ?>" alt="<?= e($author['name']) ?>">
      <?php else: ?>
        <?= e(initials($author['name'])) ?>
      <?php endif; ?>
    </div>
    <div class="profile-info">
      <h1><?= e($author['name']) ?></h1>
      <div class="position"><?= e($role_label) ?></div>
      <div class="dept-faculty"><?= e($author['faculty'] ?: 'Universitas Sam Ratulangi') ?></div>
      <div class="profile-meta">
        <span class="meta-item"><?= icon('file') ?> <?= count($articles) ?> Artikel Terbit</span>
        <span class="meta-item"><?= icon('calendar') ?> Bergabung <?= e(tanggal_id($author['created_at'])) ?></span>
      </div>
    </div>
  </div>
</div>

<!-- Sticky Tabs Bar -->
<div class="tabs-container">
  <div class="tabs">
    <a href="<?= BASE_URL ?>/author.php?id=<?= $id ?>&tab=artikel" class="<?= $tab === 'artikel' ? 'active' : '' ?>">
      <?= icon('file') ?> Artikel (<?= count($articles) ?>)
    </a>
    <a href="<?= BASE_URL ?>/author.php?id=<?= $id ?>&tab=tentang" class="<?= $tab === 'tentang' ? 'active' : '' ?>">
      <?= icon('user') ?> Biodata &amp; Tentang
    </a>
  </div>
</div>

<div class="tab-content">
  <?php if ($tab === 'tentang'): ?>
    <h2 class="section-title">Biodata Penulis</h2>
    <table class="info-table">
      <tr>
        <th>Nama Lengkap</th>
        <td><?= e($author['name']) ?></td>
      </tr>
      <tr>
        <th>Peran Akademik</th>
        <td><span class="chip"><?= e($role_label) ?></span></td>
      </tr>
      <tr>
        <th>Fakultas</th>
        <td><?= e($author['faculty'] ?: '-') ?></td>
      </tr>
      <tr>
        <th>Bergabung Sejak</th>
        <td><?= e(tanggal_id($author['created_at'])) ?></td>
      </tr>
      <tr>
        <th>Bio Singkat</th>
        <td><?= nl2br(e($author['bio'] ?: 'Belum ada bio yang ditambahkan.')) ?></td>
      </tr>
    </table>
  <?php else: ?>
    <h2 class="section-title">Artikel oleh <?= e($author['name']) ?></h2>
    <?php if (!$articles): ?>
      <div class="empty-state">
        <span class="empty-icon"><?= icon('file') ?></span>
        <p>Belum ada artikel yang dipublikasikan.</p>
      </div>
    <?php else: ?>
      <div class="card-grid">
        <?php foreach ($articles as $a): ?>
          <article class="acard">
            <?php if ($a['cover_image']): ?>
              <img class="acard-cover" src="<?= UPLOAD_URL . '/' . e($a['cover_image']) ?>" alt="<?= e($a['title']) ?>">
            <?php else: ?>
              <div class="acard-cover"></div>
            <?php endif; ?>
            <div class="acard-body">
              <div><span class="chip"><?= e($a['kategori']) ?></span></div>
              <h3 class="acard-title"><a href="<?= BASE_URL ?>/article.php?slug=<?= e($a['slug']) ?>"><?= e($a['title']) ?></a></h3>
              <p class="acard-excerpt"><?= e(excerpt_text($a['excerpt'] ?: $a['content'], 100)) ?></p>
              <div class="acard-meta">
                <span><?= icon('calendar') ?> <?= e(tanggal_id($a['created_at'])) ?></span>
                <span><?= icon('eye') ?> <?= (int)$a['views'] ?></span>
                <span><?= icon('comment') ?> <?= (int)$a['jml_komentar'] ?></span>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>

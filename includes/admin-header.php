<?php
// Layout admin (sidebar marun gelap dengan aksen kuning emas ala app-dosen-unsrat).
// Diasumsikan require_admin() sudah dipanggil & $pdo, helper dimuat.
$me = current_user($pdo);
$flash = get_flash();
$menu = [
  'dashboard'  => ['Dashboard',      'dashboard.php',  'grid'],
  'articles'   => ['Kelola Artikel', 'articles.php',   'file'],
  'categories' => ['Kategori',       'categories.php', 'tag'],
  'comments'   => ['Komentar',       'comments.php',   'comment'],
  'users'      => ['Pengguna',       'users.php',      'users'],
];
$active = $active ?? 'dashboard';
$page_title = $page_title ?? 'Admin - UNSRAT Community Blog';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($page_title) ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="admin-body">
  <aside class="admin-sidebar">
    <a class="admin-brand" href="<?= BASE_URL ?>/admin/dashboard.php">
      <img src="<?= BASE_URL ?>/assets/img/logo-unsrat.png" alt="Logo UNSRAT">
      <span>
        Admin Panel
        <small>UNSRAT Blog</small>
      </span>
    </a>

    <div class="admin-user">
      <span class="avatar avatar-md">
        <?php if (!empty($me['avatar'])): ?><img src="<?= UPLOAD_URL . '/' . e($me['avatar']) ?>" alt=""><?php else: ?><?= e(initials($me['name'])) ?><?php endif; ?>
      </span>
      <div>
        <div class="nm"><?= e($me['name']) ?></div>
        <div class="rl">Administrator</div>
      </div>
    </div>

    <nav class="admin-menu">
      <?php foreach ($menu as $key => $m): ?>
        <a href="<?= BASE_URL ?>/admin/<?= $m[1] ?>" class="<?= $active === $key ? 'active' : '' ?>">
          <?= icon($m[2]) ?> <?= e($m[0]) ?>
        </a>
      <?php endforeach; ?>
    </nav>

    <div class="admin-sidebar-foot">
      <a class="btn btn-accent btn-block" href="<?= BASE_URL ?>/user/article-form.php"><?= icon('plus') ?> Tambah Artikel</a>
      <a class="admin-foot-link" href="<?= BASE_URL ?>/index.php"><?= icon('arrow-left') ?> Lihat Situs</a>
      <a class="admin-foot-link" href="<?= BASE_URL ?>/logout.php"><?= icon('logout') ?> Keluar</a>
    </div>
  </aside>

  <main class="admin-main">
    <div class="admin-topbar">
      <div class="breadcrumb">
        <a href="<?= BASE_URL ?>/admin/dashboard.php">Dashboard</a>
        <?php if (isset($crumb)): ?>
          <span class="sep">/</span>
          <strong><?= e($crumb) ?></strong>
        <?php endif; ?>
      </div>
      <div class="admin-topbar-user">
        <span class="avatar avatar-sm"><?= e(initials($me['name'])) ?></span>
        <span><?= e($me['name']) ?></span>
      </div>
    </div>

    <?php if ($flash): ?><div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div><?php endif; ?>

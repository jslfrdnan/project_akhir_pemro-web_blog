<?php
// Header + navbar publik. Diasumsikan $pdo, functions.php, auth.php sudah dimuat.
$me = current_user($pdo);
$nav_categories = $pdo->query('SELECT name, slug FROM categories ORDER BY name')->fetchAll();
$page_title = $page_title ?? 'UNSRAT Community Blog';
$flash = get_flash();
$current_script = basename($_SERVER['PHP_SELF']);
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
<header class="site-header">
  <div class="container nav-wrap">
    <a class="brand" href="<?= BASE_URL ?>/index.php">
      <img class="brand-logo" src="<?= BASE_URL ?>/assets/img/logo-unsrat.png" alt="Logo UNSRAT">
      <span class="brand-text">
        UNSRAT Blog
        <small>Universitas Sam Ratulangi</small>
      </span>
    </a>

    <button class="nav-toggle" type="button" aria-label="Menu" onclick="toggleMenu()">
      <?= icon('menu') ?>
    </button>

    <nav class="main-nav" id="mainNav">
      <a href="<?= BASE_URL ?>/index.php" class="<?= $current_script === 'index.php' ? 'active' : '' ?>">Beranda</a>
      <div class="nav-dropdown">
        <a href="#" class="nav-dropdown-toggle <?= $current_script === 'category.php' ? 'active' : '' ?>" aria-expanded="false">
          Kategori <?= icon('chevron-down', 'nav-chevron') ?>
        </a>
        <div class="nav-dropdown-menu">
          <div class="dropdown-label">Pilih Kategori</div>
          <?php foreach ($nav_categories as $c): ?>
            <a href="<?= BASE_URL ?>/category.php?slug=<?= e($c['slug']) ?>">
              <?= icon('tag') ?> <?= e($c['name']) ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
      <a href="<?= BASE_URL ?>/archive.php" class="<?= $current_script === 'archive.php' ? 'active' : '' ?>">Arsip</a>
      <a href="<?= BASE_URL ?>/about.php" class="<?= in_array($current_script, ['about.php', 'members.php', 'contact.php']) ? 'active' : '' ?>">Tentang</a>
    </nav>

    <div class="nav-actions">
      <form class="nav-search" action="<?= BASE_URL ?>/search.php" method="get">
        <input type="search" name="q" placeholder="Cari artikel..." value="<?= e($_GET['q'] ?? '') ?>">
        <button type="submit" aria-label="Cari"><?= icon('search') ?></button>
      </form>

      <?php if ($me): ?>
        <div class="nav-dropdown user-menu">
          <a href="#" class="nav-dropdown-toggle user-switcher-btn <?= is_admin() ? 'is-admin' : '' ?>" aria-expanded="false">
            <span class="avatar avatar-sm">
              <?php if (!empty($me['avatar'])): ?>
                <img src="<?= UPLOAD_URL . '/' . e($me['avatar']) ?>" alt="">
              <?php else: ?>
                <?= e(initials($me['name'])) ?>
              <?php endif; ?>
            </span>
            <span class="user-name"><?= e($me['name']) ?></span>
            <?= icon('chevron-down', 'nav-chevron') ?>
          </a>
          <div class="nav-dropdown-menu align-right">
            <div class="dropdown-label"><?= e(ucfirst($me['role'])) ?></div>
            <a href="<?= BASE_URL ?>/author.php?id=<?= (int)$me['id'] ?>">
              <?= icon('user') ?> Profil Publik
            </a>
            <?php if (is_admin()): ?>
              <a href="<?= BASE_URL ?>/admin/dashboard.php">
                <?= icon('shield') ?> Dashboard Admin
              </a>
            <?php else: ?>
              <a href="<?= BASE_URL ?>/user/dashboard.php">
                <?= icon('grid') ?> Dashboard Saya
              </a>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>/user/profile.php">
              <?= icon('settings') ?> Pengaturan
            </a>
            <a href="<?= BASE_URL ?>/logout.php">
              <?= icon('logout') ?> Keluar
            </a>
          </div>
        </div>
      <?php else: ?>
        <a class="nav-login-btn" href="<?= BASE_URL ?>/login.php">
          <?= icon('user') ?> Login
        </a>
      <?php endif; ?>
    </div>
  </div>
</header>

<main class="main-content">
<?php if ($flash): ?>
  <div class="container">
    <div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div>
  </div>
<?php endif; ?>

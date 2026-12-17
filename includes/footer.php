<?php
// Footer publik 3 kolom bergaya marun gelap (mengikuti app-dosen-unsrat).
$foot_categories = $foot_categories ?? ($pdo->query('SELECT name, slug FROM categories ORDER BY name LIMIT 5')->fetchAll());
?>
</main>

<footer class="site-footer">
  <div class="container footer-grid">
    <!-- Kolom kiri: Navigasi + Kategori -->
    <div class="footer-col footer-links-group">
      <div>
        <h4>Navigasi</h4>
        <a href="<?= BASE_URL ?>/index.php">Beranda</a>
        <a href="<?= BASE_URL ?>/search.php">Pencarian Artikel</a>
        <a href="<?= BASE_URL ?>/archive.php">Arsip</a>
        <a href="<?= BASE_URL ?>/about.php">Tentang Kami</a>
        <a href="<?= BASE_URL ?>/members.php">Tim Redaksi</a>
        <a href="<?= BASE_URL ?>/contact.php">Kontak</a>
      </div>
      <div>
        <h4>Kategori</h4>
        <?php foreach ($foot_categories as $c): ?>
          <a href="<?= BASE_URL ?>/category.php?slug=<?= e($c['slug']) ?>"><?= e($c['name']) ?></a>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Kolom tengah: Contact Us -->
    <div class="footer-col">
      <h4>Universitas Sam Ratulangi</h4>
      <p class="footer-contact">
        <strong>Alamat</strong>
        Jl. Kampus Unsrat, Bahu, Kec. Malalayang,<br>
        Kota Manado, Sulawesi Utara 95115.
      </p>
      <p class="footer-contact">
        <strong>Email</strong>
        redaksi@unsrat.ac.id
      </p>
      <p class="footer-contact">
        <strong>Jam Operasional</strong>
        Senin &ndash; Jumat, 08.00 &ndash; 16.00 WITA.
      </p>
    </div>

    <!-- Kolom kanan: Tentang UNSRAT + Logo putih -->
    <div class="footer-col footer-brand-col">
      <h4>Tentang Portal</h4>
      <p>Wadah pertukaran intelektual, penelitian, dan opini civitas akademika Universitas Sam Ratulangi Manado.</p>
      <div class="footer-logo">
        <img src="<?= BASE_URL ?>/assets/img/logo-unsrat.png" alt="Logo Universitas Sam Ratulangi">
        <span>UNSRAT Community Blog</span>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    &copy; <?= date('Y') ?> Universitas Sam Ratulangi &mdash; UNSRAT Community Blog. All rights reserved.
  </div>
</footer>

<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>

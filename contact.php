<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
$page_title = 'Kontak - UNSRAT Community Blog';
require __DIR__ . '/includes/header.php';
?>
<div class="container">
  <div class="breadcrumb">
    <a href="<?= BASE_URL ?>/index.php">Beranda</a>
    <span class="sep">/</span>
    <strong>Kontak</strong>
  </div>

  <div class="page-head">
    <h1>Kontak Redaksi</h1>
    <p>Punya pertanyaan, saran, atau ingin berkolaborasi? Hubungi tim redaksi melalui kanal berikut.</p>
  </div>

  <div style="margin-bottom:56px;">
    <table class="info-table">
      <tr>
        <th><?= icon('map-pin') ?> Alamat</th>
        <td>Universitas Sam Ratulangi, Jl. Kampus Unsrat, Bahu, Kec. Malalayang, Kota Manado, Sulawesi Utara 95115.</td>
      </tr>
      <tr>
        <th><?= icon('mail') ?> Email Redaksi</th>
        <td><a href="mailto:redaksi@unsrat.ac.id">redaksi@unsrat.ac.id</a></td>
      </tr>
      <tr>
        <th><?= icon('clock') ?> Jam Operasional</th>
        <td>Senin &ndash; Jumat, 08.00 &ndash; 16.00 WITA.</td>
      </tr>
    </table>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

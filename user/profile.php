<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$uid = $_SESSION['user_id'];
$me  = current_user($pdo);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name    = trim($_POST['name'] ?? '');
    $faculty = trim($_POST['faculty'] ?? '');
    $bio     = trim($_POST['bio'] ?? '');
    $pass    = $_POST['password'] ?? '';

    if ($name === '') $errors[] = 'Nama wajib diisi.';

    // Avatar (opsional).
    $avatar = $me['avatar'];
    if (!empty($_FILES['avatar']['name']) && $_FILES['avatar']['error'] === 0) {
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $type = mime_content_type($_FILES['avatar']['tmp_name']);
        if (!isset($allowed[$type])) {
            $errors[] = 'Format avatar harus JPG, PNG, atau WEBP.';
        } elseif ($_FILES['avatar']['size'] > 2 * 1024 * 1024) {
            $errors[] = 'Ukuran avatar maksimal 2 MB.';
        } else {
            $fname = 'avatar_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $allowed[$type];
            move_uploaded_file($_FILES['avatar']['tmp_name'], UPLOAD_DIR . '/' . $fname);
            $avatar = $fname;
        }
    }

    if (!$errors) {
        $up = $pdo->prepare("UPDATE users SET name=?, faculty=?, bio=?, avatar=? WHERE id=?");
        $up->execute([$name, $faculty ?: null, $bio ?: null, $avatar, $uid]);
        if ($pass !== '') {
            if (strlen($pass) < 6) {
                set_flash('error', 'Profil tersimpan, tapi password minimal 6 karakter (tidak diubah).');
                redirect('/user/profile.php');
            }
            $pdo->prepare("UPDATE users SET password=? WHERE id=?")
                ->execute([password_hash($pass, PASSWORD_DEFAULT), $uid]);
        }
        set_flash('success', 'Profil berhasil diperbarui.');
        redirect('/user/profile.php');
    }
}

$page_title = 'Pengaturan Profil - UNSRAT Community Blog';
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
  <div class="breadcrumb">
    <a href="<?= BASE_URL ?>/index.php">Beranda</a>
    <span class="sep">/</span>
    <strong>Pengaturan Profil</strong>
  </div>

  <div class="page-head">
    <h1>Pengaturan Profil</h1>
    <p>Perbarui data publik yang tampil di halaman profil penulis Anda.</p>
  </div>

  <?php if ($errors): ?><div class="flash flash-error"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>

  <div class="form-card" style="margin-bottom:56px;">
    <form method="post" enctype="multipart/form-data" data-validate>
      <?= csrf_field() ?>
      <div class="field">
        <label>Nama Lengkap</label>
        <input type="text" name="name" value="<?= e($me['name']) ?>" required>
      </div>
      <div class="field">
        <label>Email</label>
        <input type="email" value="<?= e($me['email']) ?>" disabled>
      </div>
      <div class="field">
        <label>Fakultas</label>
        <input type="text" name="faculty" value="<?= e($me['faculty']) ?>" placeholder="mis. Fakultas Teknik">
      </div>
      <div class="field">
        <label>Bio Singkat</label>
        <textarea name="bio" rows="4" placeholder="Ceritakan bidang minat atau latar belakang akademik Anda..."><?= e($me['bio']) ?></textarea>
      </div>
      <div class="field">
        <label>Foto Profil <span style="color:var(--gray-400);font-weight:400">(JPG/PNG/WEBP, maks 2 MB)</span></label>
        <div class="file-drop-area">
          <span class="file-drop-icon"><?= icon('upload') ?></span>
          <span class="file-message">Klik atau tarik foto profil baru ke sini</span>
          <input type="file" name="avatar" accept="image/*">
        </div>
        <?php if ($me['avatar']): ?><p class="hint" style="margin-top:8px">Foto saat ini: <strong><?= e($me['avatar']) ?></strong></p><?php endif; ?>
      </div>
      <div class="field">
        <label>Password Baru <span style="color:var(--gray-400);font-weight:400">(kosongkan bila tidak diubah)</span></label>
        <input type="password" name="password" placeholder="Minimal 6 karakter">
      </div>
      <div class="form-actions">
        <button class="btn btn-primary" type="submit"><?= icon('check') ?> Simpan Profil</button>
        <a class="btn btn-outline" href="<?= BASE_URL ?>/author.php?id=<?= (int)$me['id'] ?>">Lihat Profil Publik</a>
      </div>
    </form>
  </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>

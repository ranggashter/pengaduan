<?php
require_once __DIR__ . '/../../includes/auth_check.php';
require_role('admin');

$errors = $_SESSION['form_errors'] ?? [];
$old    = $_SESSION['form_old'] ?? [];
unset($_SESSION['form_errors'], $_SESSION['form_old']);

$pageTitle = 'Tambah Kategori';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="row">
  <div class="col-md-3 mb-3"><?php require __DIR__ . '/../../includes/sidebar_admin.php'; ?></div>
  <div class="col-md-9">
    <div class="page-header"><h1 class="page-title">Tambah Kategori</h1></div>

    <?php if ($errors): ?>
      <div class="alert alert-danger"><ul class="mb-0">
        <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
      </ul></div>
    <?php endif; ?>

    <form method="post" action="store.php" class="card card-body">
      <div class="mb-3">
        <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
        <input type="text" name="nama_kategori" class="form-control" maxlength="100" required
               value="<?= htmlspecialchars($old['nama_kategori'] ?? '') ?>">
      </div>
      <div class="form-check mb-3">
        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active"
               <?= (!isset($old['is_active']) || $old['is_active']==1) ? 'checked' : '' ?>>
        <label class="form-check-label" for="is_active">Aktif</label>
      </div>
      <div>
        <button class="btn btn-primary">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
      </div>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('admin');

$errors = $_SESSION['form_errors'] ?? [];
$old    = $_SESSION['form_old'] ?? [];
unset($_SESSION['form_errors'], $_SESSION['form_old']);

$pageTitle = 'Tambah Pengguna';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="row">
  <div class="col-md-3 mb-3"><?php require __DIR__ . '/../includes/sidebar_admin.php'; ?></div>
  <div class="col-md-9">
    <div class="page-header"><h1 class="page-title">Tambah Pengguna</h1></div>

    <?php if ($errors): ?>
      <div class="alert alert-danger"><ul class="mb-0">
        <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
      </ul></div>
    <?php endif; ?>

    <form method="post" action="simpan_pengguna.php" class="card card-body">
      <div class="mb-3">
        <label class="form-label">Nama <span class="text-danger">*</span></label>
        <input type="text" name="nama" class="form-control" maxlength="100" required
               value="<?= htmlspecialchars($old['nama'] ?? '') ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Username <span class="text-danger">*</span></label>
        <input type="text" name="username" class="form-control" maxlength="50" required
               value="<?= htmlspecialchars($old['username'] ?? '') ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Password <span class="text-danger">*</span></label>
        <input type="password" name="password" class="form-control" minlength="6" required>
        <div class="form-text">Minimal 6 karakter.</div>
      </div>
      <div class="mb-3">
        <label class="form-label">Role <span class="text-danger">*</span></label>
        <select name="role" class="form-select" required>
          <option value="">— Pilih Role —</option>
          <?php foreach (['pelapor','petugas','admin'] as $r): ?>
            <option value="<?= $r ?>" <?= (isset($old['role']) && $old['role']===$r)?'selected':'' ?>>
              <?= ucfirst($r) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <button class="btn btn-primary">Simpan</button>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
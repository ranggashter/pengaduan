<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('pelapor');

require_once __DIR__ . '/../config/database.php';

$errors = $_SESSION['form_errors'] ?? [];
$old    = $_SESSION['form_old'] ?? [];
$sukses = $_SESSION['form_sukses'] ?? '';
unset($_SESSION['form_errors'], $_SESSION['form_old'], $_SESSION['form_sukses']);

// Ambil kategori
$kategori = $pdo->query("
    SELECT id, nama_kategori FROM categories
    WHERE is_active = 1
    ORDER BY nama_kategori
")->fetchAll();

$pageTitle = 'Buat Pengaduan';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="row">
  <div class="col-md-3 mb-3"><?php require __DIR__ . '/../includes/sidebar_pelapor.php'; ?></div>
  <div class="col-md-9">
    <div class="page-header"><h1 class="page-title">Buat Pengaduan</h1></div>

    <?php if ($sukses): ?>
      <div class="alert alert-success"><?= htmlspecialchars($sukses) ?></div>
    <?php endif; ?>

    <?php if ($errors): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="simpan_pengaduan.php" enctype="multipart/form-data" class="card card-body">
      <div class="mb-3">
        <label class="form-label">Kategori <span class="text-danger">*</span></label>
        <select name="category_id" class="form-select" required>
          <option value="">— Pilih Kategori —</option>
          <?php foreach ($kategori as $k): ?>
            <option value="<?= (int)$k['id'] ?>" <?= (isset($old['category_id']) && $old['category_id'] == $k['id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($k['nama_kategori']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Judul <span class="text-danger">*</span></label>
        <input type="text" name="judul" class="form-control" maxlength="150" required
          value="<?= htmlspecialchars($old['judul'] ?? '') ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Isi / Uraian <span class="text-danger">*</span></label>
        <textarea name="isi" class="form-control" rows="6" required><?= htmlspecialchars($old['isi'] ?? '') ?></textarea>
      </div>
          <div class="mb-3">
        <label class="form-label">Foto Bukti (opsional)</label>
        <input type="file" name="foto[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple>
        <div class="form-text">
            Maksimal 3 foto, masing-masing 2 MB. Format: JPG, JPEG, PNG, WEBP.
        </div>
    </div>
      <button class="btn btn-primary">Kirim Pengaduan</button>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
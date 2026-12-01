<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT id, nama, username, role FROM users WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$u = $stmt->fetch();

if (!$u) {
    http_response_code(404);
    echo "<div class='container my-5'><h4>Pengguna tidak ditemukan.</h4>
          <a href='pengguna.php' class='btn btn-secondary'>Kembali</a></div>";
    exit;
}

$errors = $_SESSION['form_errors'] ?? [];
$old    = $_SESSION['form_old'] ?? $u;
unset($_SESSION['form_errors'], $_SESSION['form_old']);

$pageTitle = 'Edit Pengguna';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="row">
  <div class="col-md-3 mb-3"><?php require __DIR__ . '/../includes/sidebar_admin.php'; ?></div>
  <div class="col-md-9">
    <div class="page-header"><h1 class="page-title">Edit Pengguna</h1></div>

    <?php if ($errors): ?>
      <div class="alert alert-danger"><ul class="mb-0">
        <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
      </ul></div>
    <?php endif; ?>

    <form method="post" action="update_pengguna.php" class="card card-body">
      <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
      <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" maxlength="100" required
               value="<?= htmlspecialchars($old['nama'] ?? '') ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" maxlength="50" required
               value="<?= htmlspecialchars($old['username'] ?? '') ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Password Baru</label>
        <input type="password" name="password" class="form-control" minlength="6">
        <div class="form-text">Kosongkan jika tidak ingin mengubah password.</div>
      </div>
      <div class="mb-3">
        <label class="form-label">Role</label>
        <select name="role" class="form-select" required>
          <?php foreach (['pelapor','petugas','admin'] as $r): ?>
            <option value="<?= $r ?>" <?= ($old['role'] ?? '')===$r?'selected':'' ?>>
              <?= ucfirst($r) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <button class="btn btn-primary">Simpan Perubahan</button>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
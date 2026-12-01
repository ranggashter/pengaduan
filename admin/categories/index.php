<?php
require_once __DIR__ . '/../../includes/auth_check.php';
require_role('admin');
require_once __DIR__ . '/../../config/database.php';

$rows = $pdo->query("
    SELECT c.id, c.nama_kategori, c.is_active,
           (SELECT COUNT(*) FROM complaints x WHERE x.category_id = c.id) AS jml_dipakai
    FROM categories c
    ORDER BY c.nama_kategori
")->fetchAll();

$flashOk  = $_SESSION['flash_ok']  ?? ''; unset($_SESSION['flash_ok']);
$flashErr = $_SESSION['flash_err'] ?? ''; unset($_SESSION['flash_err']);

$pageTitle = 'Manajemen Kategori';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="row">
  <div class="col-md-3 mb-3"><?php require __DIR__ . '/../../includes/sidebar_admin.php'; ?></div>
  <div class="col-md-9">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h1 class="page-title">Manajemen Kategori</h1>
      <a href="create.php" class="btn btn-sm btn-primary">+ Tambah Kategori</a>
    </div>

    <?php if ($flashOk):  ?><div class="alert alert-success"><?= htmlspecialchars($flashOk) ?></div><?php endif; ?>
    <?php if ($flashErr): ?><div class="alert alert-danger"><?= htmlspecialchars($flashErr) ?></div><?php endif; ?>

    <div class="card"><div class="table-responsive">
      <table class="table table-sm mb-0">
        <thead><tr>
          <th>#</th><th>Nama Kategori</th><th>Status</th><th>Dipakai</th><th>Aksi</th>
        </tr></thead>
        <tbody>
        <?php if (!$rows): ?>
          <tr><td colspan="5" class="text-center text-muted py-3">Belum ada kategori.</td></tr>
        <?php else: foreach ($rows as $c): ?>
          <tr>
            <td><?= (int)$c['id'] ?></td>
            <td><?= htmlspecialchars($c['nama_kategori']) ?></td>
            <td>
              <?php if ((int)$c['is_active'] === 1): ?>
                <span class="badge bg-success">Aktif</span>
              <?php else: ?>
                <span class="badge bg-secondary">Nonaktif</span>
              <?php endif; ?>
            </td>
            <td><?= (int)$c['jml_dipakai'] ?></td>
            <td>
              <a href="edit.php?id=<?= (int)$c['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
              <form method="post" action="toggle.php" class="d-inline"
                    onsubmit="return confirm('Ubah status kategori ini?');">
                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                <button class="btn btn-sm btn-outline-<?= (int)$c['is_active']===1?'warning':'success' ?>">
                  <?= (int)$c['is_active']===1 ? 'Nonaktifkan' : 'Aktifkan' ?>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div></div>
    <p class="text-muted small mt-2">
      Kategori yang sudah dipakai pengaduan sebaiknya dinonaktifkan, bukan dihapus.
    </p>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
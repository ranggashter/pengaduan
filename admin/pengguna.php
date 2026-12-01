<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';

$allowedRoles = ['pelapor','petugas','admin'];
$filterRole   = $_GET['role'] ?? '';
if ($filterRole !== '' && !in_array($filterRole, $allowedRoles, true)) $filterRole = '';


$q          = trim($_GET['q'] ?? '');
$filterRole = $_GET['role'] ?? '';
if ($filterRole !== '' && !in_array($filterRole, $allowedRoles, true)) $filterRole = '';

$sql = "SELECT id, nama, username, role FROM users WHERE 1=1";
$params = [];
if ($filterRole !== '') { $sql .= " AND role = :r"; $params[':r'] = $filterRole; }
if ($q !== '') {
    $sql .= " AND (nama LIKE :q OR username LIKE :q)";
    $params[':q'] = '%' . $q . '%';
}
$sql .= " ORDER BY role, nama";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$flashOk  = $_SESSION['flash_ok']  ?? ''; unset($_SESSION['flash_ok']);
$flashErr = $_SESSION['flash_err'] ?? ''; unset($_SESSION['flash_err']);

$pageTitle = 'Manajemen Pengguna';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="row">
  <div class="col-md-3 mb-3"><?php require __DIR__ . '/../includes/sidebar_admin.php'; ?></div>
  <div class="col-md-9">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h1 class="page-title">Manajemen Pengguna</h1>
      <a href="tambah_pengguna.php" class="btn btn-sm btn-primary">+ Tambah</a>
    </div>

    <?php if ($flashOk):  ?><div class="alert alert-success"><?= htmlspecialchars($flashOk) ?></div><?php endif; ?>
    <?php if ($flashErr): ?><div class="alert alert-danger"><?= htmlspecialchars($flashErr) ?></div><?php endif; ?>

    <form class="row g-2 mb-3" method="get">
      <div class="col-auto">
        <select name="role" class="form-select form-select-sm">
          <option value="">Semua Role</option>
          <?php foreach ($allowedRoles as $r): ?>
            <option value="<?= $r ?>" <?= $filterRole===$r?'selected':'' ?>><?= ucfirst($r) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-auto"><button class="btn btn-sm btn-primary">Filter</button></div>
      <?php if ($filterRole): ?>
        <div class="col-auto"><a href="pengguna.php" class="btn btn-sm btn-outline-secondary">Reset</a></div>
      <?php endif; ?>
    </form>

    <div class="card"><div class="table-responsive">
      <table class="table table-sm mb-0">
        <thead><tr><th>#</th><th>Nama</th><th>Username</th><th>Role</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php if (!$rows): ?>
          <tr><td colspan="5" class="text-center text-muted py-3">Tidak ada data.</td></tr>
        <?php else: foreach ($rows as $u): ?>
          <tr>
            <td><?= (int)$u['id'] ?></td>
            <td><?= htmlspecialchars($u['nama']) ?></td>
            <td><?= htmlspecialchars($u['username']) ?></td>
            <td><span class="badge bg-secondary"><?= htmlspecialchars($u['role']) ?></span></td>
            <td>
              <a href="edit_pengguna.php?id=<?= (int)$u['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
              <?php if ((int)$u['id'] !== (int)$_SESSION['user_id']): // cegah hapus diri sendiri ?>
                <form method="post" action="hapus_pengguna.php" class="d-inline"
                      onsubmit="return confirm('Yakin ingin menghapus pengguna ini?');">
                  <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                  <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div></div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
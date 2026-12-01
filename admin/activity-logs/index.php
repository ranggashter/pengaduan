<?php
require_once __DIR__ . '/../../includes/auth_check.php';
require_role('admin');
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

$q        = trim($_GET['q'] ?? '');
$role     = $_GET['role'] ?? '';
$dari     = trim($_GET['dari'] ?? '');
$sampai   = trim($_GET['sampai'] ?? '');
$page     = max(1, (int)($_GET['page'] ?? 1));
$perPage  = 25;

$allowedRoles = ['pelapor','petugas','admin'];
if ($role !== '' && !in_array($role, $allowedRoles, true)) $role = '';
if ($dari !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dari)) $dari = '';
if ($sampai !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $sampai)) $sampai = '';

$where = [];
$params = [];
if ($q !== '') {
    $where[] = "(l.action LIKE :q OR l.description LIKE :q OR u.nama LIKE :q)";
    $params[':q'] = '%' . $q . '%';
}
if ($role !== '') {
    $where[] = "u.role = :r";
    $params[':r'] = $role;
}
if ($dari !== '')   { $where[] = "DATE(l.created_at) >= :dari";   $params[':dari']   = $dari; }
if ($sampai !== '') { $where[] = "DATE(l.created_at) <= :sampai"; $params[':sampai'] = $sampai; }
$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

// Count
$countStmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM activity_logs l
    LEFT JOIN users u ON u.id = l.user_id
    $whereSql
");
$countStmt->execute($params);
$total     = (int)$countStmt->fetchColumn();
$totalPage = total_pages($total, $perPage);
if ($page > $totalPage) $page = $totalPage;
$offset = ($page - 1) * $perPage;

// Data
$stmt = $pdo->prepare("
    SELECT l.id, l.action, l.description, l.ip_address, l.created_at,
           u.nama AS user_nama, u.role AS user_role, u.username
    FROM activity_logs l
    LEFT JOIN users u ON u.id = l.user_id
    $whereSql
    ORDER BY l.created_at DESC, l.id DESC
    LIMIT :limit OFFSET :offset
");
foreach ($params as $k => $v) $stmt->bindValue($k, $v);
$stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

$activeParams = [
    'q'=>$q, 'role'=>$role, 'dari'=>$dari, 'sampai'=>$sampai,
];

$pageTitle = 'Log Aktivitas';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="row">
  <div class="col-md-3 mb-3"><?php require __DIR__ . '/../../includes/sidebar_admin.php'; ?></div>
  <div class="col-md-9">
    <div class="page-header"><h1 class="page-title">Log Aktivitas</h1></div>

    <form class="card card-body mb-3" method="get">
      <div class="row g-2">
        <div class="col-md-4">
          <label class="form-label small mb-1">Kata kunci</label>
          <input type="text" name="q" class="form-control form-control-sm"
                 placeholder="Aksi / deskripsi / nama user"
                 value="<?= htmlspecialchars($q) ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label small mb-1">Role pelaku</label>
          <select name="role" class="form-select form-select-sm">
            <option value="">Semua</option>
            <?php foreach ($allowedRoles as $r): ?>
              <option value="<?= $r ?>" <?= $role===$r?'selected':'' ?>><?= ucfirst($r) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label small mb-1">Dari</label>
          <input type="date" name="dari" class="form-control form-control-sm" value="<?= htmlspecialchars($dari) ?>">
        </div>
        <div class="col-md-2">
          <label class="form-label small mb-1">Sampai</label>
          <input type="date" name="sampai" class="form-control form-control-sm" value="<?= htmlspecialchars($sampai) ?>">
        </div>
        <div class="col-md-1 d-flex align-items-end">
          <button class="btn btn-sm btn-primary w-100">Cari</button>
        </div>
        <div class="col-md-12 mt-1 d-flex gap-2 align-items-center">
          <a href="index.php" class="btn btn-sm btn-outline-secondary">Reset</a>
          <span class="ms-auto small text-muted">Total: <?= $total ?> log</span>
        </div>
      </div>
    </form>

    <div class="card"><div class="table-responsive">
      <table class="table table-sm mb-0 align-middle">
        <thead><tr>
          <th>#</th><th>Waktu</th><th>Pelaku</th><th>Aksi</th><th>Deskripsi</th><th>IP</th>
        </tr></thead>
        <tbody>
        <?php if (!$rows): ?>
          <tr><td colspan="6" class="text-center text-muted py-3">Tidak ada data.</td></tr>
        <?php else: foreach ($rows as $l): ?>
          <tr>
            <td><?= (int)$l['id'] ?></td>
            <td class="small text-muted"><?= htmlspecialchars($l['created_at']) ?></td>
            <td>
              <?php if ($l['user_nama']): ?>
                <?= htmlspecialchars($l['user_nama']) ?>
                <span class="badge bg-secondary"><?= htmlspecialchars($l['user_role']) ?></span>
              <?php else: ?>
                <span class="text-muted">—</span>
              <?php endif; ?>
            </td>
            <td><code class="small"><?= htmlspecialchars($l['action']) ?></code></td>
            <td class="small"><?= htmlspecialchars($l['description'] ?? '') ?></td>
            <td class="small text-muted"><?= htmlspecialchars($l['ip_address'] ?? '-') ?></td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div></div>

    <div class="mt-3 d-flex justify-content-between align-items-center">
      <?php render_pagination('index.php', $activeParams, $page, $totalPage); ?>
      <small class="text-muted">Halaman <?= $page ?> / <?= $totalPage ?></small>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
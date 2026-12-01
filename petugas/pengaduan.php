<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('petugas');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$allowedStatus = ['Baru','Diproses','Selesai'];

// Ambil & sanitasi parameter filter
$q         = trim($_GET['q'] ?? '');
$status    = $_GET['status'] ?? '';
$category  = (int)($_GET['category'] ?? 0);
$dari      = trim($_GET['dari'] ?? '');
$sampai    = trim($_GET['sampai'] ?? '');
$sort      = $_GET['sort'] ?? 'desc';
$page      = max(1, (int)($_GET['page'] ?? 1));
$perPage   = 10;

// Validasi
if ($status !== '' && !in_array($status, $allowedStatus, true)) $status = '';
if (!in_array($sort, ['desc','asc'], true)) $sort = 'desc';
if ($dari !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dari)) $dari = '';
if ($sampai !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $sampai)) $sampai = '';

// Bangun WHERE
$where = [];
$params = [];
if ($q !== '') {
    $where[] = "(c.nomor_pengaduan LIKE :q OR c.judul LIKE :q OR u.nama LIKE :q)";
    $params[':q'] = '%' . $q . '%';
}
if ($status !== '') {
    $where[] = "c.status = :s";
    $params[':s'] = $status;
}
if ($category > 0) {
    $where[] = "c.category_id = :cat";
    $params[':cat'] = $category;
}
if ($dari !== '') {
    $where[] = "DATE(c.tanggal) >= :dari";
    $params[':dari'] = $dari;
}
if ($sampai !== '') {
    $where[] = "DATE(c.tanggal) <= :sampai";
    $params[':sampai'] = $sampai;
}
$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

// Hitung total
$countSql = "SELECT COUNT(*)
             FROM complaints c
             JOIN categories k ON k.id = c.category_id
             JOIN users u ON u.id = c.user_id
             $whereSql";
$stmt = $pdo->prepare($countSql);
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();
$totalPage = total_pages($total, $perPage);
if ($page > $totalPage) $page = $totalPage;
$offset = ($page - 1) * $perPage;

// Ambil data
$orderDir = $sort === 'asc' ? 'ASC' : 'DESC';
$dataSql = "SELECT c.id, c.nomor_pengaduan, c.judul, c.status, c.tanggal,
                   k.nama_kategori, u.nama AS nama_pelapor
            FROM complaints c
            JOIN categories k ON k.id = c.category_id
            JOIN users u ON u.id = c.user_id
            $whereSql
            ORDER BY c.tanggal $orderDir
            LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($dataSql);
foreach ($params as $k => $v) $stmt->bindValue($k, $v);
$stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// Daftar kategori untuk dropdown
$kategoriList = $pdo->query("SELECT id, nama_kategori FROM categories ORDER BY nama_kategori")->fetchAll();

// Parameter aktif untuk pagination
$activeParams = [
    'q'        => $q,
    'status'   => $status,
    'category' => $category ?: '',
    'dari'     => $dari,
    'sampai'   => $sampai,
    'sort'     => $sort,
];

$pageTitle = 'Daftar Pengaduan';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="row">
  <div class="col-md-3 mb-3"><?php require __DIR__ . '/../includes/sidebar_petugas.php'; ?></div>
  <div class="col-md-9">
    <div class="page-header"><h1 class="page-title">Daftar Pengaduan</h1></div>

    <form class="card card-body mb-3" method="get">
      <div class="row g-2">
        <div class="col-md-4">
          <label class="form-label small mb-1">Kata kunci</label>
          <input type="text" name="q" class="form-control form-control-sm"
                 placeholder="Nomor, judul, atau nama pelapor"
                 value="<?= htmlspecialchars($q) ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label small mb-1">Status</label>
          <select name="status" class="form-select form-select-sm">
            <option value="">Semua</option>
            <?php foreach ($allowedStatus as $s): ?>
              <option value="<?= $s ?>" <?= $status===$s?'selected':'' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label small mb-1">Kategori</label>
          <select name="category" class="form-select form-select-sm">
            <option value="">Semua</option>
            <?php foreach ($kategoriList as $k): ?>
              <option value="<?= (int)$k['id'] ?>" <?= $category===(int)$k['id']?'selected':'' ?>>
                <?= htmlspecialchars($k['nama_kategori']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label small mb-1">Urutkan</label>
          <select name="sort" class="form-select form-select-sm">
            <option value="desc" <?= $sort==='desc'?'selected':'' ?>>Terbaru</option>
            <option value="asc"  <?= $sort==='asc' ?'selected':'' ?>>Terlama</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label small mb-1">Dari tanggal</label>
          <input type="date" name="dari" class="form-control form-control-sm" value="<?= htmlspecialchars($dari) ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label small mb-1">Sampai tanggal</label>
          <input type="date" name="sampai" class="form-control form-control-sm" value="<?= htmlspecialchars($sampai) ?>">
        </div>
        <div class="col-md-6 d-flex align-items-end gap-2">
          <button class="btn btn-sm btn-primary">Cari</button>
          <a href="pengaduan.php" class="btn btn-sm btn-outline-secondary">Reset</a>
          <span class="ms-auto small text-muted">
            Total: <?= $total ?> pengaduan
          </span>
        </div>
      </div>
    </form>

    <div class="card"><div class="table-responsive">
      <table class="table table-sm mb-0 align-middle">
        <thead><tr>
          <th>Nomor</th><th>Pelapor</th><th>Kategori</th><th>Judul</th>
          <th>Status</th><th>Tanggal</th><th></th>
        </tr></thead>
        <tbody>
        <?php if (!$rows): ?>
          <tr><td colspan="7" class="text-center text-muted py-3">Tidak ada data yang cocok.</td></tr>
        <?php else: foreach ($rows as $p): ?>
          <tr>
            <td><?= htmlspecialchars($p['nomor_pengaduan']) ?></td>
            <td><?= htmlspecialchars($p['nama_pelapor']) ?></td>
            <td><?= htmlspecialchars($p['nama_kategori']) ?></td>
            <td><?= htmlspecialchars($p['judul']) ?></td>
            <td><span class="badge bg-<?= $p['status']==='Baru'?'info':($p['status']==='Diproses'?'warning':'success') ?>"><?= htmlspecialchars($p['status']) ?></span></td>
            <td><?= htmlspecialchars($p['tanggal']) ?></td>
            <td><a href="detail.php?id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-primary">Detail</a></td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div></div>

    <div class="mt-3 d-flex justify-content-between align-items-center">
      <?php render_pagination('pengaduan.php', $activeParams, $page, $totalPage); ?>
      <small class="text-muted">Halaman <?= $page ?> / <?= $totalPage ?></small>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
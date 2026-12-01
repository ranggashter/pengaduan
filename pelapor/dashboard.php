<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('pelapor');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/stats_helper.php';

$uid   = (int)$_SESSION['user_id'];
$stats = stats_pelapor($pdo, $uid);

// 5 terbaru
$stmt = $pdo->prepare("
    SELECT c.id, c.nomor_pengaduan, c.judul, c.status, c.tanggal, k.nama_kategori
    FROM complaints c
    JOIN categories k ON k.id = c.category_id
    WHERE c.user_id = :uid
    ORDER BY c.tanggal DESC
    LIMIT 5
");
$stmt->execute([':uid' => $uid]);
$terbaru = $stmt->fetchAll();

$pageTitle = 'Dashboard Pelapor';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="row">
  <div class="col-md-3 mb-3">
    <?php require __DIR__ . '/../includes/sidebar_pelapor.php'; ?>
  </div>
  <div class="col-md-9">
    <div class="page-header">
      <h1 class="page-title">Dashboard Pelapor</h1>
      <p class="page-subtitle">Pantau status pengaduan Anda dengan cepat dan jelas.</p>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-6 col-md-3">
        <div class="card text-bg-secondary"><div class="card-body">
          <div class="small">Total</div><div class="fs-4"><?= $stats['total'] ?></div>
        </div></div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card text-bg-info"><div class="card-body">
          <div class="small">Baru</div><div class="fs-4"><?= $stats['Baru'] ?></div>
        </div></div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card text-bg-warning"><div class="card-body">
          <div class="small">Diproses</div><div class="fs-4"><?= $stats['Diproses'] ?></div>
        </div></div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card text-bg-success"><div class="card-body">
          <div class="small">Selesai</div><div class="fs-4"><?= $stats['Selesai'] ?></div>
        </div></div>
      </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-2">
      <h6 class="mb-0">Pengaduan Terbaru</h6>
      <a href="tambah_pengaduan.php" class="btn btn-sm btn-primary">+ Buat Pengaduan</a>
    </div>
    <div class="card"><div class="table-responsive">
      <table class="table table-sm mb-0">
        <thead><tr>
          <th>Nomor</th><th>Kategori</th><th>Judul</th><th>Status</th><th>Tanggal</th><th></th>
        </tr></thead>
        <tbody>
        <?php if (!$terbaru): ?>
          <tr><td colspan="6" class="text-center text-muted py-3">Belum ada pengaduan.</td></tr>
        <?php else: foreach ($terbaru as $p): ?>
          <tr>
            <td><?= htmlspecialchars($p['nomor_pengaduan']) ?></td>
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
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
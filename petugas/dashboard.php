<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('petugas');
require_once __DIR__ . '/../config/database.php';

require_once __DIR__ . '/../includes/stats_helper.php';
$stats = stats_all_complaints($pdo);

// 5 pengaduan terbaru (semua pelapor)
$terbaru = $pdo->query("
    SELECT c.id, c.nomor_pengaduan, c.judul, c.status, c.tanggal,
           k.nama_kategori, u.nama AS nama_pelapor
    FROM complaints c
    JOIN categories k ON k.id = c.category_id
    JOIN users u ON u.id = c.user_id
    ORDER BY c.tanggal DESC
    LIMIT 5
")->fetchAll();

$pageTitle = 'Dashboard Petugas';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="row">
  <div class="col-md-3 mb-3"><?php require __DIR__ . '/../includes/sidebar_petugas.php'; ?></div>
  <div class="col-md-9">
    <div class="page-header">
      <h1 class="page-title">Dashboard Petugas</h1>
      <p class="page-subtitle">Ikuti pengaduan masuk dan tindak lanjuti dengan efisien.</p>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-6 col-md-3"><div class="card text-bg-secondary"><div class="card-body">
        <div class="small">Total</div><div class="fs-4"><?= $stats['total'] ?></div></div></div></div>
      <div class="col-6 col-md-3"><div class="card text-bg-info"><div class="card-body">
        <div class="small">Baru</div><div class="fs-4"><?= $stats['Baru'] ?></div></div></div></div>
      <div class="col-6 col-md-3"><div class="card text-bg-warning"><div class="card-body">
        <div class="small">Diproses</div><div class="fs-4"><?= $stats['Diproses'] ?></div></div></div></div>
      <div class="col-6 col-md-3"><div class="card text-bg-success"><div class="card-body">
        <div class="small">Selesai</div><div class="fs-4"><?= $stats['Selesai'] ?></div></div></div></div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-2">
      <h6 class="mb-0">Pengaduan Terbaru</h6>
      <a href="pengaduan.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="card"><div class="table-responsive">
      <table class="table table-sm mb-0">
        <thead><tr><th>Nomor</th><th>Pelapor</th><th>Kategori</th><th>Judul</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php if (!$terbaru): ?>
          <tr><td colspan="6" class="text-center text-muted py-3">Belum ada pengaduan.</td></tr>
        <?php else: foreach ($terbaru as $p): ?>
          <tr>
            <td><?= htmlspecialchars($p['nomor_pengaduan']) ?></td>
            <td><?= htmlspecialchars($p['nama_pelapor']) ?></td>
            <td><?= htmlspecialchars($p['nama_kategori']) ?></td>
            <td><?= htmlspecialchars($p['judul']) ?></td>
            <td><span class="badge bg-<?= $p['status']==='Baru'?'info':($p['status']==='Diproses'?'warning':'success') ?>"><?= htmlspecialchars($p['status']) ?></span></td>
            <td><a href="detail.php?id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-primary">Detail</a></td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div></div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
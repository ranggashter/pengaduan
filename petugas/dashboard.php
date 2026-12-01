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
    <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-2">
      <div>
        <h1 class="page-title">Dashboard Petugas</h1>
        <p class="page-subtitle">Pantau pengaduan masuk dan tindak lanjuti dengan cepat.</p>
      </div>
      <a href="pengaduan.php" class="btn btn-primary">Lihat Semua Pengaduan</a>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-6 col-xl-3">
        <a href="pengaduan.php" class="text-decoration-none">
          <div class="card text-bg-secondary h-100"><div class="card-body">
            <div class="small">Total Pengaduan</div>
            <div class="fs-4"><?= (int)$stats['total'] ?></div>
          </div></div>
        </a>
      </div>
      <div class="col-6 col-xl-3">
        <a href="pengaduan.php?status=Baru" class="text-decoration-none">
          <div class="card text-bg-info h-100"><div class="card-body">
            <div class="small">Baru</div>
            <div class="fs-4"><?= (int)$stats['Baru'] ?></div>
          </div></div>
        </a>
      </div>
      <div class="col-6 col-xl-3">
        <a href="pengaduan.php?status=Diproses" class="text-decoration-none">
          <div class="card text-bg-warning h-100"><div class="card-body">
            <div class="small">Diproses</div>
            <div class="fs-4"><?= (int)$stats['Diproses'] ?></div>
          </div></div>
        </a>
      </div>
      <div class="col-6 col-xl-3">
        <a href="pengaduan.php?status=Selesai" class="text-decoration-none">
          <div class="card text-bg-success h-100"><div class="card-body">
            <div class="small">Selesai</div>
            <div class="fs-4"><?= (int)$stats['Selesai'] ?></div>
          </div></div>
        </a>
      </div>
    </div>

    <?php if ((int)$stats['Baru'] > 0): ?>
      <div class="alert alert-info d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
        <div><strong><?= (int)$stats['Baru'] ?> pengaduan baru</strong> perlu ditinjau.</div>
        <a href="pengaduan.php?status=Baru" class="btn btn-sm btn-primary">Tinjau Sekarang</a>
      </div>
    <?php endif; ?>

    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center gap-2">
        <h2 class="card-section-title">Pengaduan Terbaru</h2>
        <a href="pengaduan.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
      </div>
      <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
          <thead>
            <tr>
              <th>Nomor</th>
              <th>Pelapor</th>
              <th>Kategori</th>
              <th>Judul</th>
              <th>Status</th>
              <th>Tanggal</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
          <?php if (!$terbaru): ?>
            <tr><td colspan="7" class="empty-state py-4">Belum ada pengaduan.</td></tr>
          <?php else: foreach ($terbaru as $p): ?>
            <tr>
              <td class="fw-semibold"><?= htmlspecialchars($p['nomor_pengaduan']) ?></td>
              <td><?= htmlspecialchars($p['nama_pelapor']) ?></td>
              <td><?= htmlspecialchars($p['nama_kategori']) ?></td>
              <td><?= htmlspecialchars($p['judul']) ?></td>
              <td>
                <span class="badge bg-<?= $p['status']==='Baru'?'info':($p['status']==='Diproses'?'warning':'success') ?>">
                  <?= htmlspecialchars($p['status']) ?>
                </span>
              </td>
              <td class="text-muted"><?= htmlspecialchars($p['tanggal']) ?></td>
              <td class="text-end">
                <a href="detail.php?id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-primary">Detail</a>
              </td>
            </tr>
          <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

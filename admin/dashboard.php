<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/stats_helper.php';

$userStats = stats_users($pdo);
$compStats = stats_all_complaints($pdo);
$perKat    = stats_per_category($pdo);
$trend     = stats_monthly_trend($pdo, 6);

$pageTitle = 'Dashboard Admin';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="row">
  <div class="col-md-3 mb-3"><?php require __DIR__ . '/../includes/sidebar_admin.php'; ?></div>
  <div class="col-md-9">
    <div class="page-header">
      <h1 class="page-title">Dashboard Admin</h1>
      <p class="page-subtitle">Ringkasan pengguna, pengaduan, dan tren terbaru.</p>
    </div>

    <!-- Statistik pengguna -->
    <h6 class="text-muted">Pengguna</h6>
    <div class="row g-3 mb-4">
      <div class="col-6 col-md-3"><div class="card text-bg-secondary"><div class="card-body">
        <div class="small">Total</div><div class="fs-4"><?= $userStats['total'] ?></div></div></div></div>
      <div class="col-6 col-md-3"><div class="card text-bg-info"><div class="card-body">
        <div class="small">Pelapor</div><div class="fs-4"><?= $userStats['pelapor'] ?></div></div></div></div>
      <div class="col-6 col-md-3"><div class="card text-bg-warning"><div class="card-body">
        <div class="small">Petugas</div><div class="fs-4"><?= $userStats['petugas'] ?></div></div></div></div>
      <div class="col-6 col-md-3"><div class="card text-bg-success"><div class="card-body">
        <div class="small">Admin</div><div class="fs-4"><?= $userStats['admin'] ?></div></div></div></div>
    </div>

    <!-- Statistik pengaduan -->
    <h6 class="text-muted">Pengaduan</h6>
    <div class="row g-3 mb-4">
      <div class="col-6 col-md-3"><div class="card"><div class="card-body">
        <div class="small text-muted">Total</div><div class="fs-4"><?= $compStats['total'] ?></div></div></div></div>
      <div class="col-6 col-md-3"><div class="card border-info"><div class="card-body">
        <div class="small text-muted">Baru</div><div class="fs-4"><?= $compStats['Baru'] ?></div></div></div></div>
      <div class="col-6 col-md-3"><div class="card border-warning"><div class="card-body">
        <div class="small text-muted">Diproses</div><div class="fs-4"><?= $compStats['Diproses'] ?></div></div></div></div>
      <div class="col-6 col-md-3"><div class="card border-success"><div class="card-body">
        <div class="small text-muted">Selesai</div><div class="fs-4"><?= $compStats['Selesai'] ?></div></div></div></div>
    </div>

    <div class="row g-3">
      <!-- Per kategori -->
      <div class="col-md-6">
        <div class="card h-100"><div class="card-body">
          <h6>Pengaduan per Kategori</h6>
          <?php if (!$perKat): ?>
            <p class="text-muted mb-0">Belum ada kategori.</p>
          <?php else: ?>
            <ul class="list-group list-group-flush">
              <?php foreach ($perKat as $k): ?>
                <li class="list-group-item d-flex justify-content-between">
                  <span><?= htmlspecialchars($k['nama_kategori']) ?></span>
                  <span class="badge bg-primary"><?= (int)$k['jml'] ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div></div>
      </div>

      <!-- Tren bulanan -->
      <div class="col-md-6">
        <div class="card h-100"><div class="card-body">
          <h6>Tren 6 Bulan Terakhir</h6>
          <canvas id="trendChart" height="200"></canvas>
        </div></div>
      </div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const trendData = <?= json_encode($trend) ?>;
new Chart(document.getElementById('trendChart'), {
    type: 'line',
    data: {
        labels: trendData.map(t => t.bulan),
        datasets: [{
            label: 'Pengaduan',
            data: trendData.map(t => t.jml),
            borderColor: '#2F6B57',
            backgroundColor: 'rgba(47,107,87,.12)',
            pointBackgroundColor: '#2F6B57',
            pointRadius: 3,
            pointHoverRadius: 5,
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false }, ticks: { color: '#667085' } },
            y: { beginAtZero: true, ticks: { precision: 0, color: '#667085' }, grid: { color: '#E8ECEA' } }
        }
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
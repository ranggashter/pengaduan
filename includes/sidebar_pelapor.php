<?php
require_once __DIR__ . '/functions.php';
$base = app_base();
$current = $_SERVER['SCRIPT_NAME'] ?? '';
$isActive = function (string $path) use ($current): string {
    return str_contains($current, $path) ? ' is-active' : '';
};
?>
<div class="app-sidebar">
  <div class="sidebar-label">Menu Pelapor</div>
  <div class="list-group mb-3">
    <a href="<?= $base ?>/pelapor/dashboard.php" class="list-group-item list-group-item-action<?= $isActive('/pelapor/dashboard.php') ?>">
      <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="8" height="8" rx="2"/><rect x="13" y="3" width="8" height="5" rx="2"/><rect x="13" y="10" width="8" height="11" rx="2"/><rect x="3" y="13" width="8" height="8" rx="2"/></svg></span>
      <span>Dashboard</span>
    </a>
    <a href="<?= $base ?>/pelapor/tambah_pengaduan.php" class="list-group-item list-group-item-action<?= $isActive('/pelapor/tambah_pengaduan.php') ?>">
      <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg></span>
      <span>Buat Pengaduan</span>
    </a>
    <a href="<?= $base ?>/pelapor/riwayat.php" class="list-group-item list-group-item-action<?= $isActive('/pelapor/riwayat.php') ?>">
      <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M16 13H8"/><path d="M16 17H8"/></svg></span>
      <span>Riwayat Pengaduan</span>
    </a>
  </div>
</div>

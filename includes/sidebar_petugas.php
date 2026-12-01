<?php
require_once __DIR__ . '/functions.php';
$base = app_base();
$current = $_SERVER['SCRIPT_NAME'] ?? '';
$isActive = function (string $path) use ($current): string {
    return str_contains($current, $path) ? ' is-active' : '';
};
?>
<div class="app-sidebar">
  <div class="sidebar-label">Menu Petugas</div>
  <div class="list-group mb-3">
    <a href="<?= $base ?>/petugas/dashboard.php" class="list-group-item list-group-item-action<?= $isActive('/petugas/dashboard.php') ?>">
      <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="8" height="8" rx="2"/><rect x="13" y="3" width="8" height="5" rx="2"/><rect x="13" y="10" width="8" height="11" rx="2"/><rect x="3" y="13" width="8" height="8" rx="2"/></svg></span>
      <span>Dashboard</span>
    </a>
    <a href="<?= $base ?>/petugas/pengaduan.php" class="list-group-item list-group-item-action<?= $isActive('/petugas/pengaduan.php') ?>">
      <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></span>
      <span>Daftar Pengaduan</span>
    </a>
  </div>
</div>
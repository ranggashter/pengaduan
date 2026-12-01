<?php
require_once __DIR__ . '/functions.php';

$base = app_base();
$current = $_SERVER['SCRIPT_NAME'] ?? '';

$isActive = function (array $paths) use ($current): string {
    foreach ($paths as $path) {
        if (str_contains($current, $path)) {
            return ' is-active';
        }
    }
    return '';
};
?>

<div class="app-sidebar">
    <div class="sidebar-label">Menu Admin</div>
    <div class="list-group mb-3">
        <a href="<?= $base ?>/admin/dashboard.php" class="list-group-item list-group-item-action<?= $isActive(['/admin/dashboard.php']) ?>">
            <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="8" height="8" rx="2"/><rect x="13" y="3" width="8" height="5" rx="2"/><rect x="13" y="10" width="8" height="11" rx="2"/><rect x="3" y="13" width="8" height="8" rx="2"/></svg></span>
            <span>Dashboard</span>
        </a>
        <a href="<?= $base ?>/admin/pengguna.php" class="list-group-item list-group-item-action<?= $isActive(['/admin/pengguna.php', '/admin/edit_pengguna.php']) ?>">
            <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
            <span>Manajemen Pengguna</span>
        </a>
        <a href="<?= $base ?>/admin/tambah_pengguna.php" class="list-group-item list-group-item-action<?= $isActive(['/admin/tambah_pengguna.php']) ?>">
            <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg></span>
            <span>Tambah Pengguna</span>
        </a>
        <a href="<?= $base ?>/admin/categories/" class="list-group-item list-group-item-action<?= $isActive(['/admin/categories/']) ?>">
            <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg></span>
            <span>Manajemen Kategori</span>
        </a>
        <a href="<?= $base ?>/admin/complaints/" class="list-group-item list-group-item-action<?= $isActive(['/admin/complaints/']) ?>">
            <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M16 13H8"/><path d="M16 17H8"/><path d="M10 9H8"/></svg></span>
            <span>Monitoring Pengaduan</span>
        </a>
        <a href="<?= $base ?>/admin/activity-logs/" class="list-group-item list-group-item-action<?= $isActive(['/admin/activity-logs/']) ?>">
            <span class="sidebar-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>
            <span>Log Aktivitas</span>
        </a>
    </div>
</div>

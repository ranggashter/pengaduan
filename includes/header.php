<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/functions.php';
$base = app_base();
$unreadCount = 0;
$recentNotifications = [];
if (!empty($_SESSION['user_id'])) {
    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/notification_helper.php';
    $uid = (int)$_SESSION['user_id'];
    $unreadCount = count_unread_notifications($pdo, $uid);
    $stmtN = $pdo->prepare("
        SELECT id, title, message, link, is_read, created_at
        FROM notifications
        WHERE user_id = :uid
        ORDER BY created_at DESC, id DESC
        LIMIT 6
    ");
    $stmtN->execute([':uid' => $uid]);
    $recentNotifications = $stmtN->fetchAll();
}
$currentScript = $_SERVER['SCRIPT_NAME'] ?? '';
$showSidebarToggle = !empty($_SESSION['user_id']) && !str_contains($currentScript, '/auth/');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Sistem Pengaduan Sekolah') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= $base ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar app-navbar sticky-top">
  <div class="container-fluid">
    <div class="d-flex align-items-center gap-2">
      <?php if ($showSidebarToggle): ?>
        <button type="button" class="btn btn-icon d-lg-none" id="sidebarToggle" aria-label="Buka menu" aria-controls="appSidebarCol" aria-expanded="false">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
      <?php endif; ?>
      <a class="navbar-brand mb-0" href="<?= $base ?>/index.php">
        <span class="brand-mark" aria-hidden="true">PS</span>
        <span class="d-none d-sm-inline">Pengaduan Sekolah</span>
        <span class="d-inline d-sm-none">Pengaduan</span>
      </a>
    </div>
    <div class="d-flex align-items-center gap-2 gap-md-3">
      <?php if (!empty($_SESSION['user_id'])): ?>
        <div class="dropdown notif-dropdown">
          <button type="button"
             class="btn btn-icon position-relative"
             id="notifDropdownBtn"
             data-bs-toggle="dropdown"
             data-bs-auto-close="outside"
             aria-expanded="false"
             aria-label="Notifikasi"
             title="Notifikasi">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 1 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5"/><path d="M9 17a3 3 0 0 0 6 0"/></svg>
            <?php if ($unreadCount > 0): ?>
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger notif-badge">
                <?= $unreadCount > 99 ? '99+' : $unreadCount ?>
              </span>
            <?php endif; ?>
          </button>
          <div class="dropdown-menu dropdown-menu-end notif-menu shadow" aria-labelledby="notifDropdownBtn">
            <div class="notif-menu-header">
              <div>
                <div class="notif-menu-title">Notifikasi</div>
                <div class="notif-menu-sub"><?= $unreadCount > 0 ? $unreadCount . ' belum dibaca' : 'Semua sudah dibaca' ?></div>
              </div>
              <?php if ($unreadCount > 0): ?>
                <form method="post" action="<?= $base ?>/notifications/read_all.php" class="m-0">
                  <button type="submit" class="btn btn-sm btn-link p-0 notif-markall">Tandai semua dibaca</button>
                </form>
              <?php endif; ?>
            </div>
            <div class="notif-menu-body">
              <?php if (!$recentNotifications): ?>
                <div class="notif-empty">Tidak ada notifikasi.</div>
              <?php else: ?>
                <?php foreach ($recentNotifications as $n): ?>
                  <?php $unread = (int)$n['is_read'] === 0; ?>
                  <a href="<?= $base ?>/notifications/read.php?id=<?= (int)$n['id'] ?>" class="notif-menu-item <?= $unread ? 'is-unread' : '' ?>">
                    <div class="notif-menu-item-head">
                      <span class="notif-menu-item-title"><?= htmlspecialchars($n['title']) ?></span>
                      <?php if ($unread): ?><span class="notif-dot" aria-label="Belum dibaca"></span><?php endif; ?>
                    </div>
                    <div class="notif-menu-item-msg"><?= htmlspecialchars($n['message']) ?></div>
                    <div class="notif-menu-item-time"><?= htmlspecialchars($n['created_at']) ?></div>
                  </a>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
            <div class="notif-menu-footer">
              <a href="<?= $base ?>/notifications/index.php" class="notif-viewall">Lihat semua notifikasi</a>
            </div>
          </div>
        </div>
      <?php endif; ?>
      <div class="nav-user-info d-none d-md-flex">
        <span class="nav-user-name"><?= htmlspecialchars($_SESSION['nama'] ?? '') ?></span>
        <span class="nav-user-role"><?= htmlspecialchars($_SESSION['role'] ?? '') ?></span>
      </div>
      <a href="<?= $base ?>/auth/logout.php" class="btn btn-sm btn-outline-primary btn-logout">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/></svg>
        <span class="d-none d-sm-inline">Logout</span>
      </a>
    </div>
  </div>
</nav>
<div class="app-shell">
  <div class="container app-container">

<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_login();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$uid    = (int)$_SESSION['user_id'];
$role   = $_SESSION['role'];
$filter = $_GET['filter'] ?? 'all'; // 'all' | 'unread'
$page   = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;

$where = ["user_id = :uid"];
$params = [':uid' => $uid];
if ($filter === 'unread') {
    $where[] = "is_read = 0";
}
$whereSql = 'WHERE ' . implode(' AND ', $where);

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM notifications $whereSql");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$totalPage = total_pages($total, $perPage);
if ($page > $totalPage) $page = $totalPage;
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare("
    SELECT id, title, message, link, is_read, created_at
    FROM notifications
    $whereSql
    ORDER BY created_at DESC, id DESC
    LIMIT :limit OFFSET :offset
");
foreach ($params as $k => $v) $stmt->bindValue($k, $v);
$stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

$stmtU = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = :u AND is_read = 0");
$stmtU->execute([':u' => $uid]);
$unreadCount = (int)$stmtU->fetchColumn();

$flashOk = $_SESSION['flash_ok'] ?? ''; unset($_SESSION['flash_ok']);

$base = app_base();
switch ($role) {
    case 'pelapor': $sidebar = __DIR__ . '/../includes/sidebar_pelapor.php'; break;
    case 'petugas': $sidebar = __DIR__ . '/../includes/sidebar_petugas.php'; break;
    default:        $sidebar = __DIR__ . '/../includes/sidebar_admin.php';   break;
}

$activeParams = ['filter' => $filter];

$pageTitle = 'Notifikasi';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="row">
  <div class="col-md-3 mb-3"><?php require $sidebar; ?></div>
  <div class="col-md-9">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h1 class="page-title">Notifikasi
        <?php if ($unreadCount > 0): ?>
          <span class="badge bg-danger ms-1" style="font-size:.7rem; vertical-align:middle;"><?= $unreadCount ?> belum dibaca</span>
        <?php endif; ?>
      </h1>
      <?php if ($unreadCount > 0): ?>
        <form method="post" action="read_all.php" onsubmit="return confirm('Tandai semua notifikasi sebagai sudah dibaca?');">
          <button class="btn btn-sm btn-outline-primary">Tandai semua dibaca</button>
        </form>
      <?php endif; ?>
    </div>

    <?php if ($flashOk): ?><div class="alert alert-success py-2"><?= htmlspecialchars($flashOk) ?></div><?php endif; ?>

    <ul class="nav nav-pills mb-3">
      <li class="nav-item">
        <a class="nav-link <?= $filter==='all'?'active':'' ?>" href="index.php?filter=all">Semua</a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= $filter==='unread'?'active':'' ?>" href="index.php?filter=unread">
          Belum Dibaca <?= $unreadCount>0 ? "($unreadCount)" : '' ?>
        </a>
      </li>
    </ul>

    <div class="card">
      <?php if (!$rows): ?>
        <div class="card-body text-center text-muted py-4">Tidak ada notifikasi.</div>
      <?php else: ?>
        <ul class="list-group list-group-flush">
          <?php foreach ($rows as $n): ?>
            <?php
              $unread = (int)$n['is_read'] === 0;
              $target = $n['link'] ?: '#';
            ?>
            <li class="list-group-item notif-item <?= $unread ? 'is-unread' : '' ?>">
              <div class="d-flex justify-content-between align-items-start gap-3">
                <div class="flex-grow-1">
                  <div class="fw-semibold">
                    <?php if ($unread): ?><span class="badge bg-danger me-1">Baru</span><?php endif; ?>
                    <?= htmlspecialchars($n['title']) ?>
                  </div>
                  <div class="small text-muted mb-1"><?= htmlspecialchars($n['created_at']) ?></div>
                  <div class="small"><?= htmlspecialchars($n['message']) ?></div>
                  <?php if ($n['link']): ?>
                    <a href="read.php?id=<?= (int)$n['id'] ?>" class="btn btn-sm btn-outline-primary mt-2">
                      Buka
                    </a>
                  <?php endif; ?>
                </div>
                <?php if ($unread): ?>
                  <form method="post" action="read.php">
                    <input type="hidden" name="id" value="<?= (int)$n['id'] ?>">
                    <button class="btn btn-sm btn-outline-secondary">Tandai dibaca</button>
                  </form>
                <?php endif; ?>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>

    <div class="mt-3 d-flex justify-content-between align-items-center">
      <?php render_pagination('index.php', $activeParams, $page, $totalPage); ?>
      <small class="text-muted">Halaman <?= $page ?> / <?= $totalPage ?></small>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
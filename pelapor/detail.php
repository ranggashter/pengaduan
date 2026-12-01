<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('pelapor');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/reply_helper.php';
require_once __DIR__ . '/../includes/complaint_helper.php';

$uid = (int)$_SESSION['user_id'];
$id  = (int)($_GET['id'] ?? 0);

// 1) Ambil data pengaduan DULU
$stmt = $pdo->prepare("
    SELECT c.*, k.nama_kategori
    FROM complaints c
    JOIN categories k ON k.id = c.category_id
    WHERE c.id = :id AND c.user_id = :uid
    LIMIT 1
");
$stmt->execute([':id' => $id, ':uid' => $uid]);
$p = $stmt->fetch();

if (!$p) {
    http_response_code(404);
    echo "<div class='container my-5'><h4>Data tidak ditemukan atau bukan milik Anda.</h4>
          <a href='riwayat.php' class='btn btn-secondary'>Kembali</a></div>";
    exit;
}

// 2) BARU setelah $p ada, siapkan variabel untuk panel balasan
$complaintId = (int)$p['id'];
$viewerRole  = 'pelapor';
$actionUrl   = 'kirim_balasan.php';

$pageTitle = 'Detail Pengaduan';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="row">
  <div class="col-md-3 mb-3"><?php require __DIR__ . '/../includes/sidebar_pelapor.php'; ?></div>
  <div class="col-md-9">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-1"><?= htmlspecialchars($p['judul']) ?></h5>
        <p class="text-muted small mb-3">
          <?= htmlspecialchars($p['nomor_pengaduan']) ?> &middot;
          <?= htmlspecialchars($p['nama_kategori']) ?> &middot;
          <?= htmlspecialchars($p['tanggal']) ?>
        </p>
        <p><span class="badge bg-<?= $p['status']==='Baru'?'info':($p['status']==='Diproses'?'warning':'success') ?>"><?= htmlspecialchars($p['status']) ?></span></p>
        <hr>
        <p class="reply-body mb-0"><?= htmlspecialchars($p['isi']) ?></p>

        <?php
        $stmtA = $pdo->prepare("SELECT id, original_name FROM complaint_attachments WHERE complaint_id = :cid");
        $stmtA->execute([':cid' => $p['id']]);
        $attachments = $stmtA->fetchAll();
        ?>
        <?php if ($attachments): ?>
          <hr>
          <h6 class="mb-2">Foto Bukti</h6>
          <div class="row g-2 mb-3">
            <?php foreach ($attachments as $a): ?>
              <div class="col-4 col-md-3">
                <a href="lampiran.php?id=<?= (int)$a['id'] ?>" target="_blank" class="d-block">
                  <img src="lampiran.php?id=<?= (int)$a['id'] ?>" alt="<?= htmlspecialchars($a['original_name']) ?>"
                       class="img-thumbnail" style="max-height:120px; object-fit:cover; width:100%;">
                </a>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <a href="riwayat.php" class="btn btn-secondary">Kembali ke Riwayat</a>
      </div>
    </div>

    <?php // Panel Percakapan ?>
    <?php require __DIR__ . '/../includes/reply_panel.php'; ?>

    <?php // Timeline Riwayat Status ?>
    <?php $timeline = get_complaint_timeline($pdo, (int)$p['id']); ?>
    <div class="card mt-3">
      <div class="card-body">
        <h6 class="mb-3">Riwayat Status</h6>
        <?php if (!$timeline): ?>
          <p class="text-muted mb-0">Pengaduan baru dibuat, belum ada perubahan status.</p>
        <?php else: ?>
          <ul class="list-unstyled mb-0">
            <?php foreach ($timeline as $t): ?>
              <li class="mb-3 ps-3 border-start border-2">
                <div class="small text-muted"><?= htmlspecialchars($t['created_at']) ?></div>
                <div>
                  <?php if ($t['old_status']): ?>
                    <span class="badge bg-secondary"><?= htmlspecialchars($t['old_status']) ?></span>
                    &rarr;
                  <?php endif; ?>
                  <span class="badge bg-<?= $t['new_status']==='Baru'?'info':($t['new_status']==='Diproses'?'warning':'success') ?>">
                    <?= htmlspecialchars($t['new_status']) ?>
                  </span>
                </div>
                <?php if ($t['note']): ?>
                  <div class="small mt-1 fst-italic">"<?= htmlspecialchars($t['note']) ?>"</div>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
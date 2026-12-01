<?php
require_once __DIR__ . '/../../includes/auth_check.php';
require_role('admin');
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/complaint_helper.php';
require_once __DIR__ . '/../../includes/reply_helper.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT c.*, k.nama_kategori, u.nama AS nama_pelapor, u.username
    FROM complaints c
    JOIN categories k ON k.id = c.category_id
    JOIN users u ON u.id = c.user_id
    WHERE c.id = :id LIMIT 1
");
$stmt->execute([':id' => $id]);
$p = $stmt->fetch();

if (!$p) {
    http_response_code(404);
    echo "<div class='container my-5'><h4>Pengaduan tidak ditemukan.</h4>
          <a href='index.php' class='btn btn-secondary'>Kembali</a></div>";
    exit;
}

// Lampiran
$stmt = $pdo->prepare("SELECT id, original_name FROM complaint_attachments WHERE complaint_id = :cid");
$stmt->execute([':cid' => $p['id']]);
$attachments = $stmt->fetchAll();

// Timeline
$timeline = get_complaint_timeline($pdo, (int)$p['id']);

// Balasan (admin melihat semua, termasuk internal)
$replies = get_replies($pdo, (int)$p['id'], true);

$pageTitle = 'Detail Pengaduan';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="row">
  <div class="col-md-3 mb-3"><?php require __DIR__ . '/../../includes/sidebar_admin.php'; ?></div>
  <div class="col-md-9">
    <div class="card mb-3">
      <div class="card-body">
        <h5 class="mb-1"><?= htmlspecialchars($p['judul']) ?></h5>
        <p class="text-muted small mb-2">
          <?= htmlspecialchars($p['nomor_pengaduan']) ?> &middot;
          <?= htmlspecialchars($p['nama_kategori']) ?> &middot;
          <?= htmlspecialchars($p['tanggal']) ?>
        </p>
        <p class="mb-2">Pelapor: <strong><?= htmlspecialchars($p['nama_pelapor']) ?></strong>
           (<?= htmlspecialchars($p['username']) ?>)</p>
        <p>Status:
          <span class="badge bg-<?= $p['status']==='Baru'?'info':($p['status']==='Diproses'?'warning':'success') ?>">
            <?= htmlspecialchars($p['status']) ?>
          </span>
        </p>
        <hr>
        <p style="white-space:pre-wrap"><?= htmlspecialchars($p['isi']) ?></p>

        <?php if ($attachments): ?>
          <hr>
          <h6 class="mb-2">Foto Bukti</h6>
          <div class="row g-2">
            <?php foreach ($attachments as $a): ?>
              <div class="col-4 col-md-3">
                <a href="lampiran.php?id=<?= (int)$a['id'] ?>" target="_blank">
                  <img src="lampiran.php?id=<?= (int)$a['id'] ?>"
                       class="img-thumbnail" alt="<?= htmlspecialchars($a['original_name']) ?>"
                       style="max-height:120px; object-fit:cover;">
                </a>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Timeline -->
    <div class="card mb-3">
      <div class="card-body">
        <h6 class="mb-3">Timeline</h6>
        <?php if (!$timeline): ?>
          <p class="text-muted mb-0">Belum ada riwayat.</p>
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
                  <?php if ($t['changed_by_nama']): ?>
                    oleh <strong><?= htmlspecialchars($t['changed_by_nama']) ?></strong>
                    (<?= htmlspecialchars($t['changed_by_role']) ?>)
                  <?php endif; ?>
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

    <!-- Percakapan (read-only) -->
    <div class="card mb-3">
      <div class="card-body">
        <h6 class="mb-3">Percakapan</h6>
        <?php if (!$replies): ?>
          <p class="text-muted mb-0">Belum ada balasan.</p>
        <?php else: ?>
          <div class="d-flex flex-column gap-3">
            <?php foreach ($replies as $r): ?>
              <?php
                $isStaff = in_array($r['pengirim_role'], ['petugas', 'admin'], true);
                $isInternal = (int)$r['is_internal'] === 1;
                $bubbleClass = $isInternal ? 'is-internal' : ($isStaff ? 'is-staff' : 'is-reporter');
              ?>
              <div class="reply-bubble <?= $bubbleClass ?>">
                <div class="reply-meta">
                  <strong><?= htmlspecialchars($r['pengirim_nama']) ?></strong>
                  (<?= htmlspecialchars($r['pengirim_role']) ?>)
                  &middot; <?= htmlspecialchars($r['created_at']) ?>
                  <?php if ($isInternal): ?>
                    &middot; <span class="badge bg-warning text-dark">Internal</span>
                  <?php endif; ?>
                </div>
                <div class="reply-body"><?= htmlspecialchars($r['message']) ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <a href="index.php" class="btn btn-secondary">Kembali</a>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
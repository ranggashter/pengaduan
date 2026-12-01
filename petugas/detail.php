<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('petugas');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/complaint_helper.php';
require_once __DIR__ . '/../includes/reply_helper.php';

$id = (int)($_GET['id'] ?? 0);

// 1) Query dulu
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
    echo "<div class='container my-5'><h4>Data tidak ditemukan.</h4>
          <a href='pengaduan.php' class='btn btn-secondary'>Kembali</a></div>";
    exit;
}

// 2) Setelah $p ada, siapkan variabel
$complaintId = (int)$p['id'];
$viewerRole  = 'petugas';
$actionUrl   = 'kirim_balasan.php';

// Lampiran
$stmt = $pdo->prepare("SELECT id, original_name FROM complaint_attachments WHERE complaint_id = :cid");
$stmt->execute([':cid' => $complaintId]);
$attachments = $stmt->fetchAll();

$flashOk  = $_SESSION['flash_ok']  ?? ''; unset($_SESSION['flash_ok']);
$flashErr = $_SESSION['flash_err'] ?? ''; unset($_SESSION['flash_err']);

$pageTitle = 'Detail Pengaduan';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="row">
  <div class="col-md-3 mb-3"><?php require __DIR__ . '/../includes/sidebar_petugas.php'; ?></div>
  <div class="col-md-9">

    <?php if ($flashOk):  ?><div class="alert alert-success"><?= htmlspecialchars($flashOk) ?></div><?php endif; ?>
    <?php if ($flashErr): ?><div class="alert alert-danger"><?= htmlspecialchars($flashErr) ?></div><?php endif; ?>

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
        <p>Status saat ini:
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
                <a href="lampiran.php?id=<?= (int)$a['id'] ?>" target="_blank" class="d-block">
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

    <?php // Panel Percakapan ?>
    <?php require __DIR__ . '/../includes/reply_panel.php'; ?>

    <?php // Timeline (SATU kali saja) ?>
    <?php $timeline = get_complaint_timeline($pdo, $complaintId); ?>
    <div class="card mt-3">
      <div class="card-body">
        <h6 class="mb-3">Timeline Pengaduan</h6>
        <?php if (!$timeline): ?>
          <p class="text-muted mb-0">Belum ada riwayat perubahan status.</p>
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

    <?php // Form ubah status — BERSIH, tanpa timeline di dalamnya ?>
    <div class="card mt-3">
      <div class="card-body">
        <h6 class="mb-3">Ubah Status</h6>
        <form method="post" action="update_status.php">
          <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
          <div class="row g-2 align-items-end">
            <div class="col-auto">
              <label class="form-label small mb-1">Status baru</label>
              <select name="status" class="form-select" required>
                <?php foreach (['Baru','Diproses','Selesai'] as $s): ?>
                  <option value="<?= $s ?>" <?= $p['status']===$s?'selected':'' ?>><?= $s ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label small mb-1">Catatan (opsional)</label>
              <input type="text" name="note" class="form-control" maxlength="255"
                     placeholder="mis. Sudah diteruskan ke bagian sarana">
            </div>
            <div class="col-auto">
              <button class="btn btn-primary">Simpan</button>
              <a href="pengaduan.php" class="btn btn-secondary">Kembali</a>
            </div>
          </div>
        </form>
      </div>
    </div>

  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
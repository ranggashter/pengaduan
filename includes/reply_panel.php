<?php
/**
 * includes/reply_panel.php
 * Panel percakapan pengaduan.
 *
 * Variabel yang harus ada sebelum include:
 * - $pdo
 * - $complaintId (int)
 * - $viewerRole ('pelapor' | 'petugas')
 * - $actionUrl (string)  URL tujuan POST
 * - $baseUrl   (string)  URL dasar untuk link notifikasi (tidak dipakai di sini)
 */

$replies = get_replies($pdo, (int)$complaintId, $viewerRole === 'petugas');
$allowInternal = ($viewerRole === 'petugas');
$flashOk  = $_SESSION['flash_ok']  ?? ''; unset($_SESSION['flash_ok']);
$flashErr = $_SESSION['flash_err'] ?? ''; unset($_SESSION['flash_err']);
?>
<div class="card mt-3">
  <div class="card-body">
    <h6 class="section-title mb-3">Percakapan</h6>

    <?php if ($flashOk):  ?><div class="alert alert-success py-2"><?= htmlspecialchars($flashOk) ?></div><?php endif; ?>
    <?php if ($flashErr): ?><div class="alert alert-danger py-2"><?= htmlspecialchars($flashErr) ?></div><?php endif; ?>

    <?php if (!$replies): ?>
      <p class="text-muted mb-3">Belum ada balasan.</p>
    <?php else: ?>
      <div class="mb-3 d-flex flex-column gap-2">
        <?php foreach ($replies as $r): ?>
          <?php
            $isPetugas = $r['pengirim_role'] === 'petugas' || $r['pengirim_role'] === 'admin';
            $bubbleClass = $isPetugas ? 'is-staff' : 'is-reporter';
            if ((int)$r['is_internal'] === 1) $bubbleClass = 'is-internal';
          ?>
          <div class="reply-bubble <?= $bubbleClass ?>">
            <div class="reply-meta">
              <strong><?= htmlspecialchars($r['pengirim_nama']) ?></strong>
              <span>(<?= htmlspecialchars($r['pengirim_role']) ?>)</span>
              &middot; <?= htmlspecialchars($r['created_at']) ?>
              <?php if ((int)$r['is_internal'] === 1): ?>
                &middot; <span class="badge bg-warning">Internal</span>
              <?php endif; ?>
            </div>
            <div class="reply-body"><?= htmlspecialchars($r['message']) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars($actionUrl) ?>">
      <input type="hidden" name="id" value="<?= (int)$complaintId ?>">
      <div class="mb-2">
        <label class="form-label small mb-1">Tulis balasan</label>
        <textarea name="message" class="form-control" rows="3" maxlength="2000" required></textarea>
        <div class="form-text">Maksimal 2000 karakter.</div>
      </div>
      <?php if ($allowInternal): ?>
        <div class="form-check mb-2">
          <input type="checkbox" name="is_internal" value="1" class="form-check-input" id="is_internal">
          <label class="form-check-label small" for="is_internal">
            Catatan internal (tidak terlihat oleh pelapor)
          </label>
        </div>
      <?php endif; ?>
      <button class="btn btn-sm btn-primary">Kirim</button>
    </form>
  </div>
</div>
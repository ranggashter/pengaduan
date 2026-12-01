<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('pelapor');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/upload_helper.php';
require_once __DIR__ . '/../includes/notification_helper.php';
require_once __DIR__ . '/../includes/activity_logger.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tambah_pengaduan.php'); exit;
}

$uid        = (int)$_SESSION['user_id'];
$categoryId = (int)($_POST['category_id'] ?? 0);
$judul      = trim($_POST['judul'] ?? '');
$isi        = trim($_POST['isi'] ?? '');

$errors = [];

// Validasi kategori aktif
$stmt = $pdo->prepare("SELECT id FROM categories WHERE id = :id AND is_active = 1");
$stmt->execute([':id' => $categoryId]);
if (!$stmt->fetch()) $errors[] = 'Kategori tidak valid.';

if ($judul === '')           $errors[] = 'Judul wajib diisi.';
if (mb_strlen($judul) > 150) $errors[] = 'Judul maksimal 150 karakter.';
if ($isi === '')             $errors[] = 'Isi pengaduan wajib diisi.';

// Kumpulkan file yang diunggah
$files = [];
if (!empty($_FILES['foto']) && is_array($_FILES['foto']['name'])) {
    $count = count($_FILES['foto']['name']);
    $adaFile = false;
    for ($i = 0; $i < $count; $i++) {
        $f = [
            'name'     => $_FILES['foto']['name'][$i],
            'type'     => $_FILES['foto']['type'][$i],
            'tmp_name' => $_FILES['foto']['tmp_name'][$i],
            'error'    => $_FILES['foto']['error'][$i],
            'size'     => $_FILES['foto']['size'][$i],
        ];
        if ($f['error'] === UPLOAD_ERR_NO_FILE) continue;
        $adaFile = true;
        $err = validate_uploaded_file($f);
        if ($err) {
            $errors = array_merge($errors, $err);
        } else {
            $files[] = $f;
        }
    }
    if ($adaFile && count($files) > UPLOAD_MAX_FILES) {
        $errors[] = 'Maksimal 3 foto per pengaduan.';
    }
}

if ($errors) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_old']    = ['category_id'=>$categoryId, 'judul'=>$judul, 'isi'=>$isi];
    header('Location: tambah_pengaduan.php'); exit;
}

$savedPaths = [];   // untuk rollback jika transaksi DB gagal
try {
    $pdo->beginTransaction();

    // Generate nomor
    $tgl = date('Ymd');
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM complaints WHERE DATE(tanggal) = CURDATE() FOR UPDATE");
    $stmt->execute();
    $urut  = (int)$stmt->fetchColumn() + 1;
    $nomor = sprintf('PGD-%s-%04d', $tgl, $urut);

    // Fallback jika bentrok
    $attempt = 0;
    while ($attempt < 5) {
        $stmt = $pdo->prepare("SELECT 1 FROM complaints WHERE nomor_pengaduan = :n");
        $stmt->execute([':n' => $nomor]);
        if (!$stmt->fetch()) break;
        $urut++;
        $nomor = sprintf('PGD-%s-%04d', $tgl, $urut);
        $attempt++;
    }

    // Insert pengaduan
    $stmt = $pdo->prepare("
        INSERT INTO complaints (nomor_pengaduan, user_id, category_id, judul, isi)
        VALUES (:nomor, :uid, :cid, :judul, :isi)
    ");
    $stmt->execute([
        ':nomor' => $nomor, ':uid' => $uid, ':cid' => $categoryId,
        ':judul' => $judul, ':isi' => $isi,
    ]);
    $complaintId = (int)$pdo->lastInsertId();

    // Riwayat awal
    $stmt = $pdo->prepare("
        INSERT INTO complaint_history (complaint_id, old_status, new_status, changed_by, note)
        VALUES (:cid, NULL, 'Baru', :uid, 'Pengaduan dibuat')
    ");
    $stmt->execute([':cid' => $complaintId, ':uid' => $uid]);

    // Simpan file satu per satu
    $stmt = $pdo->prepare("
        INSERT INTO complaint_attachments
            (complaint_id, file_name, original_name, mime_type, file_size, uploaded_by)
        VALUES (:cid, :fn, :on, :mt, :fs, :ub)
    ");
    foreach ($files as $f) {
        $meta = save_uploaded_file($f, $complaintId, $uid);
        if (!$meta) continue;
        $savedPaths[] = __DIR__ . '/../uploads/complaints/' . $meta['file_name'];
        $stmt->execute([
            ':cid' => $meta['complaint_id'],
            ':fn'  => $meta['file_name'],
            ':on'  => $meta['original_name'],
            ':mt'  => $meta['mime_type'],
            ':fs'  => $meta['file_size'],
            ':ub'  => $meta['uploaded_by'],
        ]);
    }

    $pdo->commit();

    // Notifikasi petugas
    notify_role($pdo, 'petugas',
        'Pengaduan baru masuk',
        "Pengaduan {$nomor} ({$judul}) telah dikirim.",
        detail_link_for('petugas', $complaintId),
        $complaintId);

    log_activity($pdo, $uid, 'complaint.create', "Pengaduan #$complaintId nomor $nomor dibuat");

    $_SESSION['form_sukses'] = "Pengaduan berhasil dikirim. Nomor: {$nomor}";
    header('Location: /TUGAS_PAK_IBNU/pengaduan-sekolah/pelapor/dashboard.php');
    exit;

} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    // Hapus file yang sudah tersimpan
    foreach ($savedPaths as $path) {
        if (is_file($path)) @unlink($path);
    }
    $_SESSION['form_errors'] = ['Gagal menyimpan pengaduan: ' . $e->getMessage()];
    $_SESSION['form_old']    = ['category_id'=>$categoryId, 'judul'=>$judul, 'isi'=>$isi];
    header('Location: tambah_pengaduan.php');
    exit;
}
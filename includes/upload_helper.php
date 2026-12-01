<?php
/**
 * includes/upload_helper.php
 * Helper untuk validasi & simpan lampiran foto pengaduan.
 */

const UPLOAD_MAX_SIZE    = 2 * 1024 * 1024; // 2 MB
const UPLOAD_MAX_FILES   = 3;
const UPLOAD_ALLOWED_EXT = ['jpg', 'jpeg', 'png', 'webp'];
const UPLOAD_ALLOWED_MIME = ['image/jpeg', 'image/png', 'image/webp'];

/**
 * Validasi satu file upload. Return array error jika ada.
 */
function validate_uploaded_file(array $file): array
{
    $errors = [];

    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return []; // file opsional; kosong bukan error
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Gagal mengunggah file (kode ' . $file['error'] . ').';
        return $errors;
    }

    if ($file['size'] > UPLOAD_MAX_SIZE) {
        $errors[] = 'Ukuran file maksimal 2 MB.';
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, UPLOAD_ALLOWED_EXT, true)) {
        $errors[] = 'Format file harus JPG, JPEG, PNG, atau WEBP.';
    }

    // Validasi MIME asli file (bukan hanya dari browser)
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($file['tmp_name']);
    if (!in_array($mime, UPLOAD_ALLOWED_MIME, true)) {
        $errors[] = 'Isi file bukan gambar yang diizinkan.';
    }

    // Cek ekstensi & mime cocok
    if (in_array($ext, ['jpg', 'jpeg'], true) && $mime !== 'image/jpeg') {
        $errors[] = 'Ekstensi dan isi file tidak cocok.';
    }
    if ($ext === 'png'  && $mime !== 'image/png')  $errors[] = 'Ekstensi dan isi file tidak cocok.';
    if ($ext === 'webp' && $mime !== 'image/webp') $errors[] = 'Ekstensi dan isi file tidak cocok.';

    return $errors;
}

/**
 * Simpan file ke uploads/complaints/ dengan nama acak.
 * Return array metadata siap INSERT, atau null jika tidak ada file.
 */
function save_uploaded_file(array $file, int $complaintId, int $userId): ?array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $newName = bin2hex(random_bytes(16)) . '.' . $ext;

    $destDir = __DIR__ . '/../uploads/complaints/';
    if (!is_dir($destDir)) {
        mkdir($destDir, 0775, true);
    }
    $destPath = $destDir . $newName;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        throw new RuntimeException('Gagal memindahkan file ke folder uploads.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($destPath);

    return [
        'complaint_id'  => $complaintId,
        'file_name'     => $newName,
        'original_name' => $file['name'],
        'mime_type'     => $mime,
        'file_size'     => (int)$file['size'],
        'uploaded_by'   => $userId,
    ];
}
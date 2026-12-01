<?php
/**
 * includes/stats_helper.php
 * Helper query statistik dashboard.
 */

/**
 * Statistik pengaduan milik satu pelapor.
 * Return ['total','Baru','Diproses','Selesai'].
 */
function stats_pelapor(PDO $pdo, int $userId): array
{
    $s = ['total' => 0, 'Baru' => 0, 'Diproses' => 0, 'Selesai' => 0];
    $stmt = $pdo->prepare("
        SELECT status, COUNT(*) AS jml
        FROM complaints
        WHERE user_id = :uid
        GROUP BY status
    ");
    $stmt->execute([':uid' => $userId]);
    foreach ($stmt->fetchAll() as $r) {
        $s[$r['status']] = (int)$r['jml'];
        $s['total'] += (int)$r['jml'];
    }
    return $s;
}

/**
 * Statistik seluruh pengaduan (untuk Petugas & Admin).
 */
function stats_all_complaints(PDO $pdo): array
{
    $s = ['total' => 0, 'Baru' => 0, 'Diproses' => 0, 'Selesai' => 0];
    $rows = $pdo->query("SELECT status, COUNT(*) AS jml FROM complaints GROUP BY status")->fetchAll();
    foreach ($rows as $r) {
        $s[$r['status']] = (int)$r['jml'];
        $s['total'] += (int)$r['jml'];
    }
    return $s;
}

/**
 * Jumlah pengaduan per kategori (untuk Admin).
 * Return array [['nama_kategori','jml'], ...] urut terbanyak.
 */
function stats_per_category(PDO $pdo): array
{
    return $pdo->query("
        SELECT k.nama_kategori, COUNT(c.id) AS jml
        FROM categories k
        LEFT JOIN complaints c ON c.category_id = k.id
        GROUP BY k.id, k.nama_kategori
        ORDER BY jml DESC, k.nama_kategori ASC
    ")->fetchAll();
}

/**
 * Statistik akun per role (untuk Admin).
 */
function stats_users(PDO $pdo): array
{
    $s = ['total' => 0, 'pelapor' => 0, 'petugas' => 0, 'admin' => 0];
    $rows = $pdo->query("SELECT role, COUNT(*) AS jml FROM users GROUP BY role")->fetchAll();
    foreach ($rows as $r) {
        $s[$r['role']] = (int)$r['jml'];
        $s['total'] += (int)$r['jml'];
    }
    return $s;
}

/**
 * Tren bulanan pengaduan 6 bulan terakhir.
 * Return [['bulan'=>'2026-07','jml'=>5], ...] urut lama → baru.
 */
function stats_monthly_trend(PDO $pdo, int $months = 6): array
{
    $stmt = $pdo->prepare("
        SELECT DATE_FORMAT(tanggal, '%Y-%m') AS bulan, COUNT(*) AS jml
        FROM complaints
        WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL :m MONTH)
        GROUP BY bulan
        ORDER BY bulan ASC
    ");
    $stmt->bindValue(':m', $months, PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll();

    // Lengkapi bulan kosong
    $result = [];
    $byMonth = [];
    foreach ($rows as $r) $byMonth[$r['bulan']] = (int)$r['jml'];
    for ($i = $months - 1; $i >= 0; $i--) {
        $key = date('Y-m', strtotime("-{$i} month"));
        $result[] = ['bulan' => $key, 'jml' => $byMonth[$key] ?? 0];
    }
    return $result;
}
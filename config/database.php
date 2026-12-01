<?php
/**
 * config/database.php
 * Konfigurasi koneksi database menggunakan PDO.
 */

// Sesuaikan dengan konfigurasi lokal Anda
$DB_HOST = 'localhost';
$DB_NAME = 'pengaduan_sekolah';
$DB_USER = 'root';
$DB_PASS = '';          // XAMPP default: kosong. Laragon default: kosong.
$DB_CHARSET = 'utf8mb4';

$dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset={$DB_CHARSET}";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    // Jangan tampilkan detail error ke pengguna di produksi
    // Untuk pengembangan, boleh tampilkan singkat:
    die('Koneksi database gagal. Periksa konfigurasi.');
}
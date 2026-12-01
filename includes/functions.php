<?php
/**
 * includes/functions.php
 * Kumpulan fungsi bantu umum.
 */

/**
 * Bangun query string dengan mempertahankan parameter yang ada.
 * Parameter null/kosong diabaikan.
 */
function build_query(array $params, array $override = []): string
{
    $merged = array_merge($params, $override);
    $filtered = array_filter($merged, fn($v) => $v !== null && $v !== '');
    return $filtered ? ('?' . http_build_query($filtered)) : '';
}

/**
 * Hitung total halaman berdasarkan total data dan per halaman.
 */
function total_pages(int $total, int $perPage): int
{
    return max(1, (int)ceil($total / $perPage));
}

/**
 * Render navigasi pagination Bootstrap.
 *
 * @param string $baseUrl  URL halaman saat ini (tanpa query string)
 * @param array  $params   Parameter query string aktif (akan dipertahankan)
 * @param int    $page     Halaman aktif (1-based)
 * @param int    $total    Total halaman
 */
function render_pagination(string $baseUrl, array $params, int $page, int $total): void
{
    if ($total <= 1) return;

    $window = 2;
    $from = max(1, $page - $window);
    $to   = min($total, $page + $window);

    echo '<nav><ul class="pagination pagination-sm mb-0">';

    // Prev
    $prevDisabled = $page <= 1;
    echo '<li class="page-item ' . ($prevDisabled ? 'disabled' : '') . '">';
    $prevUrl = $baseUrl . build_query($params, ['page' => $page - 1]);
    echo '<a class="page-link" href="' . ($prevDisabled ? '#' : htmlspecialchars($prevUrl)) . '">&laquo;</a></li>';

    if ($from > 1) {
        echo '<li class="page-item"><a class="page-link" href="'
            . htmlspecialchars($baseUrl . build_query($params, ['page' => 1])) . '">1</a></li>';
        if ($from > 2) echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
    }

    for ($i = $from; $i <= $to; $i++) {
        $active = $i === $page ? 'active' : '';
        echo '<li class="page-item ' . $active . '"><a class="page-link" href="'
            . htmlspecialchars($baseUrl . build_query($params, ['page' => $i]))
            . '">' . $i . '</a></li>';
    }

    if ($to < $total) {
        if ($to < $total - 1) echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
        echo '<li class="page-item"><a class="page-link" href="'
            . htmlspecialchars($baseUrl . build_query($params, ['page' => $total]))
            . '">' . $total . '</a></li>';
    }

    // Next
    $nextDisabled = $page >= $total;
    echo '<li class="page-item ' . ($nextDisabled ? 'disabled' : '') . '">';
    $nextUrl = $baseUrl . build_query($params, ['page' => $page + 1]);
    echo '<a class="page-link" href="' . ($nextDisabled ? '#' : htmlspecialchars($nextUrl)) . '">&raquo;</a></li>';

    echo '</ul></nav>';
}

function app_base(): string
{
    // Cari segmen 'pengaduan-sekolah' dari DOCUMENT_ROOT ke path script
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    $pos = strpos($script, '/pengaduan-sekolah');
    if ($pos !== false) {
        $base = substr($script, 0, $pos + strlen('/pengaduan-sekolah'));
        return rtrim($base, '/');
    }
    return ''; // fallback root
}
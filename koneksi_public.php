<?php
/**
 * Koneksi read-only untuk halaman publik / API (tanpa session admin).
 */
$conn_public = @mysqli_connect('localhost', 'root', '', 'direktori');
if (!$conn_public) {
    $conn_public = null;
} else {
    mysqli_set_charset($conn_public, 'utf8mb4');
    require_once __DIR__ . '/includes/db_ensure_timestamps.php';
    db_ensure_perpustakaan_timestamps($conn_public);
}

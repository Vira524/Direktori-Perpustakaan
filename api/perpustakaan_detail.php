<?php
/**
 * JSON detail satu perpustakaan (publik, read-only).
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once dirname(__DIR__) . '/koneksi_public.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if (!$conn_public || $id <= 0) {
    echo json_encode(['ok' => false, 'error' => 'invalid_request'], JSON_UNESCAPED_UNICODE);
    exit;
}

$stmt = mysqli_prepare($conn_public, 'SELECT * FROM perpustakaan WHERE id_perpustakaan = ? LIMIT 1');
if (!$stmt) {
    echo json_encode(['ok' => false, 'error' => 'query_prepare_failed'], JSON_UNESCAPED_UNICODE);
    exit;
}

mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$row) {
    echo json_encode(['ok' => false, 'error' => 'not_found'], JSON_UNESCAPED_UNICODE);
    exit;
}

if (isset($row['gambar'])) {
    unset($row['gambar']);
}
$row['gambar_url'] = 'api/gambar_perpustakaan.php?id=' . $id;

$created_date = isset($row['created_date']) && trim((string) $row['created_date']) !== ''
    ? $row['created_date']
    : null;
$last_updated = isset($row['last_updated']) && trim((string) $row['last_updated']) !== ''
    ? $row['last_updated']
    : $created_date;

$row['created_date'] = $created_date;
$row['last_updated'] = $last_updated;

echo json_encode(['ok' => true, 'perpustakaan' => $row], JSON_UNESCAPED_UNICODE);

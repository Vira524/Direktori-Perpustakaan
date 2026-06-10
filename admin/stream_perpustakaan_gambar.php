<?php
session_start();
if (empty($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit;
}
require 'koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    http_response_code(404);
    exit;
}

$stmt = mysqli_prepare($conn, 'SELECT gambar FROM perpustakaan WHERE id_perpustakaan = ? LIMIT 1');
if (!$stmt) {
    http_response_code(404);
    exit;
}
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$row = $res ? mysqli_fetch_assoc($res) : null;
mysqli_stmt_close($stmt);

$blob = $row && isset($row['gambar']) ? $row['gambar'] : '';
if ($blob === null || $blob === '' || (is_string($blob) && strlen($blob) < 24)) {
    header('Location: ../assets/img/direktori/perpus_um.jpg');
    exit;
}

$sig = substr($blob, 0, 12);
if (strpos($sig, "\xFF\xD8\xFF") === 0) {
    header('Content-Type: image/jpeg');
} elseif (strpos($sig, "\x89PNG") === 0) {
    header('Content-Type: image/png');
} elseif (stripos($sig, 'GIF8') !== false) {
    header('Content-Type: image/gif');
} elseif (strpos($sig, 'RIFF') === 0 && strpos(substr($blob, 0, 16), 'WEBP') !== false) {
    header('Content-Type: image/webp');
} else {
    header('Content-Type: image/jpeg');
}
header('Cache-Control: private, max-age=3600');
echo $blob;

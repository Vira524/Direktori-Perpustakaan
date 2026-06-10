<?php
session_start();
if ($_SESSION) {
    if ($_SESSION['role'] == 'admin') {
    } else {
        header("location:../index.php");
        exit;
    }
} else {
    header('location:../index.php');
    exit;
}

$conn = mysqli_connect("localhost", "root", "", "direktori");

if (mysqli_connect_error()) {
    die("Koneksi ke database gagal : " . mysqli_connect_error());
}

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../includes/db_ensure_coords.php';
require_once __DIR__ . '/../includes/db_ensure_timestamps.php';
db_ensure_perpustakaan_coords($conn);
db_ensure_perpustakaan_timestamps($conn);
admin_set_display_name($conn);

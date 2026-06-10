<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "direktori");

$email = $_POST['email'] ?? '';
$password = md5($_POST['password'] ?? '');
$email = mysqli_real_escape_string($conn, $email);
$query = "SELECT * FROM admin WHERE email = '$email' AND password = '$password'";
$row = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($row);
$cek = mysqli_num_rows($row);

if ($cek > 0 && ($data['role'] ?? '') === 'admin') {
    $_SESSION['role'] = 'admin';
    $_SESSION['email'] = $data['email'];
    $_SESSION['admin_id'] = $data['id_admin'];
    $_SESSION['nama_admin'] = $data['nama_admin'];
    header('location:admin');
    exit;
}

$message = 'Username atau password salah!!!';
header('location:index.php?message=' . urlencode($message));
exit;

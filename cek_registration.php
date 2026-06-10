<?php
require "koneksi.php";

if (isset($_POST['btn-simpan'])){
  $nama_admin = $_POST['nama_admin'];
  $email = $_POST['email'];
  $password = md5($_POST['password']);
  $role = $_POST['role'];

  $q="INSERT INTO admin (nama_admin, email, password, role) VALUES ('$nama_admin', '$email', '$password', '$role')";
  //print_r($q);
  //exit;
  if ($koneksi->query($q)) {
    echo '<script type="text/javascript">
            alert ("Data Registrasi Berhasil Disimpan");
            window.location="index.php";
          </script>';
  }else{
    echo $koneksi->error;
  };
}


?>

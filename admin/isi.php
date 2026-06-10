<?php

$admin = $_GET['admin'];
$aksi = $_GET['aksi'];

if ($admin == "transaksi") {
    if ($aksi == ""){
        include "admin/transaksi/transaksi.php";
    }
    if ($aksi == "tambah"){
        include "admin/transaksi/tambah.php";
    }
    if ($aksi == "edit"){
        include "admin/transaksi/edit.php";
    }
    if ($aksi == "delete"){
        include "admin/transaksi/delete.php";
    }
}

if ($admin == "detailtransaksi") {
    if ($aksi == ""){
        include "admin/detailtransaksi/detailtransaksi.php";
    }
    if ($aksi == "tambah"){
        include "admin/detailtransaksi/tambah.php";
    }
    if ($aksi == "edit"){
        include "admin/detailtransaksi/edit.php";
    }
    if ($aksi == "delete"){
        include "admin/detailtransaksi/delete.php";
    }
}

if ($admin == "paket") {
    if ($aksi == ""){
        include "admin/paket/paket.php";
    }
    if ($aksi == "tambah"){
        include "admin/paket/tambah.php";
    }
    if ($aksi == "edit"){
        include "admin/paket/edit.php";
    }
    if ($aksi == "delete"){
        include "admin/paket/delete.php";
    }
}

if ($admin == "outlet") {
    if ($aksi == ""){
        include "admin/outlet/outlet.php";
    }
    if ($aksi == "tambah"){
        include "admin/outlet/tambah.php";
    }
    if ($aksi == "edit"){
        include "admin/outlet/edit.php";
    }
    if ($aksi == "delete"){
        include "admin/outlet/delete.php";
    }
}

if ($admin == "member") {
    if ($aksi == ""){
        include "admin/member/member.php";
    }
    if ($aksi == "tambah"){
        include "admin/member/tambah.php";
    }
    if ($aksi == "edit"){
        include "admin/member/edit.php";
    }
    if ($aksi == "delete"){
        include "admin/member/delete.php";
    }
}

if ($admin == "user") {
    if ($aksi == ""){
        include "admin/user/user.php";
    }
    if ($aksi == "tambah"){
        include "admin/user/tambah.php";
    }
    if ($aksi == "edit"){
        include "admin/user/edit.php";
    }
    if ($aksi == "delete"){
        include "admin/user/delete.php";
    }
}

if ($admin == "") {
    include "../home.php";
}

?>
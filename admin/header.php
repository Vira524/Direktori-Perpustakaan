<?php
  error_reporting(E_ALL^(E_NOTICE | E_WARNING));
  include "koneksi.php";
  if (!function_exists('e')) {
    function e($value) {
      return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
  }
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Direktori Perpustakaan se-Kota Malang</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
  <!-- Font Awesome (CDN — file font lokal tidak tersedia) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
  <link rel="stylesheet" href="plugins/datatables/dataTables.bootstrap.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
  <style>
    .content-wrapper {
      overflow-x: hidden;
    }
    .box-body {
      overflow: visible;
    }
    .box-body .table-responsive {
      width: 100%;
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
      margin-bottom: 0;
    }
    .box-body .dataTables_wrapper {
      width: 100%;
      clear: both;
      position: relative;
      overflow: visible;
    }
    .box-body .dataTables_wrapper .admin-dt-top,
    .box-body .dataTables_wrapper .admin-dt-bottom {
      margin-left: 0;
      margin-right: 0;
      clear: both;
    }
    .box-body .dataTables_wrapper .admin-dt-top {
      margin-bottom: 10px;
    }
    .box-body .dataTables_wrapper .admin-dt-bottom {
      margin-top: 12px;
      padding-top: 10px;
      border-top: 1px solid #eee;
    }
    .box-body .dataTables_wrapper .dataTables_info {
      float: none;
      padding-top: 8px;
      white-space: normal;
      line-height: 1.5;
    }
    .box-body .dataTables_wrapper .dataTables_paginate {
      float: none;
      text-align: right;
      margin: 0;
      padding-top: 4px;
    }
    .box-body .dataTables_wrapper .dataTables_paginate ul.pagination {
      margin: 0;
      justify-content: flex-end;
      flex-wrap: wrap;
    }
    table.dataTable {
      width: 100% !important;
      margin: 0 !important;
    }
    .box-body .dataTables_wrapper .dataTables_scroll {
      clear: both;
      margin-bottom: 0;
    }
    table.dataTable.admin-table-wide {
      min-width: 1600px;
    }
    table.dataTable th,
    table.dataTable td {
      vertical-align: top !important;
      white-space: nowrap;
      min-width: 88px;
      max-width: 280px;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    table.dataTable th:nth-child(2),
    table.dataTable td:nth-child(2) {
      min-width: 96px;
    }
    table.dataTable th:last-child,
    table.dataTable td:last-child {
      min-width: 140px;
      white-space: normal;
    }
    .admin-thumb {
      max-height: 56px;
      max-width: 86px;
      object-fit: cover;
      border: 1px solid #ddd;
      border-radius: 4px;
      background: #f7f7f7;
    }
    .form-button-action {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
    }
    .sidebar-menu > li > a > .fa {
      width: 20px;
      text-align: center;
      margin-right: 8px;
    }
    @media (max-width: 767px) {
      .content-wrapper,
      .right-side,
      .main-footer {
        margin-left: 0 !important;
      }
      .main-header .logo,
      .main-header .navbar {
        width: 100%;
        float: none;
      }
      .box-header .box-title {
        font-size: 18px;
      }
      .content-header > .breadcrumb {
        display: none;
      }
      .box-body .dataTables_wrapper .admin-dt-bottom [class*="col-"] {
        text-align: center !important;
        margin-bottom: 8px;
      }
      .box-body .dataTables_wrapper .dataTables_info,
      .box-body .dataTables_wrapper .dataTables_paginate {
        text-align: center;
      }
      .box-body .dataTables_wrapper .dataTables_paginate ul.pagination {
        justify-content: center;
      }
    }
  </style>
</head>
<body class="hold-transition skin-blue sidebar-mini">
<script>
(function () {
  if (window.top === window.self) return;
  try {
    window.top.location.replace(window.location.href);
  } catch (e) {}
  document.addEventListener(
    'click',
    function (e) {
      var a = e.target.closest('a[href]');
      if (!a) return;
      var h = (a.getAttribute('href') || '').trim();
      if (!h || h.indexOf('javascript:') === 0 || h === '#') return;
      if (a.getAttribute('target') === '_blank') return;
      if (a.hasAttribute('download')) return;
      a.setAttribute('target', '_top');
    },
    true
  );
})();
</script>
<!-- Site wrapper -->
<div class="wrapper">

<header class="main-header">
    <!-- Logo -->
    <a href="#" class="logo">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <span class="logo-mini"><b>A</b>LT</span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg"><b>Direktori Perpustakaan</b></span>
    </a>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </a>
      

      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          <!-- User Account: style can be found in dropdown.less -->
          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <img src="dist/img/direktori.png" class="user-image" alt="User Image">
              <span class="hidden-xs">Hai <?php echo $nama ?></span>
            </a>
            <ul class="dropdown-menu">
              <!-- User image -->
              <li class="user-header">
                <img src="dist/img/user.jpg" class="img-circle" alt="User Image">

                <p>
                  Direktori Perpustakaan se-Kota Malang
                  <small><?php echo $nama ?></small>
                </p>
              </li>
            </ul>
          </li>
          <!-- Control Sidebar Toggle Button -->
        </ul>
      </div>
    </nav>
  </header>
  <?php include "menu.php"; ?>

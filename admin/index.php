<?php
$title = 'Selamat Datang di Direktori Perpustakaan se-Kota Malang';
require 'koneksi.php';
require 'header.php';

setlocale(LC_ALL, 'id_id');
setlocale(LC_TIME, 'id_ID.utf8');


  $sql =$conn->query("select * from jenis");

  $jenis = $sql->num_rows;

  $sql2 =$conn->query("select * from kecamatan");

  $kecamatan = $sql2->num_rows;

  $sql3 =$conn->query("select * from kelurahan");

  $kelurahan = $sql3->num_rows;

  $sql4 =$conn->query("select * from perpustakaan");

  $perpustakaan = $sql4->num_rows;
?>
 <div class="content-wrapper">
    <section class="content-header">
    <section class="content-header">
      <h1>
        Total Jumlah Data
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i>Dashboard</a></li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <!-- Small boxes (Stat box) -->
      <div class="row">
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
            <div class="inner">
              <h3><?php echo $jenis; ?></h3>

              <p>Jenis</p>
            </div>
            <div class="icon">
              <i class="fa fa-tags"></i>
            </div>
            <a href="jenis.php" class="small-box-footer">Info lainnya <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-yellow">
            <div class="inner">
              <h3><?php echo $kecamatan; ?><sup style="font-size: 20px"></sup></h3>

              <p>Kecamatan</p>
            </div>
            <div class="icon">
              <i class="fa fa-map"></i>
            </div>
            <a href="kecamatan.php" class="small-box-footer">Info lainnya <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
              <h3><?php echo $kelurahan; ?></h3>

              <p>Kelurahan</p>
            </div>
            <div class="icon">
              <i class="fa fa-map-marker"></i>
            </div>
            <a href="kelurahan.php" class="small-box-footer">Info lainnya <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-green">
            <div class="inner">
              <h3><?php echo $perpustakaan; ?></h3>

              <p>Perpustakaan</p>
            </div>
            <div class="icon">
              <i class="fa fa-university"></i>
            </div>
            <a href="perpustakaan.php" class="small-box-footer">Info lainnya <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- ./col -->
      </div>
    </div>

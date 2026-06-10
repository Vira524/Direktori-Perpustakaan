<!-- Left side column. contains the sidebar -->
<?php
$current_admin_page = basename($_SERVER['PHP_SELF'] ?? '');
function admin_menu_active($pages)
{
    global $current_admin_page;
    $pages = (array) $pages;
    return in_array($current_admin_page, $pages, true) ? ' class="active"' : '';
}
?>
<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel">
        <div class="pull-left image">
          <img src="dist/img/direktori.png" class="img-circle" alt="User Image">
        </div>
        <div class="pull-left info">
          <p>Admin</p>
          <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
        </div>
      </div>
      <!-- /.search form -->
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu">
        <li class="header">MENU</li>
        <li<?= admin_menu_active('index.php'); ?>><a href="index.php"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a></li>
        <li<?= admin_menu_active(['jenis.php', 'tambah_jenis.php', 'edit_jenis.php']); ?>><a href="jenis.php"><i class="fa fa-tags"></i> <span>Jenis</span></a></li>
        <li<?= admin_menu_active(['kecamatan.php', 'tambah_kecamatan.php', 'edit_kecamatan.php']); ?>><a href="kecamatan.php"><i class="fa fa-map"></i> <span>Kecamatan</span></a></li>
        <li<?= admin_menu_active(['kelurahan.php', 'tambah_kelurahan.php', 'edit_kelurahan.php']); ?>><a href="kelurahan.php"><i class="fa fa-map-marker"></i> <span>Kelurahan</span></a></li>
        <li<?= admin_menu_active(['perpustakaan.php', 'tambah_perpustakaan.php', 'edit_perpustakaan.php']); ?>><a href="perpustakaan.php"><i class="fa fa-university"></i> <span>Perpustakaan</span></a></li>
        <li<?= admin_menu_active(['admin.php', 'tambah_admin.php', 'edit_admin.php']); ?>><a href="admin.php"><i class="fa fa-user"></i> <span>Admin</span></a></li>
        <li class="header"></li>
        <li>
          <div class="center p-20">
            <a href="logout.php" class="btn btn-primary btn-block waves-light" style="margin-bottom:10px"><i class="fa fa-sign-out"></i> Logout</a>
          </div>
        </li>
      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>

  <!-- =============================================== -->



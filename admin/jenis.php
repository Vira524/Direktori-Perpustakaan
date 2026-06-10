<?php
$title = 'Data Jenis';
require 'koneksi.php';

$query = 'SELECT * FROM jenis';
$data = mysqli_query($conn, $query);

require 'header.php';
?>

<div class="content-wrapper">
    <section class="content-header">
    <div class="box">
            <div class="box-header">
              <h3 class="box-title">Data Jenis Perpustakaan</h3>
            </div>
            <?php admin_render_flash(); ?>
            <!-- /.box-header -->
            <div class="box-body">
              <a href="tambah_jenis.php" class="btn btn-info" style="margin-bottom:10px" title=""><i class="fa fa-plus"></i>Tambah</a>
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th style="width: 8%">Gambar</th>
                                    <th style="width: 18%">Jenis Perpustakaan</th>
                                    <th style="width: 30%">Deskripsi</th>
                                    <th style="width: 8%">Total</th>
                                    <th style="width: 15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                if (mysqli_num_rows($data) > 0) {
                                    while ($jns = mysqli_fetch_assoc($data)) {
                                ?>

                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><img class="admin-thumb" src="stream_jenis_gambar.php?id=<?= (int) $jns['id_jenis']; ?>" alt="Gambar <?= e($jns['jenis_perpustakaan']); ?>" onerror="this.onerror=null;this.src='../assets/img/logo/logo_direktori.png';"></td>
                                            <td><?= e($jns['jenis_perpustakaan']); ?></td>
                                            <td><?= e($jns['deskripsi_jenis']); ?></td>
                                            <td><?= e($jns['total']); ?></td>
                                            <td>
                                                <div class="form-button-action">
                                                    <a href="edit_jenis.php?id=<?= $jns['id_jenis']; ?>" class="btn btn-success" title=""><i class="fa fa-edit"></i>Edit</a>
                                                    <a href="hapus_jenis.php?id=<?= $jns['id_jenis']; ?>" onclick="return confirm('Yakin hapus data?');" class="btn btn-danger" title=""><i class="fa fa-trash"></i>Hapus</a>     
                                                </div>
                                            </td>
                                        </tr>
                                <?php }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

</div>
</div>
<?php
require 'footer.php';
?>

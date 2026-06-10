<?php
$title = 'Data Kecamatan';
require 'koneksi.php';

admin_sync_location_totals($conn);
$query = 'SELECT * FROM kecamatan ORDER BY nama_kecamatan ASC';
$data = mysqli_query($conn, $query);

require 'header.php';
?>

<div class="content-wrapper">
    <section class="content-header">
    <div class="box">
            <div class="box-header">
              <h3 class="box-title">Data Kecamatan</h3>
            </div>
            <?php admin_render_flash(); ?>
            <!-- /.box-header -->
            <div class="box-body">
              <a href="tambah_kecamatan.php" class="btn btn-info" style="margin-bottom:10px" title=""><i class="fa fa-plus"></i>Tambah</a>
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th style="width: 25%">Nama Kecamatan</th>
                                    <th style="width: 15%">Total Kelurahan</th>
                                    <th style="width: 15%">Total Perpustakaan</th>
                                    <th style="width: 15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                if (mysqli_num_rows($data) > 0) {
                                    while ($kec = mysqli_fetch_assoc($data)) {
                                ?>

                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= e($kec['nama_kecamatan']); ?></td>
                                            <td><?= e($kec['total_kelurahan']); ?></td>
                                            <td><?= e($kec['total_perpustakaan']); ?></td>
                                            <td>
                                                <div class="form-button-action">
                                                    <a href="edit_kecamatan.php?id=<?= $kec['id_kecamatan']; ?>" class="btn btn-success" title=""><i class="fa fa-edit"></i>Edit</a>
                                                    <a href="hapus_kecamatan.php?id=<?= $kec['id_kecamatan']; ?>" onclick="return confirm('Yakin hapus data?');" class="btn btn-danger" title=""><i class="fa fa-trash"></i>Hapus</a>     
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

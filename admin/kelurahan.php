<?php
$title = 'Data Kelurahan';
require 'koneksi.php';

admin_sync_location_totals($conn);
$query = 'SELECT kl.*, k.nama_kecamatan FROM kelurahan kl INNER JOIN kecamatan k ON k.id_kecamatan = kl.id_kecamatan ORDER BY k.nama_kecamatan ASC, kl.nama_kelurahan ASC';
$data = mysqli_query($conn, $query);

require 'header.php';
?>

<div class="content-wrapper">
    <section class="content-header">
    <div class="box">
            <div class="box-header">
              <h3 class="box-title">Data Kelurahan</h3>
            </div>
            <?php admin_render_flash(); ?>
            <!-- /.box-header -->
            <div class="box-body">
              <a href="tambah_kelurahan.php" class="btn btn-info" style="margin-bottom:10px" title=""><i class="fa fa-plus"></i>Tambah</a>
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th style="width: 25%">Nama Kelurahan</th>
                                    <th style="width: 20%">Kecamatan</th>
                                    <th style="width: 15%">Total Perpustakaan</th>                                    <th style="width: 15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                if (mysqli_num_rows($data) > 0) {
                                    while ($kel = mysqli_fetch_assoc($data)) {
                                ?>

                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= e($kel['nama_kelurahan']); ?></td>
                                            <td><?= e($kel['nama_kecamatan']); ?></td>
                                            <td><?= e($kel['total_perpustakaan']); ?></td>
                                            <td>
                                                <div class="form-button-action">
                                                    <a href="edit_kelurahan.php?id=<?= $kel['id_kelurahan']; ?>" class="btn btn-success" title=""><i class="fa fa-edit"></i>Edit</a>
                                                    <a href="hapus_kelurahan.php?id=<?= $kel['id_kelurahan']; ?>" onclick="return confirm('Yakin hapus data?');" class="btn btn-danger" title=""><i class="fa fa-trash"></i>Hapus</a>     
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

<?php
$title = 'Data Admin';
require 'koneksi.php';

$data = mysqli_query($conn, 'SELECT * FROM admin ORDER BY role desc');

require 'header.php';
?>

<div class="content-wrapper">
    <section class="content-header">
    <div class="box">
            <div class="box-header">
              <h3 class="box-title">Data Admin</h3>
            </div>
        <?php admin_render_flash(); ?>
            <!-- /.box-header -->
            <div class="box-body">
              <a href="tambah_admin.php" class="btn btn-info" style="margin-bottom:10px" title=""><i class="fa fa-plus"></i>Tambah</a>
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                                <tr>
                                    <th style="width: 7%;">#</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th style="width: 20%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                if (mysqli_num_rows($data) > 0) {
                                    while ($admin = mysqli_fetch_assoc($data)) {
                                ?>

                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= $admin['nama_admin']; ?></td>
                                            <td><?= $admin['email']; ?></td>
                                            <td><?= $admin['role']; ?></td>
                                            <!-- <td><?php if ($admin['role'] == 'L') {
                                                            echo "Admin";
                                                        } else {
                                                            echo "Admin";
                                                        } ?>
                                            </td> -->
                                            <td>
                                            <div class="form-button-action">
                                                    <a href="edit_admin.php?id=<?= $admin['id_admin']; ?>" class="btn btn-success" title=""><i class="fa fa-edit"></i>Edit</a>
                                                    <a href="hapus_admin.php?id=<?= $admin['id_admin']; ?>" onclick="return confirm('Yakin hapus data?');" class="btn btn-danger" title=""><i class="fa fa-trash"></i>Hapus</a>     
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
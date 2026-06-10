<?php
$title = 'Edit Data Kecamatan';
require 'koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header('location: kecamatan.php');
    exit;
}
if (isset($_POST['btn-simpan'])) {
    $kecamatan = admin_post_str('kecamatan');
    $total_kelurahan = (int) admin_post_str('total_kelurahan');

    $err = admin_validate_required(['Nama kecamatan' => $kecamatan]);
    if ($err) {
        admin_redirect('edit_kecamatan.php?id=' . $id, $err, true);
    }

    $kecamatan = admin_escape($conn, $kecamatan);
    $query = "UPDATE kecamatan SET nama_kecamatan = '$kecamatan', total_kelurahan = '$total_kelurahan' WHERE id_kecamatan = $id";
    $update = admin_query($conn, $query);
    if (!$update['ok']) {
        admin_redirect('edit_kecamatan.php?id=' . $id, 'Gagal mengubah data: ' . $update['error'], true);
    }

    admin_sync_location_totals($conn);
    admin_redirect('kecamatan.php', 'Berhasil mengubah data kecamatan');
}

admin_sync_location_totals($conn);
$query = "SELECT * FROM kecamatan WHERE id_kecamatan = $id";
$queryedit = mysqli_query($conn, $query);

require 'header.php';
?>
<div class="content-wrapper">
    <section class="content-header">
    <div class="box">
            <div class="box-header">
              <h3 class="box-title"> Edit Data Kecamatan</h3>
            </div>
            <?php admin_render_flash(); ?>
                    <?php while ($edit = mysqli_fetch_assoc($queryedit)) { ?>
                        <form method="POST">
                            <div class="box-body">
                                <div class="form-group">
                                    <label for="largeInput">Nama Kecamatan</label>
                                    <input type="text" name="kecamatan" class="form-control form-control" id="defaultInput" value="<?= $edit['nama_kecamatan']; ?>" placeholder="Nama Kecamatan...">
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Total Kelurahan</label>
                                    <input type="text" name="total_kelurahan" class="form-control form-control" id="defaultInput" value="<?= $edit['total_kelurahan']; ?>" placeholder="Total Kelurahan...">
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Total Perpustakaan</label>
                                    <input type="text" class="form-control" value="<?= (int) $edit['total_perpustakaan']; ?>" readonly>
                                    <p class="help-block">Dihitung otomatis dari data perpustakaan yang memiliki kecamatan yang sama.</p>
                                </div>
                                <div class="card-action">
                                    <button type="submit" name="btn-simpan" class="btn btn-success">Submit</button>
                                    <!-- <button class="btn btn-danger">Cancel</button> -->
                                    <a href="javascript:void(0)" onclick="window.history.back();" class="btn btn-danger">Batal</a>
                                </div>
                        </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php } ?>
<?php require 'footer.php'; ?>

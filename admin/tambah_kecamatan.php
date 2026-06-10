<?php
$title = 'Tambah Data Kecamatan';
require 'koneksi.php';

if (isset($_POST['btn-simpan'])) {
    $kecamatan = admin_post_str('nama_kecamatan');
    $total_kelurahan = (int) admin_post_str('total_kelurahan');

    $err = admin_validate_required(['Nama kecamatan' => $kecamatan]);
    if ($err) {
        admin_redirect('tambah_kecamatan.php', $err, true);
    }

    $kecamatan = admin_escape($conn, $kecamatan);
    $query = "INSERT INTO kecamatan (nama_kecamatan, total_kelurahan, total_perpustakaan) VALUES ('$kecamatan', '$total_kelurahan', 0)";
    $insert = admin_query($conn, $query);
    if (!$insert['ok']) {
        admin_redirect('tambah_kecamatan.php', 'Gagal menambahkan data: ' . $insert['error'], true);
    }

    admin_sync_location_totals($conn);
    admin_redirect('kecamatan.php', 'Berhasil menambahkan data kecamatan');
}

require 'header.php';
?>
<div class="content-wrapper">
    <section class="content-header">
        <div class="box">
            <div class="box-header">
              <h3 class="box-title"> Tambah Data Kecamatan</h3>
            </div>
            <?php admin_render_flash(); ?>
            <!-- form start -->
                    <form action="" method="POST">
                        <div class="box-body">
                            <div class="form-group">
                                <label for="largeInput">Nama Kecamatan</label>
                                <input type="text" name="nama_kecamatan" class="form-control form-control" id="defaultInput" placeholder="Nama Kecamatan...">
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Total Kelurahan</label>
                                <input type="text" name="total_kelurahan" class="form-control form-control" id="defaultInput" placeholder="Total Kelurahan...">
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Total Perpustakaan</label>
                                <input type="text" class="form-control" value="0" readonly>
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
<?php require 'footer.php'; ?>
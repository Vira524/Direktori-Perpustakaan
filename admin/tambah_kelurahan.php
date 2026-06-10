<?php
$title = 'Tambah Data Kelurahan';
require 'koneksi.php';

$kecamatan_list = mysqli_query($conn, 'SELECT id_kecamatan, nama_kecamatan FROM kecamatan ORDER BY nama_kecamatan ASC');

if (isset($_POST['btn-simpan'])) {
    $kelurahan = admin_post_str('kelurahan');
    $id_kecamatan = (int) admin_post_str('id_kecamatan');

    $err = admin_validate_required([
        'Nama kelurahan' => $kelurahan,
        'Kecamatan' => $id_kecamatan > 0 ? (string) $id_kecamatan : '',
    ]);
    if ($err) {
        admin_redirect('tambah_kelurahan.php', $err, true);
    }

    $kelurahan = admin_escape($conn, $kelurahan);
    $query = "INSERT INTO kelurahan (nama_kelurahan, id_kecamatan, total_perpustakaan) VALUES ('$kelurahan', '$id_kecamatan', 0)";
    $insert = admin_query($conn, $query);
    if (!$insert['ok']) {
        admin_redirect('tambah_kelurahan.php', 'Gagal menambahkan data: ' . $insert['error'], true);
    }

    admin_sync_location_totals($conn);
    admin_redirect('kelurahan.php', 'Berhasil menambahkan data kelurahan');
}

require 'header.php';
?>
<div class="content-wrapper">
    <section class="content-header">
        <div class="box">
            <div class="box-header">
              <h3 class="box-title"> Tambah Data Kelurahan</h3>
            </div>
            <?php admin_render_flash(); ?>
                    <form action="" method="POST">
                        <div class="box-body">
                            <div class="form-group">
                                <label for="id_kecamatan">Kecamatan</label>
                                <select name="id_kecamatan" id="id_kecamatan" class="form-control" required>
                                    <option value="">Pilih Kecamatan</option>
                                    <?php while ($kec = mysqli_fetch_assoc($kecamatan_list)) { ?>
                                        <option value="<?= (int) $kec['id_kecamatan']; ?>"><?= e($kec['nama_kecamatan']); ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Nama Kelurahan</label>
                                <input type="text" name="kelurahan" class="form-control form-control" id="defaultInput" placeholder="Nama Kelurahan..." required>
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Total Perpustakaan</label>
                                <input type="text" class="form-control" value="0" readonly>
                                <p class="help-block">Dihitung otomatis dari data perpustakaan yang memiliki kelurahan dan kecamatan yang sama.</p>
                            </div>
                            <div class="card-action">
                                <button type="submit" name="btn-simpan" class="btn btn-success">Submit</button>
                                <a href="javascript:void(0)" onclick="window.history.back();" class="btn btn-danger">Batal</a>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require 'footer.php'; ?>

<?php
$title = 'Tambah Data Jenis Perpustakaan';
require 'koneksi.php';

if (isset($_POST['btn-simpan'])) {
    $jenis_perpustakaan = admin_post_str('jenis_perpustakaan');
    $deskripsi_jenis = admin_post_str('deskripsi_jenis');
    $total = admin_post_str('total');

    $err = admin_validate_required([
        'Jenis perpustakaan' => $jenis_perpustakaan,
        'Deskripsi jenis' => $deskripsi_jenis,
        'Total' => $total,
    ]);
    if ($err) {
        admin_redirect('tambah_jenis.php', $err, true);
    }

    $jenis_perpustakaan = admin_escape($conn, $jenis_perpustakaan);
    $deskripsi_jenis = admin_escape($conn, $deskripsi_jenis);
    $total = admin_escape($conn, $total);
    $query = "INSERT INTO jenis (gambar, jenis_perpustakaan, deskripsi_jenis, total) VALUES ('', '$jenis_perpustakaan', '$deskripsi_jenis', '$total')";
    $insert = admin_query($conn, $query);
    if (!$insert['ok']) {
        admin_redirect('tambah_jenis.php', 'Gagal menambahkan data: ' . $insert['error'], true);
    }

    $newId = (int) mysqli_insert_id($conn);
    if (!empty($_FILES['gambar']['tmp_name']) && is_uploaded_file($_FILES['gambar']['tmp_name'])) {
        $bin = file_get_contents($_FILES['gambar']['tmp_name']);
        $img = admin_update_blob($conn, 'jenis', 'id_jenis', $newId, 'gambar', $bin);
        if (!$img['ok']) {
            admin_redirect('jenis.php', 'Data tersimpan, tetapi gambar gagal diunggah: ' . $img['error'], true);
        }
    }

    admin_redirect('jenis.php', 'Berhasil menambahkan data jenis');
}

require 'header.php';
?>
<div class="content-wrapper">
    <section class="content-header">
        <div class="box">
            <div class="box-header">
              <h3 class="box-title"> Tambah Data Jenis</h3>
            </div>
            <?php admin_render_flash(); ?>
            <!-- form start -->
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="box-body">
                            <div class="form-group">
                                <label for="gambar_jenis">Gambar</label>
                                <input type="file" name="gambar" id="gambar_jenis" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Jenis Perpustakaan</label>
                                <input type="text" name="jenis_perpustakaan" class="form-control form-control" id="defaultInput" placeholder="Jenis Perpustakaan...">
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Deskripsi Jenis</label>
                                <input type="text" name="deskripsi_jenis" class="form-control form-control" id="defaultInput" placeholder="Deskripsi Jenis...">
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Total</label>
                                <input type="text" name="total" class="form-control form-control" id="defaultInput" placeholder="Total...">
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
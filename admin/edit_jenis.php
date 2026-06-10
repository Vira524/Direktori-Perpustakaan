<?php
$title = 'Edit Jenis';
require 'koneksi.php';

$id = admin_get_int('id');
if ($id <= 0) {
    admin_redirect('jenis.php', 'ID tidak valid.', true);
}

$query = "SELECT * FROM jenis WHERE id_jenis = $id";
$queryedit = mysqli_query($conn, $query);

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
        admin_redirect('edit_jenis.php?id=' . $id, $err, true);
    }

    $jenis_perpustakaan = admin_escape($conn, $jenis_perpustakaan);
    $deskripsi_jenis = admin_escape($conn, $deskripsi_jenis);
    $total = admin_escape($conn, $total);
    $query = "UPDATE jenis SET jenis_perpustakaan = '$jenis_perpustakaan', deskripsi_jenis = '$deskripsi_jenis', total = '$total' WHERE id_jenis = $id";
    $update = admin_query($conn, $query);
    if (!$update['ok']) {
        admin_redirect('edit_jenis.php?id=' . $id, 'Gagal mengubah data: ' . $update['error'], true);
    }

    if (!empty($_FILES['gambar']['tmp_name']) && is_uploaded_file($_FILES['gambar']['tmp_name'])) {
        $bin = file_get_contents($_FILES['gambar']['tmp_name']);
        $img = admin_update_blob($conn, 'jenis', 'id_jenis', $id, 'gambar', $bin);
        if (!$img['ok']) {
            admin_redirect('edit_jenis.php?id=' . $id, 'Data tersimpan, tetapi gambar gagal diunggah: ' . $img['error'], true);
        }
    }

    admin_redirect('jenis.php', 'Berhasil mengubah data jenis');
}

require 'header.php';
?>
<div class="content-wrapper">
    <section class="content-header">
    <div class="box">
            <div class="box-header">
              <h3 class="box-title"> Edit Data Jenis</h3>
            </div>
            <?php admin_render_flash(); ?>
                    <?php while ($edit = mysqli_fetch_assoc($queryedit)) { ?>
                        <form method="POST" enctype="multipart/form-data">
                            <div class="box-body">
                                <div class="form-group">
                                    <label for="gambar_jenis">Gambar (opsional)</label>
                                    <input type="file" name="gambar" id="gambar_jenis" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
                                    <p class="help-block">Pratinjau:</p>
                                    <img src="stream_jenis_gambar.php?id=<?= (int) $edit['id_jenis']; ?>" alt="" style="max-height:64px;border:1px solid #ddd;">
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Jenis Perpustakaan</label>
                                    <input type="text" name="jenis_perpustakaan" class="form-control form-control" id="defaultInput" value="<?= e($edit['jenis_perpustakaan']); ?>" placeholder="Jenis Perpustakaan..." required>
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Deskripsi Jenis</label>
                                    <input type="text" name="deskripsi_jenis" class="form-control form-control" id="defaultInput" value="<?= e($edit['deskripsi_jenis']); ?>" placeholder="Deskripsi Jenis..." required>
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Total</label>
                                    <input type="text" name="total" class="form-control form-control" id="defaultInput" value="<?= e($edit['total']); ?>" placeholder="Total..." required>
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
<?php } ?>
<?php require 'footer.php'; ?>

<?php
$title = 'Edit Data Kelurahan';
require 'koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header('location: kelurahan.php');
    exit;
}

if (isset($_POST['btn-simpan'])) {
    $kelurahan = admin_post_str('kelurahan');
    $id_kecamatan = (int) admin_post_str('id_kecamatan');

    $err = admin_validate_required([
        'Nama kelurahan' => $kelurahan,
        'Kecamatan' => $id_kecamatan > 0 ? (string) $id_kecamatan : '',
    ]);
    if ($err) {
        admin_redirect('edit_kelurahan.php?id=' . $id, $err, true);
    }

    $kelurahan = admin_escape($conn, $kelurahan);
    $query = "UPDATE kelurahan SET nama_kelurahan = '$kelurahan', id_kecamatan = '$id_kecamatan' WHERE id_kelurahan = $id";
    $update = admin_query($conn, $query);
    if (!$update['ok']) {
        admin_redirect('edit_kelurahan.php?id=' . $id, 'Gagal mengubah data: ' . $update['error'], true);
    }

    admin_sync_location_totals($conn);
    admin_redirect('kelurahan.php', 'Berhasil mengubah data kelurahan');
}

admin_sync_location_totals($conn);
$query = "SELECT kl.*, k.nama_kecamatan FROM kelurahan kl INNER JOIN kecamatan k ON k.id_kecamatan = kl.id_kecamatan WHERE kl.id_kelurahan = $id";
$queryedit = mysqli_query($conn, $query);
$kecamatan_list = mysqli_query($conn, 'SELECT id_kecamatan, nama_kecamatan FROM kecamatan ORDER BY nama_kecamatan ASC');

require 'header.php';
?>
<div class="content-wrapper">
    <section class="content-header">
    <div class="box">
            <div class="box-header">
              <h3 class="box-title"> Edit Data Kelurahan</h3>
            </div>
            <?php admin_render_flash(); ?>
                    <?php while ($edit = mysqli_fetch_assoc($queryedit)) { ?>
                        <form method="POST">
                            <div class="box-body">
                                <div class="form-group">
                                    <label for="id_kecamatan">Kecamatan</label>
                                    <select name="id_kecamatan" id="id_kecamatan" class="form-control" required>
                                        <option value="">Pilih Kecamatan</option>
                                        <?php
                                        mysqli_data_seek($kecamatan_list, 0);
                                        while ($kec = mysqli_fetch_assoc($kecamatan_list)) {
                                            $selected = ((int) $kec['id_kecamatan'] === (int) $edit['id_kecamatan']) ? ' selected' : '';
                                        ?>
                                            <option value="<?= (int) $kec['id_kecamatan']; ?>"<?= $selected; ?>><?= e($kec['nama_kecamatan']); ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Nama Kelurahan</label>
                                    <input type="text" name="kelurahan" class="form-control form-control" id="defaultInput" value="<?= e($edit['nama_kelurahan']); ?>" placeholder="Nama Kelurahan..." required>
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Total Perpustakaan</label>
                                    <input type="text" class="form-control" value="<?= (int) $edit['total_perpustakaan']; ?>" readonly>
                                    <p class="help-block">Dihitung otomatis dari data perpustakaan (kelurahan: <?= e($edit['nama_kelurahan']); ?>, kecamatan: <?= e($edit['nama_kecamatan']); ?>).</p>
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

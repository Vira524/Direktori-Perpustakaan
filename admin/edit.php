<?php
$title = 'Edit Data Koleksi';
require 'koneksi.php';

$id = $_GET['id'];
$query = "SELECT * FROM koleksi WHERE id_koleksi = $id";
$queryedit = mysqli_query($conn, $query);

if (isset($_POST['btn-simpan'])) {
    $nama_koleksi = $_POST['nama_koleksi'];
    $pengarang_koleksi = $_POST['pengarang_koleksi'];
    $penerbit_koleksi = $_POST['penerbit_koleksi'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $query = "UPDATE koleksi SET nama_koleksi = '$nama_koleksi', pengarang_koleksi = '$pengarang_koleksi', penerbit_koleksi = '$penerbit_koleksi', tahun_terbit = '$tahun_terbit' WHERE id_koleksi = $id";

    $update = mysqli_query($conn, $query);
    if ($update == 1) {
        $_SESSION['msg'] = 'Berhasil mengubah data koleksi';
        header('location: koleksi.php');
    } else {
        $_SESSION['msg'] = 'Gagal mengubah data!!!';
        header('location:koleksi.php');
    }
}

require 'header.php';
?>
<div class="content-wrapper">
    <section class="content-header">
    <div class="box">
            <div class="box-header">
              <h3 class="box-title"> Edit Data Koleksi</h3>
            </div>
                    <?php while ($edit = mysqli_fetch_assoc($queryedit)) { ?>
                        <form method="POST">
                            <div class="box-body">
                                <div class="form-group">
                                    <label for="largeInput">Nama Pelanggan</label>
                                    <input type="text" name="nama_pelanggan" class="form-control form-control" id="defaultInput" value="<?= $edit['nama_pelanggan']; ?>" placeholder="Nama...">
                                </div>
                                <div class="form-group">
                                    <label for="alamat">Alamat Pelanggan</label>
                                    <textarea class="form-control" rows="5" name="alamat_pelanggan"><?= $edit['alamat_pelanggan']; ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">No Telepon</label>
                                    <input type="text" name="telp_pelanggan" class="form-control form-control" id="defaultInput" value="<?= $edit['telp_pelanggan']; ?>" placeholder="No Telp...">
                                </div>
                                <div class="form-group">
                                    <label for="defaultSelect">Jenis Kelamin</label>
                                    <select name="jenis_kelamin" class="form-control form-control" id="defaultSelect">
                                        <option value="Laki-laki" <?php if ($edit['jenis_kelamin'] == 'Laki-laki') {
                                                                echo "selected";
                                                            } ?>>Laki-laki</option>
                                        <option value="Perempuan" <?php if ($edit['jenis_kelamin'] == 'Perempuan') {
                                                                echo "selected";
                                                            } ?>>Perempuan</option>
                                    </select>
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

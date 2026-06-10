<?php
$title = 'Edit Data Perpustakaan';
require 'koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header('location: perpustakaan.php');
    exit;
}
$query = "SELECT * FROM perpustakaan WHERE id_perpustakaan = $id";
$queryedit = mysqli_query($conn, $query);

if (isset($_POST['btn-simpan'])) {
    $jenis = admin_post_str('jenis');
    $nama_perpustakaan = admin_post_str('nama_perpustakaan');
    $kecamatan = admin_post_str('kecamatan');
    $kelurahan = admin_post_str('kelurahan');
    $alamat = admin_post_str('alamat');
    $telpon = admin_post_str('telpon');
    $fax = admin_post_str('fax');
    $email = admin_post_str('email');
    $website = admin_post_str('website');
    $nama_pengelola = admin_post_str('nama_pengelola');
    $jumlah_koleksi = admin_post_str('jumlah_koleksi');
    $jenis_koleksi = admin_post_str('jenis_koleksi');
    $koleksi_unggulan = admin_post_str('koleksi_unggulan');
    $jenis_layanan = admin_post_str('jenis_layanan');
    $layanan_yang_diberikan = admin_post_str('layanan_yang_diberikan');
    $jam_buka = admin_post_str('jam_buka');
    $fasilitas = admin_post_str('fasilitas');
    $aplikasi_otomasi = admin_post_str('aplikasi_otomasi');
    $luas_ruangan = admin_post_str('luas_ruangan');
    $jumlah_staf = admin_post_str('jumlah_staf');
    $latitude = admin_parse_coord(admin_post_str('latitude'));
    $longitude = admin_parse_coord(admin_post_str('longitude'));

    $err = admin_validate_required([
        'Jenis perpustakaan' => $jenis,
        'Nama perpustakaan' => $nama_perpustakaan,
        'Kecamatan' => $kecamatan,
        'Kelurahan' => $kelurahan,
        'Alamat' => $alamat,
        'Jenis layanan' => $jenis_layanan,
    ]);
    if (!$err) {
        $err = admin_validate_in_list($jenis, admin_perpustakaan_jenis_list(), 'Jenis perpustakaan');
    }
    if (!$err) {
        $err = admin_validate_in_list($kecamatan, admin_perpustakaan_kecamatan_list(), 'Kecamatan');
    }
    if (!$err) {
        $err = admin_validate_in_list($kelurahan, admin_perpustakaan_kelurahan_list(), 'Kelurahan');
    }
    if (!$err) {
        $err = admin_validate_in_list($jenis_layanan, admin_perpustakaan_layanan_list(), 'Jenis layanan');
    }
    if ($err) {
        admin_redirect('edit_perpustakaan.php?id=' . $id, $err, true);
    }

    $jenis = admin_escape($conn, $jenis);
    $nama_perpustakaan = admin_escape($conn, $nama_perpustakaan);
    $kecamatan = admin_escape($conn, $kecamatan);
    $kelurahan = admin_escape($conn, $kelurahan);
    $alamat = admin_escape($conn, $alamat);
    $telpon = admin_escape($conn, $telpon);
    $fax = admin_escape($conn, $fax);
    $email = admin_escape($conn, $email);
    $website = admin_escape($conn, $website);
    $nama_pengelola = admin_escape($conn, $nama_pengelola);
    $jumlah_koleksi = admin_escape($conn, $jumlah_koleksi);
    $jenis_koleksi = admin_escape($conn, $jenis_koleksi);
    $koleksi_unggulan = admin_escape($conn, $koleksi_unggulan);
    $jenis_layanan = admin_escape($conn, $jenis_layanan);
    $layanan_yang_diberikan = admin_escape($conn, $layanan_yang_diberikan);
    $jam_buka = admin_escape($conn, $jam_buka);
    $fasilitas = admin_escape($conn, $fasilitas);
    $aplikasi_otomasi = admin_escape($conn, $aplikasi_otomasi);
    $luas_ruangan = admin_escape($conn, $luas_ruangan);
    $jumlah_staf = admin_escape($conn, $jumlah_staf);
    $lat_sql = admin_coord_sql($conn, $latitude);
    $lon_sql = admin_coord_sql($conn, $longitude);

    $query = "UPDATE perpustakaan SET jenis = '$jenis', nama_perpustakaan = '$nama_perpustakaan', kecamatan = '$kecamatan', kelurahan = '$kelurahan', alamat = '$alamat', telpon = '$telpon', fax = '$fax', email = '$email', website = '$website', nama_pengelola = '$nama_pengelola', jumlah_koleksi = '$jumlah_koleksi', jenis_koleksi = '$jenis_koleksi', koleksi_unggulan = '$koleksi_unggulan', jenis_layanan = '$jenis_layanan', layanan_yang_diberikan = '$layanan_yang_diberikan', jam_buka = '$jam_buka', fasilitas = '$fasilitas', aplikasi_otomasi = '$aplikasi_otomasi', luas_ruangan = '$luas_ruangan', jumlah_staf = '$jumlah_staf', latitude = $lat_sql, longitude = $lon_sql, last_updated = NOW() WHERE id_perpustakaan = $id";
    $update = admin_query($conn, $query);
    if (!$update['ok']) {
        admin_redirect('edit_perpustakaan.php?id=' . $id, 'Gagal mengubah data: ' . $update['error'], true);
    }

    if (!empty($_FILES['gambar']['tmp_name']) && is_uploaded_file($_FILES['gambar']['tmp_name'])) {
        $bin = file_get_contents($_FILES['gambar']['tmp_name']);
        $img = admin_update_blob($conn, 'perpustakaan', 'id_perpustakaan', $id, 'gambar', $bin);
        if (!$img['ok']) {
            admin_redirect('edit_perpustakaan.php?id=' . $id, 'Data tersimpan, tetapi gambar gagal diunggah: ' . $img['error'], true);
        }
    }

    admin_sync_location_totals($conn);
    admin_redirect('perpustakaan.php', 'Berhasil mengubah data perpustakaan');
}

require 'header.php';
?>
<div class="content-wrapper">
    <section class="content-header">
    <div class="box">
            <div class="box-header">
              <h3 class="box-title"> Edit Data Perpustakaan</h3>
            </div>
            <?php admin_render_flash(); ?>
                    <?php while ($edit = mysqli_fetch_assoc($queryedit)) { ?>
                        <form method="POST" enctype="multipart/form-data">
                            <div class="box-body">
                                <div class="form-group">
                                    <label for="gambar_perpus">Gambar (opsional, ganti unggah baru)</label>
                                    <input type="file" name="gambar" id="gambar_perpus" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
                                    <p class="help-block">Gambar saat ini:</p>
                                    <img class="admin-thumb" src="stream_perpustakaan_gambar.php?id=<?= (int) $edit['id_perpustakaan']; ?>" alt="Gambar <?= e($edit['nama_perpustakaan']); ?>" onerror="this.onerror=null;this.src='../assets/img/direktori/perpus_um.jpg';">
                                </div>
                                <div class="form-group">
                                    <label for="defaultSelect">Jenis</label>
                                    <select name="jenis" class="form-control form-control" id="defaultSelect" required>
                                        <option value="">Pilih Jenis Perpustakaan</option>
                                        <option value="Perpustakaan Khusus" <?= $edit['jenis'] === 'Perpustakaan Khusus' ? 'selected' : ''; ?>>Perpustakaan Khusus</option>
                                        <option value="Perpustakaan Perguruan Tinggi" <?= $edit['jenis'] === 'Perpustakaan Perguruan Tinggi' ? 'selected' : ''; ?>>Perpustakaan Perguruan Tinggi</option>
                                        <option value="Perpustakaan Sekolah" <?= $edit['jenis'] === 'Perpustakaan Sekolah' ? 'selected' : ''; ?>>Perpustakaan Sekolah</option>
                                        <option value="Perpustakaan Umum" <?= $edit['jenis'] === 'Perpustakaan Umum' ? 'selected' : ''; ?>>Perpustakaan Umum</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Nama Perpustakaan</label>
                                    <input type="text" name="nama_perpustakaan" class="form-control form-control" id="defaultInput" value="<?= $edit['nama_perpustakaan']; ?>" placeholder="Nama Perpustakaan...">
                                </div>
                                <div class="form-group">
                                    <label for="defaultSelect">Kecamatan</label>
                                    <select name="kecamatan" class="form-control form-control" id="defaultSelect" required>
                                        <option value="">Pilih Kecamatan</option>
                                        <option value="Blimbing" <?= $edit['kecamatan'] === 'Blimbing' ? 'selected' : ''; ?>>Blimbing</option>
                                        <option value="Kedungkandang" <?= $edit['kecamatan'] === 'Kedungkandang' ? 'selected' : ''; ?>>Kedungkandang</option>
                                        <option value="Klojen" <?= $edit['kecamatan'] === 'Klojen' ? 'selected' : ''; ?>>Klojen</option>
                                        <option value="Lowokwaru" <?= $edit['kecamatan'] === 'Lowokwaru' ? 'selected' : ''; ?>>Lowokwaru</option>
                                        <option value="Sukun" <?= $edit['kecamatan'] === 'Sukun' ? 'selected' : ''; ?>>Sukun</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="defaultSelect">Kelurahan</label>
                                    <select name="kelurahan" class="form-control form-control" id="defaultSelect" required>
                                        <option value="">Pilih Kelurahan</option>
                                        <option value="Arjosari" <?= $edit['kelurahan'] === 'Arjosari' ? 'selected' : ''; ?>>Arjosari</option>
                                        <option value="Balearjosari" <?= $edit['kelurahan'] === 'Balearjosari' ? 'selected' : ''; ?>>Balearjosari</option>
                                        <option value="Blimbing" <?= $edit['kelurahan'] === 'Blimbing' ? 'selected' : ''; ?>>Blimbing</option>
                                        <option value="Bunulrejo" <?= $edit['kelurahan'] === 'Bunulrejo' ? 'selected' : ''; ?>>Bunulrejo</option>
                                        <option value="Jodipan" <?= $edit['kelurahan'] === 'Jodipan' ? 'selected' : ''; ?>>Jodipan</option>
                                        <option value="Kesatrian" <?= $edit['kelurahan'] === 'Kesatrian' ? 'selected' : ''; ?>>Kesatrian</option>
                                        <option value="Pandanwangi" <?= $edit['kelurahan'] === 'Pandanwangi' ? 'selected' : ''; ?>>Pandanwangi</option>
                                        <option value="Purwantoro" <?= $edit['kelurahan'] === 'Purwantoro' ? 'selected' : ''; ?>>Purwantoro</option>
                                        <option value="Purwodadi" <?= $edit['kelurahan'] === 'Purwodadi' ? 'selected' : ''; ?>>Purwodadi</option>
                                        <option value="Polehan" <?= $edit['kelurahan'] === 'Polehan' ? 'selected' : ''; ?>>Polehan</option>
                                        <option value="Polowijen" <?= $edit['kelurahan'] === 'Polowijen' ? 'selected' : ''; ?>>Polowijen</option>
                                        <option value="Arjowinangun" <?= $edit['kelurahan'] === 'Arjowinangun' ? 'selected' : ''; ?>>Arjowinangun</option>
                                        <option value="Bumiayu" <?= $edit['kelurahan'] === 'Bumiayu' ? 'selected' : ''; ?>>Bumiayu</option>
                                        <option value="Buring" <?= $edit['kelurahan'] === 'Buring' ? 'selected' : ''; ?>>Buring</option>
                                        <option value="Cemorokandang" <?= $edit['kelurahan'] === 'Cemorokandang' ? 'selected' : ''; ?>>Cemorokandang</option>
                                        <option value="Kedungkandang" <?= $edit['kelurahan'] === 'Kedungkandang' ? 'selected' : ''; ?>>Kedungkandang</option>
                                        <option value="Kotalama" <?= $edit['kelurahan'] === 'Kotalama' ? 'selected' : ''; ?>>Kotalama</option>
                                        <option value="Lesanpuro" <?= $edit['kelurahan'] === 'Lesanpuro' ? 'selected' : ''; ?>>Lesanpuro</option>
                                        <option value="Madyopuro" <?= $edit['kelurahan'] === 'Madyopuro' ? 'selected' : ''; ?>>Madyopuro</option>
                                        <option value="Mergosono" <?= $edit['kelurahan'] === 'Mergosono' ? 'selected' : ''; ?>>Mergosono</option>
                                        <option value="Sawojajar" <?= $edit['kelurahan'] === 'Sawojajar' ? 'selected' : ''; ?>>Sawojajar</option>
                                        <option value="Tlogowaru" <?= $edit['kelurahan'] === 'Tlogowaru' ? 'selected' : ''; ?>>Tlogowaru</option>
                                        <option value="Wonokoyo" <?= $edit['kelurahan'] === 'Wonokoyo' ? 'selected' : ''; ?>>Wonokoyo</option>
                                        <option value="Bareng" <?= $edit['kelurahan'] === 'Bareng' ? 'selected' : ''; ?>>Bareng</option>
                                        <option value="Gading Kasri" <?= $edit['kelurahan'] === 'Gading Kasri' ? 'selected' : ''; ?>>Gading Kasri</option>
                                        <option value="Kasin" <?= $edit['kelurahan'] === 'Kasin' ? 'selected' : ''; ?>>Kasin</option>
                                        <option value="Kauman" <?= $edit['kelurahan'] === 'Kauman' ? 'selected' : ''; ?>>Kauman</option>
                                        <option value="Kiduldalem" <?= $edit['kelurahan'] === 'Kiduldalem' ? 'selected' : ''; ?>>Kiduldalem</option>
                                        <option value="Klojen" <?= $edit['kelurahan'] === 'Klojen' ? 'selected' : ''; ?>>Klojen</option>
                                        <option value="Oro-Oro Dowo" <?= $edit['kelurahan'] === 'Oro-Oro Dowo' ? 'selected' : ''; ?>>Oro-Oro Dowo</option>
                                        <option value="Penanggungan" <?= $edit['kelurahan'] === 'Penanggungan' ? 'selected' : ''; ?>>Penanggungan</option>
                                        <option value="Rampal Celaket" <?= $edit['kelurahan'] === 'Rampal Celaket' ? 'selected' : ''; ?>>Rampal Celaket</option>
                                        <option value="Samaan" <?= $edit['kelurahan'] === 'Samaan' ? 'selected' : ''; ?>>Samaan</option>
                                        <option value="Sukoharjo" <?= $edit['kelurahan'] === 'Sukoharjo' ? 'selected' : ''; ?>>Sukoharjo</option>
                                        <option value="Dinoyo" <?= $edit['kelurahan'] === 'Dinoyo' ? 'selected' : ''; ?>>Dinoyo</option>
                                        <option value="Jatimulyo" <?= $edit['kelurahan'] === 'Jatimulyo' ? 'selected' : ''; ?>>Jatimulyo</option>
                                        <option value="Ketawanggede" <?= $edit['kelurahan'] === 'Ketawanggede' ? 'selected' : ''; ?>>Ketawanggede</option>
                                        <option value="Lowokwaru" <?= $edit['kelurahan'] === 'Lowokwaru' ? 'selected' : ''; ?>>Lowokwaru</option>
                                        <option value="Merjosari" <?= $edit['kelurahan'] === 'Merjosari' ? 'selected' : ''; ?>>Merjosari</option>
                                        <option value="Mojolangu" <?= $edit['kelurahan'] === 'Mojolangu' ? 'selected' : ''; ?>>Mojolangu</option>
                                        <option value="Sumbersari" <?= $edit['kelurahan'] === 'Sumbersari' ? 'selected' : ''; ?>>Sumbersari</option>
                                        <option value="Tasikmadu" <?= $edit['kelurahan'] === 'Tasikmadu' ? 'selected' : ''; ?>>Tasikmadu</option>
                                        <option value="Tlogomas" <?= $edit['kelurahan'] === 'Tlogomas' ? 'selected' : ''; ?>>Tlogomas</option>
                                        <option value="Tulusrejo" <?= $edit['kelurahan'] === 'Tulusrejo' ? 'selected' : ''; ?>>Tulusrejo</option>
                                        <option value="Tunjungsekar" <?= $edit['kelurahan'] === 'Tunjungsekar' ? 'selected' : ''; ?>>Tunjungsekar</option>
                                        <option value="Tunggulwulung" <?= $edit['kelurahan'] === 'Tunggulwulung' ? 'selected' : ''; ?>>Tunggulwulung</option>
                                        <option value="Bakalankrajan" <?= $edit['kelurahan'] === 'Bakalankrajan' ? 'selected' : ''; ?>>Bakalankrajan</option>
                                        <option value="Bandungrejosari" <?= $edit['kelurahan'] === 'Bandungrejosari' ? 'selected' : ''; ?>>Bandungrejosari</option>
                                        <option value="Bandulan" <?= $edit['kelurahan'] === 'Bandulan' ? 'selected' : ''; ?>>Bandulan</option>
                                        <option value="Ciptomulyo" <?= $edit['kelurahan'] === 'Ciptomulyo' ? 'selected' : ''; ?>>Ciptomulyo</option>
                                        <option value="Gadang" <?= $edit['kelurahan'] === 'Gadang' ? 'selected' : ''; ?>>Gadang</option>
                                        <option value="Karangbesuki" <?= $edit['kelurahan'] === 'Karangbesuki' ? 'selected' : ''; ?>>Karangbesuki</option>
                                        <option value="Kebonsari" <?= $edit['kelurahan'] === 'Kebonsari' ? 'selected' : ''; ?>>Kebonsari</option>
                                        <option value="Mulyorejo" <?= $edit['kelurahan'] === 'Mulyorejo' ? 'selected' : ''; ?>>Mulyorejo</option>
                                        <option value="Pisangcandi" <?= $edit['kelurahan'] === 'Pisangcandi' ? 'selected' : ''; ?>>Pisangcandi</option>
                                        <option value="Sukun" <?= $edit['kelurahan'] === 'Sukun' ? 'selected' : ''; ?>>Sukun</option>
                                        <option value="Tanjungrejo" <?= $edit['kelurahan'] === 'Tanjungrejo' ? 'selected' : ''; ?>>Tanjungrejo</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Alamat</label>
                                    <input type="text" name="alamat" class="form-control form-control" id="defaultInput" value="<?= $edit['alamat']; ?>" placeholder="Alamat...">
                                </div>
                                <div class="form-group">
                                    <label for="latitude">Lintang (latitude)</label>
                                    <input type="text" name="latitude" id="latitude" class="form-control" value="<?= htmlspecialchars((string) ($edit['latitude'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" placeholder="-7.942494">
                                </div>
                                <div class="form-group">
                                    <label for="longitude">Bujur (longitude)</label>
                                    <input type="text" name="longitude" id="longitude" class="form-control" value="<?= htmlspecialchars((string) ($edit['longitude'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" placeholder="112.608013">
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Telpon</label>
                                    <input type="number" name="telpon" class="form-control form-control" id="defaultInput" value="<?= $edit['telpon']; ?>" placeholder="Telpon...">
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Fax</label>
                                    <input type="number" name="fax" class="form-control form-control" id="defaultInput" value="<?= $edit['fax']; ?>" placeholder="Fax...">
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Email</label>
                                    <input type="text" name="email" class="form-control form-control" id="defaultInput" value="<?= $edit['email']; ?>" placeholder="Email...">
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Website</label>
                                    <input type="text" name="website" class="form-control form-control" id="defaultInput" value="<?= $edit['website']; ?>" placeholder="Website...">
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Nama Pengelola</label>
                                    <input type="text" name="nama_pengelola" class="form-control form-control" id="defaultInput" value="<?= $edit['nama_pengelola']; ?>" placeholder="Nama Pengelola...">
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Jumlah Koleksi</label>
                                    <input type="text" name="jumlah_koleksi" class="form-control form-control" id="defaultInput" value="<?= $edit['jumlah_koleksi']; ?>" placeholder="Jumlah Koleksi...">
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Jenis Koleksi</label>
                                    <input type="text" name="jenis_koleksi" class="form-control form-control" id="defaultInput" value="<?= $edit['jenis_koleksi']; ?>" placeholder="Jenis Koleksi...">
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Koleksi Unggulan</label>
                                    <input type="text" name="koleksi_unggulan" class="form-control form-control" id="defaultInput" value="<?= $edit['koleksi_unggulan']; ?>" placeholder="Koleksi Unggulan...">
                                </div>
                                <div class="form-group">
                                    <label for="defaultSelect">Jenis Layanan</label>
                                    <select name="jenis_layanan" class="form-control form-control" id="defaultSelect" required>
                                        <option value="Terbuka" <?= $edit['jenis_layanan'] === 'Terbuka' ? 'selected' : ''; ?>>Terbuka</option>
                                        <option value="Tertutup" <?= $edit['jenis_layanan'] === 'Tertutup' ? 'selected' : ''; ?>>Tertutup</option>
                                        <option value="Campuran" <?= $edit['jenis_layanan'] === 'Campuran' ? 'selected' : ''; ?>>Campuran</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Layanan yang diberikan</label>
                                    <input type="text" name="layanan_yang_diberikan" class="form-control form-control" id="defaultInput" value="<?= $edit['layanan_yang_diberikan']; ?>" placeholder="Layanan yang diberikan...">
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Jam Buka</label>
                                    <input type="text" name="jam_buka" class="form-control form-control" id="defaultInput" value="<?= $edit['jam_buka']; ?>" placeholder="Jam Buka...">
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Fasilitas</label>
                                    <input type="text" name="fasilitas" class="form-control form-control" id="defaultInput" value="<?= $edit['fasilitas']; ?>" placeholder="Fasilitas...">
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Aplikasi Otomasi</label>
                                    <input type="text" name="aplikasi_otomasi" class="form-control form-control" id="defaultInput" value="<?= $edit['aplikasi_otomasi']; ?>" placeholder="Aplikasi Otomasi...">
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Luas Ruangan</label>
                                    <input type="text" name="luas_ruangan" class="form-control form-control" id="defaultInput" value="<?= $edit['luas_ruangan']; ?>" placeholder="Luas Ruangan...">
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Jumlah Staf</label>
                                    <input type="number" name="jumlah_staf" class="form-control form-control" id="defaultInput" value="<?= $edit['jumlah_staf']; ?>" placeholder="Jumlah Staf...">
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

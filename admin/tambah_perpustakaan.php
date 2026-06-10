<?php
$title = 'Tambah Data Perpustakaan';
require 'koneksi.php';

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
        admin_redirect('tambah_perpustakaan.php', $err, true);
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

    $query = "INSERT INTO perpustakaan (gambar, jenis, nama_perpustakaan, kecamatan, kelurahan, alamat, telpon, fax, email, website, nama_pengelola, jumlah_koleksi, jenis_koleksi, koleksi_unggulan, jenis_layanan, layanan_yang_diberikan, jam_buka, fasilitas, aplikasi_otomasi, luas_ruangan, jumlah_staf, latitude, longitude, created_date, last_updated) VALUES ('', '$jenis', '$nama_perpustakaan', '$kecamatan', '$kelurahan', '$alamat', '$telpon', '$fax', '$email', '$website', '$nama_pengelola', '$jumlah_koleksi', '$jenis_koleksi', '$koleksi_unggulan', '$jenis_layanan', '$layanan_yang_diberikan', '$jam_buka', '$fasilitas', '$aplikasi_otomasi', '$luas_ruangan', '$jumlah_staf', $lat_sql, $lon_sql, NOW(), NOW())";
    $insert = admin_query($conn, $query);
    if (!$insert['ok']) {
        admin_redirect('tambah_perpustakaan.php', 'Gagal menambahkan data: ' . $insert['error'], true);
    }

    $newId = (int) mysqli_insert_id($conn);
    if (!empty($_FILES['gambar']['tmp_name']) && is_uploaded_file($_FILES['gambar']['tmp_name'])) {
        $bin = file_get_contents($_FILES['gambar']['tmp_name']);
        $img = admin_update_blob($conn, 'perpustakaan', 'id_perpustakaan', $newId, 'gambar', $bin);
        if (!$img['ok']) {
            admin_redirect('perpustakaan.php', 'Data tersimpan, tetapi gambar gagal diunggah: ' . $img['error'], true);
        }
    }

    admin_sync_location_totals($conn);
    admin_redirect('perpustakaan.php', 'Berhasil menambahkan data perpustakaan');
}

require 'header.php';
?>
<div class="content-wrapper">
    <section class="content-header">
        <div class="box">
            <div class="box-header">
              <h3 class="box-title"> Tambah Data Perpustakaan</h3>
            </div>
            <?php admin_render_flash(); ?>
            <!-- form start -->
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="box-body">
                            <div class="form-group">
                                <label for="gambar_perpus">Gambar (foto gedung / kampus)</label>
                                <input type="file" name="gambar" id="gambar_perpus" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
                            </div>
                            <div class="form-group">
                                <label for="defaultSelect">Jenis</label>
                                <select name="jenis" class="form-control form-control" id="defaultSelect" required>
                                    <option value="">Pilih Jenis Perpustakaan</option>
                                    <option value="Perpustakaan Khusus">Perpustakaan Khusus</option>
                                    <option value="Perpustakaan Perguruan Tinggi">Perpustakaan Perguruan Tinggi</option>
                                    <option value="Perpustakaan Sekolah">Perpustakaan Sekolah</option>
                                    <option value="Perpustakaan Umum">Perpustakaan Umum</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Nama Perpustakaan</label>
                                <input type="text" name="nama_perpustakaan" class="form-control form-control" id="defaultInput" placeholder="Nama Perpustakaan...">
                            </div>
                            <div class="form-group">
                                <label for="defaultSelect">Kecamatan</label>
                                <select name="kecamatan" class="form-control form-control" id="defaultSelect" required>
                                    <option value="">Pilih Kecamatan</option>
                                    <option value="Blimbing">Blimbing</option>
                                    <option value="Kedungkandang">Kedungkandang</option>
                                    <option value="Klojen">Klojen</option>
                                    <option value="Lowokwaru">Lowokwaru</option>
                                    <option value="Sukun">Sukun</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="defaultSelect">Kelurahan</label>
                                <select name="kelurahan" class="form-control form-control" id="defaultSelect" required>
                                    <option value="">Pilih Kelurahan</option>
                                    <option value="Arjosari">Arjosari</option>
                                    <option value="Balearjosari">Balearjosari</option>
                                    <option value="Blimbing">Blimbing</option>
                                    <option value="Bunulrejo">Bunulrejo</option>
                                    <option value="Jodipan">Jodipan</option>
                                    <option value="Kesatrian">Kesatrian</option>
                                    <option value="Pandanwangi">Pandanwangi</option>
                                    <option value="Purwantoro">Purwantoro</option>
                                    <option value="Purwodadi">Purwodadi</option>
                                    <option value="Polehan">Polehan</option>
                                    <option value="Polowijen">Polowijen</option>
                                    <option value="Arjowinangun">Arjowinangun</option>
                                    <option value="Bumiayu">Bumiayu</option>
                                    <option value="Buring">Buring</option>
                                    <option value="Cemorokandang">Cemorokandang</option>
                                    <option value="Kedungkandang">Kedungkandang</option>
                                    <option value="Kotalama">Kotalama</option>
                                    <option value="Lesanpuro">Lesanpuro</option>
                                    <option value="Madyopuro">Madyopuro</option>
                                    <option value="Mergosono">Mergosono</option>
                                    <option value="Sawojajar">Sawojajar</option>
                                    <option value="Tlogowaru">Tlogowaru</option>
                                    <option value="Wonokoyo">Wonokoyo</option>
                                    <option value="Bareng">Bareng</option>
                                    <option value="Gading Kasri">Gading Kasri</option>
                                    <option value="Kasin">Kasin</option>
                                    <option value="Kauman">Kauman</option>
                                    <option value="Kiduldalem">Kiduldalem</option>
                                    <option value="Klojen">Klojen</option>
                                    <option value="Oro-Oro Dowo">Oro-Oro Dowo</option>
                                    <option value="Penanggungan">Penanggungan</option>
                                    <option value="Rampal Celaket">Rampal Celaket</option>
                                    <option value="Samaan">Samaan</option>
                                    <option value="Sukoharjo">Sukoharjo</option>
                                    <option value="Dinoyo">Dinoyo</option>
                                    <option value="Jatimulyo">Jatimulyo</option>
                                    <option value="Ketawanggede">Ketawanggede</option>
                                    <option value="Lowokwaru">Lowokwaru</option>
                                    <option value="Merjosari">Merjosari</option>
                                    <option value="Mojolangu">Mojolangu</option>
                                    <option value="Sumbersari">Sumbersari</option>
                                    <option value="Tasikmadu">Tasikmadu</option>
                                    <option value="Tlogomas">Tlogomas</option>
                                    <option value="Tulusrejo">Tulusrejo</option>
                                    <option value="Tunjungsekar">Tunjungsekar</option>
                                    <option value="Tunggulwulung">Tunggulwulung</option>
                                    <option value="Bakalankrajan">Bakalankrajan</option>
                                    <option value="Bandungrejosari">Bandungrejosari</option>
                                    <option value="Bandulan">Bandulan</option>
                                    <option value="Ciptomulyo">Ciptomulyo</option>
                                    <option value="Gadang">Gadang</option>
                                    <option value="Karangbesuki">Karangbesuki</option>
                                    <option value="Kebonsari">Kebonsari</option>
                                    <option value="Mulyorejo">Mulyorejo</option>
                                    <option value="Pisangcandi">Pisangcandi</option>
                                    <option value="Sukun">Sukun</option>
                                    <option value="Tanjungrejo">Tanjungrejo</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Alamat</label>
                                <input type="text" name="alamat" class="form-control form-control" id="defaultInput" placeholder="Alamat...">
                            </div>
                            <div class="form-group">
                                <label for="latitude">Lintang (latitude)</label>
                                <input type="text" name="latitude" id="latitude" class="form-control" placeholder="-7.942494 (opsional, titik desimal)">
                            </div>
                            <div class="form-group">
                                <label for="longitude">Bujur (longitude)</label>
                                <input type="text" name="longitude" id="longitude" class="form-control" placeholder="112.608013 (opsional)">
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Telpon</label>
                                <input type="number" name="telpon" class="form-control form-control" id="defaultInput" placeholder="Telpon...">
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Fax</label>
                                <input type="number" name="fax" class="form-control form-control" id="defaultInput" placeholder="Fax...">
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Email</label>
                                <input type="text" name="email" class="form-control form-control" id="defaultInput" placeholder="Email...">
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Website</label>
                                <input type="text" name="website" class="form-control form-control" id="defaultInput" placeholder="Website...">
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Nama Pengelola</label>
                                <input type="text" name="nama_pengelola" class="form-control form-control" id="defaultInput" placeholder="Nama Pengelola...">
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Jumlah Koleksi</label>
                                <input type="text" name="jumlah_koleksi" class="form-control form-control" id="defaultInput" placeholder="Jumlah Koleksi...">
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Jenis Koleksi</label>
                                <input type="text" name="jenis_koleksi" class="form-control form-control" id="defaultInput" placeholder="Jenis Koleksi...">
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Koleksi Unggulan</label>
                                <input type="text" name="koleksi_unggulan" class="form-control form-control" id="defaultInput" placeholder="Koleksi Unggulan...">
                            </div>
                            <div class="form-group">
                                <label for="defaultSelect">Jenis Layanan</label>
                                <select name="jenis_layanan" class="form-control form-control" id="defaultSelect" required>
                                    <option value="Terbuka">Terbuka</option>
                                    <option value="Tertutup">Tertutup</option>
                                    <option value="Campuran">Campuran</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Layanan yang diberikan</label>
                                <input type="text" name="layanan_yang_diberikan" class="form-control form-control" id="defaultInput" placeholder="Layanan yang diberikan...">
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Jam Buka</label>
                                <input type="text" name="jam_buka" class="form-control form-control" id="defaultInput" placeholder="Jam Buka...">
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Fasilitas</label>
                                <input type="text" name="fasilitas" class="form-control form-control" id="defaultInput" placeholder="Fasilitas...">
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Aplikasi Otomasi</label>
                                <input type="text" name="aplikasi_otomasi" class="form-control form-control" id="defaultInput" placeholder="Aplikasi Otomasi...">
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Luas Ruangan</label>
                                <input type="text" name="luas_ruangan" class="form-control form-control" id="defaultInput" placeholder="Luas Ruangan...">
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Jumlah Staf</label>
                                <input type="number" name="jumlah_staf" class="form-control form-control" id="defaultInput" placeholder="Jumlah Staf...">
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
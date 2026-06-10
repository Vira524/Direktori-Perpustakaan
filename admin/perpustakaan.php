<?php
$title = 'Data Perpustakaan';
require 'koneksi.php';

$query = 'SELECT * FROM perpustakaan ORDER BY nama_perpustakaan ASC';
$data = mysqli_query($conn, $query);

require 'header.php';
?>

<div class="content-wrapper">
    <section class="content-header">
    <div class="box">
            <div class="box-header">
              <h3 class="box-title">Data Perpustakaan</h3>
            </div>
            <?php admin_render_flash(); ?>
            <!-- /.box-header -->
            <div class="box-body">
              <a href="tambah_perpustakaan.php" class="btn btn-info" style="margin-bottom:10px" title="Tambah data"><i class="fa fa-plus"></i> Tambah</a>
              <table id="example1" class="table table-bordered table-striped admin-table-wide">
                <thead>
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th style="width: 7%">Gambar</th>
                                    <th style="width: 12%">Jenis</th>
                                    <th>Nama Perpustakaan</th>
                                    <th>Kecamatan</th>
                                    <th>Kelurahan</th>
                                    <th>Alamat</th>
                                    <th>Telpon</th>
                                    <th>Fax</th>
                                    <th>Email</th>
                                    <th>Website</th>
                                    <th>Nama Pengelola</th>
                                    <th>Jumlah Koleksi</th>
                                    <th>Jenis Koleksi</th>
                                    <th>Koleksi Unggulan</th>
                                    <th>Jenis Layanan</th>
                                    <th>Layanan yang diberikan</th>
                                    <th>Jam Buka</th>
                                    <th>Fasilitas</th>
                                    <th>Aplikasi Otomasi</th>
                                    <th>Luas Ruangan</th>
                                    <th>Jumlah Staf</th>
                                    <th>Lat</th>
                                    <th>Lon</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                if (mysqli_num_rows($data) > 0) {
                                    while ($pps = mysqli_fetch_assoc($data)) {
                                ?>

                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><img class="admin-thumb" src="stream_perpustakaan_gambar.php?id=<?= (int) $pps['id_perpustakaan']; ?>" alt="Gambar <?= e($pps['nama_perpustakaan']); ?>" onerror="this.onerror=null;this.src='../assets/img/direktori/perpus_um.jpg';"></td>
                                            <td><?= e($pps['jenis']); ?></td>
                                            <!-- <td><?php if ($pps['jenis'] == 'K') {
                                                            echo "Perpustakaan Khusus";
                                                        } elseif ($pps['jenis'] == 'P') {
                                                            echo "Perpustakaan Perguruan Tinggi";
                                                        } elseif ($pps['jenis'] == 'S') {
                                                            echo "Perpustakaan Sekolah";
                                                        } else {
                                                            echo "Perpustakaan Umum";
                                                        } ?>
                                            </td> -->
                                            <td><?= e($pps['nama_perpustakaan']); ?></td>
                                            <td><?= e($pps['kecamatan']); ?></td>
                                            <!-- <td><?php if ($pps['kecamatan'] == 'B') {
                                                            echo "Blimbing";
                                                        } elseif ($pps['kecamatan'] == 'K') {
                                                            echo "Kedungkandang";
                                                        } elseif ($pps['kecamatan'] == 'J') {
                                                            echo "Klojen";
                                                        } elseif ($pps['kecamatan'] == 'L') {
                                                            echo "Lowokwaru";
                                                        } else {
                                                            echo "Sukun";
                                                        } ?>
                                            </td> -->
                                            <td><?= e($pps['kelurahan']); ?></td>
                                            <!-- <td><?php if ($pps['kelurahan'] == 'B') {
                                                            echo "Arjosari";
                                                        } elseif ($pps['kelurahan'] == 'K') {
                                                            echo "Balearjosari";
                                                        } elseif ($pps['kelurahan'] == 'J') {
                                                            echo "Blimbing";
                                                        } elseif ($pps['kelurahan'] == 'L') {
                                                            echo "Bunulrejo";
                                                        } else {
                                                            echo "Sukun";
                                                        } ?>
                                            </td> -->
                                            <td><?= e($pps['alamat']); ?></td>
                                            <td><?= e($pps['telpon']); ?></td>
                                            <td><?= e($pps['fax']); ?></td>
                                            <td><?= e($pps['email']); ?></td>
                                            <td><?= e($pps['website']); ?></td>
                                            <td><?= e($pps['nama_pengelola']); ?></td>
                                            <td><?= e($pps['jumlah_koleksi']); ?></td>
                                            <td><?= e($pps['jenis_koleksi']); ?></td>
                                            <td><?= e($pps['koleksi_unggulan']); ?></td>
                                            <td><?= e($pps['jenis_layanan']); ?></td>
                                            <!-- <td><?php if ($pps['jenis_layanan'] == 'B') {
                                                            echo "Terbuka";
                                                        } elseif ($pps['jenis_layanan'] == 'T') {
                                                            echo "Tertutup";
                                                        } else {
                                                            echo "Campuran";
                                                        } ?>
                                            </td> -->
                                            <td><?= e($pps['layanan_yang_diberikan']); ?></td>
                                            <td><?= e($pps['jam_buka']); ?></td>
                                            <td><?= e($pps['fasilitas']); ?></td>
                                            <td><?= e($pps['aplikasi_otomasi']); ?></td>
                                            <td><?= e($pps['luas_ruangan']); ?></td>
                                            <td><?= e($pps['jumlah_staf']); ?></td>
                                            <td><?= isset($pps['latitude']) && $pps['latitude'] !== null && $pps['latitude'] !== '' ? e($pps['latitude']) : '—'; ?></td>
                                            <td><?= isset($pps['longitude']) && $pps['longitude'] !== null && $pps['longitude'] !== '' ? e($pps['longitude']) : '—'; ?></td>
                                            <td>
                                                <div class="form-button-action">
                                                    <a href="edit_perpustakaan.php?id=<?= $pps['id_perpustakaan']; ?>" class="btn btn-success" title=""><i class="fa fa-edit"></i>Edit</a>
                                                    <a href="hapus_perpustakaan.php?id=<?= $pps['id_perpustakaan']; ?>" onclick="return confirm('Yakin hapus data?');" class="btn btn-danger" title=""><i class="fa fa-trash"></i>Hapus</a>     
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

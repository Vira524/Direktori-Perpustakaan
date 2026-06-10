<?php
require 'koneksi.php';

$id = admin_get_int('id');
if ($id <= 0) {
    admin_redirect('kecamatan.php', 'ID tidak valid.', true);
}

$delete = admin_query($conn, "DELETE FROM kecamatan WHERE id_kecamatan = $id");
if (!$delete['ok']) {
    admin_redirect('kecamatan.php', 'Gagal menghapus data: ' . $delete['error'], true);
}

admin_redirect('kecamatan.php', 'Berhasil menghapus data kecamatan');

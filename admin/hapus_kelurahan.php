<?php
require 'koneksi.php';

$id = admin_get_int('id');
if ($id <= 0) {
    admin_redirect('kelurahan.php', 'ID tidak valid.', true);
}

$delete = admin_query($conn, "DELETE FROM kelurahan WHERE id_kelurahan = $id");
if (!$delete['ok']) {
    admin_redirect('kelurahan.php', 'Gagal menghapus data: ' . $delete['error'], true);
}

admin_redirect('kelurahan.php', 'Berhasil menghapus data kelurahan');

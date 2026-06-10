<?php
require 'koneksi.php';

$id = admin_get_int('id');
if ($id <= 0) {
    admin_redirect('jenis.php', 'ID tidak valid.', true);
}

$delete = admin_query($conn, "DELETE FROM jenis WHERE id_jenis = $id");
if (!$delete['ok']) {
    admin_redirect('jenis.php', 'Gagal menghapus data: ' . $delete['error'], true);
}

admin_redirect('jenis.php', 'Berhasil menghapus data');

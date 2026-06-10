<?php
require 'koneksi.php';

$id = admin_get_int('id');
if ($id <= 0) {
    admin_redirect('perpustakaan.php', 'ID tidak valid.', true);
}

$delete = admin_query($conn, "DELETE FROM perpustakaan WHERE id_perpustakaan = $id");
if (!$delete['ok']) {
    admin_redirect('perpustakaan.php', 'Gagal menghapus data: ' . $delete['error'], true);
}

admin_sync_location_totals($conn);
admin_redirect('perpustakaan.php', 'Berhasil menghapus data perpustakaan');

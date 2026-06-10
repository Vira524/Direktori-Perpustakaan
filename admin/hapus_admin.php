<?php
require 'koneksi.php';

$id = admin_get_int('id');
if ($id <= 0) {
    admin_redirect('admin.php', 'ID tidak valid.', true);
}

$delete = admin_query($conn, "DELETE FROM admin WHERE id_admin = $id");
if (!$delete['ok']) {
    admin_redirect('admin.php', 'Gagal menghapus data: ' . $delete['error'], true);
}

admin_redirect('admin.php', 'Berhasil menghapus data');

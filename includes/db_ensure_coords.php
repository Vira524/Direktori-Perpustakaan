<?php
/**
 * Tambah kolom latitude/longitude pada tabel perpustakaan jika belum ada (idempotent).
 */
function db_ensure_perpustakaan_coords($conn) {
    if (!$conn || !($conn instanceof mysqli)) {
        return;
    }
    $r = @$conn->query("SHOW COLUMNS FROM perpustakaan LIKE 'latitude'");
    if ($r && $r->num_rows === 0) {
        @$conn->query(
            'ALTER TABLE perpustakaan ADD COLUMN latitude DECIMAL(10,7) NULL DEFAULT NULL, ADD COLUMN longitude DECIMAL(10,7) NULL DEFAULT NULL'
        );
    }
    if ($r) {
        $r->close();
    }
}

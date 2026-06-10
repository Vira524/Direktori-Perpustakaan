<?php
/**
 * Tambah kolom created_date / last_updated pada tabel perpustakaan jika belum ada (idempotent).
 */
function db_ensure_perpustakaan_timestamps($conn)
{
    if (!$conn || !($conn instanceof mysqli)) {
        return;
    }

    $r = @$conn->query("SHOW COLUMNS FROM perpustakaan LIKE 'created_date'");
    if ($r && $r->num_rows === 0) {
        @$conn->query(
            'ALTER TABLE perpustakaan
             ADD COLUMN created_date DATETIME NULL DEFAULT NULL,
             ADD COLUMN last_updated DATETIME NULL DEFAULT NULL'
        );
        @$conn->query(
            'UPDATE perpustakaan
             SET created_date = COALESCE(created_date, NOW()),
                 last_updated = COALESCE(last_updated, NOW())
             WHERE created_date IS NULL OR last_updated IS NULL'
        );
    }
    if ($r) {
        $r->close();
    }
}

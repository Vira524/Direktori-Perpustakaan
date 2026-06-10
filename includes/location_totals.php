<?php

function location_escape($conn, $value)
{
    return mysqli_real_escape_string($conn, (string) ($value ?? ''));
}

function location_count_kecamatan($conn, $nama_kecamatan)
{
    $nama = location_escape($conn, $nama_kecamatan);
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM perpustakaan WHERE kecamatan = '$nama'");
    if (!$result) {
        return 0;
    }
    $row = mysqli_fetch_assoc($result);
    return (int) ($row['total'] ?? 0);
}

function location_count_kelurahan($conn, $nama_kelurahan, $nama_kecamatan)
{
    $kel = location_escape($conn, $nama_kelurahan);
    $kec = location_escape($conn, $nama_kecamatan);
    $result = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM perpustakaan WHERE kelurahan = '$kel' AND kecamatan = '$kec'"
    );
    if (!$result) {
        return 0;
    }
    $row = mysqli_fetch_assoc($result);
    return (int) ($row['total'] ?? 0);
}

function location_sync_totals($conn)
{
    $sqlKecamatan = 'UPDATE kecamatan k
        LEFT JOIN (
            SELECT kecamatan, COUNT(*) AS cnt
            FROM perpustakaan
            GROUP BY kecamatan
        ) p ON p.kecamatan = k.nama_kecamatan
        SET k.total_perpustakaan = IFNULL(p.cnt, 0)';

    if (!mysqli_query($conn, $sqlKecamatan)) {
        return ['ok' => false, 'error' => mysqli_error($conn)];
    }

    $sqlKelurahan = 'UPDATE kelurahan kl
        INNER JOIN kecamatan k ON k.id_kecamatan = kl.id_kecamatan
        LEFT JOIN (
            SELECT kecamatan, kelurahan, COUNT(*) AS cnt
            FROM perpustakaan
            GROUP BY kecamatan, kelurahan
        ) p ON p.kecamatan = k.nama_kecamatan AND p.kelurahan = kl.nama_kelurahan
        SET kl.total_perpustakaan = IFNULL(p.cnt, 0)';

    if (!mysqli_query($conn, $sqlKelurahan)) {
        return ['ok' => false, 'error' => mysqli_error($conn)];
    }

    return ['ok' => true, 'error' => ''];
}

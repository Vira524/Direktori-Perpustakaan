<?php
/**
 * Data JSON untuk beranda dan direktori publik.
 * Mendukung filter + pagination server-side, tetap kompatibel jika dipanggil tanpa parameter.
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once dirname(__DIR__) . '/koneksi_public.php';

$sosmed = [
    'email' => 'mailto:malanglib@gmail.com',
    'whatsapp' => 'https://api.whatsapp.com/send?phone=6281553401944&text=admin%20untuk%20informasi%20seputar%20layanan%20perpustakaan%20dan%20kunjungan',
    'instagram' => 'https://www.instagram.com/dispussipda_malkot/?hl=id',
    'facebook' => 'https://web.facebook.com/perpustakaan.malang/?_rdc=1&_rdr',
    'tiktok' => 'https://www.tiktok.com/@dispussipda_kotamalang',
    'x' => 'https://x.com/perpusmalang',
    'youtube' => 'https://www.youtube.com/@malanglib',
];

function dp_param($key, $max = 120)
{
    $value = isset($_GET[$key]) ? trim((string) $_GET[$key]) : '';
    if ($value === '') {
        return '';
    }
    return substr($value, 0, $max);
}

function dp_bind_params($stmt, $types, array &$params)
{
    if ($types === '') {
        return true;
    }

    $bind = [$stmt, $types];
    foreach ($params as $key => $value) {
        $bind[] = &$params[$key];
    }

    return call_user_func_array('mysqli_stmt_bind_param', $bind);
}

function dp_fetch_prepared($conn, $sql, $types = '', array $params = [])
{
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return false;
    }

    if (!dp_bind_params($stmt, $types, $params)) {
        mysqli_stmt_close($stmt);
        return false;
    }

    if (!mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return false;
    }

    $result = mysqli_stmt_get_result($stmt);
    $rows = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
    }
    mysqli_stmt_close($stmt);

    return $rows;
}

function dp_count_prepared($conn, $sql, $types = '', array $params = [])
{
    $rows = dp_fetch_prepared($conn, $sql, $types, $params);
    if ($rows === false || !isset($rows[0]['total_data'])) {
        return false;
    }

    return (int) $rows[0]['total_data'];
}

if (!$conn_public) {
    echo json_encode([
        'ok' => false,
        'error' => 'database_unavailable',
        'jenis' => [],
        'kecamatan' => [],
        'kelurahan' => [],
        'kelurahan_all' => [],
        'perpustakaan' => [],
        'total_perpustakaan' => 0,
        'total_data' => 0,
        'total_page' => 0,
        'page' => 1,
        'limit' => 0,
        'sosmed' => $sosmed,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$jenis_filter = dp_param('jenis');
$kecamatan_filter = dp_param('kecamatan');
$kelurahan_filter = dp_param('kelurahan');
$search_filter = dp_param('q', 180);
$letter_filter = strtoupper(dp_param('letter', 4));
$letter_filter = preg_match('/^[A-Z]$/', $letter_filter) ? $letter_filter : '';

$page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$limit_raw = isset($_GET['limit']) ? (int) $_GET['limit'] : 0;
$use_pagination = $limit_raw > 0;
$limit = $use_pagination ? min(50, max(1, $limit_raw)) : 0;

$jenis = [];
$q1 = mysqli_query($conn_public, 'SELECT id_jenis, jenis_perpustakaan, deskripsi_jenis, total FROM jenis ORDER BY id_jenis ASC');
if ($q1) {
    while ($r = mysqli_fetch_assoc($q1)) {
        $jenis[] = [
            'id_jenis' => (int) $r['id_jenis'],
            'jenis_perpustakaan' => $r['jenis_perpustakaan'],
            'deskripsi_jenis' => $r['deskripsi_jenis'],
            'total' => (int) $r['total'],
            'gambar_url' => 'api/gambar_jenis.php?id=' . (int) $r['id_jenis'],
        ];
    }
}

$kecamatan = [];
$q2 = mysqli_query(
    $conn_public,
    'SELECT k.id_kecamatan, k.nama_kecamatan, k.total_kelurahan,
        IFNULL(p.cnt, 0) AS total_perpustakaan
     FROM kecamatan k
     LEFT JOIN (
         SELECT kecamatan, COUNT(*) AS cnt
         FROM perpustakaan
         GROUP BY kecamatan
     ) p ON p.kecamatan = k.nama_kecamatan
     ORDER BY k.id_kecamatan ASC'
);
if ($q2) {
    while ($r = mysqli_fetch_assoc($q2)) {
        $kecamatan[] = [
            'id_kecamatan' => (int) $r['id_kecamatan'],
            'nama_kecamatan' => $r['nama_kecamatan'],
            'total_kelurahan' => (int) $r['total_kelurahan'],
            'total' => (int) $r['total_perpustakaan'],
            'total_perpustakaan' => (int) $r['total_perpustakaan'],
        ];
    }
}

$kelurahan_all = [];
$q3 = mysqli_query(
    $conn_public,
    'SELECT kl.id_kelurahan, kl.nama_kelurahan, kl.id_kecamatan,
        IFNULL(p.cnt, 0) AS total_perpustakaan
     FROM kelurahan kl
     INNER JOIN kecamatan k ON k.id_kecamatan = kl.id_kecamatan
     LEFT JOIN (
         SELECT kecamatan, kelurahan, COUNT(*) AS cnt
         FROM perpustakaan
         GROUP BY kecamatan, kelurahan
     ) p ON p.kecamatan = k.nama_kecamatan AND p.kelurahan = kl.nama_kelurahan
     ORDER BY kl.id_kecamatan ASC, kl.nama_kelurahan ASC'
);
if ($q3) {
    while ($r = mysqli_fetch_assoc($q3)) {
        $kelurahan_all[] = [
            'id_kelurahan' => (int) $r['id_kelurahan'],
            'nama_kelurahan' => $r['nama_kelurahan'],
            'id_kecamatan' => (int) $r['id_kecamatan'],
            'total' => (int) $r['total_perpustakaan'],
            'total_perpustakaan' => (int) $r['total_perpustakaan'],
        ];
    }
}

$kecamatan_id = null;
if ($kecamatan_filter !== '') {
    foreach ($kecamatan as $item) {
        if ($item['nama_kecamatan'] === $kecamatan_filter) {
            $kecamatan_id = (int) $item['id_kecamatan'];
            break;
        }
    }
}

$kelurahan = [];
foreach ($kelurahan_all as $item) {
    if ($kecamatan_id === null || (int) $item['id_kecamatan'] === $kecamatan_id) {
        $kelurahan[] = $item;
    }
}

$where = [];
$types = '';
$values = [];

if ($jenis_filter !== '') {
    $where[] = 'jenis = ?';
    $types .= 's';
    $values[] = $jenis_filter;
}
if ($kecamatan_filter !== '') {
    $where[] = 'kecamatan = ?';
    $types .= 's';
    $values[] = $kecamatan_filter;
}
if ($kelurahan_filter !== '') {
    $where[] = 'kelurahan = ?';
    $types .= 's';
    $values[] = $kelurahan_filter;
}
if ($letter_filter !== '') {
    $where[] = 'UPPER(LEFT(nama_perpustakaan, 1)) = ?';
    $types .= 's';
    $values[] = $letter_filter;
}
if ($search_filter !== '') {
    $like = '%' . $search_filter . '%';
    $where[] = '(nama_perpustakaan LIKE ? OR alamat LIKE ? OR jenis LIKE ? OR kecamatan LIKE ? OR kelurahan LIKE ?)';
    $types .= 'sssss';
    $values[] = $like;
    $values[] = $like;
    $values[] = $like;
    $values[] = $like;
    $values[] = $like;
}

$where_sql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$count_sql = 'SELECT COUNT(*) AS total_data FROM perpustakaan' . $where_sql;
$total_data = dp_count_prepared($conn_public, $count_sql, $types, $values);

if ($total_data === false) {
    echo json_encode([
        'ok' => false,
        'error' => 'query_failed',
        'jenis' => $jenis,
        'kecamatan' => $kecamatan,
        'kelurahan' => $kelurahan,
        'kelurahan_all' => $kelurahan_all,
        'perpustakaan' => [],
        'sosmed' => $sosmed,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$total_page = $use_pagination && $total_data > 0 ? (int) ceil($total_data / $limit) : ($use_pagination ? 0 : 1);
if ($use_pagination && $total_page > 0 && $page > $total_page) {
    $page = $total_page;
}
$offset = $use_pagination ? (($page - 1) * $limit) : 0;

$data_sql = 'SELECT id_perpustakaan, jenis, nama_perpustakaan, kecamatan, kelurahan, alamat, website
             FROM perpustakaan' . $where_sql . ' ORDER BY nama_perpustakaan ASC';
$data_types = $types;
$data_values = $values;
if ($use_pagination) {
    $data_sql .= ' LIMIT ? OFFSET ?';
    $data_types .= 'ii';
    $data_values[] = $limit;
    $data_values[] = $offset;
}

$rows = dp_fetch_prepared($conn_public, $data_sql, $data_types, $data_values);
if ($rows === false) {
    echo json_encode([
        'ok' => false,
        'error' => 'query_failed',
        'jenis' => $jenis,
        'kecamatan' => $kecamatan,
        'kelurahan' => $kelurahan,
        'kelurahan_all' => $kelurahan_all,
        'perpustakaan' => [],
        'sosmed' => $sosmed,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$perpustakaan = [];
foreach ($rows as $r) {
    $perpustakaan[] = [
        'id_perpustakaan' => (int) $r['id_perpustakaan'],
        'jenis' => $r['jenis'],
        'nama_perpustakaan' => $r['nama_perpustakaan'],
        'kecamatan' => $r['kecamatan'],
        'kelurahan' => $r['kelurahan'],
        'alamat' => $r['alamat'],
        'website' => $r['website'],
        'gambar_url' => 'api/gambar_perpustakaan.php?id=' . (int) $r['id_perpustakaan'],
    ];
}

echo json_encode([
    'ok' => true,
    'jenis' => $jenis,
    'kecamatan' => $kecamatan,
    'kelurahan' => $kelurahan,
    'kelurahan_all' => $kelurahan_all,
    'perpustakaan' => $perpustakaan,
    'total_perpustakaan' => $total_data,
    'total_data' => $total_data,
    'total_page' => $total_page,
    'page' => $page,
    'limit' => $limit,
    'filters' => [
        'jenis' => $jenis_filter,
        'kecamatan' => $kecamatan_filter,
        'kelurahan' => $kelurahan_filter,
        'q' => $search_filter,
        'letter' => $letter_filter,
    ],
    'sosmed' => $sosmed,
], JSON_UNESCAPED_UNICODE);

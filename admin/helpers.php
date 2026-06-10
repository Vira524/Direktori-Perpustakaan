<?php
mysqli_report(MYSQLI_REPORT_OFF);

require_once __DIR__ . '/../includes/location_totals.php';

if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

function admin_escape($conn, $value)
{
    return mysqli_real_escape_string($conn, (string) ($value ?? ''));
}

function admin_get_int($key, $default = 0)
{
    return isset($_GET[$key]) ? (int) $_GET[$key] : $default;
}

function admin_post_str($key, $default = '')
{
    return isset($_POST[$key]) ? trim((string) $_POST[$key]) : $default;
}

function admin_redirect($url, $message = null, $isError = false)
{
    if ($message !== null) {
        $_SESSION['msg'] = $message;
        $_SESSION['msg_error'] = $isError ? 1 : 0;
    }
    header('location:' . $url);
    exit;
}

function admin_query($conn, $sql)
{
    $result = mysqli_query($conn, $sql);
    if ($result === false) {
        return ['ok' => false, 'error' => mysqli_error($conn), 'result' => null];
    }
    return ['ok' => true, 'error' => '', 'result' => $result];
}

function admin_validate_required(array $fields)
{
    foreach ($fields as $label => $value) {
        if ($value === '' || $value === null) {
            return $label . ' wajib diisi.';
        }
    }
    return null;
}

function admin_validate_in_list($value, array $allowed, $label)
{
    if (!in_array($value, $allowed, true)) {
        return $label . ' tidak valid.';
    }
    return null;
}

function admin_perpustakaan_jenis_list()
{
    return ['Perpustakaan Khusus', 'Perpustakaan Perguruan Tinggi', 'Perpustakaan Sekolah', 'Perpustakaan Umum'];
}

function admin_perpustakaan_kecamatan_list()
{
    return ['Blimbing', 'Kedungkandang', 'Klojen', 'Lowokwaru', 'Sukun'];
}

function admin_perpustakaan_kelurahan_list()
{
    return [
        'Arjosari', 'Balearjosari', 'Blimbing', 'Bunulrejo', 'Jodipan', 'Kesatrian', 'Pandanwangi',
        'Purwantoro', 'Purwodadi', 'Polehan', 'Polowijen', 'Arjowinangun', 'Bumiayu', 'Buring',
        'Cemorokandang', 'Kedungkandang', 'Kotalama', 'Lesanpuro', 'Madyopuro', 'Mergosono',
        'Sawojajar', 'Tlogowaru', 'Wonokoyo', 'Bareng', 'Gading Kasri', 'Kasin', 'Kauman',
        'Kiduldalem', 'Klojen', 'Oro-Oro Dowo', 'Penanggungan', 'Rampal Celaket', 'Samaan',
        'Sukoharjo', 'Dinoyo', 'Jatimulyo', 'Ketawanggede', 'Lowokwaru', 'Merjosari', 'Mojolangu',
        'Sumbersari', 'Tasikmadu', 'Tlogomas', 'Tulusrejo', 'Tunjungsekar', 'Tunggulwulung',
        'Bakalankrajan', 'Bandungrejosari', 'Bandulan', 'Ciptomulyo', 'Gadang', 'Karangbesuki',
        'Kebonsari', 'Mulyorejo', 'Pisangcandi', 'Sukun', 'Tanjungrejo',
    ];
}

function admin_perpustakaan_layanan_list()
{
    return ['Terbuka', 'Tertutup', 'Campuran'];
}

function admin_set_display_name($conn)
{
    global $nama;
    $nama = 'Admin';
    if (empty($_SESSION['email'])) {
        return;
    }
    $email = admin_escape($conn, $_SESSION['email']);
    $q = admin_query($conn, "SELECT nama_admin FROM admin WHERE email = '$email' LIMIT 1");
    if ($q['ok'] && ($row = mysqli_fetch_assoc($q['result']))) {
        $nama = $row['nama_admin'] ?: $_SESSION['email'];
        return;
    }
    $nama = $_SESSION['email'];
}

function admin_update_blob($conn, $table, $idColumn, $id, $blobColumn, $blobData)
{
    $stmt = mysqli_prepare($conn, "UPDATE `$table` SET `$blobColumn` = ? WHERE `$idColumn` = ?");
    if (!$stmt) {
        return ['ok' => false, 'error' => mysqli_error($conn)];
    }
    $null = null;
    mysqli_stmt_bind_param($stmt, 'bi', $null, $id);
    mysqli_stmt_send_long_data($stmt, 0, $blobData);
    $executed = mysqli_stmt_execute($stmt);
    $error = $executed ? '' : mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    return ['ok' => $executed, 'error' => $error];
}

function admin_parse_coord($raw)
{
    $raw = trim((string) $raw);
    if ($raw === '' || !is_numeric(str_replace(',', '.', $raw))) {
        return null;
    }
    return (float) str_replace(',', '.', $raw);
}

function admin_coord_sql($conn, $value)
{
    if ($value === null) {
        return 'NULL';
    }
    return "'" . admin_escape($conn, (string) $value) . "'";
}

function admin_render_flash()
{
    if (empty($_SESSION['msg'])) {
        return;
    }
    $class = !empty($_SESSION['msg_error']) ? 'alert-danger' : 'alert-success';
    echo '<div class="alert ' . $class . '" role="alert" id="msg">' . e($_SESSION['msg']) . '</div>';
    $_SESSION['msg'] = '';
    $_SESSION['msg_error'] = 0;
}

function admin_sync_location_totals($conn)
{
    return location_sync_totals($conn);
}

<?php
$title = 'Tambah Data Admin';
require 'koneksi.php';

if (isset($_POST['btn-simpan'])) {
    $nama = admin_post_str('nama_admin');
    $email = admin_post_str('email');
    $passwordRaw = admin_post_str('password');
    $role = admin_post_str('role');

    $err = admin_validate_required([
        'Nama admin' => $nama,
        'Email' => $email,
        'Password' => $passwordRaw,
        'Role' => $role,
    ]);
    if ($err) {
        admin_redirect('tambah_admin.php', $err, true);
    }

    $nama = admin_escape($conn, $nama);
    $email = admin_escape($conn, $email);
    $role = admin_escape($conn, $role);
    $password = md5($passwordRaw);
    $query = "INSERT INTO admin (nama_admin, email, password, role) VALUES ('$nama', '$email', '$password', '$role')";
    $insert = admin_query($conn, $query);
    if (!$insert['ok']) {
        admin_redirect('tambah_admin.php', 'Gagal menambahkan data: ' . $insert['error'], true);
    }

    admin_redirect('admin.php', 'Berhasil menambahkan admin baru');
}

require 'header.php';
?>
<div class="content-wrapper">
    <section class="content-header">
        <div class="box">
            <div class="box-header">
              <h3 class="box-title"> Tambah Data Admin</h3>
            </div>
            <?php admin_render_flash(); ?>
            <!-- form start -->
                    <form action="" method="POST">
                        <div class="box-body">
                            <div class="form-group">
                                <label for="largeInput">Nama Admin</label>
                                <input type="text" name="nama_admin" class="form-control form-control" id="defaultInput" placeholder="Nama...">
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Email</label>
                                <input type="text" name="email" class="form-control form-control" id="defaultInput" placeholder="Email...">
                            </div>
                            <div class="form-group">
                                <label for="largeInput">Password</label>
                                <input type="text" name="password" class="form-control form-control" id="defaultInput" placeholder="Pass...">
                            </div>
                            <div class="form-group">
                                <label for="defaultSelect">Role</label>
                                <select name="role" class="form-control form-control" id="defaultSelect">
                                    <option value="admin">Admin</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                            <div class="card-action">
                                <button type="submit" name="btn-simpan" class="btn btn-success">Submit</button>
                                <!-- <button class="btn btn-danger">Cancel</button> -->
                                <a href="javascript:void(0)" onclick="window.history.back();" class="btn btn-danger">Batal</a>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require 'footer.php'; ?>
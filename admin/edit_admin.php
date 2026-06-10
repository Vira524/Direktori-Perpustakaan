<?php
$title = 'Edit Data Admin';
require 'koneksi.php';

$roleOptions = ['admin'];
$id = admin_get_int('id');
if ($id <= 0) {
    admin_redirect('admin.php', 'ID tidak valid.', true);
}

$query = "SELECT * FROM admin WHERE id_admin = $id";
$queryedit = mysqli_query($conn, $query);

if (isset($_POST['btn-simpan'])) {
    $nama = admin_post_str('nama_admin');
    $email = admin_post_str('email');
    $rolePost = admin_post_str('role');

    $err = admin_validate_required([
        'Nama admin' => $nama,
        'Email' => $email,
        'Role' => $rolePost,
    ]);
    if (!$err) {
        $err = admin_validate_in_list($rolePost, $roleOptions, 'Role');
    }
    if ($err) {
        admin_redirect('edit_admin.php?id=' . $id, $err, true);
    }

    $nama = admin_escape($conn, $nama);
    $email = admin_escape($conn, $email);
    $rolePost = admin_escape($conn, $rolePost);

    if (admin_post_str('password') !== '') {
        $password = md5(admin_post_str('password'));
        $query = "UPDATE admin SET nama_admin = '$nama', email = '$email', role = '$rolePost', password = '$password' WHERE id_admin = $id";
    } else {
        $query = "UPDATE admin SET nama_admin = '$nama', email = '$email', role = '$rolePost' WHERE id_admin = $id";
    }

    $update = admin_query($conn, $query);
    if (!$update['ok']) {
        admin_redirect('edit_admin.php?id=' . $id, 'Gagal mengubah data: ' . $update['error'], true);
    }

    admin_redirect('admin.php', 'Berhasil mengubah data admin');
}

require 'header.php';
?>
<div class="content-wrapper">
    <section class="content-header">
    <div class="box">
        <div class="box-header">
                        <div class="box-title"><?= e($title); ?></div>
                    </div>
                    <?php admin_render_flash(); ?>
                    <?php while ($edit = mysqli_fetch_assoc($queryedit)) { ?>
                        <form action="" method="POST">
                            <div class="box-body">
                                <div class="form-group">
                                    <label for="largeInput">Nama Admin</label>
                                    <input type="text" name="nama_admin" class="form-control form-control" id="defaultInput" value="<?= e($edit['nama_admin']); ?>" placeholder="Nama..." required>
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Email</label>
                                    <input type="text" name="email" class="form-control form-control" id="defaultInput" value="<?= e($edit['email']); ?>" placeholder="Email..." required>
                                </div>
                                <div class="form-group">
                                    <label for="largeInput">Password</label>
                                    <input type="text" name="password" class="form-control form-control" id="defaultInput">
                                    <small>Kosongkan jika tidak melakukan perubahan password</small>
                                </div>
                                <div class="form-group">
                                    <label for="defaultSelect">Role</label>
                                    <select name="role" class="form-control form-control" id="defaultSelect" required>
                                        <?php foreach ($roleOptions as $key) : ?>
                                            <option value="<?= e($key); ?>"<?= $key === $edit['role'] ? ' selected' : ''; ?>><?= e(ucfirst($key)); ?></option>
                                        <?php endforeach ?>
                                    </select>
                                </div>
                                <div class="card-action">
                                    <button type="submit" name="btn-simpan" class="btn btn-success">Submit</button>
                                    <a href="javascript:void(0)" onclick="window.history.back();" class="btn btn-danger">Batal</a>
                                </div>
                        </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php } ?>
<?php require 'footer.php'; ?>

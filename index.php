<?php
$msg = isset($_GET['message']) ? htmlspecialchars($_GET['message'], ENT_QUOTES, 'UTF-8') : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>Direktori Perpustakaan — Login</title>
  <meta charset="utf-8">
  <script src="assets/js/public-base.js"></script>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="globalsnew.css" />
  <link rel="stylesheet" href="stylenew.css" />
  <link rel="stylesheet" href="assets/css/direktori-responsive-overrides.css" />
</head>
<body>
<div class="BERANDA BERANDA--login">
  <div class="rectangle"></div>
  <div data-dp-header-mount></div>

  <main class="dp-login-page">
    <div class="dp-site-shell">
      <div class="login-panel">
        <div class="login-panel__brand">
          <img class="login-panel__brand-icon" src="assets/img/logo/logo_direktori.png" alt="" />
          <h1>Login</h1>
        </div>
        <hr class="login-panel__rule" />
        <?php if ($msg !== '') { ?>
        <div class="alert-danger" role="alert"><?php echo $msg; ?></div>
        <?php } ?>
        <form role="form" method="post" action="cek_login.php">
          <div class="form-group">
            <label for="email">Email Admin</label>
            <input type="text" class="dp-login-input" id="email" name="email" required placeholder="Enter Email...">
          </div>
          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" class="dp-login-input" id="password" name="password" required placeholder="Enter Password...">
          </div>
          <button type="submit" name="login" class="login-panel__submit">Login</button>
        </form>
      </div>
    </div>
  </main>

  <div data-dp-footer-mount></div>
</div>
<script src="package/widget.js"></script>
</body>
</html>

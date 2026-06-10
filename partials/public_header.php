<?php
/** Header & navigasi publik. */
if (!isset($public_base)) {
  $script = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', (string) $_SERVER['SCRIPT_NAME']) : '';
  $dir = $script !== '' ? dirname($script) : '';
  if ($dir === '/' || $dir === '.' || $dir === '') {
    $public_base = '';
  } else {
    $public_base = rtrim($dir, '/') . '/';
  }
}
$root = ($public_base === '') ? '/' : rtrim($public_base, '/') . '/';
?>
<header class="header dp-public-header" role="banner">
  <div class="dp-site-shell">
    <div class="logo-2 dp-public-header__logos" aria-label="Logo institusi">
    <img class="seal-of-malang-city" src="<?php echo $root; ?>assets/img/logo/logo_malang.png" alt="Lambang Kota Malang" />
    <img class="LOGO-HUT-KOTA" src="<?php echo $root; ?>assets/img/logo/logohutmalang112.png" alt="Logo HUT 112 Kota Malang" />
    <img class="lambang-UM" src="<?php echo $root; ?>assets/img/logo/logo_um.jpg" alt="Lambang Universitas Malang" />
    <img class="logo-tersier" src="<?php echo $root; ?>assets/img/logo/logo_dikti.png" alt="Logo Dikti Saintek Berdampak" />
    <img class="contemporary-library" src="<?php echo $root; ?>assets/img/logo/logo_direktori.png" alt="Logo Direktori Perpustakaan" />
  </div>
  <nav class="dp-public-header__nav frame-27" aria-label="Navigasi utama">
    <a href="<?php echo $root; ?>beranda.html" class="dp-public-header__link text-wrapper-16">Beranda</a>
    <a href="<?php echo $root; ?>direktori.html" class="dp-public-header__link text-wrapper-16">Direktori Perpustakaan</a>
    <a href="<?php echo $root; ?>tentang.html" class="dp-public-header__link text-wrapper-16">Tentang</a>
  </nav>
  </div>
</header>

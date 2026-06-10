<?php
if (!isset($root)) {
  $pb = isset($public_base) ? $public_base : '';
  $root = ($pb === '') ? '/' : rtrim($pb, '/') . '/';
}
?>
<footer class="dp-public-footer" role="contentinfo">
  <div class="dp-site-shell dp-public-footer__grid">
    <div class="dp-public-footer__contact">
      <div class="dp-public-footer__logos" aria-label="Logo institusi footer">
        <img class="dp-public-footer__logo" src="<?php echo $root; ?>assets/img/logo/logo_malang.png" alt="Lambang Kota Malang" />
        <img class="dp-public-footer__logo" src="<?php echo $root; ?>assets/img/logo/logohutmalang112.png" alt="Logo HUT 112 Kota Malang" />
        <img class="dp-public-footer__logo" src="<?php echo $root; ?>assets/img/logo/logo_um.jpg" alt="Lambang Universitas Malang" />
        <img class="dp-public-footer__logo" src="<?php echo $root; ?>assets/img/logo/logo_dikti.png" alt="Logo Dikti Saintek Berdampak" />
        <img class="dp-public-footer__logo" src="<?php echo $root; ?>assets/img/logo/logo_direktori.png" alt="Logo Direktori Perpustakaan" />
      </div>
      <p class="dp-public-footer__heading">Hubungi Kami</p>
      <p class="dp-public-footer__email">malanglib@gmail.com</p>
      <div class="static-social-icons" role="list" aria-label="Media sosial">
        <a class="social-icon-link" role="listitem" href="mailto:malanglib@gmail.com" aria-label="Email"><span class="social-icon-text" aria-hidden="true">@</span></a>
        <a class="social-icon-link" role="listitem" href="https://api.whatsapp.com/send?phone=6281553401944&amp;text=admin%20untuk%20informasi%20seputar%20layanan%20perpustakaan%20dan%20kunjungan" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><img src="<?php echo $root; ?>assets/img/logo/wa.png" alt="" loading="lazy" /></a>
        <a class="social-icon-link" role="listitem" href="https://www.instagram.com/dispussipda_malkot/?hl=id" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><img src="<?php echo $root; ?>assets/img/logo/ig.png" alt="" loading="lazy" /></a>
        <a class="social-icon-link" role="listitem" href="https://web.facebook.com/perpustakaan.malang/?_rdc=1&amp;_rdr" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><img src="<?php echo $root; ?>assets/img/logo/fb.png" alt="" loading="lazy" /></a>
        <a class="social-icon-link" role="listitem" href="https://www.tiktok.com/@dispussipda_kotamalang" target="_blank" rel="noopener noreferrer" aria-label="TikTok"><img src="<?php echo $root; ?>assets/img/logo/tt.png" alt="" loading="lazy" /></a>
        <a class="social-icon-link" role="listitem" href="https://x.com/perpusmalang" target="_blank" rel="noopener noreferrer" aria-label="X"><img src="<?php echo $root; ?>assets/img/logo/x.png" alt="" loading="lazy" /></a>
        <a class="social-icon-link" role="listitem" href="https://www.youtube.com/@malanglib" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><img src="<?php echo $root; ?>assets/img/logo/yt.png" alt="" loading="lazy" /></a>
      </div>
    </div>
    <address class="dp-public-footer__address">
      <p class="dp-public-footer__heading">DINAS PERPUSTAKAAN UMUM KOTA MALANG</p>
      <p class="dp-public-footer__text">
        Jl. Besar Ijen No.30A, Oro-oro Dowo, Kec. Klojen<br /><br />Kota Malang, Jawa Timur 65112<br /><br />Telepon
        : (0341) 362005
      </p>
    </address>
    <div class="dp-public-footer__hours">
      <p class="dp-public-footer__heading">JAM OPERASIONAL LAYANAN</p>
      <p class="dp-public-footer__text">
        Senin sd Kamis : 08.30 - 15.30 WIB<br /><br />Jumat : 08.00 - 14.30<br /><br />Sabtu : 09.00 - 13.00
      </p>
    </div>
  </div>
</footer>
<div class="dp-public-footer__copyright">
  <p>Copyright 2026 © Vira Febrianti</p>
</div>

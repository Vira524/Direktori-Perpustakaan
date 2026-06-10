/**
 * Set <base href> agar path relatif (api/, assets/, img/) benar saat app di subfolder
 * mis. http://localhost/Direktori%20Perpustakaan/ — hindari 404 & konteks iframe/file.
 */
(function () {
  if (document.querySelector('base[data-dp-root]')) return;
  if (!/^https?:$/i.test(window.location.protocol)) return;
  var path = window.location.pathname || '/';
  var slash = path.lastIndexOf('/');
  var href = slash > 0 ? path.slice(0, slash + 1) : '/';
  var b = document.createElement('base');
  b.href = href;
  b.setAttribute('data-dp-root', '1');
  var head = document.head || document.getElementsByTagName('head')[0];
  if (head) head.insertBefore(b, head.firstChild);
})();

(function () {
  /* Sinkronkan dengan partials/public_header.html */
  var PUBLIC_HEADER_HTML =
    '<header class="header dp-public-header" role="banner">' +
    '<div class="dp-site-shell">' +
    '<div class="logo-2 dp-public-header__logos" aria-label="Logo institusi">' +
    '<img class="seal-of-malang-city dp-public-header__logo" src="assets/img/logo/logo_malang.png" alt="Lambang Kota Malang" />' +
    '<img class="LOGO-HUT-KOTA dp-public-header__logo" src="assets/img/logo/logohutmalang112.png" alt="Logo HUT 112 Kota Malang" />' +
    '<img class="lambang-UM dp-public-header__logo" src="assets/img/logo/logo_um.jpg" alt="Lambang Universitas Malang" />' +
    '<img class="logo-tersier dp-public-header__logo" src="assets/img/logo/logo_dikti.png" alt="Logo Dikti Saintek Berdampak" />' +
    '<img class="contemporary-library dp-public-header__logo" src="assets/img/logo/logo_direktori.png" alt="Logo Direktori Perpustakaan" />' +
    '</div>' +
    '<nav class="dp-public-header__nav" aria-label="Navigasi utama">' +
    '<a href="beranda.html" class="dp-public-header__link">Beranda</a>' +
    '<a href="direktori.html" class="dp-public-header__link">Direktori Perpustakaan</a>' +
    '<a href="tentang.html" class="dp-public-header__link">Tentang</a>' +
    '</nav>' +
    '</div>' +
    '</header>';

  function basename(path) {
    path = String(path || '').split('?')[0].split('#')[0];
    var parts = path.split('/');
    return parts[parts.length - 1] || 'beranda.html';
  }

  function activeTarget(file) {
    var directoryFiles = {
      'direktori.html': true,
      'detail_perpustakaan.html': true,
      'filteruniv.html': true,
      'perpuskhusus.html': true,
      'perpussekolah.html': true,
      'perpusumum.html': true,
      'perpusum.html': true,
      'perpus_itn.html': true,
    };
    if (directoryFiles[file]) return 'direktori.html';
    if (file === '' || file === 'beranda.html') return 'beranda.html';
    if (file === 'tentang.html') return 'tentang.html';
    return file;
  }

  function markActiveNav() {
    var current = activeTarget(basename(window.location.pathname));
    document.querySelectorAll('.dp-public-header__link, header nav a[href]').forEach(function (link) {
      var target = activeTarget(basename(link.getAttribute('href')));
      if (target === current) {
        link.classList.add('is-active');
        link.setAttribute('aria-current', 'page');
      } else {
        link.classList.remove('is-active');
        link.removeAttribute('aria-current');
      }
    });
  }

  function dpResolve(path) {
    var base = document.querySelector('base[data-dp-root]');
    if (base && base.href) {
      try {
        return new URL(path, base.href).href;
      } catch (e) {}
    }
    return path;
  }

  function injectPartial(url, selector) {
    var mounts = document.querySelectorAll(selector);
    if (!mounts.length) return Promise.resolve(false);
    return fetch(dpResolve(url))
      .then(function (response) {
        if (!response.ok) throw new Error('partial_load_failed');
        return response.text();
      })
      .then(function (html) {
        mounts.forEach(function (mount) {
          mount.outerHTML = html.trim();
        });
        return true;
      })
      .catch(function () {
        return false;
      });
  }

  function loadPublicHeader() {
    var mounts = document.querySelectorAll('[data-dp-header-mount]');
    if (!mounts.length) {
      markActiveNav();
      return Promise.resolve();
    }
    mounts.forEach(function (mount) {
      mount.outerHTML = PUBLIC_HEADER_HTML;
    });
    markActiveNav();
    return Promise.resolve();
  }

  function loadPublicFooter() {
    return injectPartial('partials/public_footer.html', '[data-dp-footer-mount]');
  }

  function initPublicShell() {
    loadPublicHeader().then(loadPublicFooter);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPublicShell);
  } else {
    initPublicShell();
  }
})();

/**
 * Data publik direktori: filter beranda, filter direktori, pagination, kartu, footer sosial.
 */
(function () {
  'use strict';

  var FALLBACK_PERPUS = 'assets/img/direktori/perpus_um.jpg';
  var FALLBACK_JENIS = 'assets/img/logo/logo_direktori.png';

  function appUrl(path) {
    try {
      return new URL(path, document.baseURI || window.location.href).href;
    } catch (e) {
      return path;
    }
  }

  function resolveApiUrl() {
    if (typeof window.DIREKTORI_API_URL === 'string' && window.DIREKTORI_API_URL) {
      return window.DIREKTORI_API_URL;
    }
    return appUrl('api/direktori_data.php');
  }

  var API = resolveApiUrl();

  function jenisSelengkapnyaHref(nama) {
    var m = {
      'Perpustakaan Khusus': 'perpuskhusus.html',
      'Perpustakaan Perguruan Tinggi': 'filteruniv.html',
      'Perpustakaan Sekolah': 'perpussekolah.html',
      'Perpustakaan Umum': 'perpusumum.html',
    };
    return m[nama] || 'direktori.html';
  }

  function escapeHtml(s) {
    if (s == null) return '';
    return String(s)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function normalizeSocialUrl(key, url) {
    url = String(url || '').trim();
    if (key === 'email') {
      if (!url) return 'mailto:malanglib@gmail.com';
      return url.indexOf('mailto:') === 0 ? url : 'mailto:' + url;
    }
    return url;
  }

  function renderSosmed(container, sosmed) {
    if (!container) return;
    sosmed = sosmed || {};
    var links = [
      { key: 'email', label: 'Email', text: '@', href: sosmed.email },
      { key: 'whatsapp', label: 'WhatsApp', icon: 'assets/img/logo/wa.png', href: sosmed.whatsapp },
      { key: 'instagram', label: 'Instagram', icon: 'assets/img/logo/ig.png', href: sosmed.instagram },
      { key: 'facebook', label: 'Facebook', icon: 'assets/img/logo/fb.png', href: sosmed.facebook },
      { key: 'tiktok', label: 'TikTok', icon: 'assets/img/logo/tt.png', href: sosmed.tiktok },
      { key: 'x', label: 'X', icon: 'assets/img/logo/x.png', href: sosmed.x },
      { key: 'youtube', label: 'YouTube', icon: 'assets/img/logo/yt.png', href: sosmed.youtube },
    ];

    var html = links
      .map(function (item) {
        var href = normalizeSocialUrl(item.key, item.href);
        if (!href) return '';
        var external = /^https?:\/\//i.test(href);
        var icon = item.icon
          ? '<img src="' + escapeHtml(appUrl(item.icon)) + '" alt="" loading="lazy" />'
          : '<span class="social-icon-text" aria-hidden="true">' + escapeHtml(item.text || item.label) + '</span>';
        return (
          '<a class="social-icon-link" role="listitem" href="' +
          escapeHtml(href) +
          '"' +
          (external ? ' target="_blank" rel="noopener noreferrer"' : '') +
          ' aria-label="' +
          escapeHtml(item.label) +
          '">' +
          icon +
          '<span class="sr-only">' +
          escapeHtml(item.label) +
          '</span></a>'
        );
      })
      .join('');

    container.innerHTML = '<div class="social-icon-list" role="list">' + html + '</div>';
  }

  function fillSelect(sel, items, valueKey, labelKey, allLabel, selectedValue) {
    if (!sel) return;
    var selected = selectedValue != null ? String(selectedValue) : sel.value;
    var html = '<option value="">' + escapeHtml(allLabel) + '</option>';
    (items || []).forEach(function (it) {
      var value = it[valueKey] == null ? '' : String(it[valueKey]);
      var label = it[labelKey] == null ? value : String(it[labelKey]);
      html +=
        '<option value="' +
        escapeHtml(value) +
        '">' +
        escapeHtml(label) +
        '</option>';
    });
    sel.innerHTML = html;
    if (selected) {
      sel.value = selected;
      if (sel.value !== selected) sel.value = '';
    }
  }

  function kecamatanMap(items) {
    var map = {};
    (items || []).forEach(function (it) {
      if (it && it.nama_kecamatan) map[it.nama_kecamatan] = parseInt(it.id_kecamatan, 10);
    });
    return map;
  }

  function filterKelurahan(items, kecamatanName, map) {
    if (!kecamatanName) return items || [];
    var id = map[kecamatanName];
    if (!id) return [];
    return (items || []).filter(function (it) {
      return parseInt(it.id_kecamatan, 10) === id;
    });
  }

  function updateKelurahanSelect(sel, allKelurahan, kecamatanName, map, selectedValue) {
    var items = filterKelurahan(allKelurahan, kecamatanName, map);
    fillSelect(sel, items, 'nama_kelurahan', 'nama_kelurahan', 'Semua Kelurahan', selectedValue || '');
    if (sel && selectedValue && sel.value !== selectedValue) {
      sel.value = '';
    }
  }

  function wireAlphabet(nav, onPick) {
    if (!nav) return;
    nav.addEventListener('click', function (e) {
      var t = e.target.closest('[data-letter]');
      if (!t || !nav.contains(t)) return;
      var letter = t.getAttribute('data-letter') || '';
      nav.querySelectorAll('[data-letter]').forEach(function (el) {
        el.setAttribute('aria-pressed', el === t ? 'true' : 'false');
      });
      onPick(letter);
    });
  }

  function attachImageFallbacks(root, fallback) {
    root = root || document;
    root.querySelectorAll('img[data-fallback-image]').forEach(function (img) {
      img.addEventListener('error', function () {
        if (img.dataset.fallbackApplied === '1') return;
        img.dataset.fallbackApplied = '1';
        img.src = appUrl(img.getAttribute('data-fallback-image') || fallback);
      });
    });
  }

  function cardHtml(p) {
    var title = escapeHtml(p.nama_perpustakaan || 'Tanpa nama');
    var addr = escapeHtml(p.alamat || '');
    var location = [p.kecamatan, p.kelurahan].filter(Boolean).join(', ');
    var img = escapeHtml(appUrl(p.gambar_url || FALLBACK_PERPUS));
    var id = p.id_perpustakaan != null ? String(p.id_perpustakaan) : '';
    var detailHref = id ? 'detail_perpustakaan.html?id=' + encodeURIComponent(id) : 'direktori.html';
    return (
      '<article class="frame-23 dp-card">' +
      '<img class="img-2" src="' +
      img +
      '" alt="' +
      title +
      '" loading="lazy" data-fallback-image="' +
      escapeHtml(FALLBACK_PERPUS) +
      '" />' +
      '<div class="frame-24">' +
      '<div class="frame-25">' +
      '<p class="div-2"><span class="span">' +
      title +
      '</span></p>' +
      '</div>' +
      '<div class="frame-26">' +
      (location ? '<p class="dp-card-location">' + escapeHtml(location) + '</p>' : '') +
      '<p class="text-wrapper-11">' +
      addr +
      '</p>' +
      '<a href="' +
      escapeHtml(detailHref) +
      '" class="text-wrapper-12">Selengkapnya...</a>' +
      '</div></div></article>'
    );
  }

  function renderPerpusGrid(container, list) {
    if (!container) return;
    list = list || [];
    var html = '';
    for (var i = 0; i < list.length; i += 3) {
      html += '<div class="total-2">';
      list.slice(i, i + 3).forEach(function (p) {
        html += cardHtml(p);
      });
      html += '</div>';
    }
    if (!html) {
      html =
        '<p class="dp-empty-grid" role="status">Tidak ada perpustakaan yang cocok dengan filter.</p>';
    }
    container.innerHTML = html;
    attachImageFallbacks(container, FALLBACK_PERPUS);
  }

  function ensurePagination(grid) {
    if (!grid || !grid.parentNode) return null;
    var nav = document.getElementById('dir-pagination');
    if (!nav) {
      nav = document.createElement('nav');
      nav.id = 'dir-pagination';
      nav.className = 'dp-pagination';
      nav.setAttribute('aria-label', 'Pagination direktori perpustakaan');
      grid.parentNode.appendChild(nav);
    }
    return nav;
  }

  function renderPagination(container, pagination) {
    if (!container) return;
    var totalPage = parseInt(pagination.total_page || 0, 10);
    var page = parseInt(pagination.page || 1, 10);
    if (!totalPage || totalPage <= 1) {
      container.innerHTML = '';
      return;
    }

    var pages = [];
    var start = Math.max(1, page - 2);
    var end = Math.min(totalPage, page + 2);
    if (start > 1) pages.push(1);
    if (start > 2) pages.push('gap-start');
    for (var i = start; i <= end; i++) pages.push(i);
    if (end < totalPage - 1) pages.push('gap-end');
    if (end < totalPage) pages.push(totalPage);

    var html =
      '<button type="button" class="dp-page-btn" data-page="' +
      (page - 1) +
      '"' +
      (page <= 1 ? ' disabled' : '') +
      '>Sebelumnya</button>';
    pages.forEach(function (p) {
      if (typeof p === 'string') {
        html += '<span class="dp-page-gap" aria-hidden="true">...</span>';
        return;
      }
      html +=
        '<button type="button" class="dp-page-btn' +
        (p === page ? ' is-active' : '') +
        '" data-page="' +
        p +
        '"' +
        (p === page ? ' aria-current="page"' : '') +
        '>' +
        p +
        '</button>';
    });
    html +=
      '<button type="button" class="dp-page-btn" data-page="' +
      (page + 1) +
      '"' +
      (page >= totalPage ? ' disabled' : '') +
      '>Berikutnya</button>';
    container.innerHTML = html;
  }

  function apiUrlForState(state) {
    var u = new URL(API, window.location.href);
    ['jenis', 'kecamatan', 'kelurahan', 'q'].forEach(function (key) {
      if (state[key]) u.searchParams.set(key, state[key]);
    });
    if (state.letter && state.letter !== 'ALL') u.searchParams.set('letter', state.letter);
    u.searchParams.set('page', String(state.page || 1));
    u.searchParams.set('limit', String(state.limit || 6));
    return u.href;
  }

  function syncUrl(state) {
    var u = new URL(window.location.href);
    ['jenis', 'kecamatan', 'kelurahan', 'q', 'page'].forEach(function (key) {
      u.searchParams.delete(key);
    });
    if (state.jenis) u.searchParams.set('jenis', state.jenis);
    if (state.kecamatan) u.searchParams.set('kecamatan', state.kecamatan);
    if (state.kelurahan) u.searchParams.set('kelurahan', state.kelurahan);
    if (state.q) u.searchParams.set('q', state.q);
    if (state.page && state.page > 1) u.searchParams.set('page', String(state.page));
    window.history.replaceState({}, '', u.pathname + u.search + u.hash);
  }

  function initDirektoriPage(opts) {
    opts = opts || {};
    var forcedJenis = opts.defaultJenis || '';
    var root = document.getElementById('direktori-app');
    if (!root) return;

    var selJenis = document.getElementById('dir-jenis');
    var selKecamatan = document.getElementById('dir-kecamatan');
    var selKelurahan = document.getElementById('dir-kelurahan');
    var inpSearch = document.getElementById('dir-search');
    var countEl = document.getElementById('dir-count');
    var grid = document.getElementById('dir-grid');
    var navAlpha = document.getElementById('dir-alphabet');
    var sosEl = document.getElementById('sosmed-footer');
    var pager = ensurePagination(grid);

    var params = new URLSearchParams(window.location.search);
    var state = {
      letter: 'ALL',
      jenis: params.get('jenis') || forcedJenis || '',
      kecamatan: params.get('kecamatan') || '',
      kelurahan: params.get('kelurahan') || '',
      q: params.get('q') || '',
      page: Math.max(1, parseInt(params.get('page') || '1', 10)),
      limit: 6,
    };
    var meta = { jenis: [], kecamatan: [], kelurahan: [] };
    var kecMap = {};
    var requestSeq = 0;
    var searchTimer = null;

    function populateFilters(data) {
      meta.jenis = data.jenis || meta.jenis || [];
      meta.kecamatan = data.kecamatan || meta.kecamatan || [];
      meta.kelurahan = data.kelurahan_all || data.kelurahan || meta.kelurahan || [];
      kecMap = kecamatanMap(meta.kecamatan);
      fillSelect(selJenis, meta.jenis, 'jenis_perpustakaan', 'jenis_perpustakaan', 'Semua Jenis', state.jenis);
      fillSelect(selKecamatan, meta.kecamatan, 'nama_kecamatan', 'nama_kecamatan', 'Semua Kecamatan', state.kecamatan);
      updateKelurahanSelect(selKelurahan, meta.kelurahan, state.kecamatan, kecMap, state.kelurahan);
      if (selKelurahan && state.kelurahan && selKelurahan.value !== state.kelurahan) {
        state.kelurahan = '';
      }
      if (selJenis) selJenis.value = state.jenis || '';
      if (selKecamatan) selKecamatan.value = state.kecamatan || '';
      if (inpSearch) inpSearch.value = state.q || '';
      renderSosmed(sosEl, data.sosmed);
    }

    function loadData() {
      var seq = ++requestSeq;
      if (countEl) countEl.textContent = 'Memuat data perpustakaan...';
      fetch(apiUrlForState(state))
        .then(function (r) {
          return r.json();
        })
        .then(function (data) {
          if (seq !== requestSeq) return;
          if (!data.ok) {
            if (countEl) countEl.textContent = 'Gagal memuat data.';
            renderPerpusGrid(grid, []);
            renderPagination(pager, { total_page: 0, page: 1 });
            return;
          }
          populateFilters(data);
          state.page = parseInt(data.page || state.page || 1, 10);
          var total = parseInt(data.total_data || 0, 10);
          if (countEl) {
            countEl.textContent =
              total + ' perpustakaan ditemukan' + (data.total_page > 1 ? ' (halaman ' + state.page + ' dari ' + data.total_page + ')' : '');
          }
          renderPerpusGrid(grid, data.perpustakaan || []);
          renderPagination(pager, data);
          syncUrl(state);
        })
        .catch(function () {
          if (seq !== requestSeq) return;
          if (countEl) countEl.textContent = 'Gagal memuat data.';
          renderPerpusGrid(grid, []);
          renderPagination(pager, { total_page: 0, page: 1 });
        });
    }

    function applyFromControls(page) {
      state.jenis = selJenis ? selJenis.value : state.jenis;
      state.kecamatan = selKecamatan ? selKecamatan.value : state.kecamatan;
      state.kelurahan = selKelurahan ? selKelurahan.value : state.kelurahan;
      state.q = inpSearch ? inpSearch.value.trim() : state.q;
      state.page = page || 1;
      loadData();
    }

    if (selKecamatan) {
      selKecamatan.addEventListener('change', function () {
        state.kecamatan = selKecamatan.value;
        state.kelurahan = '';
        updateKelurahanSelect(selKelurahan, meta.kelurahan, state.kecamatan, kecMap, '');
        applyFromControls(1);
      });
    }
    if (selJenis) selJenis.addEventListener('change', function () { applyFromControls(1); });
    if (selKelurahan) selKelurahan.addEventListener('change', function () { applyFromControls(1); });
    if (inpSearch) {
      inpSearch.addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
          applyFromControls(1);
        }, 350);
      });
      inpSearch.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          clearTimeout(searchTimer);
          applyFromControls(1);
        }
      });
    }
    if (pager) {
      pager.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-page]');
        if (!btn || btn.disabled) return;
        var page = parseInt(btn.getAttribute('data-page'), 10);
        if (!page || page < 1) return;
        state.page = page;
        loadData();
        if (grid) grid.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    }
    wireAlphabet(navAlpha, function (letter) {
      state.letter = letter || 'ALL';
      state.page = 1;
      loadData();
    });

    loadData();
  }

  function initBeranda() {
    var selJenis = document.getElementById('beranda-jenis');
    var selKecamatan = document.getElementById('beranda-kecamatan');
    var selKelurahan = document.getElementById('beranda-kelurahan');
    var inpSearch = document.getElementById('beranda-search');
    var countTitle = document.getElementById('beranda-jenis-count');
    var cardsRoot = document.getElementById('beranda-jenis-cards');
    var sosEl = document.getElementById('sosmed-footer-beranda');
    var meta = { kecamatan: [], kelurahan: [] };
    var kecMap = {};

    function goDirektori() {
      var u = new URL('direktori.html', window.location.href);
      if (selJenis && selJenis.value) u.searchParams.set('jenis', selJenis.value);
      if (selKecamatan && selKecamatan.value) u.searchParams.set('kecamatan', selKecamatan.value);
      if (selKelurahan && selKelurahan.value) u.searchParams.set('kelurahan', selKelurahan.value);
      if (inpSearch && inpSearch.value.trim()) u.searchParams.set('q', inpSearch.value.trim());
      window.location.href = u.pathname + u.search;
    }

    fetch(API)
      .then(function (r) {
        return r.json();
      })
      .then(function (data) {
        if (!data.ok) {
          if (countTitle) countTitle.textContent = 'Gagal memuat kategori.';
          return;
        }
        meta.kecamatan = data.kecamatan || [];
        meta.kelurahan = data.kelurahan_all || data.kelurahan || [];
        kecMap = kecamatanMap(meta.kecamatan);
        fillSelect(selJenis, data.jenis || [], 'jenis_perpustakaan', 'jenis_perpustakaan', 'Semua Jenis');
        fillSelect(selKecamatan, meta.kecamatan, 'nama_kecamatan', 'nama_kecamatan', 'Semua Kecamatan');
        updateKelurahanSelect(selKelurahan, meta.kelurahan, '', kecMap, '');
        renderSosmed(sosEl, data.sosmed);

        var jenisArr = data.jenis || [];
        if (countTitle) {
          countTitle.textContent = jenisArr.length
            ? jenisArr.length + ' jenis perpustakaan ditemukan'
            : 'Belum ada kategori perpustakaan.';
        }
        if (cardsRoot && jenisArr.length) {
          function articleFromJenis(j, tpl) {
            var href = jenisSelengkapnyaHref(j.jenis_perpustakaan);
            var rawDesc = j.deskripsi_jenis || '';
            var desk = escapeHtml(rawDesc.substring(0, 280));
            var judul = escapeHtml(j.jenis_perpustakaan);
            var img = escapeHtml(appUrl(j.gambar_url || FALLBACK_JENIS));
            var cut = rawDesc.length > 280;
            return (
              '<article class="' +
              tpl.art +
              ' dp-jenis-card">' +
              '<img class="' +
              tpl.img +
              '" src="' +
              img +
              '" alt="' +
              judul +
              '" loading="lazy" data-fallback-image="' +
              escapeHtml(FALLBACK_JENIS) +
              '" />' +
              '<div class="' +
              tpl.wrap +
              '">' +
              '<div class="' +
              tpl.inner +
              '">' +
              '<h3 class="text-wrapper-6">' +
              judul +
              '</h3>' +
              '<p class="' +
              tpl.p +
              '">' +
              desk +
              (cut ? '...' : '') +
              '</p>' +
              '<a href="' +
              escapeHtml(href) +
              '" class="text-wrapper-8">Selengkapnya...</a>' +
              '</div></div></article>'
            );
          }
          var templates = [
            { art: 'frame-5', img: 'IMG', wrap: 'frame-wrapper', inner: 'frame-6', p: 'text-wrapper-7' },
            { art: 'frame-7', img: 'img-2', wrap: 'div-wrapper', inner: 'frame-6', p: 'text-wrapper-7' },
            { art: 'frame-5', img: 'img-2', wrap: 'div-wrapper', inner: 'frame-8', p: 'text-wrapper-9' },
            { art: 'frame-7', img: 'img-2', wrap: 'div-wrapper', inner: 'frame-6', p: 'text-wrapper-7' },
          ];
          var html = '';
          for (var r = 0; r < jenisArr.length; r += 2) {
            html += '<div class="frame-4"><div class="total">';
            html += articleFromJenis(jenisArr[r], templates[r] || templates[0]);
            if (jenisArr[r + 1]) {
              html += articleFromJenis(jenisArr[r + 1], templates[r + 1] || templates[1]);
            }
            html += '</div></div>';
          }
          cardsRoot.innerHTML = html;
          attachImageFallbacks(cardsRoot, FALLBACK_JENIS);
        }
      })
      .catch(function () {
        if (countTitle) countTitle.textContent = 'Gagal memuat kategori.';
      });

    if (selJenis) selJenis.addEventListener('change', goDirektori);
    if (selKelurahan) selKelurahan.addEventListener('change', goDirektori);
    if (selKecamatan) {
      selKecamatan.addEventListener('change', function () {
        updateKelurahanSelect(selKelurahan, meta.kelurahan, selKecamatan.value, kecMap, '');
        goDirektori();
      });
    }
    if (inpSearch) {
      inpSearch.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          goDirektori();
        }
      });
    }
  }

  window.DirektoriPublic = {
    initBeranda: initBeranda,
    initDirektoriPage: initDirektoriPage,
    renderSosmed: renderSosmed,
  };
})();

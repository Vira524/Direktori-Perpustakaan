/**
 * Halaman detail perpustakaan: isi dari api/perpustakaan_detail.php + peta (lat/lon).
 */
(function () {
  'use strict';

  function resolveDetailApiUrl(id) {
    if (typeof window.DIREKTORI_DETAIL_API === 'string' && window.DIREKTORI_DETAIL_API) {
      var u = window.DIREKTORI_DETAIL_API;
      return u + (u.indexOf('?') === -1 ? '?' : '&') + 'id=' + id;
    }
    var base = new URL('api/perpustakaan_detail.php', document.baseURI || window.location.href);
    base.searchParams.set('id', String(id));
    return base.href;
  }

  function escapeHtml(s) {
    if (s == null) return '';
    return String(s)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  /** Sisipkan spasi: teks menyatu (WIBJumat, kafeMushola), lalu normalisasi baris. */
  function normalizeLooseText(s) {
    if (s == null) return '';
    return String(s)
      .replace(/\r\n/g, '\n')
      .replace(/([a-zà-ÿ])([A-ZÀ-Ÿ])/g, '$1 $2')
      .replace(/(WIB)(?=[A-Za-zÀ-ÿ])/gi, '$1 ')
      .replace(/(\))(?=[A-Za-zÀ-ÿ])/g, '$1 ')
      .replace(/\s+/g, ' ')
      .trim();
  }

  function splitList(s) {
    if (!s) return [];
    var str = normalizeLooseText(s);
    return str
      .split(/[,;\n]+/)
      .map(function (t) {
        return t.trim();
      })
      .filter(Boolean);
  }

  function splitScheduleLines(raw) {
    if (raw == null || String(raw).trim() === '') return [];
    var t = String(raw).replace(/\r\n/g, '\n');
    t = t
      .replace(/([a-zà-ÿ])([A-ZÀ-Ÿ])/g, '$1 $2')
      .replace(/(WIB)(?=[A-Za-zÀ-ÿ])/gi, '$1 ')
      .replace(/(\))(?=[A-Za-zÀ-ÿ])/g, '$1 ');
    var byNl = t.split(/\n+/).map(function (x) { return x.trim(); }).filter(Boolean);
    if (byNl.length > 1) return byNl;
    var one = byNl[0] || t.trim();
    var byDay = one.split(/\s+(?=Senin\b|Selasa\b|Rabu\b|Kamis\b|Jumat\b|Sabtu\b|Minggu\b)/i);
    if (byDay.length > 1) {
      return byDay
        .map(function (x) {
          return normalizeLooseText(x);
        })
        .filter(Boolean);
    }
    return one ? [normalizeLooseText(one)] : [];
  }

  function setText(id, text) {
    var el = document.getElementById(id);
    if (el) el.textContent = text || '—';
  }

  function setHref(id, url, label) {
    var el = document.getElementById(id);
    if (!el) return;
    if (url && /^https?:\/\//i.test(String(url))) {
      el.href = url;
      el.textContent = label || url;
      el.style.display = '';
      el.setAttribute('target', '_blank');
      el.setAttribute('rel', 'noopener noreferrer');
    } else {
      el.removeAttribute('href');
      el.textContent = '—';
      el.style.display = '';
    }
  }

  function setMailto(id, email) {
    var el = document.getElementById(id);
    if (!el) return;
    if (email && String(email).indexOf('@') !== -1) {
      el.href = 'mailto:' + String(email).trim();
      el.textContent = email;
      el.style.display = '';
    } else {
      el.removeAttribute('href');
      el.textContent = '—';
    }
  }

  function setJamBukaHtml(raw) {
    var wrap = document.getElementById('dp-jam-buka');
    if (!wrap) return;
    var lines = splitScheduleLines(raw);
    if (lines.length === 0) {
      wrap.innerHTML =
        '<div class="flexcontainer-4"><p class="text"><span class="span">—</span></p></div>';
      return;
    }
    wrap.innerHTML =
      '<div class="flexcontainer-4">' +
      lines
        .map(function (l) {
          return '<p class="text"><span class="span">' + escapeHtml(l) + '</span></p>';
        })
        .join('') +
      '</div>';
  }

  function formatIndonesianDateTime(value) {
    if (!value) return '-';
  
    const date = new Date(value);
  
    return date.toLocaleString('id-ID', {
      timeZone: 'Asia/Jakarta',
      day: '2-digit',
      month: 'long',
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit',
      second: '2-digit'
    }) + ' WIB';
  }

  function renderList(containerId, raw) {
    var wrap = document.getElementById(containerId);
    if (!wrap) return;
    var items = splitList(raw);
    if (items.length <= 1 && raw && String(raw).indexOf(',') === -1 && String(raw).indexOf(';') === -1) {
      wrap.innerHTML =
        '<p class="dp-detail-list__single">' + escapeHtml(normalizeLooseText(raw)) + '</p>';
      return;
    }
    if (items.length === 0) {
      wrap.innerHTML = '<p class="dp-detail-list__single">—</p>';
      return;
    }
    wrap.innerHTML =
      '<ul class="dp-detail-list">' +
      items
        .map(function (it) {
          return '<li>' + escapeHtml(it) + '</li>';
        })
        .join('') +
      '</ul>';
  }

  function renderMap(lat, lon) {
    var iframe = document.getElementById('dp-map-iframe');
    var fallback = document.getElementById('dp-map-fallback');
    if (!iframe || !fallback) return;
    var la = lat != null && lat !== '' ? parseFloat(String(lat).replace(',', '.')) : NaN;
    var lo = lon != null && lon !== '' ? parseFloat(String(lon).replace(',', '.')) : NaN;
    if (!isNaN(la) && !isNaN(lo) && Math.abs(la) <= 90 && Math.abs(lo) <= 180) {
      iframe.src =
        'https://www.google.com/maps?q=' + encodeURIComponent(la + ',' + lo) + '&z=16&output=embed';
      iframe.style.display = 'block';
      iframe.setAttribute('title', 'Peta lokasi perpustakaan');
      fallback.style.display = 'none';
    } else {
      iframe.removeAttribute('src');
      iframe.style.display = 'none';
      fallback.style.display = 'block';
    }
  }

  function init() {
    var params = new URLSearchParams(window.location.search);
    var id = parseInt(params.get('id') || '0', 10);
    if (!id) {
      setText('dp-title', 'ID tidak valid');
      return;
    }

    fetch(resolveDetailApiUrl(id))
      .then(function (r) {
        return r.json();
      })
      .then(function (data) {
        if (!data.ok || !data.perpustakaan) {
          setText('dp-title', 'Data tidak ditemukan');
          return;
        }
        var p = data.perpustakaan;

        document.title = (p.nama_perpustakaan || 'Detail') + ' — Direktori Perpustakaan';

        setText('dp-bc-jenis', p.jenis || '—');
        setText('dp-bc-nama', p.nama_perpustakaan || '—');
        setText('dp-h1-jenis', p.jenis || 'Perpustakaan');
        setText('dp-title', p.nama_perpustakaan || '—');

        var hero = document.getElementById('dp-hero-img');
        if (hero && p.gambar_url) {
          hero.src = new URL(p.gambar_url, document.baseURI || window.location.href).href;
          hero.alt = 'Foto ' + (p.nama_perpustakaan || '');
          hero.onerror = function () {
            hero.onerror = null;
            hero.src = new URL('assets/img/logo/logo_direktori.png', document.baseURI || window.location.href).href;
          };
        }

        setText('dp-alamat', p.alamat);
        setText('dp-telpon', p.telpon);
        setText('dp-fax', p.fax);
        setMailto('dp-email-link', p.email);
        setHref('dp-web-link', p.website, p.website);
        setText('dp-pengelola', p.nama_pengelola);
        setText('dp-jumlah-koleksi', p.jumlah_koleksi);

        renderList('dp-jenis-koleksi', p.jenis_koleksi);
        setText('dp-koleksi-unggulan', p.koleksi_unggulan);
        setText('dp-jenis-layanan', p.jenis_layanan);
        renderList('dp-layanan', p.layanan_yang_diberikan);
        setJamBukaHtml(p.jam_buka);
        renderList('dp-fasilitas', p.fasilitas);
        var oto = document.getElementById('dp-otomasi-link');
        if (oto) {
          if (p.aplikasi_otomasi && /^https?:\/\//i.test(String(p.aplikasi_otomasi))) {
            oto.href = p.aplikasi_otomasi;
            oto.textContent = p.aplikasi_otomasi;
            oto.style.display = '';
            oto.setAttribute('target', '_blank');
            oto.setAttribute('rel', 'noopener noreferrer');
          } else {
            oto.removeAttribute('href');
            oto.removeAttribute('target');
            oto.removeAttribute('rel');
            oto.textContent = p.aplikasi_otomasi ? String(p.aplikasi_otomasi) : '—';
          }
        }
        setText('dp-luas', p.luas_ruangan);
        setText('dp-staf', p.jumlah_staf);

        renderMap(p.latitude, p.longitude);

        var updatedLabel = p.last_updated
          ? 'Terakhir diperbarui: ' + formatIndonesianDateTime(p.last_updated)
          : 'Terakhir diperbarui: belum tersedia';
        setText('dp-updated', updatedLabel);
      })
      .catch(function () {
        setText('dp-title', 'Gagal memuat data');
      });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();

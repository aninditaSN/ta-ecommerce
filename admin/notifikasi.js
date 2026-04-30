// admin/notifikasi.js (FINAL: realtime + ajax status + reliable audio priming)
console.log("✅ Notifikasi.js (FINAL) aktif");

(function () {
  if (!window.location.pathname.includes('/admin/')) return;

  // === Cegah duplikasi inisialisasi Pusher ===
  if (!window._tokoindah_pusher) {
    Pusher.logToConsole = false;
    window._tokoindah_pusher = new Pusher('314c29646af2ff0fde75', {
      cluster: 'ap1',
      forceTLS: true
    });
    window._tokoindah_pusher_connection = true;
  }
  const pusher = window._tokoindah_pusher;
  const channel = pusher.subscribe('tokoindah-channel');
  const badge = document.getElementById('notif-badge');

  // === Audio Notifikasi ===
  const audio = new Audio('/ecommerce/assets/sound/notif.wav');
  audio.preload = 'auto';
  audio.volume = 0.9;

  let soundReady = false;
  const SOUND_KEY = 'tokoindah_sound_enabled';

  // small helper: safe play
  function safePlayAudio() {
    if (!audio) return;
    if (!soundReady && localStorage.getItem(SOUND_KEY) !== '1') {
      // do nothing until primed
      return;
    }
    audio.currentTime = 0;
    audio.play().catch(err => {
      // don't spam console
      if (err && err.name !== 'NotAllowedError') console.warn("Gagal memainkan suara:", err);
    });
  }

  // priming on any user gesture (fallback)
  function primingByGesture() {
    if (soundReady) return;
    audio.play().then(() => {
      audio.pause();
      audio.currentTime = 0;
      soundReady = true;
      localStorage.setItem(SOUND_KEY, '1');
      console.log("🔊 Audio primed by gesture");
      removeEnableSoundUI();
    }).catch(()=>{ /* ignore */ });
  }
  document.addEventListener('click', primingByGesture, { once: false });

  // === Toast UI (tanpa tombol OK) ===
  function showToast(msg, color = '#e91e63') {
    const toast = document.createElement('div');
    toast.className = 'toast-custom';
    toast.innerHTML = `
      <div class="toast-content" style="background:${color}">
        <div class="toast-text">${msg}</div>
      </div>
    `;
    let container = document.getElementById('toast-stack');
    if (!container) {
      container = document.createElement('div');
      container.id = 'toast-stack';
      container.style.position = 'fixed';
      container.style.bottom = '20px';
      container.style.right = '20px';
      container.style.zIndex = '99999';
      container.style.display = 'flex';
      container.style.flexDirection = 'column';
      container.style.gap = '10px';
      document.body.appendChild(container);
    }
    container.appendChild(toast);
    setTimeout(() => toast.classList.add('show'), 20);
    setTimeout(() => {
      toast.classList.remove('show');
      setTimeout(() => toast.remove(), 300);
    }, 6000);
  }

  // === Inject CSS sekali saja ===
  if (!document.getElementById('toast-style')) {
    const style = document.createElement('style');
    style.id = 'toast-style';
    style.textContent = `
      .toast-custom { 
        opacity:0; 
        transform:translateY(10px); 
        transition:0.25s; 
      }
      .toast-custom.show { 
        opacity:1; 
        transform:translateY(0); 
      }
      .toast-content { 
        color:white; 
        padding:12px 16px; 
        border-radius:10px; 
        display:flex; 
        align-items:center; 
        gap:10px; 
        box-shadow:0 6px 18px rgba(0,0,0,0.12); 
      }
      .toast-text { 
        max-width:320px; 
        font-weight:600; 
      }
      /* small enable-sound button */
      #enable-sound-btn { position: fixed; bottom: 24px; left: 20px; z-index:999999; }
      #enable-sound-btn button { padding:8px 12px; border-radius:8px; border:1px solid rgba(0,0,0,0.06); background:white; cursor:pointer; font-weight:600; }
    `;
    document.head.appendChild(style);
  }

  // === Fungsi reload pesanan tanpa refresh ===
  function currentStatusFilter() {
    const params = new URLSearchParams(window.location.search);
    return params.get('status') || 'semua';
  }

  function reloadPesanan() {
    const container = document.getElementById('daftar-pesanan');
    if (!container) return;
    container.style.opacity = '0.6';
    const status = encodeURIComponent(currentStatusFilter());
    fetch(`get_pesanan.php?status=${status}`, { cache: 'no-store' })
      .then(r => r.ok ? r.text() : Promise.reject('Fetch gagal'))
      .then(html => {
        container.innerHTML = html;
        container.style.opacity = '1';
      })
      .catch(err => {
        console.error('reloadPesanan error', err);
        container.style.opacity = '1';
      });
  }

  // === Pusher event handlers ===
  channel.bind('pesanan-baru', data => {
  safePlayAudio();
  const nama = data.username || data.nama_konsumen || 'pelanggan';
  showToast(`📦 Pesanan baru dari ${nama}`, '#ef4444');

  if (badge) {
    const cur = Number(badge.textContent || 0) || 0;
    badge.textContent = cur + 1;
    badge.classList.remove('hidden');
  }

  reloadPesanan();
  updateStatusBadges();
});

  channel.bind('status_update', data => {
  if (data && data.pesanan_id && data.status) {
    showToast(`Status #${data.pesanan_id} => ${data.status}`, '#10b981');
  }
  safePlayAudio();
  reloadPesanan();
  updateStatusBadges();
});

  channel.bind_global((event, data) => {
    console.log("📡 Event global diterima:", event, data);
  });

  // === Update badge status (Diproses, Dikirim, Selesai, Batal) ===
function updateStatusBadges() {
  fetch('/ecommerce/admin/get_status_count.php', { cache: 'no-store' })
    .then(r => r.ok ? r.json() : Promise.reject('Fetch gagal'))
    .then(st => {
      const mapping = {
        'Diproses': document.querySelector('a[href="?status=Diproses"]'),
        'Dikirim': document.querySelector('a[href="?status=Dikirim"]'),
        'Selesai': document.querySelector('a[href="?status=Selesai"]'),
        'Batal': document.querySelector('a[href="?status=Batal"]'),
      };

      Object.keys(mapping).forEach(k => {
        if (mapping[k]) {
          mapping[k].innerHTML = `${k} (${st[k] || 0})`;
        }
      });
    })
    .catch(err => console.error('Update badge gagal:', err));
}

  console.log("🔔 Notifikasi siap menerima event...");

  // === AJAX: intercept both <a href="?aksi=..."> and buttons with .btn-ubah-status / data-aksi ===
  document.addEventListener('click', function (e) {
    // 1) buttons with class .btn-ubah-status (recommended)
    let btn = e.target.closest && e.target.closest('.btn-ubah-status');
    if (btn) {
      e.preventDefault();
      handleChangeStatus(btn.dataset.id, btn.dataset.aksi, btn);
      return;
    }

    // 2) links like <a href="?aksi=kirim&id=123"> (backwards compatible)
    const a = e.target.closest && e.target.closest('a[href*="?aksi="]');
    if (a) {
      // parse url params
      try {
        const url = new URL(a.getAttribute('href'), window.location.href);
        const aksi = url.searchParams.get('aksi');
        const id = url.searchParams.get('id');
        if (aksi && id) {
          e.preventDefault();
          handleChangeStatus(id, aksi, a);
        }
      } catch (err) {
        // fallback: do nothing, let link behave normally
      }
      return;
    }
  }, false);

  function handleChangeStatus(id, aksi, el) {
    if (!id || !aksi) return;
    // optional confirm for destructive action
    if (aksi === 'batal' && !confirm('Yakin ingin membatalkan pesanan?')) return;

    // disable element UI while request ongoing
    el.setAttribute('disabled', 'disabled');
    el.classList && el.classList.add('opacity-60', 'cursor-not-allowed');

    fetch('/ecommerce/admin/ubah_status.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: new URLSearchParams({ id: id, aksi: aksi })
    })
    .then(r => r.ok ? r.json() : Promise.reject('Respons bukan JSON'))
    .then(data => {
  if (data.success) {
    // reload UI saja
    reloadPesanan();
  } else {
    showToast('Gagal: ' + (data.msg || 'Error'), '#ef4444');
    console.error('ubah_status error', data);
  }
    })
    .catch(err => {
      console.error('fetch ubah_status error', err);
      showToast('Kesalahan jaringan saat mengubah status', '#ef4444');
    })
    .finally(() => {
      el.removeAttribute('disabled');
      el.classList && el.classList.remove('opacity-60', 'cursor-not-allowed');
    });
  }

  // === Enable-sound UI (only if not yet enabled) ===
  function injectEnableSoundUI() {
    if (localStorage.getItem(SOUND_KEY) === '1') return;
    if (document.getElementById('enable-sound-btn')) return;

    const wrap = document.createElement('div');
    wrap.id = 'enable-sound-btn';
    wrap.innerHTML = `<button id="btn-enable-sound" aria-label="Aktifkan suara notifikasi">🔔 Aktifkan suara notifikasi</button>`;
    document.body.appendChild(wrap);

    document.getElementById('btn-enable-sound').addEventListener('click', function () {
      // user gesture -> prime audio
      audio.play().then(() => {
        audio.pause();
        audio.currentTime = 0;
        soundReady = true;
        localStorage.setItem(SOUND_KEY, '1');
        showToast('Suara notifikasi diaktifkan', '#10b981');
        removeEnableSoundUI();
      }).catch((err) => {
        console.warn('Gagal priming audio:', err);
        showToast('Gagal mengaktifkan suara — izinkan audio di browser', '#f59e0b');
      });
    });
  }

  function removeEnableSoundUI() {
    const el = document.getElementById('enable-sound-btn');
    if (el) el.remove();
  }

  // initialize enable-sound button if needed
  if (localStorage.getItem(SOUND_KEY) !== '1') {
    injectEnableSoundUI();
  } else {
    soundReady = true;
  }

})();

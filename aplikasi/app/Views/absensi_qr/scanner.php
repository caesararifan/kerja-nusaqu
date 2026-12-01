<?php
$isPulang = (int) $statusAbsen === 1;
$isSelesai = (int) $statusAbsen === 2;
$judul = $isSelesai ? 'Absensi selesai' : ($isPulang ? 'Absen pulang' : 'Absen masuk');
?>

<style>
  #qrAbsenModal {
    --nq-terra: #bd5b30;
    --nq-dark: #813b1e;
    --nq-gold: #ffb900;
    --nq-ink: #342820;
    --nq-muted: #70655d;
    --nq-line: #e9dfd4;
    --nq-paper: #fffdfa;
    color: var(--nq-ink);
  }

  #qrAbsenModal [hidden] {
    display: none !important;
  }

  #qrAbsenModal .modal-dialog {
    width: calc(100% - 24px);
    max-width: 420px;
    margin: 12px auto;
    min-height: calc(100% - 24px);
  }

  #qrAbsenModal .modal-content {
    display: block;
    max-height: calc(100vh - 24px);
    max-height: calc(100dvh - 24px);
    overflow: auto;
    border: 0;
    border-radius: 24px;
    background: var(--nq-paper);
    box-shadow: 0 20px 64px #24150d40;
  }

  #qrAbsenModal .nq-accent {
    height: 5px;
    background: linear-gradient(
      to right,
      var(--nq-terra) 0 76%,
      var(--nq-gold) 76% 100%
    );
  }

  #qrAbsenModal .nq-body {
    padding: 19px 20px 20px;
  }

  #qrAbsenModal .nq-top,
  #qrAbsenModal .nq-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }

  #qrAbsenModal .nq-brand {
    display: block;
    width: 106px;
    max-height: 36px;
    object-fit: contain;
    object-position: left center;
  }

  #qrAbsenModal .nq-close {
    display: grid;
    place-items: center;
    width: 40px;
    height: 40px;
    padding: 0;
    border: 1px solid var(--nq-line);
    border-radius: 50%;
    background: white;
    color: var(--nq-ink);
    font: 26px/1 Arial, sans-serif;
    cursor: pointer;
  }

  #qrAbsenModal .nq-close:hover {
    background: #f6efe8;
  }

  #qrAbsenModal .nq-heading {
    margin: 17px 0 13px;
  }

  #qrAbsenModal .nq-title {
    margin: 0;
    color: var(--nq-ink);
    font-size: clamp(25px, 6vw, 31px);
    line-height: 1.12;
    font-weight: 700;
    letter-spacing: -.04em;
  }

  #qrAbsenModal .nq-time {
    flex-shrink: 0;
    color: var(--nq-muted);
    font-size: 13px;
    font-weight: 600;
    font-variant-numeric: tabular-nums;
  }

  /* Kamera dan bingkai bidik */
  #qrAbsenModal .nq-camera {
    position: relative;
    isolation: isolate;
    width: 100%;
    aspect-ratio: 1.15;
    overflow: hidden;
    border-radius: 16px;
    background: #211c18;
  }

  #qrAbsenModal #qrAbsenReader {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    border: 0 !important;
  }

  #qrAbsenModal #qrAbsenReader video {
    display: block;
    width: 100% !important;
    height: 100% !important;
    object-fit: cover;
  }

  #qrAbsenModal .nq-guide {
    position: absolute;
    z-index: 2;
    top: 50%;
    left: 50%;
    width: 57%;
    aspect-ratio: 1;
    transform: translate(-50%, -50%);
    pointer-events: none;
    box-shadow: 0 0 0 100vmax #100b092b;
  }

  #qrAbsenModal .nq-corner {
    position: absolute;
    width: 24px;
    height: 24px;
    border: 0 solid var(--nq-gold);
  }

  #qrAbsenModal .nq-tl {
    top: 0;
    left: 0;
    border-width: 3px 0 0 3px;
    border-radius: 7px 0 0;
  }

  #qrAbsenModal .nq-tr {
    top: 0;
    right: 0;
    border-width: 3px 3px 0 0;
    border-radius: 0 7px 0 0;
  }

  #qrAbsenModal .nq-bl {
    bottom: 0;
    left: 0;
    border-width: 0 0 3px 3px;
    border-radius: 0 0 0 7px;
  }

  #qrAbsenModal .nq-br {
    bottom: 0;
    right: 0;
    border-width: 0 3px 3px 0;
    border-radius: 0 0 7px;
  }

  /* Pesan di bawah kamera */
  #qrAbsenModal .nq-status {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    margin-top: 14px;
    padding: 13px 14px;
    border: 1px solid #eadbc8;
    border-radius: 13px;
    background: #fbf5ea;
  }

  #qrAbsenModal .nq-dot {
    flex: 0 0 9px;
    height: 9px;
    margin-top: 6px;
    border-radius: 50%;
    background: #bd8a28;
  }

  #qrAbsenModal .nq-status[data-state="ready"] .nq-dot {
    background: var(--nq-terra);
  }

  #qrAbsenModal .nq-status[data-state="success"] {
    border-color: #c7dfce;
    background: #eff7f0;
  }

  #qrAbsenModal .nq-status[data-state="success"] .nq-dot {
    background: #34804b;
  }

  #qrAbsenModal .nq-status[data-state="error"] {
    border-color: #edcbbd;
    background: #fff1ea;
  }

  #qrAbsenModal .nq-status[data-state="error"] .nq-dot {
    background: #ad4525;
  }

  #qrAbsenModal .nq-status-title {
    display: block;
    margin: 0;
    color: var(--nq-ink);
    font-size: 15px;
    line-height: 1.4;
    font-weight: 700;
  }

  #qrAbsenModal .nq-status-detail {
    margin: 3px 0 0;
    color: var(--nq-muted);
    font-size: 13px;
    line-height: 1.5;
  }

  #qrAbsenModal .nq-action {
    width: 100%;
    min-height: 43px;
    margin-top: 12px;
    border: 0;
    border-radius: 10px;
    background: var(--nq-dark);
    color: white;
    font: inherit;
    font-size: 14px;
    font-weight: 650;
    cursor: pointer;
  }

  #qrAbsenModal button:focus-visible {
    outline: 3px solid var(--nq-gold);
    outline-offset: 3px;
  }

  @media (max-height: 650px) {
    #qrAbsenModal .nq-camera {
      aspect-ratio: 1.6;
    }

    #qrAbsenModal .nq-body {
      padding: 12px 16px 16px;
    }

    #qrAbsenModal .nq-heading {
      margin: 10px 0;
    }
  }
</style>

<div
  class="modal fade"
  id="qrAbsenModal"
  tabindex="-1"
  aria-labelledby="qrAbsenTitle"
  aria-hidden="true"
>
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="nq-accent" aria-hidden="true"></div>

      <div class="nq-body">
        <div class="nq-top">
          <img
            class="nq-brand"
            src="<?= esc(base_url('logonusaqu.png'), 'attr') ?>"
            alt="NusaQu"
          >

          <button
            type="button"
            class="nq-close"
            data-dismiss="modal"
            aria-label="Tutup pemindai"
          >&times;</button>
        </div>

        <div class="nq-heading">
          <h5 class="nq-title" id="qrAbsenTitle"><?= esc($judul) ?></h5>
          <span class="nq-time" id="qrAbsenTime"></span>
        </div>

        <div class="nq-camera" id="qrAbsenCamera">
          <div id="qrAbsenReader"></div>

          <div class="nq-guide" aria-hidden="true">
            <span class="nq-corner nq-tl"></span>
            <span class="nq-corner nq-tr"></span>
            <span class="nq-corner nq-bl"></span>
            <span class="nq-corner nq-br"></span>
          </div>
        </div>

        <div
          class="nq-status"
          id="qrAbsenStatus"
          data-state="loading"
          role="status"
          aria-live="polite"
          aria-atomic="true"
        >
          <span class="nq-dot" aria-hidden="true"></span>

          <div>
            <strong class="nq-status-title" id="qrStatusTitle">
              Menyiapkan pemindai
            </strong>
            <p class="nq-status-detail" id="qrStatusDetail">
              Izinkan kamera dan lokasi jika diminta.
            </p>
          </div>
        </div>

        <button type="button" class="nq-action" id="qrAbsenAction" hidden>
          Coba lagi
        </button>

        <form
          id="qrAbsenForm"
          action="<?= esc(site_url('absensi/qr'), 'attr') ?>"
          method="post"
          hidden
        >
          <?= csrf_field() ?>
          <input type="hidden" name="intent" value="<?= (int) $statusAbsen ?>">
        </form>
      </div>
    </div>
  </div>
</div>

<script
  src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"
  defer
></script>

<script>
window.addEventListener('DOMContentLoaded', () => {
  const modal = $('#qrAbsenModal');
  const form = document.getElementById('qrAbsenForm');
  const csrf = form.elements.namedItem(<?= json_encode(csrf_token()) ?>);
  const camera = document.getElementById('qrAbsenCamera');
  const reader = document.getElementById('qrAbsenReader');
  const status = document.getElementById('qrAbsenStatus');
  const title = document.getElementById('qrStatusTitle');
  const detail = document.getElementById('qrStatusDetail');
  const action = document.getElementById('qrAbsenAction');
  const clock = document.getElementById('qrAbsenTime');

  const timeFormat = new Intl.DateTimeFormat('id-ID', {
    timeZone: 'Asia/Jakarta',
    hour: '2-digit',
    minute: '2-digit',
    hourCycle: 'h23'
  });

  let current = null;
  let scanner = null;
  let cameraQueue = Promise.resolve();
  let clockTimer = null;
  let pendingSubmit = false;
  let needsReload = false;

  function showStatus(state, heading, message) {
    status.dataset.state = state;
    title.textContent = heading;
    detail.textContent = message;
  }

  function setAction(label, callback) {
    action.textContent = label;
    action.onclick = callback;
    action.hidden = false;
  }

  function updateClock() {
    clock.textContent = timeFormat.format(new Date()).replace('.', ':') + ' WIB';
  }

  function readLocation() {
    return new Promise(resolve => {
      if (!navigator.geolocation) {
        resolve(null);
        return;
      }

      navigator.geolocation.getCurrentPosition(
        position => resolve(position.coords),
        () => resolve(null),
        { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
      );
    });
  }

  async function stopCamera() {
    if (!scanner) return;

    const previous = scanner;
    scanner = null;

    try {
      if (previous.isScanning) await previous.stop();
    } finally {
      previous.clear();
    }
  }

  function queueStop() {
    cameraQueue = cameraQueue.then(stopCamera).catch(() => {});
  }

  function showReload(message) {
    needsReload = true;
    if (!current) return;

    current.ready = false;
    showStatus('error', 'Periksa status absensi', message);
    setAction('Muat ulang dashboard', () => window.location.reload());
    queueStop();
  }

  async function submitToken(session, token) {
    if (
      current !== session ||
      !session.ready ||
      pendingSubmit ||
      needsReload ||
      session.blockedToken === token ||
      !/^[a-f0-9]{64}$/.test(token)
    ) return;

    pendingSubmit = true;
    session.ready = false;
    action.hidden = true;

    showStatus('loading', 'QR terbaca', 'Sedang mengirim absensi ke server…');

    const body = new FormData(form);
    body.set('token', token);

    if (session.coords) {
      body.set('lat', String(session.coords.latitude));
      body.set('lng', String(session.coords.longitude));
    }

    const abort = new AbortController();
    const timer = setTimeout(() => abort.abort(), 15000);

    try {
      const response = await fetch(form.action, {
        method: 'POST',
        credentials: 'same-origin',
        cache: 'no-store',
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        },
        body,
        signal: abort.signal
      });

      const data = await response.json();

      if (csrf && data.csrf) csrf.value = data.csrf;

      if (response.ok) {
        needsReload = true;
        queueStop();

        if (current === session) {
          showStatus('success', 'Absensi berhasil', data.message);
        }

        setTimeout(() => window.location.reload(), 1000);
        return;
      }

      if (response.status === 401 || response.status === 403) {
        showReload(data.message || 'Sesi login perlu diperbarui.');
        return;
      }

      if (response.status !== 422) {
        showReload(data.message || 'Periksa dashboard sebelum mencoba lagi.');
        return;
      }

      if (current !== session) return;

      const message = data.message || 'Silakan coba lagi.';
      session.blockedToken = token;

      // Pesan ini mengikuti controller AbsensiQr yang sudah dipasang.
      if (message === 'QR sudah dipakai atau kedaluwarsa. Pindai QR terbaru.') {
        showStatus('ready', 'Tunggu QR berikutnya', message);
        session.ready = true;
        return;
      }

      if (/muat ulang|sudah lengkap/i.test(message)) {
        showReload(message);
        return;
      }

      showStatus('error', 'Absensi belum tercatat', message);
      setAction('Coba lagi', startSession);
      queueStop();

    } catch {
      // Jika respons putus, server mungkin sudah menyimpan absen.
      showReload('Konfirmasi dari server belum diterima. Cek dashboard sebelum mencoba lagi.');
    } finally {
      clearTimeout(timer);
      pendingSubmit = false;

      // Modal bisa ditutup dan dibuka lagi selama permintaan berlangsung.
      if (current && current !== session && !needsReload) {
        startSession();
      }
    }
  }

  function startSession() {
    const session = {
      ready: false,
      blockedToken: '',
      coords: null
    };

    current = session;
    action.hidden = true;
    camera.hidden = false;

    if (needsReload) {
      showReload('Muat ulang dashboard untuk melihat status absensi terakhir.');
      return;
    }

    if (pendingSubmit) {
      showStatus('loading', 'Menunggu konfirmasi', 'Absensi sebelumnya sedang diproses.');
      return;
    }

    if (form.elements.intent.value === '2') {
      camera.hidden = true;
      showStatus('success', 'Absensi sudah lengkap', 'Absen masuk dan pulang sudah tercatat.');
      return;
    }

    if (typeof Html5Qrcode !== 'function') {
      camera.hidden = true;
      showStatus('error', 'Pemindai belum tersedia', 'Periksa koneksi lalu muat ulang halaman.');
      setAction('Muat ulang dashboard', () => window.location.reload());
      return;
    }

    showStatus('loading', 'Menyiapkan kamera dan lokasi', 'Izinkan akses jika diminta oleh HP.');
    const locationReady = readLocation();

    cameraQueue = cameraQueue.then(async () => {
      await stopCamera();
      if (current !== session) return;

      scanner = new Html5Qrcode(reader.id, {
        formatsToSupport: [Html5QrcodeSupportedFormats.QR_CODE]
      });

      await scanner.start(
        { facingMode: 'environment' },
        { fps: 10 },
        token => submitToken(session, token)
      );

      if (current !== session) return;

      showStatus('loading', 'Menunggu lokasi', 'Kamera siap. Tunggu sebentar sebelum memindai.');

      // Jangan menahan antrean kamera selama GPS sedang mencari posisi.
      locationReady.then(coords => {
        if (current !== session) return;

        session.coords = coords;
        session.ready = true;

        showStatus(
          'ready',
          'Siap memindai',
          coords
            ? 'Posisikan QR kantor di dalam bingkai emas.'
            : 'Arahkan kamera ke QR. Jika lokasi diwajibkan, aktifkan izin lokasi di HP.'
        );
      });
    }).catch(() => {
      if (current !== session) return;

      session.ready = false;
      showStatus('error', 'Kamera belum bisa dibuka', 'Periksa izin kamera untuk situs ini, lalu coba lagi.');
      setAction('Coba lagi', startSession);
    });
  }

  modal.on('shown.bs.modal', () => {
    updateClock();
    clearInterval(clockTimer);
    clockTimer = setInterval(updateClock, 1000);
    startSession();
  });

  modal.on('hide.bs.modal', () => {
    current = null;
    clearInterval(clockTimer);
    queueStop();
  });
});
</script>
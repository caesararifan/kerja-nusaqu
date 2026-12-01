<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>QR Absensi NusaQu</title>
  <style>
    body { margin:0; min-height:100vh; display:grid; place-items:center; background:#eef5f1;
           color:#173c2e; font: 1rem system-ui,sans-serif; }
    main { padding:2rem; text-align:center; }
    #kode { background:white; padding:1.25rem; width:max-content; margin:1rem auto; }
  </style>
  <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js" defer></script>
</head>
<body>
<main>
  <h1>Absensi NusaQu</h1>
  <p>Buka dashboard pegawai dan pilih Scan QR Absen.</p>
  <div id="kode" role="img" aria-label="Kode QR absensi kantor" hidden></div>
  <p id="status" role="status">Menyiapkan QR kantor…</p>
  <form id="qrForm" action="<?= esc(site_url('absensi/qr/token'), 'attr') ?>" method="post">
    <?= csrf_field() ?>
  </form>
</main>
<script>
window.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('qrForm');
  const csrf = form.querySelector('input[type=hidden]');
  const picture = document.getElementById('kode');
  const status = document.getElementById('status');
  if (typeof QRCode !== 'function') {
    status.textContent = 'Komponen QR gagal dimuat. Muat ulang halaman.';
    return;
  }

  let active = '';
  let deadline = 0;
  const qr = new QRCode(picture, {width: 240, height: 240});
  setInterval(() => {
    const seconds = Math.max(0, Math.ceil((deadline - Date.now()) / 1000));
    picture.hidden = seconds === 0;
    if (active && seconds > 0) status.textContent = 'QR diperbarui dalam ' + seconds + ' detik.';
  }, 200);

  async function refresh() {
    const startedAt = Date.now();
    const abort = new AbortController();
    const timeout = setTimeout(() => abort.abort(), 5000);
    try {
      const response = await fetch(form.action, {
        method: 'POST', headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'},
        body: new FormData(form), signal: abort.signal
      });
      const data = await response.json();
      if (data.csrf) csrf.value = data.csrf;
      if (!response.ok || !data.token) {
        deadline = 0;
        status.textContent = data.message || 'Layar QR perlu dimuat ulang.';
        if (response.status === 401 || response.status === 403) return;
      } else {
        if (active !== data.token) qr.makeCode(data.token);
        active = data.token;
        deadline = startedAt + Number(data.seconds) * 1000;
      }
    } catch (_) {
      deadline = 0;
      status.textContent = 'Koneksi terputus atau sesi berakhir. Muat ulang jika pesan berlanjut.';
    } finally {
      clearTimeout(timeout);
    }
    setTimeout(refresh, 1200);
  }

  refresh();
});
</script>
</body>
</html>

<?php
$idCabang = (int) ($cabang ?? 0);
$isSuperAdmin = (bool) ($superAdmin ?? false);
$isLayarPublik = (bool) ($layarPublik ?? false);

$urlTokenQr = $isLayarPublik
    ? site_url('absensi/qr/tv/token')
    : site_url('absensi/qr/token');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1, viewport-fit=cover"
    >
    <meta name="theme-color" content="#bd5b30">
    <title>Layar Absensi | NusaQu</title>

    <style>
        :root {
            color-scheme: light;
            --terra: #bc5b30;
            --terra-dark: #813d20;
            --gold: #ffba08;
            --ink: #312720;
            --muted: #70665e;
            --line: #e6dbcd;
            --paper: #fffdfa;
            --bg: #f6f2eb;
            --gap: clamp(14px, 2vw, 32px);
            --pad: clamp(16px, 3vw, 56px);
        }

        * { box-sizing: border-box; }
        [hidden] { display: none !important; }
        html, body { margin: 0; }
        html { background: var(--bg); }

        body {
            min-height: 100vh;
            min-height: 100dvh;
            color: var(--ink);
            font-family: "Segoe UI", Roboto, Arial, sans-serif;
            background:
                linear-gradient(to right, var(--terra) 76%, var(--gold) 76%)
                top / 100% 5px no-repeat,
                var(--bg);
        }

        button, input { font: inherit; }
        button { cursor: pointer; }
        h1, h2, p { margin: 0; }

        :is(button, input):focus-visible {
            outline: 3px solid #b77c00;
            outline-offset: 3px;
        }

        .page {
            width: 100%;
            max-width: 1920px;
            min-height: 100vh;
            min-height: 100dvh;
            margin: 0 auto;
            padding: 5px var(--pad) 18px;
            padding:
                max(5px, env(safe-area-inset-top))
                max(var(--pad), env(safe-area-inset-right))
                max(18px, env(safe-area-inset-bottom))
                max(var(--pad), env(safe-area-inset-left));
            display: flex;
            flex-direction: column;
        }

        .topbar,
        .tools,
        .heading,
        .heading-title,
        .branch-form,
        .fullscreen-btn {
            display: flex;
            align-items: center;
        }

        .topbar, .heading { justify-content: space-between; }

        .topbar {
            gap: 12px;
            padding-block: clamp(12px, 2vh, 26px);
            border-bottom: 1px solid var(--line);
        }

        .brand {
            display: block;
            width: clamp(104px, 12vw, 178px);
            max-width: 32vw;
            height: auto;
        }

        .tools { gap: clamp(10px, 2vw, 24px); }
        .clock-box { text-align: right; }

        .clock {
            display: block;
            font-size: clamp(21px, 2.6vw, 38px);
            font-weight: 700;
            line-height: 1;
            letter-spacing: -.04em;
            font-variant-numeric: tabular-nums;
        }

        .date {
            display: block;
            margin-top: 5px;
            color: var(--muted);
            font-size: clamp(12px, 1.1vw, 16px);
        }

        .fullscreen-btn {
            justify-content: center;
            gap: 8px;
            min-width: 44px;
            min-height: 44px;
            padding: 8px 13px;
            border: 1px solid #d7c5b5;
            border-radius: 10px;
            background: var(--paper);
            color: var(--terra-dark);
            font-size: 14px;
            font-weight: 650;
        }

        .fullscreen-btn:hover { background: #fff1df; }

        .fullscreen-btn svg {
            width: 19px;
            height: 19px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .heading {
            flex-wrap: wrap;
            gap: 12px;
            margin: clamp(14px, 2.5vh, 28px) 0;
        }

        .heading-title { gap: 12px; flex-wrap: wrap; }

        h1 {
            font-size: clamp(28px, 3.2vw, 52px);
            line-height: 1.05;
            letter-spacing: -.05em;
        }

        .branch-tag {
            padding: 6px 12px;
            border: 1px solid #e9cbb7;
            border-radius: 99px;
            background: #fff4e8;
            color: var(--terra-dark);
            font-size: 14px;
            font-weight: 650;
        }

        .branch-form {
            flex-wrap: wrap;
            gap: 8px;
            color: var(--muted);
            font-size: 14px;
        }

        .branch-form input,
        .branch-form button {
            min-height: 40px;
            border-radius: 9px;
        }

        .branch-form input {
            width: 78px;
            padding: 6px 8px;
            border: 1px solid #cbbbab;
            color: var(--ink);
            background: #fff;
            text-align: center;
        }

        .branch-form button {
            padding: 7px 15px;
            border: 0;
            background: var(--terra-dark);
            color: #fff;
            font-weight: 650;
        }

        .grid {
            flex: 1;
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(0, .85fr);
            gap: var(--gap);
        }

        .panel {
            min-width: 0;
            padding: clamp(20px, 2.5vw, 44px);
            border: 1px solid var(--line);
            border-radius: clamp(15px, 2vw, 26px);
            background: var(--paper);
            box-shadow: 0 6px 24px #53331c07;
        }

        h2 {
            font-size: clamp(22px, 2.2vw, 36px);
            line-height: 1.12;
            letter-spacing: -.035em;
        }

        .hint, .message {
            margin-top: 7px;
            color: var(--muted);
            font-size: clamp(14px, 1.15vw, 18px);
            line-height: 1.5;
        }

        .scan-panel {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .qr-stage {
            flex: 1;
            display: grid;
            width: 100%;
            place-items: center;
            margin: clamp(14px, 2vh, 26px) 0;
        }

        .qr-frame {
            display: grid;
            place-items: center;
            width: fit-content;
            padding: clamp(24px, 2.4vw, 42px);
            border: 1px solid var(--line);
            border-radius: 16px;
            background: #fff;
        }

        #kode {
            width: min(30vw, 44vh, 560px);
            width: min(30vw, 44dvh, 560px);
            aspect-ratio: 1;
            line-height: 0;
        }

        #kode img,
        #kode canvas {
            width: 100% !important;
            height: auto !important;
            max-width: 100%;
            image-rendering: pixelated;
        }

        #qrMessage {
            max-width: 36ch;
            padding: 15px 0;
        }

        .validity { width: min(100%, 380px); }

        .validity-line {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 8px;
            color: var(--muted);
            font-size: 14px;
        }

        #seconds {
            color: var(--terra-dark);
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        .track {
            height: 6px;
            overflow: hidden;
            border-radius: 8px;
            background: #eee5d8;
        }

        #bar {
            width: 100%;
            height: 100%;
            background: var(--gold);
            transform: scaleX(0);
            transform-origin: left;
        }

        .activity-list {
            list-style: none;
            margin: 18px 0 0;
            padding: 0;
        }

        .activity-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto auto;
            align-items: center;
            gap: clamp(8px, 1.4vw, 20px);
            padding-block: clamp(13px, 2vh, 24px);
            border-top: 1px solid var(--line);
        }

        .person {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: clamp(17px, 1.6vw, 25px);
            font-weight: 650;
        }

        .badge {
            min-width: 63px;
            padding: 5px 9px;
            border-radius: 8px;
            text-align: center;
            font-size: 13px;
            font-weight: 700;
        }

        .badge-in  { background: #fff0bf; color: #715200; }
        .badge-out { background: #f7e5da; color: #81411f; }

        .event-time {
            color: var(--muted);
            font-variant-numeric: tabular-nums;
        }

        .activity-state, .empty-state {
            color: var(--muted);
            line-height: 1.5;
        }

        .activity-state { margin-top: 16px; }

        html.display-mode .page { max-width: none; }
        html.display-mode .heading { margin-block: 10px; }
        html.display-mode .topbar { padding-block: 9px; }
        html.display-mode .has-branch .branch-form { display: none; }

        @media (max-width: 720px),
               (orientation: portrait) and (max-width: 1100px) {
            .grid {
                flex: none;
                grid-template-columns: minmax(0, 1fr);
            }

            .panel { padding: clamp(17px, 3vw, 30px); }

            #kode {
                width: min(60vw, 38vh, 450px);
                width: min(60vw, 38dvh, 450px);
            }

            .activity-row { padding-block: 13px; }
        }

        @media (max-width: 540px) {
            .fullscreen-btn { width: 44px; padding: 0; }
            .fullscreen-label { display: none; }
            .heading { gap: 10px; }
            .branch-form { width: 100%; }
        }

        @media (orientation: landscape) and (max-height: 540px)
               and (min-width: 570px) {
            .page { --pad: 12px; --gap: 10px; padding-bottom: 10px; }
            .topbar, html.display-mode .topbar { padding-block: 4px; }
            .brand { width: 95px; }
            .date { display: none; }
            .clock { font-size: 21px; }
            .heading, html.display-mode .heading { margin-block: 7px; }
            h1 { font-size: 24px; }

            .grid {
                flex: 1;
                grid-template-columns: minmax(0, 1.1fr) minmax(0, .9fr);
            }

            .panel { padding: 11px 14px; }
            h2 { font-size: 20px; }
            .hint { font-size: 12px; margin-top: 3px; }
            .qr-stage { margin-block: 6px; }
            .qr-frame { padding: 16px; }
            #kode { width: min(24vw, 35vh); }
            .activity-list { margin-top: 6px; }
            .activity-row { padding-block: 5px; }
            .person { font-size: 15px; }
            .badge { font-size: 12px; padding-block: 3px; }
        }

        .page.tv .grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .page.tv #kode {
            width: min(60vw, 48vh, 680px);
            width: min(60vw, 48dvh, 680px);
        }
    </style>

    <script
        src="<?= esc(base_url('aplikasi/vendor/js/qrcode.min.js'), 'attr') ?>"
        defer
    ></script>
</head>

<body>
<main class="page <?= $idCabang > 0 ? 'has-branch' : '' ?> <?= $isLayarPublik ? 'tv' : '' ?>">
    <header class="topbar">
        <img
            class="brand"
            src="<?= esc(base_url('logonusaqu.png'), 'attr') ?>"
            alt="NusaQu"
        >

        <div class="tools">
            <div class="clock-box">
                <span id="clock" class="clock">--:-- WIB</span>
                <span id="date" class="date"></span>
            </div>

            <button
                id="fullscreenBtn"
                type="button"
                class="fullscreen-btn"
                title="Layar penuh"
                aria-label="Layar penuh"
                aria-pressed="false"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path
                        id="fullscreenIcon"
                        d="M9 3H3v6m12-6h6v6M3 15v6h6m12-6v6h-6"
                    />
                </svg>
                <span id="fullscreenLabel" class="fullscreen-label">
                    Layar penuh
                </span>
            </button>
        </div>
    </header>

    <div class="heading">
        <div class="heading-title">
            <h1>Absensi kantor</h1>

            <?php if ($idCabang > 0): ?>
                <span class="branch-tag">Cabang <?= $idCabang ?></span>
            <?php endif; ?>
        </div>

        <?php if ($isSuperAdmin && !$isLayarPublik): ?>
            <form
                class="branch-form"
                method="get"
                action="<?= esc(site_url('absensi/qr/layar'), 'attr') ?>"
            >
                <label for="cabang">ID cabang</label>
                <input
                    id="cabang"
                    name="cabang"
                    type="number"
                    min="1"
                    step="1"
                    required
                    value="<?= $idCabang > 0 ? $idCabang : '' ?>"
                >
                <button type="submit">Tampilkan QR</button>
            </form>
        <?php endif; ?>
    </div>

    <?php if ($idCabang > 0): ?>
        <div class="grid">
            <section class="panel scan-panel" aria-labelledby="scanTitle">
                <h2 id="scanTitle">Pindai QR</h2>
                <p class="hint">
                    Buka dashboard pegawai, lalu pilih <strong>Scan QR</strong>.
                </p>

                <div class="qr-stage">
                    <div id="qrFrame" class="qr-frame" hidden>
                        <div id="kode" role="img" aria-label="QR absensi kantor"></div>
                    </div>

                    <p id="qrMessage" class="message" role="status">
                        Menyiapkan QR kantor…
                    </p>
                </div>

                <div id="validity" class="validity" hidden>
                    <div class="validity-line">
                        <span>Sisa waktu QR</span>
                        <span id="seconds"></span>
                    </div>

                    <div class="track" aria-hidden="true">
                        <div id="bar"></div>
                    </div>
                </div>

                <form
                    id="qrForm"
                    method="post"
                    action="<?= esc($urlTokenQr, 'attr') ?>"
                    hidden
                >
                    <?= csrf_field() ?>
                    <input type="hidden" name="cabang" value="<?= $idCabang ?>">
                </form>
            </section>

            <?php if (!$isLayarPublik): ?>
                <section class="panel activity-panel" aria-labelledby="activityTitle">
                    <h2 id="activityTitle">Terakhir absen</h2>
                    <p class="hint">Lima aktivitas terakhir di cabang ini hari ini.</p>

                    <ul id="activityList" class="activity-list"></ul>
                    <p id="activityState" class="activity-state" role="status">
                        Memuat aktivitas…
                    </p>
                </section>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <p class="panel empty-state" role="status">
            <?= esc($pesanCabang ?: 'Cabang untuk layar absensi belum tersedia.') ?>
        </p>
    <?php endif; ?>
</main>

<script>
window.addEventListener('DOMContentLoaded', () => {
    const byId = id => document.getElementById(id);
    const layarPublik = <?= $isLayarPublik ? 'true' : 'false' ?>;

    const timeFormat = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta',
        hour: '2-digit',
        minute: '2-digit',
        hourCycle: 'h23'
    });

    const dateFormat = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta',
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });

    function updateClock() {
        const now = new Date();
        byId('clock').textContent = timeFormat.format(now).replace('.', ':') + ' WIB';
        byId('date').textContent = dateFormat.format(now);
    }

    updateClock();
    setInterval(updateClock, 1000);

    const root = document.documentElement;
    const screenButton = byId('fullscreenBtn');
    const requestFull = root.requestFullscreen || root.webkitRequestFullscreen;
    const exitFull = document.exitFullscreen || document.webkitExitFullscreen;
    let wideMode = false;

    function isFullscreen() {
        return Boolean(document.fullscreenElement || document.webkitFullscreenElement);
    }

    function updateScreenButton() {
        const full = isFullscreen();
        const active = full || wideMode;
        let label = requestFull ? 'Layar penuh' : 'Mode luas';

        if (full) label = 'Keluar layar penuh';
        else if (wideMode) label = 'Keluar mode luas';

        root.classList.toggle('display-mode', active);
        screenButton.title = label;
        screenButton.setAttribute('aria-label', label);
        screenButton.setAttribute('aria-pressed', String(active));
        byId('fullscreenLabel').textContent = label;

        byId('fullscreenIcon').setAttribute('d', active
            ? 'M9 3v6H3m12-6v6h6M3 15h6v6m12-6h-6v6'
            : 'M9 3H3v6m12-6h6v6M3 15v6h6m12-6v6h-6');
    }

    screenButton.addEventListener('click', async () => {
        if (isFullscreen()) {
            if (exitFull) {
                try {
                    await exitFull.call(document);
                } catch {
                    // Pengguna masih dapat keluar melalui kontrol browser.
                }
            }
        } else if (wideMode) {
            wideMode = false;
        } else if (requestFull) {
            try {
                await requestFull.call(root);
            } catch {
                wideMode = true;
            }
        } else {
            wideMode = true;
        }

        updateScreenButton();
    });

    document.addEventListener('fullscreenchange', updateScreenButton);
    document.addEventListener('webkitfullscreenchange', updateScreenButton);
    updateScreenButton();

    const form = byId('qrForm');
    if (!form) return;

    const csrf = form.elements.namedItem(<?= json_encode(csrf_token()) ?>);
    const frame = byId('qrFrame');
    const message = byId('qrMessage');
    const validity = byId('validity');
    const list = byId('activityList');
    const activityState = byId('activityState');

    // Sesuai QR_TTL = 5 pada controller.
    const lifetimeMs = 5000;

    let expiresAt = 0;
    let lastToken = '';
    let stopped = false;
    let qr;

    function hideQr(text) {
        expiresAt = 0;
        frame.hidden = true;
        validity.hidden = true;
        message.hidden = false;
        message.textContent = text;
    }

    function stopScreen(text) {
        stopped = true;
        hideQr(text);

        if (list && activityState) {
            list.textContent = '';
            activityState.hidden = false;
            activityState.textContent = 'Login kembali untuk melihat aktivitas.';
        }
    }

    function countdown() {
        if (!expiresAt) return;

        const remaining = expiresAt - performance.now();

        if (remaining <= 0) {
            hideQr('Menyiapkan QR berikutnya…');
            return;
        }

        byId('seconds').textContent = Math.ceil(remaining / 1000) + ' detik';
        byId('bar').style.transform =
            'scaleX(' + Math.min(1, remaining / lifetimeMs) + ')';
    }

    async function refreshQr() {
        if (stopped) return;

        const started = performance.now();
        const abort = new AbortController();
        const timer = setTimeout(() => abort.abort(), 5000);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                credentials: 'same-origin',
                cache: 'no-store',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new FormData(form),
                signal: abort.signal
            });

            const data = await response.json().catch(() => null);
            if (stopped) return;

            if (csrf && data && data.csrf) {
                csrf.value = data.csrf;
            }

            if (response.status === 401 || response.status === 403) {
                const fallback = layarPublik
                    ? 'Permintaan QR TV ditolak. Muat ulang halaman ini.'
                    : 'Sesi berakhir. Muat ulang dan login kembali.';

                stopScreen((data && data.message) || fallback);
                return;
            }

            const seconds = Number(data && data.seconds);

            if (!response.ok || !data || !data.token ||
                !Number.isFinite(seconds) || seconds <= 0) {
                hideQr((data && data.message) || 'QR belum tersedia. Mencoba kembali…');
                return;
            }

            if (lastToken !== data.token) {
                qr.makeCode(data.token);
                lastToken = data.token;
            }

            expiresAt = started + seconds * 1000;
            frame.hidden = false;
            validity.hidden = false;
            message.hidden = true;
            countdown();

        } catch {
            if (!stopped) hideQr('Koneksi terputus. Mencoba kembali…');
        } finally {
            clearTimeout(timer);
            if (!stopped) setTimeout(refreshQr, 1000);
        }
    }

    function renderActivity(rows) {
        const fragment = document.createDocumentFragment();

        for (const row of rows.slice(0, 5)) {
            const item = document.createElement('li');
            item.className = 'activity-row';

            const name = document.createElement('span');
            name.className = 'person';
            name.textContent = row.nama;

            const badge = document.createElement('span');
            badge.className = 'badge ' + (row.status === 'Masuk' ? 'badge-in' : 'badge-out');
            badge.textContent = row.status;

            const time = document.createElement('span');
            time.className = 'event-time';
            time.textContent = row.jam;

            item.append(name, badge, time);
            fragment.appendChild(item);
        }

        list.textContent = '';
        list.appendChild(fragment);

        activityState.hidden = rows.length > 0;
        activityState.textContent = rows.length
            ? ''
            : 'Belum ada absensi tercatat hari ini.';
    }

    async function refreshActivity() {
        if (layarPublik || stopped || !list) return;

        const activityUrl = new URL(<?= json_encode(site_url('absensi/qr/layar')) ?>);
        activityUrl.searchParams.set('cabang', String(<?= $idCabang ?>));
        activityUrl.searchParams.set('bagian', 'aktivitas');

        const abort = new AbortController();
        const timer = setTimeout(() => abort.abort(), 6000);

        try {
            const response = await fetch(activityUrl, {
                credentials: 'same-origin',
                cache: 'no-store',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: abort.signal
            });

            if (stopped) return;

            if (response.status === 401 || response.status === 403) {
                stopScreen('Akses layar berakhir. Login kembali untuk melanjutkan.');
                return;
            }

            if (!response.ok) throw new Error('Aktivitas belum tersedia.');

            const data = await response.json();
            if (stopped) return;

            if (!Array.isArray(data.aktivitas)) {
                throw new Error('Format aktivitas berbeda.');
            }

            renderActivity(data.aktivitas);

        } catch {
            if (!stopped) {
                activityState.hidden = false;
                activityState.textContent = list.children.length
                    ? 'Daftar belum diperbarui. Menunggu koneksi…'
                    : 'Aktivitas cabang belum dapat dimuat.';
            }
        } finally {
            clearTimeout(timer);
            if (!stopped) setTimeout(refreshActivity, 10000);
        }
    }

    // Hanya halaman admin yang meminta data aktivitas pegawai.
    if (!layarPublik) {
        refreshActivity();
    }

    if (typeof QRCode !== 'function') {
        hideQr('Komponen QR gagal dimuat. Periksa file qrcode.min.js lalu muat ulang.');
        return;
    }

    qr = new QRCode(byId('kode'), {
        width: 576,
        height: 576,
        colorDark: '#271e18',
        colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.M
    });

    setInterval(countdown, 150);
    refreshQr();
});
</script>
</body>
</html>
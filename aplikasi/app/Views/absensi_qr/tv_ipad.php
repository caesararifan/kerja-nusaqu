<?php
$cabangMonitor = (int) ($idCabang ?? 0);
$urlToken = site_url('absensi/qr/tv/token');
$urlAktivitas = site_url('absensi/qr/tv') . '?bagian=aktivitas';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1, viewport-fit=cover"
    >
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="theme-color" content="#bd5b30">
    <meta name="robots" content="noindex,nofollow">

    <title>Absensi Pusat | NusaQu</title>

    <style>
        * {
            box-sizing: border-box;
        }

        [hidden] {
            display: none !important;
        }

        html,
        body {
            min-height: 100%;
            margin: 0;
            background: #f5f1e9;
            color: #332820;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI",
                         Arial, sans-serif;
        }

        body {
            border-top: 5px solid #bd5b30;
        }

        h1, h2, p {
            margin: 0;
        }

        .page {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            padding: 0 2.6vw 18px;
        }

        /* Header */
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 82px;
            border-bottom: 1px solid #dfd3c3;
        }

        .brand,
        .header-tools {
            display: flex;
            align-items: center;
        }

        .brand {
            min-width: 0;
        }

        .brand img {
            display: block;
            width: 136px;
            height: auto;
        }

        .branch {
            margin-left: 18px;
            padding-left: 18px;
            border-left: 1px solid #d7c7b6;
            color: #744524;
            font-size: 17px;
            font-weight: 600;
        }

        .time-box {
            text-align: right;
        }

        .clock {
            display: block;
            font-size: 32px;
            font-weight: 700;
            line-height: 1;
            letter-spacing: -1px;
            font-variant-numeric: tabular-nums;
        }

        .date {
            display: block;
            margin-top: 6px;
            color: #71665a;
            font-size: 14px;
        }

        .screen-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 44px;
            min-height: 44px;
            margin-left: 16px;
            padding: 8px 12px;
            border: 1px solid #d8c7b6;
            border-radius: 10px;
            background: #fffdfa;
            color: #813d20;
            font: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .screen-button:focus {
            outline: 2px solid #bd8419;
            outline-offset: 2px;
        }

        .screen-button[aria-pressed="true"] {
            border-color: #dfbd69;
            background: #fff0c8;
        }

        .screen-button svg {
            width: 20px;
            height: 20px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .screen-button span {
            margin-left: 7px;
        }

        /* Dua panel untuk iPad landscape dan monitor kantor. */
        .layout {
            display: flex;
            align-items: stretch;
            min-height: calc(100vh - 122px);
            margin-top: 16px;
        }

        .card {
            min-width: 0;
            padding: 24px;
            border: 1px solid #e5dbcd;
            border-radius: 19px;
            background: #fffdfa;
        }

        .scan {
            flex: 1.12;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .activity {
            flex: .88;
            margin-left: 16px;
        }

        h1, h2 {
            font-size: 28px;
            line-height: 1.15;
            letter-spacing: -.8px;
        }

        .hint {
            margin-top: 7px;
            color: #73665a;
            font-size: 15px;
            line-height: 1.4;
        }

        /* QR */
        .qr-stage {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 0;
            padding: 14px 0;
        }

        .qr-frame {
            padding: 25px;
            border: 1px solid #e5dbce;
            border-radius: 16px;
            background: white;
            line-height: 0;
        }

        #kode {
            width: 33vw;
            max-width: 47vh;
            line-height: 0;
        }

        #kode img,
        #kode canvas {
            width: 100% !important;
            height: auto !important;
            max-width: 100%;
        }

        .qr-message {
            max-width: 310px;
            padding: 24px 4px;
            color: #74583f;
            font-size: 16px;
            line-height: 1.5;
        }

        .validity {
            width: 85%;
            max-width: 350px;
        }

        .validity-line {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            color: #73665a;
            font-size: 14px;
        }

        #seconds {
            color: #85401e;
            font-variant-numeric: tabular-nums;
        }

        .track {
            height: 6px;
            overflow: hidden;
            border-radius: 6px;
            background: #eee4d5;
        }

        #bar {
            width: 100%;
            height: 100%;
            background: #f6b600;
            transform-origin: left center;
        }

        /* Aktivitas pegawai */
        .list {
            padding: 0;
            margin: 20px 0 0;
            list-style: none;
        }

        .event {
            display: flex;
            align-items: center;
            min-height: 66px;
            border-top: 1px solid #e9dfd2;
        }

        .person {
            flex: 1;
            min-width: 0;
            margin-right: 8px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 20px;
            font-weight: 600;
        }

        .badge {
            min-width: 61px;
            padding: 5px 8px;
            border-radius: 7px;
            text-align: center;
            font-size: 13px;
            font-weight: 700;
        }

        .masuk {
            color: #705100;
            background: #ffefb7;
        }

        .pulang {
            color: #803e20;
            background: #f5e2d5;
        }

        .event-time {
            width: 49px;
            margin-left: 10px;
            color: #665b50;
            font-size: 16px;
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        .activity-state {
            margin-top: 18px;
            color: #71665a;
            font-size: 14px;
            line-height: 1.5;
        }

        /* Fullscreen atau mode luas */
        html.screen-on .page {
            max-width: none;
            padding: 0 14px 10px;
        }

        html.screen-on .header {
            height: 58px;
        }

        html.screen-on .brand img {
            width: 105px;
        }

        html.screen-on .clock {
            font-size: 24px;
        }

        html.screen-on .layout {
            min-height: calc(100vh - 84px);
            margin-top: 10px;
        }

        @media (orientation: landscape) {
            html.screen-on .scan {
                flex: 1.25;
            }

            html.screen-on .activity {
                flex: .85;
            }

            html.screen-on .card {
                padding: 16px;
            }

            html.screen-on #kode {
                width: 43vw;
                max-width: 54vh;
            }

            html.screen-on .qr-frame {
                padding: 22px;
            }
        }

        /* Landscape dengan tinggi terbatas. */
        @media (orientation: landscape) and (max-height: 650px) {
            .header {
                height: 62px;
            }

            .layout {
                min-height: calc(100vh - 99px);
                margin-top: 12px;
            }

            .card {
                padding: 16px;
            }

            .qr-stage {
                padding: 8px 0;
            }

            .qr-frame {
                padding: 19px;
            }

            #kode {
                max-width: 39vh;
            }

            .event {
                min-height: 47px;
            }
        }

        /* iPad portrait dan HP. */
        @media (orientation: portrait), (max-width: 620px) {
            .page {
                padding: 0 15px 16px;
            }

            .header {
                height: 70px;
            }

            .brand img {
                width: 108px;
            }

            .branch {
                margin-left: 10px;
                padding-left: 10px;
                font-size: 14px;
            }

            .clock {
                font-size: 24px;
            }

            .date {
                font-size: 12px;
            }

            .layout,
            html.screen-on .layout {
                display: block;
                min-height: 0;
                margin-top: 12px;
            }

            .card {
                padding: 17px;
            }

            .activity {
                margin: 12px 0 0;
            }

            h1, h2 {
                font-size: 23px;
            }

            .qr-frame {
                padding: 20px;
            }

            #kode {
                width: 54vw;
                max-width: 31vh;
            }

            html.screen-on #kode {
                width: 60vw;
                max-width: 37vh;
            }

            .list {
                margin-top: 10px;
            }

            .event {
                min-height: 43px;
            }

            .person {
                font-size: 17px;
            }
        }

        @media (max-width: 620px) {
            .screen-button {
                width: 44px;
                padding: 0;
                margin-left: 8px;
            }

            .screen-button span {
                display: none;
            }
        }

        @media (max-width: 420px) {
            .branch {
                display: none;
            }
        }
    </style>

    <script src="<?= esc(base_url('aplikasi/vendor/js/qrcode.min.js'), 'attr') ?>"></script>
</head>

<body>
<main class="page">
    <header class="header">
        <div class="brand">
            <img
                src="<?= esc(base_url('logonusaqu.png'), 'attr') ?>"
                alt="NusaQu"
            >
            <span class="branch">Kantor Pusat</span>
        </div>

        <div class="header-tools">
            <div class="time-box">
                <span id="clock" class="clock">--:-- WIB</span>
                <span id="date" class="date"></span>
            </div>

            <button
                id="screenButton"
                class="screen-button"
                type="button"
                aria-label="Layar penuh"
                aria-pressed="false"
                title="Layar penuh"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path
                        id="screenIcon"
                        d="M9 3H3v6m12-6h6v6M3 15v6h6m12-6v6h-6"
                    ></path>
                </svg>
                <span id="screenLabel">Layar penuh</span>
            </button>
        </div>
    </header>

    <div class="layout">
        <section class="card scan" aria-labelledby="scanTitle">
            <h1 id="scanTitle">Pindai QR absensi</h1>

            <p class="hint">
                Buka dashboard pegawai, lalu pilih <strong>Scan QR</strong>.
            </p>

            <div class="qr-stage">
                <div id="qrFrame" class="qr-frame" hidden>
                    <div
                        id="kode"
                        role="img"
                        aria-label="QR absensi Kantor Pusat"
                    ></div>
                </div>

                <p id="qrMessage" class="qr-message" role="status">
                    Menyiapkan QR kantor…
                </p>
            </div>

            <div id="validity" class="validity" hidden>
                <div class="validity-line">
                    <span>Sisa waktu QR</span>
                    <strong id="seconds"></strong>
                </div>

                <div class="track" aria-hidden="true">
                    <div id="bar"></div>
                </div>
            </div>

            <form
                id="qrForm"
                method="post"
                action="<?= esc($urlToken, 'attr') ?>"
                hidden
            >
                <?= csrf_field() ?>
                <input type="hidden" name="cabang" value="<?= $cabangMonitor ?>">
            </form>
        </section>

        <section class="card activity" aria-labelledby="activityTitle">
            <h2 id="activityTitle">Terakhir absen</h2>

            <p class="hint">Lima aktivitas terakhir hari ini.</p>

            <ul id="activityList" class="list"></ul>

            <p id="activityState" class="activity-state" role="status">
                Memuat aktivitas…
            </p>
        </section>
    </div>
</main>

<script>
(function () {
    'use strict';

    function el(id) {
        return document.getElementById(id);
    }

    /* Jam dan tanggal WIB */
    var namaHari = [
        'Minggu', 'Senin', 'Selasa', 'Rabu',
        'Kamis', 'Jumat', 'Sabtu'
    ];

    var namaBulan = [
        'Januari', 'Februari', 'Maret', 'April',
        'Mei', 'Juni', 'Juli', 'Agustus',
        'September', 'Oktober', 'November', 'Desember'
    ];

    function duaAngka(angka) {
        return angka < 10 ? '0' + angka : String(angka);
    }

    function updateJam() {
        var waktu = new Date(Date.now() + 7 * 60 * 60 * 1000);

        el('clock').textContent =
            duaAngka(waktu.getUTCHours()) + ':' +
            duaAngka(waktu.getUTCMinutes()) + ' WIB';

        el('date').textContent =
            namaHari[waktu.getUTCDay()] + ', ' +
            waktu.getUTCDate() + ' ' +
            namaBulan[waktu.getUTCMonth()] + ' ' +
            waktu.getUTCFullYear();
    }

    /* Tombol fullscreen dan mode luas */
    var root = document.documentElement;
    var tombolLayar = el('screenButton');

    var bukaFullscreen =
        root.requestFullscreen || root.webkitRequestFullscreen;

    var tutupFullscreen =
        document.exitFullscreen || document.webkitExitFullscreen;

    var modeLuas = false;

    function fullscreenAktif() {
        return Boolean(
            document.fullscreenElement ||
            document.webkitFullscreenElement
        );
    }

    function updateTombolLayar() {
        var penuh = fullscreenAktif();
        var aktif = penuh || modeLuas;
        var teks;

        if (penuh) {
            teks = 'Keluar layar penuh';
        } else if (modeLuas) {
            teks = 'Keluar mode luas';
        } else {
            teks = bukaFullscreen ? 'Layar penuh' : 'Mode luas';
        }

        if (aktif) {
            root.classList.add('screen-on');
        } else {
            root.classList.remove('screen-on');
        }

        tombolLayar.title = teks;
        tombolLayar.setAttribute('aria-label', teks);
        tombolLayar.setAttribute('aria-pressed', aktif ? 'true' : 'false');
        el('screenLabel').textContent = teks;

        el('screenIcon').setAttribute(
            'd',
            aktif
                ? 'M9 3v6H3m12-6v6h6M3 15h6v6m12-6h-6v6'
                : 'M9 3H3v6m12-6h6v6M3 15v6h6m12-6v6h-6'
        );
    }

    function aktifkanModeLuas() {
        modeLuas = true;
        updateTombolLayar();
    }

    function saatFullscreenBerubah() {
        modeLuas = false;
        updateTombolLayar();
    }

    tombolLayar.addEventListener('click', function () {
        if (fullscreenAktif()) {
            if (tutupFullscreen) {
                tutupFullscreen.call(document);
            }
            return;
        }

        if (modeLuas) {
            modeLuas = false;
            updateTombolLayar();
            return;
        }

        if (!bukaFullscreen) {
            aktifkanModeLuas();
            return;
        }

        try {
            var hasil = bukaFullscreen.call(root);

            if (hasil && typeof hasil.catch === 'function') {
                hasil.catch(aktifkanModeLuas);
            }
        } catch (error) {
            aktifkanModeLuas();
        }
    });

    document.addEventListener('fullscreenchange', saatFullscreenBerubah);
    document.addEventListener('webkitfullscreenchange', saatFullscreenBerubah);
    document.addEventListener('fullscreenerror', aktifkanModeLuas);
    document.addEventListener('webkitfullscreenerror', aktifkanModeLuas);

    updateTombolLayar();
    updateJam();
    window.setInterval(updateJam, 1000);

    /* Permintaan data ke CI4 */
    var form = el('qrForm');
    var csrf = form.elements.namedItem(<?= json_encode(csrf_token()) ?>);

    var urlAktivitas = <?= json_encode(
        $urlAktivitas,
        JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    ) ?>;

    function mintaJson(method, url, body, selesai) {
        var xhr = new XMLHttpRequest();

        xhr.open(method, url, true);
        xhr.timeout = 6000;
        xhr.setRequestHeader('Accept', 'application/json');
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

        xhr.onload = function () {
            var data = null;

            try {
                data = JSON.parse(xhr.responseText);
            } catch (error) {
                // Server bisa mengembalikan HTML saat terjadi gangguan.
            }

            selesai(xhr.status, data);
        };

        xhr.onerror = xhr.ontimeout = function () {
            selesai(0, null);
        };

        xhr.send(body);
    }

    /* Daftar lima aktivitas terakhir */
    function tampilkanAktivitas(rows) {
        var list = el('activityList');
        var state = el('activityState');
        var fragment = document.createDocumentFragment();

        rows.slice(0, 5).forEach(function (row) {
            var item = document.createElement('li');
            item.className = 'event';

            var nama = document.createElement('span');
            nama.className = 'person';
            nama.textContent = row.nama;

            var badge = document.createElement('span');
            badge.className =
                row.status === 'Masuk' ? 'badge masuk' : 'badge pulang';
            badge.textContent = row.status;

            var jam = document.createElement('span');
            jam.className = 'event-time';
            jam.textContent = row.jam;

            item.appendChild(nama);
            item.appendChild(badge);
            item.appendChild(jam);
            fragment.appendChild(item);
        });

        list.textContent = '';
        list.appendChild(fragment);

        state.hidden = rows.length > 0;
        state.textContent = rows.length
            ? ''
            : 'Belum ada absensi tercatat hari ini.';
    }

    function perbaruiAktivitas() {
        mintaJson('GET', urlAktivitas, null, function (status, data) {
            if (status === 200 && data && Array.isArray(data.aktivitas)) {
                tampilkanAktivitas(data.aktivitas);
            } else {
                var state = el('activityState');
                state.hidden = false;
                state.textContent = el('activityList').children.length
                    ? 'Daftar belum diperbarui. Menunggu koneksi…'
                    : 'Aktivitas cabang belum dapat dimuat.';
            }

            window.setTimeout(perbaruiAktivitas, 5000);
        });
    }

    perbaruiAktivitas();

    /* QR sekali pakai */
    var qr;
    var tokenTerakhir = '';
    var batasWaktu = 0;
    var umurQrMs = 5000;

    function sembunyikanQr(pesan) {
        batasWaktu = 0;
        el('qrFrame').hidden = true;
        el('validity').hidden = true;
        el('qrMessage').hidden = false;
        el('qrMessage').textContent = pesan;
    }

    function hitungMundur() {
        if (!batasWaktu) return;

        var sisa = batasWaktu - Date.now();

        if (sisa <= 0) {
            sembunyikanQr('Menyiapkan QR berikutnya…');
            return;
        }

        el('seconds').textContent = Math.ceil(sisa / 1000) + ' detik';
        el('bar').style.transform =
            'scaleX(' + Math.min(1, sisa / umurQrMs) + ')';
    }

    function perbaruiQr() {
        var mulai = Date.now();

        mintaJson('POST', form.action, new FormData(form), function (status, data) {
            if (data && data.csrf && csrf) {
                csrf.value = data.csrf;
            }

            if (status === 401 || status === 403) {
                sembunyikanQr(
                    (data && data.message) ||
                    'Permintaan QR ditolak. Muat ulang halaman ini.'
                );
                return;
            }

            var detik = data ? Number(data.seconds) : 0;

            if (status === 200 && data && data.token && isFinite(detik) && detik > 0) {
                if (tokenTerakhir !== data.token) {
                    qr.makeCode(data.token);
                    tokenTerakhir = data.token;
                }

                batasWaktu = mulai + detik * 1000;
                el('qrFrame').hidden = false;
                el('validity').hidden = false;
                el('qrMessage').hidden = true;

                hitungMundur();
            } else {
                sembunyikanQr(
                    (data && data.message) ||
                    'QR belum tersedia. Mencoba kembali…'
                );
            }

            window.setTimeout(perbaruiQr, 1000);
        });
    }

    if (typeof QRCode !== 'function') {
        sembunyikanQr(
            'Komponen QR belum termuat. Periksa file qrcode.min.js.'
        );
        return;
    }

    qr = new QRCode(el('kode'), {
        width: 512,
        height: 512,
        colorDark: '#272018',
        colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.M
    });

    window.setInterval(hitungMundur, 200);
    perbaruiQr();
})();
</script>

</body>
</html>
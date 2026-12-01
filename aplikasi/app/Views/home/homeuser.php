<?php

$idCabangPegawai = (int) session()->get('id_cabang');
$idCabangPusat   = (int) env('absensi.qrPilotCabang', 0);

$pakaiQr = $idCabangPusat > 0 && $idCabangPegawai === $idCabangPusat;

?>

<?php if ($pakaiQr): ?>
    <style>
        /* Sembunyikan tombol selfie sejak dashboard Pusat mulai tampil. */
        button[data-toggle="modal"][data-target="#selfieModal"] {
            display: none !important;
        }
    </style>
<?php endif; ?>

<?php
// Dashboard asli memuat jadwal, menu, modal foto, serta menghitung $getStatus.
require __DIR__ . '/homeuser_foto.php';

$statusAbsenDashboard = (int) ($getStatus ?? 2);
$absenSelesai = $statusAbsenDashboard === 2;

if ($absenSelesai) {
    $labelAbsen = 'Absen selesai';
} elseif ($statusAbsenDashboard === 1) {
    $labelAbsen = 'Absen pulang';
} else {
    $labelAbsen = 'Absen masuk';
}
?>

<style>
    .nq-menu-absen {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 6px;
        width: 100%;
        max-width: 140px;
        margin: 0 auto;
        text-align: center;
    }

    .nq-menu-absen .nq-label {
        color: #5b4538;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.25;
    }

    .nq-menu-absen .nq-tombol {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 5px;
        width: 100%;
        min-height: 42px;
        margin: 0;
        padding: 7px 4px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 650;
        line-height: 1.2;
        cursor: pointer;
    }

    .nq-menu-absen .nq-foto {
        color: #fff;
        background: #92431f;
    }

    .nq-menu-absen .nq-qr {
        color: #6f381b;
        background: #fff2cb;
        border-color: #e8c568;
    }

    .nq-menu-absen .nq-tombol i {
        margin: 0;
        font-size: 16px;
    }

    .nq-menu-absen .nq-tombol:focus-visible {
        outline: 3px solid #ffb900;
        outline-offset: 2px;
    }

    .nq-menu-absen .nq-tombol:disabled {
        opacity: .55;
        cursor: default;
    }
</style>

<?php if ($pakaiQr && !$absenSelesai): ?>
    <?= view('absensi_qr/scanner', [
        'statusAbsen' => $statusAbsenDashboard,
    ]) ?>
<?php endif; ?>

<script>
(function () {
    'use strict';

    function pasangTombolAbsen() {
        const tombolFoto = document.querySelector(
            'button[data-toggle="modal"][data-target="#selfieModal"]'
        );

        if (!tombolFoto || tombolFoto.closest('.nq-menu-absen')) {
            return;
        }

        const pakaiQr = <?= $pakaiQr ? 'true' : 'false' ?>;
        const selesai = <?= $absenSelesai ? 'true' : 'false' ?>;

        // Bersihkan tulisan "absen" di bawah tombol dashboard lama.
        const pemisah = tombolFoto.nextElementSibling;

        if (pemisah && pemisah.tagName === 'BR') {
            const teksLama = pemisah.nextSibling;

            if (
                teksLama &&
                teksLama.nodeType === Node.TEXT_NODE &&
                teksLama.textContent.trim().toLowerCase() === 'absen'
            ) {
                teksLama.remove();
                pemisah.remove();
            }
        }

        const grup = document.createElement('div');
        grup.className = 'nq-menu-absen';

        const label = document.createElement('span');
        label.className = 'nq-label';
        label.textContent = <?= json_encode($labelAbsen) ?>;

        tombolFoto.before(grup);
        grup.appendChild(label);

        // Cabang lain menggunakan tombol selfie asli.
        // Pusat menggunakan tombol baru yang langsung membuka scanner QR.
        let tombol = tombolFoto;

        if (pakaiQr) {
            tombol = document.createElement('button');
            tombol.type = 'button';
            tombol.setAttribute('data-toggle', 'modal');
            tombol.setAttribute('data-target', '#qrAbsenModal');
            tombolFoto.remove();
        }

        tombol.className = pakaiQr
            ? 'nq-tombol nq-qr'
            : 'nq-tombol nq-foto';

        tombol.disabled = selesai;
        tombol.setAttribute(
            'aria-label',
            pakaiQr ? 'Absen dengan scan QR' : 'Absen dengan foto wajah'
        );

        const ikon = document.createElement('i');
        ikon.className = pakaiQr
            ? 'feather icon-maximize'
            : 'feather icon-camera';
        ikon.setAttribute('aria-hidden', 'true');

        const teks = document.createElement('span');
        teks.textContent = pakaiQr ? 'Scan QR' : 'Foto Wajah';

        tombol.replaceChildren(ikon, teks);
        grup.appendChild(tombol);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', pasangTombolAbsen);
    } else {
        pasangTombolAbsen();
    }
})();
</script>
<?php
$db = \Config\Database::connect();
$pengaturan = $db->query('SELECT logo FROM t_setting_aplikasi')->getRow();
$logo = trim((string) ($pengaturan->logo ?? ''));
$logoUrl = $logo !== '' ? rtrim(base_url(), '/') . '/image/' . $logo : '';

$hariKerja = (strtotime(date('Y-m-d')) - strtotime($getJoin)) / 86400;
$bulanKerja = floor($hariKerja / 30);
$tahunKerja = $bulanKerja < 12 ? 0 : floor($bulanKerja / 12);
$sisaBulanKerja = $bulanKerja - ($tahunKerja * 12);

$gajiPokok = (float) mastergajipokok($getId, $getTahun);
$tunjanganJabatan = (float) mastergajijabatan($getId, $getTahun);
$tunjanganKinerja = (float) mastergajikinerja($getId, $getTahun);
$tunjanganKemahalan = (float) mastergajikomunikasi($getId, $getTahun);

$pendapatan = [
    ['Gaji Pokok', $gajiPokok],
    ['Tunjangan Jabatan', $tunjanganJabatan],
    ['Tunjangan Kinerja', $tunjanganKinerja],
    ['Tunjangan Kemahalan', $tunjanganKemahalan],
];

$gajiTambahan = [];
$potongan = [];
$totalLemburan = 0.0;
$totalKoperasi = 0.0;
$potonganAbsensiManual = 0.0;
$adaPotonganAbsensiManual = false;

$normalisasiNama = static function ($nama) {
    $nama = strtolower(trim((string) $nama));
    $nama = preg_replace('/\s+/', ' ', $nama);

    return trim(preg_replace('/\s*\(\s*manual\s*\)$/', '', $nama));
};

$ambilNominalKategori = static function ($kategori) use (
    $getId, $getBulan, $getTahun, $gajiPokok
) {
    if ($kategori['sts_normal'] == 1) {
        return (float) gajidetail(
            $getId, $getBulan, $getTahun, $kategori['id_kat_gaji']
        );
    }

    return ((float) $kategori['prosentase'] * $gajiPokok) / 100;
};

$namaLemburan = ['potongan gaji (absensi)', 'lemburan', 'lembur'];
$namaKoperasi = ['gaji koperasi', 'gaji koprasi', 'koperasi', 'koprasi'];

foreach ($getKetgajidebit as $kategori) {
    $nama = trim((string) $kategori['nm_kat_gaji']);
    $namaNormal = $normalisasiNama($nama);
    $nominal = $ambilNominalKategori($kategori);

    if (in_array($namaNormal, $namaKoperasi, true)) {
        $gajiTambahan[] = ['Gaji Koperasi', $nominal, 'Klaim setelah Idul Adha'];
        $totalKoperasi += $nominal;
    } elseif (in_array($namaNormal, $namaLemburan, true)) {
        $totalLemburan += $nominal;
    } else {
        // Uang makan memakai kategori pendapatan yang tersimpan.
        $pendapatan[] = [$namaNormal === 'uang makan' ? 'Uang Makan' : $nama, $nominal];
    }
}

$kasbonDariHelper = (float) nominalbayarkasbon($getId, $getBulan, $getTahun);
$kasbonDariKategori = 0.0;

foreach ($getKetgajikredit as $kategori) {
    $nama = trim((string) $kategori['nm_kat_gaji']);
    $namaNormal = $normalisasiNama($nama);
    $nominal = $ambilNominalKategori($kategori);

    if (in_array($namaNormal, $namaLemburan, true)) {
        // Kategori kredit ini diperlakukan sebagai pendapatan lembur.
        $totalLemburan += abs($nominal);
        continue;
    }

    if (in_array($namaNormal, ['kasbon', 'potongan kasbon', 'bayar kasbon'], true)) {
        $kasbonDariKategori += $nominal;
        continue;
    }

    if ($namaNormal === 'potongan absensi') {
        if ($nominal === 0.0) {
            continue;
        }

        $adaPotonganAbsensiManual = true;
        $potonganAbsensiManual += $nominal;
    }

    $potongan[] = [$nama, $nominal];
}

if ($totalLemburan !== 0.0) {
    array_unshift($gajiTambahan, ['Lemburan', $totalLemburan]);
}

$kasbon = $kasbonDariHelper !== 0.0 ? $kasbonDariHelper : $kasbonDariKategori;
$potonganAbsensi = $potonganAbsensiManual;

$formatAngka = static function ($angka) {
    return rtrim(rtrim(number_format($angka, 5, ',', '.'), '0'), ',');
};

if (!$adaPotonganAbsensiManual) {
    $periodeAbsensi = new \DateTimeImmutable(
        sprintf('%04d-%02d-01', (int) $getTahun, (int) $getBulan)
    );
    $tanggalAwal = $periodeAbsensi->format('Y-m-d');
    $tanggalAkhir = $periodeAbsensi->format('Y-m-t');

    $menitTerlambat = (float) totalMenitTerlambatPertanggal(
        $getId, $tanggalAwal, $tanggalAkhir
    );
    $hariSakit = (int) jumsakitpertanggal($getId, $tanggalAwal, $tanggalAkhir);
    $hariIzin = (int) jumizinpertanggal($getId, $tanggalAwal, $tanggalAkhir);
    $hariAlfa = (int) jumalphapertanggal($getId, $tanggalAwal, $tanggalAkhir);

    $rincianHitungAbsensi = [
        ['Terlambat', $formatAngka($menitTerlambat) . ' mnt', '0,00625%', $menitTerlambat * 3 / 480],
        ['Sakit', $hariSakit . ' hari', '3%', $hariSakit * 3],
        ['Izin', $hariIzin . ' hari', '3%', $hariIzin * 3],
        ['Alfa', $hariAlfa . ' hari', '3%', $hariAlfa * 3],
    ];

    $persenSebelumBatas = array_sum(array_column($rincianHitungAbsensi, 3));
    $persenPotongan = min(100, max(0, $persenSebelumBatas));
    $potonganAbsensi = (int) round($tunjanganKinerja * $persenPotongan / 100);
    $potongan[] = ['Potongan Absensi', $potonganAbsensi];
}

$totalPendapatan = array_sum(array_column($pendapatan, 1));
$gajiDiLuarKoperasi = $totalPendapatan + $totalLemburan;
$totalSeluruhGaji = $gajiDiLuarKoperasi + $totalKoperasi;

$potonganDiLuarKasbon = array_sum(array_column($potongan, 1));
$totalPotongan = $potonganDiLuarKasbon + $kasbon;
$gajiDiterima = $gajiDiLuarKoperasi - $totalPotongan;
$disetujui = approvegaji($getId, $getBulan, $getTahun) > 0;
$terbilangGaji = ($gajiDiterima < 0 ? 'Minus ' : '') . terbilang(abs($gajiDiterima));

$formatPengurang = static function ($nominal) {
    if ($nominal > 0) {
        return '− ' . rupiah($nominal);
    }

    if ($nominal < 0) {
        return '+ ' . rupiah(abs($nominal));
    }

    return rupiah(0);
};

$panelRingkasan = [
    ['Total Seluruh Gaji', rupiah($totalSeluruhGaji), 'Termasuk koperasi'],
    ['Gaji di Luar Koperasi', rupiah($gajiDiLuarKoperasi), 'Termasuk lemburan'],
    ['Potongan di Luar Kasbon', $formatPengurang($potonganDiLuarKasbon), 'Absensi dan lainnya'],
    ['Kasbon', $formatPengurang($kasbon), 'Cicilan periode ini'],
    ['Gaji Diterima', rupiah($gajiDiterima), 'Nominal bersih'],
];

$kelompokGaji = [
    ['Pendapatan', $pendapatan, 'Total Pendapatan', $totalPendapatan],
];

if ($gajiTambahan !== []) {
    $kelompokGaji[] = [
        'Gaji Tambahan',
        $gajiTambahan,
        'Total Gaji Tambahan',
        $totalLemburan + $totalKoperasi,
    ];
}

$potongan[] = ['Kasbon', $kasbon];
$kelompokGaji[] = [
    'Potongan', $potongan, 'Total Potongan Termasuk Kasbon', $totalPotongan,
];

$identitasPegawai = [
    'Nama' => $getNama,
    'NIP' => $getNip,
    'Divisi' => $getDivisi,
    'Jabatan' => $getJenis,
    'Tanggal Bergabung' => formatTanggal($getJoin),
    'Masa Kerja' => $tahunKerja . ' tahun, ' . $sisaBulanKerja . ' bulan',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Slip Gaji Pegawai | NusaQu</title>
    <style>
        :root {
            --terakota: #c15c30;
            --gelap: #813d22;
            --kuning: #fbb600;
            --sorot: #fff4d2;
            --krem: #fbf5ef;
            --teks: #34261f;
            --redup: #66574f;
            --garis: #e8ddd4;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f4f0ed;
            color: var(--teks);
            font: 14px/1.35 Arial, sans-serif;
        }

        h1, h2, p, dl, dd { margin: 0; }

        .halaman {
            max-width: 1000px;
            margin: 18px auto;
            padding: 0 12px;
        }

        .aksi { margin-bottom: 6px; text-align: right; }

        .aksi button {
            padding: 7px 12px;
            border: 1px solid var(--gelap);
            border-radius: 5px;
            background: #fff;
            color: var(--gelap);
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        .slip {
            padding: 17px;
            border: 1px solid var(--garis);
            border-top: 4px solid var(--terakota);
            border-radius: 7px;
            background: #fff;
        }

        .kop {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--garis);
        }

        h1 { font-size: 22px; line-height: 1.15; }
        h2 { font-size: 13px; }
        .periode { margin-top: 3px; color: var(--redup); }
        .status { color: var(--gelap); font-weight: 700; }

        .logo {
            display: block;
            width: 118px;
            max-width: 32%;
            height: 40px;
            object-fit: contain;
            object-position: right top;
        }

        .ringkasan {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr)) minmax(0, 1.15fr);
            gap: 6px;
            margin-top: 8px;
        }

        .panel {
            min-width: 0;
            padding: 7px 8px;
            border: 1px solid var(--garis);
            border-top: 2px solid var(--terakota);
            border-radius: 5px;
            overflow-wrap: anywhere;
        }

        .panel dt {
            min-height: 2.5em;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.25;
        }

        .panel .nilai {
            margin: 2px 0;
            font-size: 16px;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        .panel .keterangan, .catatan {
            color: var(--redup);
            font-size: 11px;
        }

        .panel-diterima { border-top-color: var(--kuning); background: var(--sorot); }
        .panel-diterima .nilai { color: var(--gelap); font-size: 18px; }
        .terbilang { margin: 4px 0 8px; overflow-wrap: anywhere; }

        .identitas {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 4px 12px;
            margin-bottom: 8px;
            padding: 7px 8px;
            border: 1px solid var(--garis);
            border-radius: 5px;
        }

        .identitas dt { color: var(--redup); font-size: 10px; }
        .identitas dd { font-weight: 700; overflow-wrap: anywhere; }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 13px;
        }

        .kolom-nominal { width: 37%; }

        th, td {
            padding: 4px 8px;
            border-bottom: 1px solid var(--garis);
            text-align: left;
            vertical-align: top;
            overflow-wrap: anywhere;
        }

        thead th { background: var(--gelap); color: #fff; }
        .judul-kelompok th { background: var(--krem); color: var(--gelap); }
        .komponen { font-weight: 400; }
        .nominal { text-align: right; font-variant-numeric: tabular-nums; }
        .subtotal th, .subtotal td { border-top: 1px solid var(--terakota); font-weight: 700; }
        .catatan-baris { font-weight: 400; }

        .absensi {
            margin-top: 8px;
            padding: 6px 8px;
            border: 1px solid var(--garis);
            border-radius: 5px;
            background: var(--krem);
        }

        .rekap-absensi {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 3px 8px;
            margin-top: 3px;
        }

        .rekap-absensi dt { font-weight: 700; }
        .rekap-absensi dd { color: var(--redup); font-size: 11px; overflow-wrap: anywhere; }

        .hasil-absensi {
            margin-top: 4px;
            padding-top: 4px;
            border-top: 1px solid var(--garis);
            overflow-wrap: anywhere;
        }

        .hasil-absensi strong { color: var(--gelap); }
        footer { margin-top: 6px; }

        @media screen and (max-width: 720px) {
            .halaman { margin: 8px auto; padding: 0 7px; }
            .slip { padding: 11px 9px; }
            .ringkasan { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .panel-diterima { grid-column: 1 / -1; }
            .panel-diterima dt { min-height: 0; }
        }

        @media screen and (max-width: 480px) {
            h1 { font-size: 18px; }
            .logo { width: 84px; }
            .identitas, .rekap-absensi { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            th, td { padding: 4px 6px; }
        }

        @page { size: A4 portrait; margin: 9mm; }

        @media print {
            body {
                background: #fff;
                font-size: 9pt;
                line-height: 1.2;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .halaman { max-width: none; margin: 0; padding: 0; }
            .slip { padding: 4px 0 0; border-width: 2px 0 0; border-radius: 0; }
            .aksi { display: none; }
            .kop { padding-bottom: 4px; }
            h1 { font-size: 15pt; }
            h2 { font-size: 9pt; }
            .logo { height: 28px; }
            .ringkasan { gap: 4px; margin-top: 5px; }
            .panel { padding: 4px 5px; }
            .panel dt { font-size: 8pt; }
            .panel .nilai { font-size: 10pt; }
            .panel-diterima .nilai { font-size: 11pt; }
            .panel .keterangan, .catatan, .rekap-absensi dd { font-size: 8pt; }
            .terbilang { margin: 3px 0 5px; }
            .identitas { padding: 4px 6px; gap: 2px 8px; margin-bottom: 5px; }
            table { font-size: 9pt; }
            th, td { padding: 2px 6px; }
            .absensi { margin-top: 5px; padding: 4px 6px; }
            .hasil-absensi { margin-top: 3px; padding-top: 3px; }
            footer { margin-top: 4px; }
            .kop, .ringkasan, .identitas, .absensi, tr { break-inside: avoid; }
            .judul-kelompok { break-after: avoid; }
            thead { display: table-header-group; }
        }
    </style>
</head>

<body onload="window.print();">
    <div class="halaman">
        <div class="aksi">
            <button type="button" onclick="window.print();">Cetak / Simpan PDF</button>
        </div>

        <main class="slip">
            <header class="kop">
                <div>
                    <h1>Slip Gaji Pegawai</h1>
                    <p class="periode">
                        Periode <?= esc(bulan($getBulan)) ?> <?= esc($getTahun) ?>
                        · <span class="status"><?= $disetujui ? 'Disetujui' : 'Menunggu persetujuan' ?></span>
                    </p>
                </div>

                <?php if ($logoUrl !== ''): ?>
                    <img class="logo" src="<?= esc($logoUrl, 'attr') ?>" alt="NusaQu Indonesia">
                <?php endif; ?>
            </header>

            <dl class="ringkasan" aria-label="Ringkasan pembayaran gaji">
                <?php foreach ($panelRingkasan as $indeks => [$label, $nilai, $keterangan]): ?>
                    <div class="panel<?= $indeks === 4 ? ' panel-diterima' : '' ?>">
                        <dt><?= esc($label) ?></dt>
                        <dd class="nilai"><?= esc($nilai) ?></dd>
                        <dd class="keterangan"><?= esc($keterangan) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>

            <p class="catatan terbilang">Terbilang <?= esc($terbilangGaji) ?></p>

            <dl class="identitas" aria-label="Identitas pegawai">
                <?php foreach ($identitasPegawai as $label => $nilai): ?>
                    <div>
                        <dt><?= esc($label) ?></dt>
                        <dd><?= esc($nilai) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>

            <table aria-label="Rincian pendapatan, gaji tambahan, dan potongan">
                <colgroup>
                    <col>
                    <col class="kolom-nominal">
                </colgroup>
                <thead>
                    <tr>
                        <th scope="col">Komponen Gaji</th>
                        <th scope="col" class="nominal">Nominal</th>
                    </tr>
                </thead>

                <?php foreach ($kelompokGaji as [$judul, $baris, $labelTotal, $total]): ?>
                    <tbody>
                        <tr class="judul-kelompok">
                            <th scope="rowgroup" colspan="2"><?= esc($judul) ?></th>
                        </tr>

                        <?php foreach ($baris as $komponen): ?>
                            <tr>
                                <th scope="row" class="komponen">
                                    <?= esc($komponen[0]) ?>
                                    <?php if (!empty($komponen[2])): ?>
                                        <span class="catatan catatan-baris"> · <?= esc($komponen[2]) ?></span>
                                    <?php endif; ?>
                                </th>
                                <td class="nominal"><?= esc(rupiah($komponen[1])) ?></td>
                            </tr>
                        <?php endforeach; ?>

                        <tr class="subtotal">
                            <th scope="row"><?= esc($labelTotal) ?></th>
                            <td class="nominal"><?= esc(rupiah($total)) ?></td>
                        </tr>
                    </tbody>
                <?php endforeach; ?>
            </table>

            <section class="absensi" aria-labelledby="judul-absensi">
                <h2 id="judul-absensi">Dasar Potongan Absensi</h2>

                <?php if ($adaPotonganAbsensiManual): ?>
                    <p class="hasil-absensi">
                        Nominal tercatat pada data gaji periode ini
                        <strong><?= esc(rupiah($potonganAbsensi)) ?></strong>
                    </p>
                <?php else: ?>
                    <dl class="rekap-absensi">
                        <?php foreach ($rincianHitungAbsensi as [$label, $jumlah, $tarif, $persen]): ?>
                            <div>
                                <dt><?= esc($label) ?></dt>
                                <dd>
                                    <?= esc($jumlah) ?> × <?= esc($tarif) ?>
                                    = <?= esc($formatAngka($persen)) ?>%
                                </dd>
                            </div>
                        <?php endforeach; ?>
                    </dl>

                    <p class="hasil-absensi">
                        Tunjangan kinerja <?= esc(rupiah($tunjanganKinerja)) ?>
                        × <?= esc($formatAngka($persenPotongan)) ?>%
                        ≈ <strong><?= esc(rupiah($potonganAbsensi)) ?></strong>
                        <span class="catatan">· Dibulatkan ke rupiah terdekat</span>
                        <?php if ($persenSebelumBatas < 0 || $persenSebelumBatas > 100): ?>
                            <span class="catatan">
                                · Total awal <?= esc($formatAngka($persenSebelumBatas)) ?>%,
                                dibatasi ke rentang 0–100%
                            </span>
                        <?php endif; ?>
                    </p>
                <?php endif; ?>
            </section>

            <footer class="catatan">
                Dokumen rahasia. Slip berlaku tanpa tanda tangan. Hubungi HRD untuk konfirmasi.
            </footer>
        </main>
    </div>
</body>
</html>
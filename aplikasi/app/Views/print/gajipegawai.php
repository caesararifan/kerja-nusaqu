<?php
$db = \Config\Database::connect();
$pengaturan = $db->query('SELECT logo FROM t_setting_aplikasi')->getRow();
$logo = trim((string) ($pengaturan->logo ?? ''));
$logoUrl = $logo !== '' ? rtrim(base_url(), '/') . '/image/' . $logo : '';

$logoPath = FCPATH . 'image/' . basename($logo);
if ($logo !== '' && is_file($logoPath) && is_readable($logoPath)) {
    $mime = mime_content_type($logoPath);
    if (in_array($mime, ['image/png', 'image/jpeg'], true)) {
        $logoUrl = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($logoPath));
    }
}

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
    ['Potongan', $formatPengurang($potonganDiLuarKasbon), 'Absensi dan lainnya'],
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
@page {size:A4 portrait;margin:10mm}
body{font:9pt/1.22 "DejaVu Sans",sans-serif;color:#30261f;margin:0;background:white}
.halaman{max-width:190mm;margin:auto}.slip{display:block;border-top:3px solid #b54b20}
h1{font-size:17pt;margin:0}h2{font-size:10pt;margin:0}p{margin:3pt 0}
table{width:100%;border-collapse:collapse;table-layout:fixed;font-size:9pt}
th,td{vertical-align:top;text-align:left;padding:3pt 5pt;border-bottom:1px solid #e3d7cc}
.kop td{border:0;padding:6pt 0}.logo{height:25pt;max-width:85pt}.brand{text-align:right;color:#a84318;font-weight:bold}
.ringkasan td{width:20%;border:1px solid #decfc3;border-top:2px solid #b54b20;padding:4pt}
.label{font-size:7pt;font-weight:bold}.nilai{font-size:8.5pt;font-weight:bold;margin:4pt 0}.keterangan,.catatan,footer{font-size:7pt;color:#62564d}.panel-diterima{background:#fff1cb}
.identitas{margin:4pt 0 6pt;background:#faf6f2}.identitas td{width:33.33%}.identitas strong{display:block}
thead th{background:#63351e;color:white}.nominal{text-align:right}.kolom-nominal{width:37%}
.judul-kelompok th{background:#f4e8db;color:#813b1c}.komponen{font-weight:normal}.subtotal{font-weight:bold}.subtotal td,.subtotal th{background:#fcf7f0}
.absensi{display:block;margin-top:6pt;padding:5pt;background:#faf5ef;border:1px solid #e1d4c9}.rekap-absensi td{width:25%;font-size:7.5pt;padding:3pt}
footer{display:block;margin-top:5pt}tr,.absensi{page-break-inside:avoid}.aksi{display:none}@media screen{.aksi{display:block;text-align:right;margin:6px 0}}
</style>
</head>

<body onload="window.print();">
    <div class="halaman">
        <?php if (strtolower(basename(rtrim(service('uri')->getPath(), '/'))) === 'cetakpegawai'): ?><div class="aksi">
            <button type="button" onclick="window.print();">Cetak / Simpan PDF</button>
        </div><?php endif; ?>

        <main class="slip">
            <table class="kop"><tr><td style="width:70%">
                    <h1>Slip Gaji Pegawai</h1>
                    <p class="periode">
                        Periode <?= esc(bulan($getBulan)) ?> <?= esc($getTahun) ?>
                        · <span class="status"><?= $disetujui ? 'Disetujui' : 'Menunggu persetujuan' ?></span>
                    </p>
                </td><td class="brand">
                <?php if ($logoUrl !== ''): ?><img class="logo" src="<?= esc($logoUrl, 'attr') ?>" alt="NusaQu Indonesia"><?php else: ?>NusaQu Indonesia<?php endif; ?>
                </td></tr></table>

            <table class="ringkasan"><tr>
            <?php foreach ($panelRingkasan as $indeks => [$label, $nilai, $keterangan]): ?>
                <td class="<?= $indeks === 4 ? 'panel-diterima' : '' ?>"><div class="label"><?= esc($label) ?></div><div class="nilai"><?= esc($nilai) ?></div><div class="keterangan"><?= esc($keterangan) ?></div></td>
            <?php endforeach; ?></tr></table>

            <p class="catatan terbilang">Terbilang <?= esc($terbilangGaji) ?></p>

            <table class="identitas"><?php foreach (array_chunk($identitasPegawai, 3, true) as $baris): ?><tr>
            <?php foreach ($baris as $label => $nilai): ?><td><span class="catatan"><?= esc($label) ?></span><strong><?= esc($nilai) ?></strong></td><?php endforeach; ?>
            </tr><?php endforeach; ?></table>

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
                    <table class="rekap-absensi"><tr>
                        <?php foreach ($rincianHitungAbsensi as [$label, $jumlah, $tarif, $persen]): ?>
                            <td>
                                <strong><?= esc($label) ?></strong>
                                <div>
                                    <?= esc($jumlah) ?> × <?= esc($tarif) ?>
                                    = <?= esc($formatAngka($persen)) ?>%
                                </div>
                            </td>
                        <?php endforeach; ?>
                    </tr></table>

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

 <!-- [ Main Content ] start -->
 <div class="pcoded-main-container">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <div class="main-body">
                        <div class="page-wrapper">
                            <!-- [ breadcrumb ] start -->
                            <div class="page-header">
                                <div class="page-block">
                                    <div class="row align-items-center">
                                        <div class="col-md-12">
                                            <div class="page-header-title">
                                                <h5 class="m-b-10"><?=$title;?></h5>
                                            </div>
                                            
                                            <ul class="breadcrumb">
                                                <li class="breadcrumb-item"><a href="<?= base_url('Home'); ?>"><i class="feather icon-home"></i></a></li>
                                                <li class="breadcrumb-item"><a href="#!"> Info Absensi</a></li>
                                                <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>"><?=$nav;?></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- [ breadcrumb ] end -->
                            <!-- [ Main Content ] start -->
                            <div class="row">
                                <!-- [ static-layout ] start -->
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-6">
                                                <h5>Filter Data Berdasarkan Tanggal Awal dan Akhir</h5>
                                                </div>
                                                
                                            </div>
                                            
                                        </div>
                                        <form method="post" action="<?= base_url('Absensi/pertanggal'); ?>">
                                        <div class="card-body table-border-style">
                                            <div class="row">
                                                <div class="col-2">
                                                    <input type="date" class="form-control" name="tgl1" required>
                                                </div>
                                                <div class="col-2">
                                                    <input type="date" class="form-control" name="tgl2" required>
                                                </div>
                                                <div class="col-3">
                                                    <select class="form-control" name="jenis" required>
                                                        <option>Pilih Jenis Ketenagaan</option>
                                                        <option value="All">All</option>
                                                        <?php foreach ($getJenis as $data) { ?>
                                                        <option value="<?=$data['id_jenis_ptk'] ?>"><?=$data['nama_jenis_ptk'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <div class="col-3">
                                                    <select class="form-control" name="shift" required>
                                                        <option>Pilih Shift</option>
                                                        <option value="All">All</option>
                                                        <?php foreach ($getShift as $data) { ?>
                                                        <option value="<?=$data['id_shift'] ?>"><?=$data['nm_shift'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <div class="col-2">
                                                <button type="submit" class="btn btn-danger">Cari Data</button>
                                                </div>
                                            </div>
                                        </div>
                                        </form>
                                    </div>
                                </div>
                                <!-- [ static-layout ] end -->
                            </div>
                            <div class="row">
                                <!-- [ static-layout ] start -->
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col">
                                                <h5>Tabel Data Absensi Dari <?=formatTanggal($getTanggal1);?> s/d <?=formatTanggal($getTanggal2);?></h5>
                                                </div>
                                                
                                            </div>
                                            
                                        </div>
                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                               
<table id="example2" class="table table-striped table-hover">
    <thead>
        <tr>
            <th>#</th>
            <th>NIP</th>
            <th>Nama Pegawai</th>
            <th>Jenis Kerja</th>
            <th>Masuk</th>
            <th>Terlambat</th>
            <th>Sakit</th>
            <th>Izin</th>
            <th>Alpha</th>
            <th>Total Menit Terlambat</th>
            <th>Rincian Pengurangan</th>
            <th>Total Pengurangan</th>
            <th>Nilai Kedisiplinan</th>
            <th>Potongan Kinerja</th>
        </tr>
    </thead>

    <tbody>
        <?php
        $no = 0;

        foreach ($getPegawai as $data) {

            $no++;
            $id = $data['id_ptk'];

            // ==================================
            // 1. AMBIL DATA ABSENSI
            // ==================================

            $masuk = (int) jummasukpertanggal(
                $id, $getTanggal1, $getTanggal2
            );

            $terlambat = (int) jumterlambatpertanggal(
                $id, $getTanggal1, $getTanggal2
            );

            $sakit = (int) jumsakitpertanggal(
                $id, $getTanggal1, $getTanggal2
            );

            $izin = (int) jumizinpertanggal(
                $id, $getTanggal1, $getTanggal2
            );

            $alpha = (int) jumalphapertanggal(
                $id, $getTanggal1, $getTanggal2
            );

            $total_menit_terlambat = max(
                0,
                (int) totalMenitTerlambatPertanggal(
                    $id, $getTanggal1, $getTanggal2
                )
            );

            // ==================================
            // 2. KETENTUAN PENILAIAN
            // ==================================

            $nilai_awal = 100;

            // 8 jam kerja = 480 menit
            // Potongan 3% setiap 480 menit
            $bobot_terlambat_per_menit = 3 / 480;

            $bobot_sakit = 3;
            $bobot_izin  = 3;
            $bobot_alpha = 3;

            // ==================================
            // 3. HITUNG PENGURANGAN
            // ==================================

            $pot_terlambat = (
                $total_menit_terlambat *
                $bobot_terlambat_per_menit
            );

            $pot_sakit = $sakit * $bobot_sakit;
            $pot_izin  = $izin * $bobot_izin;
            $pot_alpha = $alpha * $bobot_alpha;

            // Total pengurangan mentah
            $total_pengurangan = (
                $pot_terlambat +
                $pot_sakit +
                $pot_izin +
                $pot_alpha
            );

            // ==================================
            // 4. NILAI KEDISIPLINAN
            // ==================================

            $nilai_kedisiplinan = max(
                0,
                $nilai_awal - $total_pengurangan
            );

            // Pengurangan efektif maksimal 100%
            $persen_potongan = min(
                100,
                max(0, $total_pengurangan)
            );

            // ==================================
            // 5. PERHITUNGAN GAJI KINERJA
            // ==================================

            $masterkinerja = max(
                0,
                (float) mastergajikinerja($id, date('Y'))
            );

            // Rincian potongan nominal
            $nominal_terlambat = (
                $masterkinerja * $pot_terlambat
            ) / 100;

            $nominal_sakit = (
                $masterkinerja * $pot_sakit
            ) / 100;

            $nominal_izin = (
                $masterkinerja * $pot_izin
            ) / 100;

            $nominal_alpha = (
                $masterkinerja * $pot_alpha
            ) / 100;

            // Total potongan aktual maksimal
            // sebesar dasar gaji kinerja
            $pot_kinerja = (
                $masterkinerja * $persen_potongan
            ) / 100;

            $sisa_kinerja = max(
                0,
                $masterkinerja - $pot_kinerja
            );

            // ==================================
            // 6. WARNA NILAI KEDISIPLINAN
            // ==================================

            if ($nilai_kedisiplinan >= 90) {
                $warna = 'success';
            } elseif ($nilai_kedisiplinan >= 75) {
                $warna = 'warning';
            } else {
                $warna = 'danger';
            }
        ?>

        <tr>
            <td><?= $no ?></td>

            <td>
                <?= htmlspecialchars(
                    (string) $data['nip'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </td>

            <td>
                <?= htmlspecialchars(
                    (string) $data['nama_ptk'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </td>

            <td>
                <?= htmlspecialchars(
                    (string) $data['nama_jenis_ptk'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </td>

            <td><?= $masuk ?></td>

            <td><?= $terlambat ?></td>

            <td><?= $sakit ?></td>

            <td><?= $izin ?></td>

            <td><?= $alpha ?></td>

            <!-- TOTAL KETERLAMBATAN -->
            <td>
                <strong>
                    <?= number_format(
                        $total_menit_terlambat,
                        0, ',', '.'
                    ) ?>
                    menit
                </strong>

                <br>

                <small class="text-muted">
                    <?= number_format(
                        $total_menit_terlambat / 60,
                        2, ',', '.'
                    ) ?>
                    jam
                </small>
            </td>

            <!-- RINCIAN PENGURANGAN -->
            <td style="min-width: 210px;">

                <small>
                    Terlambat:
                    <strong>
                        <?= number_format(
                            $pot_terlambat,
                            4, ',', '.'
                        ) ?>%
                    </strong>
                    <br>

                    Sakit:
                    <strong>
                        <?= number_format(
                            $pot_sakit,
                            2, ',', '.'
                        ) ?>%
                    </strong>
                    <br>

                    Izin:
                    <strong>
                        <?= number_format(
                            $pot_izin,
                            2, ',', '.'
                        ) ?>%
                    </strong>
                    <br>

                    Alpha:
                    <strong>
                        <?= number_format(
                            $pot_alpha,
                            2, ',', '.'
                        ) ?>%
                    </strong>
                </small>

            </td>

            <!-- TOTAL PENGURANGAN -->
            <td>
                <strong class="text-danger">
                    <?= number_format(
                        $persen_potongan,
                        2, ',', '.'
                    ) ?>%
                </strong>
            </td>

            <!-- NILAI KEDISIPLINAN -->
            <td>
                <span class="label label-<?= $warna ?>"
                      style="font-size: 13px; padding: 5px 8px;">

                    <?= number_format(
                        $nilai_kedisiplinan,
                        2, ',', '.'
                    ) ?>

                </span>

                / 100
            </td>

            <!-- POTONGAN KINERJA -->
            <td style="min-width: 220px;">

                <strong class="text-danger">
                    <?= rupiah($pot_kinerja) ?>
                </strong>

                <br>

                <small class="text-muted">
                    Terlambat:
                    <?= rupiah($nominal_terlambat) ?>
                    <br>

                    Sakit:
                    <?= rupiah($nominal_sakit) ?>
                    <br>

                    Izin:
                    <?= rupiah($nominal_izin) ?>
                    <br>

                    Alpha:
                    <?= rupiah($nominal_alpha) ?>
                </small>

                <hr style="margin: 5px 0;">

                <small>
                    Sisa Kinerja:
                    <strong class="text-success">
                        <?= rupiah($sisa_kinerja) ?>
                    </strong>
                </small>

            </td>
        </tr>

        <?php } ?>
    </tbody>
</table>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- [ static-layout ] end -->
                            </div>
                            <!-- [ Main Content ] end -->
                           
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

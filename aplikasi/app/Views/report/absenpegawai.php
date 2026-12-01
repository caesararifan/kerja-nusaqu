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
                                                <div class="col-10">
                                                <h5>Filter Bulan</h5>
                                                </div>
                                               
                                            </div>
                                      
                                        </div>
                                        <form method="post" action="<?= base_url('Absensi/pegawai'); ?>">
                                        <div class="card-body table-border-style">
                                            <div class="container">
                                                <div class="row">
                                                   
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>Pilih Bulan</label>
                                                                <select class="form-control" name="bln" required>
                                                                    <?php for($i=1;$i<=12;$i++): ?>
                                                                        <option value="<?= $i ?>" <?= ($getBulan==$i)?'selected':'' ?>>
                                                                            <?= bulan($i) ?>
                                                                        </option>
                                                                    <?php endfor; ?>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>Tahun</label>
                                                                <select class="form-control" name="thn" required>
                                                                    <?php 
                                                                    $tahun = date('Y');
                                                                    for($t=$tahun-3;$t<=$tahun+1;$t++):
                                                                    ?>
                                                                        <option value="<?= $t ?>" <?= ($getTahun==$t)?'selected':'' ?>>
                                                                            <?= $t ?>
                                                                        </option>
                                                                    <?php endfor; ?>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <button type="submit" class="btn btn-danger btn-block">
                                                                Lihat
                                                            </button>
                                                        </div>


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
                                <div class="col-sm-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-10">
                                                    <h5>Rekap Absensi Bulan <?= bulan($getBulan); ?> <?= $getTahun ?></h5>
                                                </div>
                                            </div>
                                        </div>

                                        <?php 
                                        // === Hitung Kehadiran ===
                                        $sakit = jumsakitblnthn($getId, $getBulan,$getTahun);
                                        $izin  = jumizinblnthn($getId, $getBulan,$getTahun);
                                        $alpha = jumalphablnthn($getId, $getBulan,$getTahun);

                                        // === Hitung Persentase SIA ===
                                        $pros_pot_sia = ($sakit + $izin + $alpha) * 3;

                                        // === Hitung Keterlambatan ===
                                        $tot_menit_terlambat = totalMenitTerlambatBlThn($getId, $getBulan,$getTahun);
                                        $pros_terlambat      = 3 * ($tot_menit_terlambat / 480); // 480 menit = 1 hari kerja (8 jam)
                                        $total_potongan      = $pros_terlambat + $pros_pot_sia;

                                        // === Hitung Potongan Nominal ===
                                        $masterkinerja = mastergajikinerja($getId, $getTahun);
                                        $pot_kinerja   = ($masterkinerja * $total_potongan) / 100;
                                        ?>

                                        <div class="card-body table-border-style">
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-12">

                                                        <div class="form-group row">
                                                            <label class="col-sm-5 col-form-label">Masuk</label>
                                                            <div class="col-sm-7">
                                                                <input type="text" class="form-control" readonly 
                                                                    value="<?= jummasukblnthn($getId, $getBulan,$getTahun) ?>">
                                                            </div>
                                                        </div>

                                                        <div class="form-group row">
                                                            <label class="col-sm-5 col-form-label">Terlambat</label>
                                                            <div class="col-sm-7">
                                                                <input type="text" class="form-control" readonly 
                                                                    value="<?= jumterlambatblnthn($getId, $getBulan,$getTahun) ?>">
                                                            </div>
                                                        </div>

                                                        <div class="form-group row">
                                                            <label class="col-sm-5 col-form-label">Sakit</label>
                                                            <div class="col-sm-7">
                                                                <input type="text" class="form-control" readonly 
                                                                    value="<?= $sakit ?>">
                                                            </div>
                                                        </div>

                                                        <div class="form-group row">
                                                            <label class="col-sm-5 col-form-label">Izin</label>
                                                            <div class="col-sm-7">
                                                                <input type="text" class="form-control" readonly 
                                                                    value="<?= $izin ?>">
                                                            </div>
                                                        </div>

                                                        <div class="form-group row">
                                                            <label class="col-sm-5 col-form-label">Alpha</label>
                                                            <div class="col-sm-7">
                                                                <input type="text" class="form-control" readonly 
                                                                    value="<?= $alpha ?>">
                                                            </div>
                                                        </div>

                                                        <hr>

                                                        <div class="form-group row">
                                                            <label class="col-sm-5 col-form-label"><strong>Detail Potongan</strong></label>
                                                            <div class="col-sm-7">
                                                                <div><strong><?= $tot_menit_terlambat ?></strong> menit terlambat</div>
                                                                <div class="text-primary">% Terlambat: <strong><?= number_format($pros_terlambat, 2) ?>%</strong></div>
                                                                <div class="text-warning">% SIA: <strong><?= number_format($pros_pot_sia, 2) ?>%</strong></div>
                                                                <div class="text-danger">Total: <strong><?= number_format($total_potongan, 2) ?>%</strong></div>
                                                                <div class="text-muted small">Potongan: <?= rupiah($pot_kinerja) ?></div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-10">
                                                <h5><?= session()->get('nama') ?></h5>
                                                </div>
                                              
                                            </div>
                                      
                                        </div>
                                        
                                        <div class="card-body table-border-style">
                                            <div class="col-12">
                                                <div class="form-group row">
                                                    <label for="inputEmail3" class="col-sm-5 col-form-label">Tanggal</label>
                                                    <div class="col-sm-7">
                                                        <input type="email" class="form-control" value="<?= hari_ini() ?>, <?= date('d F Y') ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="inputEmail3" class="col-sm-5 col-form-label">Jenis Ketenagaan</label>
                                                    <div class="col-sm-7">
                                                        <input type="email" class="form-control" value="<?= jnskerja(session()->get('id_jenis')) ?>">
                                                    </div>
                                                </div>   
                                                <div class="form-group row">
                                                    <label for="inputEmail3" class="col-sm-5 col-form-label">Absen Masuk</label>
                                                    <div class="col-sm-7">
                                                        <input type="email" class="form-control" value="<?= jammasuk($getId,date('Y-m-d')) ?>">
                                                    </div>
                                                </div>     
                                                <div class="form-group row">
                                                    <label for="inputEmail3" class="col-sm-5 col-form-label">Absen Pulang</label>
                                                    <div class="col-sm-7">
                                                        <input type="email" class="form-control" value="<?= jampulang($getId,date('Y-m-d')) ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="inputEmail3" class="col-sm-5 col-form-label">Status Absen</label>
                                                    <div class="col-sm-7">
                                                        <input type="email" class="form-control" value="<?= sts_absen($getId,date('Y-m-d')) ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="inputEmail3" class="col-sm-5 col-form-label">Keterangan</label>
                                                    <div class="col-sm-7">
                                                        <input type="email" class="form-control" value="<?= ketabsen($getId,date('Y-m-d')) ?>">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </form>
                                    </div>
                                </div>
                                <!-- [ static-layout ] end -->
                            </div>
                            <!-- [ Main Content ] end -->
                            <div class="row">
                                <!-- [ static-layout ] start -->
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-10">
                                                <h5>Tabel Data Absensi Bulan <?=bulan($getBulan);?> <?= $getTahun ?></h5>
                                                </div>
                                              
                                            </div>
                                      
                                        </div>
                                        <div class="card-body table-border-style">
                                        <div class="container">
                                            <div class="row">
                                                <?php 
                                                $jumHari = cal_days_in_month(CAL_GREGORIAN, $getBulan, $getTahun);
                                                for($i=1;$i<=$jumHari;$i++){
                                                    $tanggal = $getTahun.'-'.$getBulan.'-'.$i;
                                                    $namahari = date('l', strtotime($tanggal));
                                                    $sts_absen = sts_absen($getId,$tanggal);
                                                ?>
                                                <div class="col-6 col-sm-2">
                                                    <a href="" data-toggle="modal" data-target="#detail<?=$i;?>">
                                                        <?php
                                                            if ($sts_absen == "Alpha") {
                                                                $bg_class = "bg-danger text-white";       // Merah: Pelanggaran
                                                            } elseif ($sts_absen == "Terlambat") {
                                                                $bg_class = "bg-warning text-dark";       // Kuning
                                                            } elseif ($sts_absen == "Cuti") {
                                                                $bg_class = "bg-info text-white";         // Biru Muda
                                                            } elseif ($sts_absen == "Libur") {
                                                                $bg_class = "bg-secondary text-white";    // Abu-abu
                                                            } elseif ($sts_absen == "Libur HB") {
                                                                $bg_class = "bg-dark text-white";         // Hitam/Abu Tua
                                                            } elseif ($sts_absen == "Masuk") {
                                                                $bg_class = "bg-success text-white";      // Hijau: Kehadiran normal
                                                            } elseif ($sts_absen == "Dinas") {           
                                                                $bg_class = "bg-primary text-white";      // Biru Tua: Dinas luar
                                                            } elseif ($sts_absen == "Ganti Libur") {     
                                                                $bg_class = "bg-primary text-white";         // Terang
                                                            } elseif ($sts_absen == "" || $sts_absen == "-") {
                                                                $sts_absen = "-"; 
                                                                $bg_class = "bg-primary text-white border"; // Warna pudar bergaris
                                                            } else {
                                                                $bg_class = "bg-primary text-white";         // Default jika ada status tak terduga
                                                            }
                                                        ?>
                                                        
                                                        <div class="card <?= $bg_class ?> mb-3" style="max-width: 10rem;">
                                                        <div class="card-header"><?=hari($namahari);?>, tgl <?=$i;?></div>
                                                        <div class="card-body">
                                                            <h5 class="card-title text-white"><?=$sts_absen;?></h5>
                                                            <p class="card-text">
                                                                JM : <?=jammasuk($getId,$tanggal);?><br>
                                                                JP : <?=jampulang($getId,$tanggal);?><br>
                                                                Point : <?=jmlpointtgl($getId,$tanggal);?><br>
                                                            </p>
                                                        </div>
                                                    </div>
                                                    </a>
                                                </div>

                                                                <!-- Edit The Modal -->
                                                                <div class="modal fade" id="detail<?=$i;?>">
                                                                    <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                                
                                                                    <!-- Modal Header -->
                                                                    <div class="modal-header">
                                                                    <h4 class="modal-title">Detail Data Absensi <?= session()->get('nama') ?></h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                    </div>
                                                                                    
                                                                    <!-- Modal body -->
                                                                        <div class="modal-body">
                                                                        <div class="col-12">
                                                                            <div class="form-group row">
                                                                                <label for="inputEmail3" class="col-sm-5 col-form-label">Tanggal</label>
                                                                                <div class="col-sm-7">
                                                                                    <input type="email" class="form-control" value="<?=hari($namahari);?>, <?=formatTanggal($tanggal);?>">
                                                                                </div>
                                                                            </div>
                                                                            <div class="form-group row">
                                                                                <label for="inputEmail3" class="col-sm-5 col-form-label">Jenis Ketenagaan</label>
                                                                                <div class="col-sm-7">
                                                                                    <input type="email" class="form-control" value="<?= jnskerja(session()->get('id_jenis')) ?>">
                                                                                </div>
                                                                            </div>   
                                                                            <div class="form-group row">
                                                                                <label for="inputEmail3" class="col-sm-5 col-form-label">Absen Masuk</label>
                                                                                <div class="col-sm-7">
                                                                                    <input type="email" class="form-control" value="<?=jammasuk($getId,$tanggal);?>">
                                                                                </div>
                                                                            </div>     
                                                                            <div class="form-group row">
                                                                                <label for="inputEmail3" class="col-sm-5 col-form-label">Absen Pulang</label>
                                                                                <div class="col-sm-7">
                                                                                    <input type="email" class="form-control" value="<?=jampulang($getId,$tanggal);?>">
                                                                                </div>
                                                                            </div>
                                                                            <div class="form-group row">
                                                                                <label for="inputEmail3" class="col-sm-5 col-form-label">Status Absen</label>
                                                                                <div class="col-sm-7">
                                                                                    <input type="email" class="form-control" value="<?=sts_absen($getId,$tanggal);?>">
                                                                                </div>
                                                                            </div>
                                                                            <div class="form-group row">
                                                                                <label for="inputEmail3" class="col-sm-5 col-form-label">Keterangan</label>
                                                                                <div class="col-sm-7">
                                                                                    <input type="email" class="form-control" value="<?= ketabsen($getId,$tanggal) ?>">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        </div>
                                                                </div>
                                                                </div>
                                                                </div>
                                                <?php } ?>
                                                
                                            </div>
                                        </div>
                                       
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- [ static-layout ] end -->
                            </div>
                           
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

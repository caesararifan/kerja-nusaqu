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
                                                <li class="breadcrumb-item"><a href="#!"> Kpi</a></li>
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
                                                <h5>Filter Data</h5>
                                                </div>
                                                
                                            </div>
                                            
                                        </div>
                                        <form method="post" action="<?= base_url('Kpi/nilaiakhir'); ?>">
                                        <div class="card-body table-border-style">
                                            <div class="row">
                                                <div class="col-3">
                                                    <select class="form-control" name="bln" required>
                                                        <option>Pilih Bulan</option>
                                                        <option value="1">Januari</option>
                                                        <option value="2">Februari</option>
                                                        <option value="3">Maret</option>
                                                        <option value="4">April</option>
                                                        <option value="5">Mei</option>
                                                        <option value="6">Juni</option>
                                                        <option value="7">Juli</option>
                                                        <option value="8">Agustus</option>
                                                        <option value="9">September</option>
                                                        <option value="10">Oktober</option>
                                                        <option value="11">November</option>
                                                        <option value="12">Desember</option>
                                                    </select>
                                                </div>
                                                <div class="col-2">
                                                    <select class="form-control" name="tahun" required>
                                                        <?php for($t=date('Y'); $t>=2022; $t--){ ?>
                                                            <option value="<?=$t;?>" <?=($t==$getTahun?'selected':'');?>>
                                                                <?=$t;?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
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
                                                <h5>Tabel Data Nilai Akhir KPI Bulan <?=bulan($getBulan);?> <?=$getTahun;?></h5>
                                                </div>
                                                
                                            </div>
                                            
                                        </div>
                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                                <table id="example2" class="table table-striped table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-center">#</th>
                                                            <th class="text-center">Nip</th>
                                                            <th class="text-center">Nama Pegawai</th>
                                                            <th class="text-center">Nilai Kuantitatif (35%)</th>
                                                            <th class="text-center">Nilai Kualitatif (30%)</th>
                                                            <th class="text-center">Nilai Kehadiran (35%)</th>
                                                            <th class="text-center">Nilai Akhir(%)</th>
                                                            <th class="text-center">Potongan Kinerja</th>
                                                        </tr>
                                                        
                                                    </thead>
                                                    <tbody>
                                                    <?php 
                                                    $no=0;
                                                    foreach ($getPegawai as $data) {  
                                                        $no++;
                                                        $id = $data['id_ptk'];
                                                        $iddivisi = idptktoiddivisi($id);

                                                        // Perhitungan absensi (sudah kamu hitung sebagai total poin)
                                                        $terlambat = jumterlambatblnthn($id,$getBulan,$getTahun);
                                                        $sakit     = jumsakitblnthn($id,$getBulan,$getTahun);
                                                        $izin      = jumizinblnthn($id,$getBulan,$getTahun);
                                                        $alpha     = jumalphablnthn($id,$getBulan,$getTahun);

                                                        $tot_menit_terlambat = totalMenitTerlambatBlThn($id,$getBulan,$getTahun);

                                                        $jmlmaster_kuantitatif = jmlmasterkpikuantitatifthn($iddivisi,$getTahun);
                                                        $jmlmaster_kualitatif  = jmlmasterkpikualitatifthn($getTahun);

                                                        $hasilkualitatif  = totnilaikpikualitatifthn($id,$getBulan,$getTahun);
                                                        $hasilkuantitatif = nilaikpikuantitatif_berbobotthn($id,$getBulan,$getTahun);

                                                        $masterkinerja = mastergajikinerja($id,$getTahun);

                                                       
                                                        $pros_terlambat = 3*($tot_menit_terlambat/480);

                                                        $totpotkehadiran = (round($pros_terlambat,2))+($sakit*3)+($izin*3)+($alpha*3);

                                                        // Ambil nilai komponen (asumsikan 0..100)
                                                        
                                                        $totalkpikehadiran = 100-$totpotkehadiran;

                                                        // Hitung rata-rata, aman dari pembagian nol
                                                        $rataKualitatif  = ($jmlmaster_kualitatif > 0) ? round($hasilkualitatif / $jmlmaster_kualitatif, 2) : 0;
                                                        $rataKuantitatif = ($jmlmaster_kuantitatif > 0) ? round($hasilkuantitatif / $jmlmaster_kuantitatif, 2) : 0;
                                                        

                                                        // Pastikan numeric (jika fungsi balik null atau string)
                                                        $rataKualitatif = is_numeric($rataKualitatif) ? $rataKualitatif : 0;
                                                        $rataKuantitatif = is_numeric($rataKuantitatif) ? $rataKuantitatif : 0;
                                                       
                                                        // ------------------------------
                                                        // CASE A: Jika ketiga komponen SUDAH berskala 0..100
                                                        // ------------------------------
                                                        $bobot_kuant = 0.35;
                                                        $bobot_kual = 0.30;
                                                        $bobot_abs  = 0.35;

                                                        $nilai_kuant_terbobot = nilaikpikuantitatif_berbobotthn($id,$getBulan,$getTahun) * $bobot_kuant;
                                                        $nilai_kual_terbobot  = $rataKualitatif  * $bobot_kual;
                                                        $nilai_abs_terbobot   = $totalkpikehadiran * $bobot_abs;

                                                        $totakhir = $nilai_kuant_terbobot + $nilai_kual_terbobot + $nilai_abs_terbobot;

                                                        // Format tampilan
                                                        $hasilkuantitatif_display = number_format($nilai_kuant_terbobot, 2);
                                                        $hasilkualitatif_display = number_format($nilai_kual_terbobot, 2);
                                                        $totalkpikehadiran_display = number_format($nilai_abs_terbobot, 2);
                                                        $totakhir_display = number_format($totakhir, 2);

                                                    
                                                        if($totakhir_display>=80){
                                                            $pot = 0;
                                                        }elseif($totakhir_display<60){
                                                            $pot = (40*$masterkinerja)/100;
                                                        }else{
                                                            $pot = (20*$masterkinerja)/100;
                                                        }

                                                    ?>
                                                    <tr>
                                                        <td class="text-center"><?= $no ?></td>
                                                        <td class="text-center"><?= $data['nip'] ?></td>
                                                        <td><?= $data['nama_ptk'] ?></td>
                                                        <td class="text-center"><?= $hasilkuantitatif_display ?></td>
                                                        <td class="text-center"><?= $hasilkualitatif_display ?></td>
                                                        <td class="text-center"><?= $totalkpikehadiran_display ?></td>
                                                        <td class="text-center"><?= $totakhir_display ?></td>
                                                        <td class="text-center"><?= rupiah($pot) ?></td>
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

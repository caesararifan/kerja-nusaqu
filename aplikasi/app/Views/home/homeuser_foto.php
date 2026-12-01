 <!-- [ Main Content ] start -->
 <div class="pcoded-main-container">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <div class="main-body">
                        <div class="page-wrapper">

                            <div class="page-header">
                                <div class="page-block">
                                    <div class="row align-items-center">
                                        <div class="col-md-12">

                                            <div class="page-header-title">
                                                <h5 class="m-b-10"><?=$title;?></h5>
                                            </div>
                                            <ul class="breadcrumb">
                                                <li class="breadcrumb-item"><a href="<?= base_url('Home'); ?>"><i class="feather icon-home"></i></a></li>
                                                <li class="breadcrumb-item"><a href="<?= base_url($nav1); ?>"><?=$nav1;?></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                            <!-- [ Main Content ] start -->
                            <div class="row">
                                <div class="col-sm-7">
                                    <div class="card support-bar overflow-hidden">
                                        <div class="card-body pb-0" style="height: 150px;">
                                            <?php 
                                            date_default_timezone_set('Asia/Jakarta');
                                            $waktu=gmdate("H:i",time()+7*3600);
                                            $t=explode(":",$waktu);
                                            $jam=$t[0];
                                            $menit=$t[1];
                                            
                                            if ($jam >= 00 and $jam < 10 ){
                                            if ($menit >=00 and $menit<60){
                                            $ucapan="Selamat Pagi";
                                            }
                                            }else if ($jam >= 10 and $jam < 15 ){
                                            if ($menit >=00 and $menit<60){
                                            $ucapan="Selamat Siang";
                                            }
                                            }else if ($jam >= 15 and $jam < 18 ){
                                            if ($menit >=00 and $menit<60){
                                            $ucapan="Selamat Sore";
                                            }
                                            }else if ($jam >= 18 and $jam <= 24 ){
                                            if ($menit >=00 and $menit<60){
                                            $ucapan="Selamat Malam";
                                            }
                                            }else {
                                            $ucapan="Error";
                                            
                                            }

                                            if(session()->get('level')==4){
                                                $lev = '(Manajer)';
                                            }elseif(session()->get('level')==6){
                                                $lev = '(Spv)';
                                            }elseif(session()->get('level')==7){
                                                $lev = '(Direktur)';
                                            }else{
                                                $lev = '';
                                            }

                                            
                                            ?>
                                           
                                            <div class="row">
                                                <div class="col-12">
                                                    <span class="text-c-blue"><?= $ucapan ?></span>
                                                    <h3 class="m-0"><?= $nama ?></h1>  
                                                    <h5 class="m-0"><?= $lev ?></h5>  
                                                    <h5 class="m-0">Kantor : <?= nmcabang($idPtk) ?></h5>  
                                                </div>
                                                <div class="col-sm">
                                                    <span class="text-c-blue"></span>
                                                    <?php  
                                                    //data shift
                                                    $db = \Config\Database::connect();
                                                    $tgl = date('Y-m-d');
                                                    $id_shift = jenisshiftptk($idPtk,$tgl);
                                                    $stsabs = sts_absen($idPtk,$tgl);
                                                    if($id_shift==1){
                                                        $query = $db->query("SELECT jam_masuk, jam_pulang,r_shift.id_shift as id_shift FROM t_anggota_shift JOIN r_shift ON r_shift.id_shift = t_anggota_shift.id_shift where id_ptk='$idPtk'");
                                                        $row = $query->getRow();
                                                        $jm = $row->jam_masuk;
                                                        $jp = $row->jam_pulang;
                                                        $idshift = $row->id_shift;
                                                    }elseif($id_shift==2){
                                                        //cek apakah libur atau belum di set
                                                        $buildershift = $db->table('jadwal_absen');
                                                        $buildershift->join('r_shift', 'r_shift.id_shift = jadwal_absen.id_shift');
                                                        $buildershift->where('id_ptk', $idPtk);
                                                        $buildershift->where('tgl_jadwal', $tgl);
                                                        $hasilshift =  $buildershift->countAllResults();
                                                        if($hasilshift>0){
                                                            $query = $db->query("SELECT jam_masuk, jam_pulang, jadwal_absen.id_shift as id_shift FROM jadwal_absen JOIN r_shift ON r_shift.id_shift = jadwal_absen.id_shift where id_ptk='$idPtk' and tgl_jadwal='$tgl'");
                                                            $row = $query->getRow();
                                                            $jm = $row->jam_masuk;
                                                            $jp = $row->jam_pulang;
                                                            $idshift = $row->id_shift;
                                                        }else{
                                                            $jm = "";
                                                            $jp = "";
                                                            $idshift = "";
                                                        }
                                                        
                                                       
                                                    }else{
                                                        $hari = hari_ini();
                                                        $query = $db->query("SELECT jammasuk, jampulang FROM r_hari where nm_hari='$hari'");
                                                        $row = $query->getRow();
                                                        $jm = $row->jammasuk;
                                                        $jp = $row->jampulang;
                                                    } 

                                                   
                                                    ?> 
                                                    
                                                </div>
                                            </div>
                                            
                                            
                                        </div>
                                        
                                        <div class="card-footer bg-primary text-white">
                                            <div class="row text-center">
                                                
                                                <div class="col">
                                                    <?= hari(date('l')) ?>, <?= date('d')?> <?= bulan(date('m'))?> <?= date('Y') ?>
                                                </div>
                                               
                                                <div class="col">
                                                    <?php 
                                                    if(cekhariliburbersama(date('Y-m-d'))>0){
                                                        echo "LIBUR BERSAMA";
                                                    }elseif($stsabs=='Libur'){
                                                        echo "LIBUR";
                                                    }else{
                                                        
                                                    ?>
                                                    jam kerja : <?= $jm ?> - <?= $jp ?>
                                                    <?php } ?>
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row align-items-center">
                                                <div class="col-3 text-center mb-4">
                                                    <?php  
                                                    if($id_shift==1 || $id_shift==2){
                                                        if(empty($idshift)){
                                                            $jammasuk = "-";
                                                            $jampulang = "-";
                                                        }else{
                                                            $shift_khusus = stsshiftkhusus($idshift);
                                                            if($shift_khusus==1){
                                                                $jammasuk1 = jammasuk($idPtk,date('Y-m-d'));
                                                                $jampulang1 = jampulang($idPtk,date('Y-m-d'));
                                                                if(empty($jammasuk1)){
                                                                    //Tanggal kemarin
                                                                    $tgl_kemarin    =date('Y-m-d', strtotime("-1 day", strtotime(date("Y-m-d"))));
                                                                    $jampulang = jampulang($idPtk,date('Y-m-d'));
                                                                    $jammasuk = jammasuk($idPtk,$tgl_kemarin);
                                                                }else{
                                                                    $jammasuk = jammasuk($idPtk,date('Y-m-d'));
                                                                    $jampulang = "";
                                                                }
                                                            }else{
                                                                $jammasuk = jammasuk($idPtk,date('Y-m-d'));
                                                                $jampulang = jampulang($idPtk,date('Y-m-d'));
                                                            }
                                                        }
                                                        
                                                    }else{
                                                        $jammasuk = jammasuk($idPtk,date('Y-m-d'));
                                                        $jampulang = jampulang($idPtk,date('Y-m-d'));
                                                    }
                                                   
                                                    if (empty($jammasuk)) {
                                                        $getStatus = 0;
                                                    } elseif (empty($jampulang)) {
                                                        $getStatus = 1;
                                                    } else {
                                                        $getStatus = 2;
                                                    }
                                                    ?>
                                                    <button type="button" class="btn btn-icon btn-primary" data-toggle="modal" data-target="#selfieModal">
                                                        <i class="feather icon-camera"></i>
                                                    </button><br>
                                                    absen
                                                </div>
                                                <div class="col-3 text-center mb-4">
                                                    <a href="<?= base_url('Pengajuanijin'); ?>">
                                                    <button type="button" class="btn  btn-icon btn-primary"><i class="feather icon-user-x"></i></button></a><br>
                                                    izin
                                                </div> 
                                                <div class="col-3 text-center mb-4">
                                                    <a href="<?= base_url('Pengajuanlembur'); ?>">
                                                    <button type="button" class="btn  btn-icon btn-primary"><i class="feather icon-clock"></i></button></a><br>
                                                    lembur
                                                </div>
                                                <div class="col-3 text-center mb-4">
                                                    <a href="<?= base_url('Pengajuancuti'); ?>">
                                                    <button type="button" class="btn  btn-icon btn-primary"><i class="feather icon-user-minus"></i></button></a><br>
                                                    cuti
                                                </div>
                                                <div class="col-3 text-center mb-4">
                                                    <a href="<?= base_url('Absensi/pegawai'); ?>">
                                                    <button type="button" class="btn  btn-icon btn-primary"><i class="feather icon-monitor"></i></button></a><br>
                                                    histori
                                                </div>
                                                <div class="col-3 text-center mb-4">
                                                    <a href="<?= base_url('Infosop'); ?>">
                                                        <button type="button" class="btn btn-icon btn-primary">
                                                            <i class="feather icon-file-text"></i>
                                                        </button>
                                                    </a><br>
                                                    Sop
                                                </div>

                                                <div class="col-3 text-center mb-4">
                                                    <a href="<?= base_url('Nonrutin'); ?>">
                                                        <button type="button" class="btn btn-icon btn-primary">
                                                            <i class="feather icon-activity"></i>
                                                        </button>
                                                    </a><br>
                                                    Non Rutin
                                                </div>

                                                <div class="col-3 text-center mb-4">
                                                    <a href="<?= base_url('Profile'); ?>">
                                                    <button type="button" class="btn  btn-icon btn-primary"><i class="feather icon-user"></i></button></a><br>
                                                    profile
                                                </div>
                                                <div class="col-3 text-center mb-4">
                                                    <a href="<?= base_url('Kpiuser'); ?>">
                                                    <button type="button" class="btn  btn-icon btn-primary"><i class="feather icon-pie-chart"></i></button></a><br>
                                                    Kpi
                                                </div>
                                                <div class="col-3 text-center mb-4">
                                                    <a href="<?= base_url('Pengajuanlibur'); ?>">
                                                    <button type="button" class="btn  btn-icon btn-primary"><i class="feather icon-pie-chart"></i></button></a><br>
                                                    Libur Pengganti
                                                </div>
                                               
                                            </div>
                                        </div>
                                        
                                    </div>

                                </div>
                                <div class="col-sm-5">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="row align-items-center">
                                                        <div class="col-12">
                                                        
                                                            <h5 class="text-primary"></h5>
                                                            <h6 class="text-muted m-b-0">Absen Masuk</h6>
                                                        </div>
                                                       
                                                    </div>
                                                </div>
                                                <div class="card-footer bg-primary">
                                                    <div class="row align-items-center">
                                                        <div class="col-12">
                                                            <p class="text-white m-b-0"><?= $jammasuk ?></p>
                                                        </div>
                                                         
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="row align-items-center">
                                                        <div class="col-12">
                                                        
                                                            <h5 class="text-primary"></h5>
                                                            <h6 class="text-muted m-b-0">Absen Pulang</h6>
                                                        </div>
                                                        
                                                    </div>
                                                </div>
                                                <div class="card-footer bg-primary">
                                                    <div class="row align-items-center">
                                                        <div class="col-12">
                                                            <p class="text-white m-b-0"><?= $jampulang ?></p> 
                                                        </div>
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-body">
                                                    <?php 
                                                    // === Hitung Kehadiran dan Potongan ===
                                                    $bulanSekarang = date('m');
                                                    $tahunSekarang = date('Y');

                                                    $sakit = jumsakitbln($idPtk, $bulanSekarang);
                                                    $izin  = jumizinbln($idPtk, $bulanSekarang);
                                                    $alpha = jumalphabln($idPtk, $bulanSekarang);

                                                    $tot_menit_terlambat = totalMenitTerlambat($idPtk, $bulanSekarang);
                                                    $pros_terlambat      = 3 * ($tot_menit_terlambat / 480); // 480 menit = 8 jam kerja
                                                    $pros_pot_sia        = ($sakit + $izin + $alpha) * 3;    // 3% per hari SIA
                                                    $total_potongan      = $pros_terlambat + $pros_pot_sia;

                                                    $masterkinerja = mastergajikinerja($idPtk, $tahunSekarang);
                                                    $pot_kinerja   = ($masterkinerja * $total_potongan) / 100;
                                                    ?>

                                                    <div class="row align-items-center">
                                                        <div class="col-8">
                                                            <h4 class="text-primary mb-1"><?= $tot_menit_terlambat ?> menit</h4>
                                                            <h6 class="text-muted mb-0">Total Keterlambatan</h6>

                                                            <hr class="my-2">

                                                            <div class="small">
                                                                <div class="text-primary">% Terlambat: <strong><?= number_format($pros_terlambat, 2) ?>%</strong></div>
                                                                <div class="text-warning">% SIA: <strong><?= number_format($pros_pot_sia, 2) ?>%</strong></div>
                                                                <div class="text-danger">Total: <strong><?= number_format($total_potongan, 2) ?>%</strong></div>
                                                            </div>

                                                            <div class="text-muted mt-2 small">
                                                                Potongan: <strong><?= rupiah($pot_kinerja) ?></strong>
                                                            </div>
                                                        </div>

                                                        <div class="col-4 text-right">
                                                            <i class="feather icon-clock f-40 text-danger"></i>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="card-footer bg-primary">
                                                    <div class="row align-items-center">
                                                        <div class="col-6">
                                                            <p class="text-white mb-0"><?= number_format($total_potongan, 2) ?> %</p>
                                                        </div>
                                                        <div class="col-6 text-right text-white">
                                                            Jumlah Potongan
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="row align-items-center">
                                                        <div class="col-8">
                                                            <?php 
                                                            $sisa =  sisacuti(session()->get('id_user'),date('Y'));
                                                            if($sisa==99){
                                                                $sisatampil = "-";
                                                            }else{
                                                                $sisatampil = $sisa;
                                                            }
                                                            ?>
                                                            <h4 class="text-primary"><?=$sisatampil;?></h4>
                                                            <h6 class="text-muted m-b-0">Sisa Cuti</h6>
                                                        </div>
                                                        <div class="col-4 text-right">
                                                            <i class="feather icon-user-x f-28"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-footer bg-primary">
                                                    <div class="row align-items-center">
                                                        <div class="col-9">
                                                            <?php 
                                                            $db = \Config\Database::connect();
                                                            $query_cuti = $db->query("SELECT jml_cuti FROM t_setting_aplikasi");
                                                            $row_cuti = $query_cuti->getRow();
                                                            $jml_batascuti = $row_cuti->jml_cuti;
                                                            if($jml_batascuti>0){
                                                                $cuti = $jml_batascuti;
                                                            }else{
                                                                //jumlah maksimal cuti per karyawan
                                                                $id_ptk = session()->get('id_user');
                                                                $query_kary = $db->query("SELECT batas_cuti FROM t_ptk where id_ptk='$id_ptk'");
                                                                $row_kary = $query_kary->getRow();
                                                                $cuti = $row_kary->batas_cuti;
                                                            
                                                            }

                                                            if($sisa==99){
                                                                $pres_sisa = 100;
                                                            }else{
                                                                if($cuti==0){
                                                                    $pres_sisa = 100;
                                                                }else{
                                                                    $pres_sisa = ($sisa/$cuti)*100;
                                                                }
                                                            }

                                                            ?> 
                                                            <p class="text-white m-b-0"><?=round($pres_sisa);?>%</p>
                                                        </div>
                                                        <div class="col-3 text-right">
                                                            <i class="feather icon-trending-down text-white f-16"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="card bg-primary text-white text-center">
                                                <div class="card-body">
                                                    <blockquote class="blockquote mb-0">
                                                        <?php 
                                                      
                                                        $builder_kpi = $db->table('hasil_kpi_kuantitatif');
                                                        $builder_kpi->where('id_ptk', session()->get('id_user'));
                                                        $builder_kpi->where('bln', date('m'));
                                                        $builder_kpi->where('thn', date('Y'));
                                                        $all_kpi =  $builder_kpi->countAllResults(false);
                                                        if($all_kpi>0){ ?>
                                                            <h1 class="text-white">Sudah</h1>
                                                        <?php }else{ ?>
                                                            <h1 class="text-white">Belum</h1>
                                                        <?php }
                                                        ?>
                                                        
                                                        <footer class="blockquote-footer text-white">
                                                            <small>Status Pengisian KPI <?= bulan(date('m')) ?> <?= date('Y')?></small>
                                                        </footer>
                                                    </blockquote>
                                                </div>
                                            </div>
                                        </div> 
                                        
                                        <!--dropdown bulan untuk slip gaji-->
                                        <form method="get" class="mb-3">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <select name="bln" class="form-control">
                                                        <?php for ($i=1;$i<=12;$i++) { ?>
                                                            <option value="<?= $i ?>" <?= ($i == ($_GET['bln'] ?? date('n'))) ? 'selected' : '' ?>>
                                                                <?= bulan($i) ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                        
                                                <div class="col-md-4">
                                                    <select name="thn" class="form-control">
                                                        <?php 
                                                        $tahunNow = date('Y');
                                                        for ($i=$tahunNow-3;$i<=$tahunNow+1;$i++) { ?>
                                                            <option value="<?= $i ?>" <?= ($i == ($_GET['thn'] ?? date('Y'))) ? 'selected' : '' ?>>
                                                                <?= $i ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                        
                                                <div class="col-md-4">
                                                    <button class="btn btn-primary">
                                                        Filter
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                        
                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-body">

                                                    <?php
                                                    // ==========================
                                                    // BULAN & TAHUN SEKARANG
                                                    // ==========================
                                                    $blnNow = $_GET['bln'] ?? date('n');
                                                    $thnNow = $_GET['thn'] ?? date('Y');

                                                    // hitung gaji bulan sekarang
                                                    $gajiNow = hitungGaji($idPtk, $blnNow, $thnNow);
                                                    $totalGajiTampil = rupiah($gajiNow['total_gaji']);
                                                    ?>

                                                    <div class="row align-items-center">
                                                        <div class="col-8">
                                                            <h4 class="text-primary mb-1"><?= $totalGajiTampil ?></h4>
                                                            <h6 class="text-muted mb-0">
                                                                Gaji <?= bulan($blnNow) ?> <?= $thnNow ?>
                                                            </h6>

                                                            <small class="text-muted">
                                                                Debit: <?= rupiah($gajiNow['debit']) ?><br>
                                                                Kredit: <?= rupiah($gajiNow['kredit']) ?>
                                                            </small>
                                                        </div>

                                                        <div class="col-4 text-right">
                                                            <i class="feather icon-credit-card f-40 text-success"></i>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="card-footer bg-primary text-white">
                                                    <div class="row align-items-center">
                                                        <div class="col-8">
                                                            Slip Gaji Bulan Ini
                                                        </div>

                                                        <div class="col-4 text-right">

                                                            <?php if (approvegaji($idPtk, $blnNow, $thnNow) > 0) { ?>

                                                                <a href="<?= base_url('Gaji/cetakpegawai'); ?>/?id=<?= $idPtk; ?>&bln=<?= $blnNow; ?>&thn=<?= $thnNow; ?>"
                                                                target="_blank"
                                                                class="btn btn-light btn-sm">
                                                                    <i class="feather icon-printer"></i> Slip Gaji
                                                                </a>

                                                            <?php } else { ?>

                                                                <button class="btn btn-secondary btn-sm" disabled>
                                                                    <i class="feather icon-lock"></i> Belum Approve
                                                                </button>

                                                            <?php } ?>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                   
                                </div>


                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                   
                                        <div class="card">
                                            <div class="card-header">
                                                <h1>AGENDA</h1>
                                            </div>
                                            <div class="card-body">
                                                <div id="calendar"></div>
                                            </div>
                                        </div>
                                   
                                </div>
                            </div>
                            
                       </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- [ Main Content ] end -->

    
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales-all.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/google-calendar.min.js"></script>

<!-- Modal Kamera Portrait -->
<div class="modal fade" id="selfieModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width:360px;">
    <div class="modal-content border-0 rounded-xl shadow-lg" 
         style="overflow:hidden; height:600px; background:#000;">
      
      <!-- Area Kamera -->
      <div class="position-relative w-100 h-100">
        <video id="video" autoplay playsinline 
               class="w-100 h-100" style="object-fit: cover;"></video>

        <!-- Status Absen & Koordinat -->
        <div class="position-absolute p-2"
             style="top:10px; left:10px; right:70px; 
                    background:rgba(0,0,0,0.55); 
                    color:#fff; border-radius:8px; font-size:13px; line-height:1.4;">
          <?php if (empty($jammasuk) && empty($jampulang)) : ?>
              Status: <span class="text-warning font-weight-bold">Absen Masuk</span>
          <?php elseif (!empty($jammasuk) && empty($jampulang)) : ?>
              Status: <span class="text-info font-weight-bold">Absen Pulang</span>
          <?php else : ?>
              Status: <span class="text-success font-weight-bold">Anda sudah absen</span>
          <?php endif; ?>
          <br>
          Koordinat: <span id="koordinatText" class="text-light">Mendeteksi...</span>
        </div>

        <!-- Tombol Switch (kamera) -->
        <button id="switchBtn"
                class="position-absolute d-flex align-items-center justify-content-center shadow"
                style="top:10px; right:10px; width:46px; height:46px; border-radius:50%;
                       background:rgba(255,255,255,0.9); border:none; z-index:11;">
          <i class="feather icon-refresh-cw text-dark"></i>
        </button>

       <!-- Tombol Capture -->
        <div class="position-absolute w-100 d-flex justify-content-center"
            style="bottom: 25px; z-index:10;">
        <button id="captureBtn"
                class="shadow-lg d-flex align-items-center justify-content-center"
                style="width:78px; height:78px; border-radius:50%; 
                        background:linear-gradient(145deg,#ffffff,#f0f0f0);
                        border:4px solid #ddd;"
                <?php if (!empty($jammasuk) && !empty($jampulang)) : ?>disabled<?php endif; ?>>
            <i class="feather icon-camera text-dark" style="font-size:22px;"></i>
        </button>
        </div>


        <!-- Form Absen -->
        <form id="absenForm" method="post" action="<?= base_url('Absenselfi') ?>">
            <input type="hidden" name="latlong" id="latlongInput">
            <input type="hidden" name="foto" id="fotoInput">
            <input type="hidden" name="stsabsen" id="stsabsenInput" value="<?= $getStatus ?? '' ?>">
        </form>


        <!-- Preview Foto -->
        <canvas id="canvas" class="d-none"></canvas>
        <img id="photo" alt="Hasil selfie"
             class="img-fluid d-none position-absolute w-100 h-100"
             style="object-fit: cover; top:0; left:0;"/>
      </div>

    </div>
  </div>
</div>


<style>
  .rounded-xl {
    border-radius: 25px !important; /* biar mirip HP */
  }
</style>

<script>
let stream = null;
let useFrontCamera = true;

function startCamera() {
  const constraints = {
    video: { facingMode: useFrontCamera ? "user" : "environment" }
  };
  navigator.mediaDevices.getUserMedia(constraints)
    .then(s => {
      stream = s;
      document.getElementById('video').srcObject = stream;
    })
    .catch(err => {
      console.error("Kamera gagal:", err);
      alert("Izinkan akses kamera!");
    });
}

// buka kamera saat modal tampil
$('#selfieModal').on('shown.bs.modal', function () {
  startCamera();
});
// matikan kamera saat modal ditutup
$('#selfieModal').on('hidden.bs.modal', function () {
  if (stream) {
    stream.getTracks().forEach(track => track.stop());
    stream = null;
  }
});

// tombol capture
document.getElementById('captureBtn').addEventListener("click", () => {
  const video = document.getElementById('video');
  const canvas = document.getElementById('canvas');
  const photo = document.getElementById('photo');
  const fotoInput = document.getElementById('fotoInput');

  canvas.width = video.videoWidth;
  canvas.height = video.videoHeight;
  const ctx = canvas.getContext("2d");

  // cek jika kamera depan, balik horizontal
  if (useFrontCamera) {
    ctx.translate(canvas.width, 0); // geser canvas ke kanan
    ctx.scale(-1, 1);               // balik horizontal
  }

  ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

  // reset transform agar tidak memengaruhi capture berikutnya
  ctx.setTransform(1, 0, 0, 1, 0, 0);

  const data = canvas.toDataURL("image/png");
  photo.src = data;
  fotoInput.value = data;  // kirim base64 ke controller
  photo.classList.remove("d-none");

  // submit otomatis ke Absenselfi
  setTimeout(() => {
    document.getElementById('absenForm').submit();
  }, 800);
});

// ganti kamera
document.getElementById('switchBtn').addEventListener("click", () => {
  useFrontCamera = !useFrontCamera;
  if (stream) {
    stream.getTracks().forEach(track => track.stop());
  }
  startCamera();
});

// ambil koordinat
if (navigator.geolocation) {
  navigator.geolocation.getCurrentPosition(function(position) {
    const koordinat = position.coords.latitude.toFixed(5) + "," + position.coords.longitude.toFixed(5);
    document.getElementById("koordinatText").textContent = koordinat;
    document.getElementById("latlongInput").value = koordinat; // kirim ke controller
  }, function(error) {
    document.getElementById("koordinatText").textContent = "Gagal deteksi lokasi";
  });
} else {
  document.getElementById("koordinatText").textContent = "GPS tidak tersedia";
}

</script>

<?php if(session()->getFlashdata('pesan')): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '<?= session()->getFlashdata('pesan'); ?>',
    timer: 2000,
    showConfirmButton: false
});
</script>
<?php endif; ?>



<script>
    document.addEventListener('DOMContentLoaded', function () {
      const calendarEl = document.getElementById('calendar');

      const calendar = new FullCalendar.Calendar(calendarEl, {
        locale: 'id',
        initialView: 'dayGridMonth',
        headerToolbar: {
          left: 'prev,next today',
          center: 'title',
          right: 'dayGridMonth,timeGridWeek,listWeek'
        },
        <?php
            $db = \Config\Database::connect();
            $builder_cal = $db->table('t_setting_aplikasi');
            $query_cal = $builder_cal->get();
            $aplikasi_cal = $query_cal->getRow();
           
          ?>
        googleCalendarApiKey: "<?= $aplikasi_cal->api ?>",
        events: {
          googleCalendarId: "<?= $aplikasi_cal->id_calender ?>"
        },
        eventRender: function(info) {
          // Menentukan warna berdasarkan judul event
          if (info.event.title.toLowerCase().includes('rapat')) {
            info.el.style.backgroundColor = 'blue';  // Rapat warna biru
            info.el.style.color = 'white';           // Teks putih
          } else if (info.event.title.toLowerCase().includes('istirahat')) {
            info.el.style.backgroundColor = 'green';  // Istirahat warna hijau
            info.el.style.color = 'white';            // Teks putih
          } else {
            info.el.style.backgroundColor = 'gray';   // Default warna abu-abu
            info.el.style.color = 'white';            // Teks putih
          }
        }
      });

      calendar.render();
    });
  </script>
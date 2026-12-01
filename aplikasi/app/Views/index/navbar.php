   <!-- [ Pre-loader ] start -->
   <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>  
    <!-- [ Pre-loader ] End -->
    <!-- [ navigation menu ] start -->
    <nav class="pcoded-navbar menu-light brand-blue">
        <div class="navbar-wrapper">
            <div class="navbar-content scroll-div">
                <div class="">
					<div class="main-menu-header">
                        <?php if((session()->get('level'))==1 || (session()->get('level'))==6) {?>
						<img class="img-radius" src="<?=base_url()?>/image/<?= fotoadmin(session()->get('id_user')) ?>" alt="User-Profile-Image">
						<?php }else{ ?>
                            <img class="rounded-lg" src="<?=base_url()?>/image/<?= foto(session()->get('id_user')) ?>" hight="50" width="50">
                        <?php } ?>
                        <div class="user-details">
							<div id="more-details"><?=session()->get('nama');?> <i class="fa fa-caret-down"></i></div>
						</div>
					</div> 
					<div class="collapse" id="nav-user-link">
						<ul class="list-unstyled">
                            <?php if(!in_array(session()->get('level'), [1,6])) { ?>
                                <li class="list-group-item">
                                    <a href="<?= base_url('Profile'); ?>">
                                        <i class="feather icon-user m-r-5"></i> View Profile
                                    </a>
                                </li>
                            <?php } ?>

							<li class="list-group-item"><a href="<?= base_url('Cpanel/logout'); ?>"><i class="feather icon-log-out m-r-5"></i>Logout</a></li>
						</ul>
					</div>
				</div>
                <ul class="nav pcoded-inner-navbar">
                    <li class="nav-item pcoded-menu-caption">
                        <label><?= hari_ini() ?>, <?= date('d F Y') ?></label>
                    </li>
                    
                    <?php if((session()->get('level'))==1 || (session()->get('level'))==6) {?>
                        <li class="nav-item">
                            <a href="<?= base_url('Home'); ?>" class="nav-link "><span class="pcoded-micon"><i class="feather icon-home"></i></span><span class="pcoded-mtext">Dashboard</span></a>
                        </li>
                       
                        <li class="nav-item pcoded-menu-caption">
                            <label>MASTER PEGAWAI</label>
                        </li>
                         
                        <li class="nav-item pcoded-hasmenu">
                            <a href="#!" class="nav-link "><span class="pcoded-micon"><i class="feather icon-box"></i></span><span class="pcoded-mtext">Master Pegawai</span></a>
                            <ul class="pcoded-submenu">
                                <li><a href="<?= base_url('Cabang'); ?>">Cabang</a></li>
                                <li><a href="<?= base_url('Jeniskerja'); ?>">Jenis Kerja</a></li>
                                <li><a href="<?= base_url('Divisi'); ?>">Divisi</a></li>
                                <li><a href="<?= base_url('Shift'); ?>">Shift</a></li>
                                <li><a href="<?= base_url('Jadwaltgl'); ?>">Jadwal Shift Tgl </a></li>
                                <li><a href="<?= base_url('Pegawai'); ?>">Data Pegawai</a></li>
                               
                            </ul>
                        </li>

                        <?php if((session()->get('level'))==1){?>
                        <li class="nav-item pcoded-hasmenu">
                            <a href="javascript:void(0);" class="nav-link">
                                <span class="pcoded-micon"><i class="feather icon-file-text"></i></span>
                                <span class="pcoded-mtext">SOP</span>
                            </a>
                            <ul class="pcoded-submenu">
                                <li><a href="<?= base_url('Sopkategori'); ?>">Kategori SOP</a></li>
                                <li><a href="<?= base_url('Sop'); ?>">Daftar SOP</a></li>
                                
                            </ul>
                        </li>
                        <?php } ?>

                        <li class="nav-item pcoded-hasmenu">
                            <a href="javascript:void(0);" class="nav-link">
                                <span class="pcoded-micon"><i class="feather icon-file-text"></i></span>
                                <span class="pcoded-mtext">Kegiatan Non Rutin</span>
                            </a>
                            <ul class="pcoded-submenu">
                                <li><a href="<?= base_url('Kegiatan'); ?>">Tambah Kegiatan</a></li>
                                <li><a href="<?= base_url('Kegiatan/report'); ?>">Laporan Kegiatan</a></li>
                            </ul>
                        </li>




                        <li class="nav-item pcoded-menu-caption">
                            <label>KEHADIRAN</label>
                        </li>
                       
                        <li class="nav-item">
                            <a href="<?= base_url('Absensi/koreksi'); ?>" class="nav-link "><span class="pcoded-micon"><i class="feather icon-edit"></i></span><span class="pcoded-mtext">Koreksi Absen</span></a>
                        </li>
                       
                        <li class="nav-item pcoded-hasmenu">
                            <a href="#!" class="nav-link "><span class="pcoded-micon"><i class="feather icon-edit"></i></span><span class="pcoded-mtext">Ijin</span></a>
                            <ul class="pcoded-submenu">
                                <?php 
                                 $db = \Config\Database::connect();
                                //jumlah pengajuan ijin
                                $builder_ijinadmin = $db->table('ajuan_ijin');
                                $builder_ijinadmin->where('sts_ajuan', 1);
                                $jml_ijinadmin =  $builder_ijinadmin->countAllResults();

                                //jumlah pengajuan ijin terlambat
                                $builder_ijinadminter = $db->table('ajuan_ijin_terlambat');
                                $builder_ijinadminter->where('sts_ajuan', 1);
                                $jml_ijinadminter =  $builder_ijinadminter->countAllResults();
                                ?>
                                <li><a href="<?= base_url('Ijin/pengajuan'); ?>">Approve Ajuan Ijin <span class="badge badge-danger"><?= $jml_ijinadmin?></span></a></li>
                                <li><a href="<?= base_url('Ijin/pengajuanterlambat'); ?>">Approve Ajuan Ijin Terlambat <span class="badge badge-danger"><?= $jml_ijinadminter?></span></a></li>
                                <li><a href="<?= base_url('Ijin/report'); ?>">Daftar Ijin</a></li>
                                <li><a href="<?= base_url('Ijin/reportterlambat'); ?>">Daftar Ijin Terlambat</a></li>
                            </ul>
                        </li>
                        
                        <li class="nav-item pcoded-hasmenu">
                            <a href="#!" class="nav-link "><span class="pcoded-micon"><i class="feather icon-pocket"></i></span><span class="pcoded-mtext">Lembur</span></a>
                            <ul class="pcoded-submenu">
                                <?php 
                                //jumlah pengajuan lembur
                                $builder_lemburadmin = $db->table('ajuan_lembur');
                                $builder_lemburadmin->where('sts_ajuan', 1);
                                $jml_lemburadmin =  $builder_lemburadmin->countAllResults();
                                ?>
                                <li><a href="<?= base_url('Lembur/pengajuan'); ?>">Approve Pengajuan <span class="badge badge-danger"><?= $jml_lemburadmin?></span></a></li>
                                <li><a href="<?= base_url('Lembur/report'); ?>">Info Ajuan Lembur</a></li>
                                <li><a href="<?= base_url('Lembur/totaljam'); ?>">Total Jam Lembur</a></li>
                            </ul>
                        </li>

                        <li class="nav-item pcoded-hasmenu">
                            <a href="#!" class="nav-link "><span class="pcoded-micon"><i class="feather icon-award"></i></span><span class="pcoded-mtext">Libur Pengganti</span></a>
                            <ul class="pcoded-submenu">
                                 
                                <li><a href="<?= base_url('Liburpengganti/reportbulanan'); ?>">Report Libur Bulanan</a></li>
                                <li><a href="<?= base_url('Liburpengganti/reportperpegawai'); ?>">Report Libur Per Pegawai</a></li>
                                <li><a href="<?= base_url('Liburpengganti/reportsisalibur'); ?>">Report Sisa Libur</a></li>
                            </ul>
                        </li>
                         
                        <li class="nav-item pcoded-hasmenu">
                            <a href="#!" class="nav-link "><span class="pcoded-micon"><i class="feather icon-airplay"></i></span><span class="pcoded-mtext">Info Absensi</span></a>
                            <ul class="pcoded-submenu">
                                <li><a href="<?= base_url('Absensi/perpegawai'); ?>">Per Pegawai</a></li>
                                <li><a href="<?= base_url('Absensi'); ?>">Harian</a></li>
                                <li><a href="<?= base_url('Absensi/pertanggal'); ?>">Per tanggal</a></li>
                                <li><a href="<?= base_url('Absensi/pertanggaluser'); ?>">Per tanggal User</a></li>
                                <li><a href="<?= base_url('Absensi/bulanan'); ?>">Bulanan</a></li>
                                <li><a href="<?= base_url('Absensi/chart'); ?>">Chart</a></li>
                            </ul>
                        </li>
                    
                        <li class="nav-item">
                            <a href="<?= base_url('Import'); ?>" class="nav-link "><span class="pcoded-micon"><i class="feather icon-download"></i></span><span class="pcoded-mtext">Import</span></a>
                        </li>
                        <li class="nav-item pcoded-hasmenu">
                            <a href="#!" class="nav-link "><span class="pcoded-micon"><i class="feather icon-clock"></i></span><span class="pcoded-mtext">Cuti</span></a>
                            <ul class="pcoded-submenu">
                                <li><a href="<?= base_url('Refcuti'); ?>">Referensi Cuti</a></li>
                                <?php 
                                //jumlah pengajuan cuti
                                $builder_cutiadmin = $db->table('cuti');
                                $builder_cutiadmin->join('t_ptk','t_ptk.id_ptk = cuti.id_ptk');
                                $builder_cutiadmin->where('sts_approve', 1);
                                $jml_cutidadmin =  $builder_cutiadmin->countAllResults();
                                ?>
                                <li><a href="<?= base_url('Cuti/approve'); ?>">Approve Cuti <span class="badge badge-danger"><?= $jml_cutidadmin ?></span></a></li>
                                <li><a href="<?= base_url('Cuti/reportbulanan'); ?>">Cuti Bulanan</a></li>
                                <li><a href="<?= base_url('Cuti/reportperpegawai'); ?>">Cuti Per Pegawai</a></li>
                                <li><a href="<?= base_url('Cuti/reportsisacuti'); ?>">Sisa Cuti Tahunan</a></li>
                            </ul>
                        </li>

                        <?php if((session()->get('level'))==1) {?>
                        <li class="nav-item pcoded-menu-caption">
                            <label>KPI</label>
                        </li>

                        <li class="nav-item pcoded-hasmenu">
                            <a href="#!" class="nav-link "><span class="pcoded-micon"><i class="feather icon-clock"></i></span><span class="pcoded-mtext">Master KPI</span></a>
                            <ul class="pcoded-submenu">
                                <li><a href="<?= base_url('Kpi'); ?>">Data Kuantitatif</a></li>
                                <li><a href="<?= base_url('Kpi/kualitatif'); ?>">Data Kualitatif</a></li>
                                <li><a href="<?= base_url('Kpi/kehadiran'); ?>">Data Kehadiran</a></li>  
                            </ul>
                        </li>
                        <li class="nav-item pcoded-hasmenu">
                            <a href="#!" class="nav-link "><span class="pcoded-micon"><i class="feather icon-clock"></i></span><span class="pcoded-mtext">Nilai KPI</span></a>
                            <ul class="pcoded-submenu">
                                
                                <li><a href="<?= base_url('Kpi/infokuantitatif'); ?>">Nilai Kuantitatif</a></li>
                                <li><a href="<?= base_url('Kpi/infokualitatif'); ?>">Add Nilai Kualitatif</a></li>
                                <li><a href="<?= base_url('Kpi/nilaikualitatif'); ?>">Nilai Kualitatif</a></li>                              
                                <li><a href="<?= base_url('Kpi/infokehadiran'); ?>">Nilai Kehadiran</a></li>
                                <li><a href="<?= base_url('Kpi/nilaiakhir'); ?>">Nilai Akhir</a></li>
                            </ul>
                        </li>
                        <?php } ?>
                        
                        <li class="nav-item pcoded-menu-caption">
                            <label>PAYROLL</label>
                        </li>

                        <li class="nav-item pcoded-hasmenu">
                            <a href="#!" class="nav-link "><span class="pcoded-micon"><i class="feather icon-share"></i></span><span class="pcoded-mtext">Kasbon</span></a>
                            <ul class="pcoded-submenu">
                                <?php 
                                //jumlah pengajuan kasbon belum di approve admin
                                $db = \Config\Database::connect();
                                $builder_ajuankasbonadmin = $db->table('kasbon');
                                $builder_ajuankasbonadmin->where('sts_kasbon', 1);
                                $jml_ajuankasbonadmin =  $builder_ajuankasbonadmin->countAllResults();
                                ?>
                                <li><a href="<?= base_url('Kasbon/addoptional'); ?>">Add Kasbon Optional</a></li> 
                                <li><a href="<?= base_url('Kasbon'); ?>">Approve Kasbon <span class="badge badge-danger"><?= $jml_ajuankasbonadmin ?></span></a></li>
                                <li><a href="<?= base_url('Kasbon/bayar'); ?>">Bayar Kasbon</a></li>
                                <li><a href="<?= base_url('Kasbon/report'); ?>">Pengajuan Kasbon Approve</a></li>
                                <li><a href="<?= base_url('Kasbon/reportreject'); ?>">Pengajuan Kasbon Reject</a></li>
                                <li><a href="<?= base_url('Kasbon/aktif'); ?>">Kasbon Aktif</a></li>
                                <li><a href="<?= base_url('Kasbon/listkasbon'); ?>">Report Kasbon Pertanggal</a></li>
                                <li><a href="<?= base_url('Kasbon/pegawai'); ?>">History Kasbon Pegawai</a></li>
                                <li><a href="<?= base_url('Kasbon/infobayar'); ?>">Report Bayar Kasbon </a></li>
                            </ul>
                        </li>
                        <li class="nav-item pcoded-hasmenu">
                            <a href="#!" class="nav-link "><span class="pcoded-micon"><i class="feather icon-activity"></i></span><span class="pcoded-mtext">Uang Makan</span></a>
                            <ul class="pcoded-submenu">
                                <li><a href="<?= base_url('Uangmakan/potong'); ?>">Setting Potong</a></li>
                                <li><a href="<?= base_url('Uangmakan/harian'); ?>">Uang Makan harian</a></li>
                                <li><a href="<?= base_url('Uangmakan/bulanan'); ?>">Uang Makan bulanan</a></li>
                            </ul>
                        </li>
                        <li class="nav-item pcoded-hasmenu">
                            <a href="#!" class="nav-link "><span class="pcoded-micon"><i class="feather icon-award"></i></span><span class="pcoded-mtext">Penggajian</span></a>
                            <ul class="pcoded-submenu">
                                <li><a href="<?= base_url('Katgaji'); ?>">Kategori Penggajian</a></li>
                                <li><a href="<?= base_url('Mastergaji'); ?>">Master Gaji</a></li>
                                <li><a href="<?= base_url('Gaji'); ?>">Entri Gaji</a></li>
                                <li><a href="<?= base_url('Gaji/report'); ?>">Report Gaji Per Pegawai</a></li>
                                <li><a href="<?= base_url('Gaji/global'); ?>">Report Gaji Global</a></li>
                                <li><a href="<?= base_url('Gaji/history'); ?>">Report History Gaji</a></li>
                            </ul>
                        </li>
                        <li class="nav-item pcoded-menu-caption">
                            <label>SETTING</label>
                        </li>

                        <li class="nav-item pcoded-hasmenu">
                            <a href="#!" class="nav-link "><span class="pcoded-micon"><i class="feather icon-layout"></i></span><span class="pcoded-mtext">Setting</span></a>
                            <ul class="pcoded-submenu">
                          
                                <li><a href="<?= base_url('Setting'); ?>">Aplikasi</a></li>
                                <li><a href="<?= base_url('User'); ?>">User Management</a></li>
                                <li><a href="<?= base_url('Libur'); ?>">Libur Perindividu</a></li>
                                <li><a href="<?= base_url('Liburbesar'); ?>">Libur Hari Besar</a></li>
                            </ul>
                        </li>
                    <?php }else{  ?>
                         <li class="nav-item">
                            <a href="<?= base_url('Home'); ?>" class="nav-link "><span class="pcoded-micon"><i class="feather icon-home"></i></span><span class="pcoded-mtext">Dashboard</span></a>
                        </li>
                        <li class="nav-item pcoded-hasmenu">
                            <a href="#!" class="nav-link "><span class="pcoded-micon"><i class="feather icon-user-minus"></i></span><span class="pcoded-mtext">Cuti</span></a>
                            <ul class="pcoded-submenu">
                                <li><a href="<?= base_url('Pengajuancuti'); ?>">Pengajuan Cuti</a></li>
                            </ul>
                        </li>
                        <li class="nav-item pcoded-hasmenu">
                            <a href="#!" class="nav-link "><span class="pcoded-micon"><i class="feather icon-user-x"></i></span><span class="pcoded-mtext">Ijin</span></a>
                            <ul class="pcoded-submenu">
                                <li><a href="<?= base_url('Pengajuanijin'); ?>">Pengajuan Ijin Libur</a></li>
                                
                                <li><a href="<?= base_url('Pengajuanijin/report'); ?>">Daftar Ijin</a></li>
                            </ul>
                        </li>
                        <li class="nav-item pcoded-hasmenu">
                            <a href="#!" class="nav-link "><span class="pcoded-micon"><i class="feather icon-clock"></i></span><span class="pcoded-mtext">Lembur</span></a>
                            <ul class="pcoded-submenu">
                                <li><a href="<?= base_url('Pengajuanlembur'); ?>">Pengajuan Lembur</a></li>
                                <li><a href="<?= base_url('Pengajuanlembur/report'); ?>">Daftar Lembur</a></li>
                            </ul>
                        </li>
                        <li class="nav-item pcoded-hasmenu">
                            <a href="#!" class="nav-link "><span class="pcoded-micon"><i class="feather icon-pocket"></i></span><span class="pcoded-mtext">Info Absensi</span></a>
                            <ul class="pcoded-submenu">
                                <li><a href="<?= base_url('Absensi/pegawai'); ?>">Bulanan</a></li>
                                <li><a href="<?= base_url('Chartpegawai'); ?>">Chart</a></li>
                               
                            </ul>
                        </li>
                        <li class="nav-item pcoded-hasmenu">
                            <a href="#!" class="nav-link "><span class="pcoded-micon"><i class="feather icon-pie-chart"></i></span><span class="pcoded-mtext">KPI</span></a>
                            <ul class="pcoded-submenu">
                                <li><a href="<?= base_url('Kpiuser'); ?>">Kuantitatif</a></li>
                               
                            </ul>
                        </li>
                       
                        <li class="nav-item pcoded-hasmenu">
                            <a href="#!" class="nav-link "><span class="pcoded-micon"><i class="feather icon-share"></i></span><span class="pcoded-mtext">Kasbon</span></a>
                            <ul class="pcoded-submenu">
                                <li><a href="<?= base_url('Pengajuankasbon'); ?>">Pengajuan Kasbon</a></li>
                                <li><a href="<?= base_url('Kasbonaktif'); ?>">Kasbon Aktif</a></li>
                            </ul>
                        </li>
                    <?php }?>
  
                </ul>
            </div>
        </div>
    </nav>
    <!-- [ navigation menu ] end -->
    <!-- [ Header ] start -->
    <header class="navbar pcoded-header navbar-expand-lg navbar-light header-blue">
        <div class="m-header">
            <a class="mobile-menu" id="mobile-collapse" href="#!"><span></span></a>
            <a href="#!" class="b-brand">
                <!-- ========   change your logo hear   ============ -->
                <?php 
                $db = \Config\Database::connect();
                $builder = $db->table('t_setting_aplikasi');
                $query =  $builder->get();
                $aplikasi = $query->getRow();
                echo strtoupper($aplikasi->nm_aplikasi);
                ?>
                <img src="<?=base_url()?>/template/assets/images/logo-icon.png" alt="" class="logo-thumb">
            </a>
            <a href="#!" class="mob-toggler">
                <i class="feather icon-more-vertical"></i>
            </a>
        </div>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    <a href="#!" class="pop-search"><i class="feather icon-search"></i></a>
                    <div class="search-bar">
                        <input type="text" class="form-control border-0 shadow-none" placeholder="Search hear">
                        <button type="button" class="close" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </li>
            </ul>
            <ul class="navbar-nav ml-auto">
                
                
            </ul>
        </div>
    </header>
    <!-- [ Header ] end -->
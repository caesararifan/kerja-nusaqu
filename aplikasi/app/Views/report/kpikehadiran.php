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
                                        <form method="post" action="<?= base_url('Kpi/infokehadiran'); ?>">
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
                                                <h5>Tabel Data KPI Kehadiran Bulan <?=bulan($getBulan);?> <?=$getTahun;?></h5>
                                                </div>
                                                
                                            </div>
                                            
                                        </div>
                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                                <table id="example2" class="table table-striped table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-center" rowspan="2">#</th>
                                                            <th class="text-center" rowspan="2">Nip</th>
                                                            <th class="text-center" rowspan="2">Nama Pegawai</th>
                                                           
                                                            <th class="text-center" colspan="2">Terlambat</th>
                                                            <th class="text-center" colspan="2">Sakit</th>
                                                            <th class="text-center" colspan="2">Izin</th>
                                                            <th class="text-center" colspan="2">Alpha</th>
                                                           
                                                            <th class="text-center" rowspan="2">Total KPI(%)</th>
                                                          
                                                        </tr>
                                                        <tr>
                                                            <th>Jml</th>
                                                            <th>Potongan(%)</th>
                                                            <th>Jml</th>
                                                            <th>Potongan(%)</th>
                                                            <th>Jml</th>
                                                            <th>Potongan(%)</th>
                                                            <th>Jml</th>
                                                            <th>Potongan(%)</th>
                                                           
                                                           
                                                        </tr>
                                                    </thead>
                                                    <tbody> 
                                                        <?php 
                                                        
                                                        $no=0;
                                                        foreach ($getPegawai as $data) {  
                                                        $no++;
                                                        $induk =$data['nomor_absensi'];
                                                        $id =$data['id_ptk'];

                                                        $terlambat = jumterlambatblnthn($id,$getBulan,$getTahun);
                                                        $sakit     = jumsakitblnthn($id,$getBulan,$getTahun);
                                                        $izin      = jumizinblnthn($id,$getBulan,$getTahun);
                                                        $alpha     = jumalphablnthn($id,$getBulan,$getTahun);
                                                        
                                                        $tot_menit_terlambat = totalMenitTerlambatBlThn($id,$getBulan,$getTahun);
                                                        
                                                       
                                                        $pros_terlambat = 3*($tot_menit_terlambat/480);
                                                        

                                                        $totalkpi = (round($pros_terlambat,2))+($sakit*3)+($izin*3)+($alpha*3);
                                                        ?>
                                                        <tr>
                                                            <td class="text-center"><?= $no ?></td>
                                                            <td class="text-center"><?= $data['nip'] ?></td>
                                                            <td><?= $data['nama_ptk'] ?></td>
                                                            
                                                            <td class="text-center"><?= $terlambat ?></td>
                                                            <td class="text-center"><?= round($pros_terlambat,2) ?></td>
                                                            <td class="text-center"><?= $sakit ?></td>
                                                            <td class="text-center"><?= $sakit*3 ?></td>
                                                            <td class="text-center"><?= $izin ?></td>
                                                            <td class="text-center"><?= $izin*3 ?></td>
                                                            <td class="text-center"><?= $alpha ?></td>
                                                            <td class="text-center"><?= $alpha*3 ?></td>
                                                           
                                                            <td class="text-center"><?= 100-$totalkpi ?></td>
                                                           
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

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
                                        <form method="post" action="<?= base_url('Kpi/infokuantitatif'); ?>">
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
                                                            <option value="<?=$t;?>" <?=($t==$getTahun?'selected':'');?>><?=$t;?></option>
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
                                                <h5>Tabel Data KPI Kuantitatif Bulan <?=bulan($getBulan);?> <?=$getTahun;?></h5>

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
                                                            <th class="text-center">Point Terisi</th>
                                                            <th class="text-center">Total Kpi</th>
                                                            <th class="text-center">Bobot Kpi</th>
                                                            <th class="text-center">Tannggal Entri</th>
                                                            <th class="text-center">Tannggal Koreksi HR</th>
                                                        </tr>
                                                         
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                         
                                                        $no=0;
                                                        foreach ($getPegawai as $data) {  
                                                        $no++;
                                                        $induk =$data['nomor_absensi'];
                                                        $id =$data['id_ptk'];
                                                        $iddivisi = idptktoiddivisi($id);
                                                        $hasil = nilaikpikuantitatifthn($id,$getBulan,$getTahun);
                                                        $nilaibobot = nilaikpikuantitatif_berbobotthn($id,$getBulan,$getTahun);
                                                        $jml = jmlkpikuantitatifthn($id,$getBulan,$getTahun);
                                                        $tgl_entri = tglentrikpikuantitatifthn($id,$getBulan,$getTahun);
                                                        $tgl_nilai = tglnilaikpikuantitatifthn($id,$getBulan,$getTahun);

                                                        ?>
                                                        <tr>
                                                            <td class="text-center"><?= $no ?></td>
                                                            <td class="text-center"><?= $data['nip'] ?></td>
                                                            <td><?= $data['nama_ptk'] ?></td>
                                                            <td class="text-center">
                                                                <a href="<?= base_url('Kpi/edit/'.$id.'/'.$getBulan.'?tahun='.$getTahun.'&jenis='.$Jenis) ?>" 
                                                                class="btn btn-sm btn-warning">
                                                                    <?= $jml ?>
                                                                </a>

                                                            </td>


                                                            <td class="text-center"><?= $hasil ?></td>
                                                            <td class="text-center">
                                                                <?= $nilaibobot ?>
                                                            </td>

                                                            <td class="text-center"><?= $tgl_entri ?></td>
                                                            <td class="text-center"><?= $tgl_nilai ?></td>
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

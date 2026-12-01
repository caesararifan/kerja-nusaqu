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
                                        <form method="post" action="<?= base_url('Kpi/infokualitatif'); ?>">
                                        <div class="card-body table-border-style">
                                            <div class="row">
                                                <div class="col-3">
                                                    <select class="form-control" name="bln" required>
                                                        <option>Pilih Bulan</option>
                                                        <option value="1" <?php if($getBulan==1){?> selected="" <?php } ?>>Januari</option>
                                                        <option value="2" <?php if($getBulan==2){?> selected="" <?php } ?>>Februari</option>
                                                        <option value="3" <?php if($getBulan==3){?> selected="" <?php } ?>>Maret</option>
                                                        <option value="4" <?php if($getBulan==4){?> selected="" <?php } ?>>April</option>
                                                        <option value="5" <?php if($getBulan==5){?> selected="" <?php } ?>>Mei</option>
                                                        <option value="6" <?php if($getBulan==6){?> selected="" <?php } ?>>Juni</option>
                                                        <option value="7" <?php if($getBulan==7){?> selected="" <?php } ?>>Juli</option>
                                                        <option value="8" <?php if($getBulan==8){?> selected="" <?php } ?>>Agustus</option>
                                                        <option value="9" <?php if($getBulan==9){?> selected="" <?php } ?>>September</option>
                                                        <option value="10" <?php if($getBulan==10){?> selected="" <?php } ?>>Oktober</option>
                                                        <option value="11" <?php if($getBulan==11){?> selected="" <?php } ?>>November</option>
                                                        <option value="12" <?php if($getBulan==12){?> selected="" <?php } ?>>Desember</option>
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

                                                <div class="col-4">
                                                    <label>Nama Pegawai</label>
                                                    <select class="form-control" id="single-select-field" name="id_ptk" required>
                                                        <option>Pilih</option>    
                                                        <?php foreach ($getPegawai as $data) { ?>
                                                        <option value="<?=$data['id_ptk'] ?>"  <?php if($getPtk==$data['id_ptk']){?>selected=""<?php } ?>><?=$data['nama_ptk'] ?> - <?=$data['nomor_absensi'] ?></option>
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
                            <?php if($getPtk>0){?>
                            <div class="row">
                                <!-- [ static-layout ] start -->
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col">
                                                <h5>
                                                    Tabel Data KPI Kualitatif Bulan <?=bulan($getBulan);?> <?=$getTahun;?>,
                                                    Nama : <?= nmpegawai($getPtk) ?>
                                                </h5>

                                                </div>
                                                
                                            </div>
                                            
                                        </div>
                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                                <form class="was-validated" method="post" action="<?= base_url('Kpi/addinfokualitatif'); ?>">
                                                <table  class="table table-striped table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-center">#</th>
                                                            <th class="text-center">Indikator</th>
                                                            <th class="text-center">Nilai</th>
                                                        </tr>
                                                        
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        
                                                        $no=0;
                                                        foreach ($getKpi as $data) {  
                                                        $no++;
                                                        $id =$data['id_kpi'];
                                                       
                                                        $nilai = nilaikpikualitatifthn($getPtk,$getBulan,$getTahun,$id);

                                                        if($nilai>0){
                                                            $hasilnilai = $nilai;
                                                        }else{
                                                            $hasilnilai = 0;
                                                        }
                                                        ?>
                                                        <tr>
                                                            <td class="text-center"><?= $no ?></td>
                                                            <td><?= $data['nm_kpi'] ?></td>
                                                            <td class="text-center">
                                                                <input type="hidden" class="form-control" name="id_kpi[]" value="<?=$id;?>" required>
                                                                <input type="number" name="nilai[]" value="<?= $hasilnilai ?>" class="form-control" required>
                                                            </td>
                                                        </tr>    
                                                       <?php } ?>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                                                        
                                                        <td colspan="3">
                                                            <center>
                                                            <input type="hidden" name="id_ptk" value="<?=$getPtk;?>">
                                                            <input type="hidden" name="bln" value="<?=$getBulan;?>">
                                                            <input type="hidden" name="tahun" value="<?=$getTahun;?>">
                                                            <button type="submit" class="btn btn-danger">SIMPAN</button>
          
                                                            </center>
                                                        </td>
                                                        </tr>
                                                                                        
                                                    </tfoot>
                                                </table> 
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- [ static-layout ] end -->
                            </div>
                            <!-- [ Main Content ] end -->
                           <?php } ?>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

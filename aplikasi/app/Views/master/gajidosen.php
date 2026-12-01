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
                                                <li class="breadcrumb-item"><a href="#!"> Penggajian</a></li>
                                                <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>"><?=$nav;?></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- [ breadcrumb ] end -->
                            <?php if (session()->getFlashdata('success')): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <?= esc(session()->getFlashdata('success')) ?>
                                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (session()->getFlashdata('error')): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <strong><?= esc(session()->getFlashdata('error')) ?></strong>
                                    <?php if (session()->getFlashdata('error_list')): ?>
                                        <ul class="mb-0 mt-2" style="max-height:250px; overflow-y:auto;">
                                            <?php foreach (session()->getFlashdata('error_list') as $msg): ?>
                                                <li><?= esc($msg) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                                </div>
                            <?php endif; ?>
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
                                        <form method="post" action="<?= base_url('Gaji'); ?>">
                                        <div class="card-body table-border-style">
                                            <div class="row">
                                                
                                                <div class="col-4">
                                                    <select class="form-control" name="jenis" required>
                                                        <option>Pilih Jabatan</option>
                                                        <option value="All">All</option>
                                                        <?php foreach ($getJenis as $data) { ?>
                                                        <option value="<?=$data['id_jenis_ptk'] ?>"><?=$data['nama_jenis_ptk'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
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
                                                <div class="col-8">
                                                <h5>Tabel Data Gaji <?=jnskerja($Jenis);?>, <?=bulan($getBulan);?> <?=$getTahun;?></h5>
                                                </div>
                                                <div class="col-4">
                                               
                                                <button class="btn btn-success btn-sm" type="submit" data-toggle="modal" data-target="#approve"><i class="feather icon-user-check"></i> APPROVE</button>
                                                    <?php 
                                                     $db = \Config\Database::connect();
                                                     $bln = date('m');
                                                     $thn = date('Y');
                                                     if($bln==1){
                                                        $nm_bulan = "Desember";
                                                     }else{
                                                        $nm_bulan = bulan($getBulan-1);
                                                     }
                                                     $builder = $db->table('gaji');
                                                     $builder->where('bln', $bln);
                                                     $builder->where('thn', $thn);
                                                     $all =  $builder->countAllResults();
                                                     if($all>0){
                                                    ?>
                                                        <button class="btn btn-primary btn-sm" type="submit" disabled><i class="feather icon-plus"></i> Copy <?=$nm_bulan;?></button>
                                                    <?php }else{ ?>
                                                        <button class="btn btn-primary btn-sm" type="submit" data-toggle="modal" data-target="#add"><i class="feather icon-plus"></i> Copy <?=$nm_bulan;?></button>
                                                    <?php } ?>
                                                    <button class="btn btn-success btn-sm" type="button" data-toggle="modal" data-target="#importExcel"><i class="feather icon-upload"></i> Import</button>
                                                </div>
                                            </div>
                                            
                                       
                                        </div>
                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                                <table id="example" class="table table-striped table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>NIP</th>
                                                            <th>Nama Pegawai</th>
                                                            <th>Jabatan</th>
                                                            <th>Total Debit</th>
                                                            <th>Total Kredit</th>
                                                            <th>Total Gaji</th>
                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                         
                                                    <tbody>
                                                        <?php 
                                                        $no=0;
                                                        foreach ($getPegawai as $data) {  
                                                        $id = $data['id_ptk'];
                                                        $no++;
                                                       
                                                        
                                                        $gajipokok =mastergajipokok($id,date('Y'));
                                                        $gajijabatan = mastergajijabatan($id,date('Y'));
                                                        $gajikinerja = mastergajikinerja($id,date('Y'));
                                                        $transport = mastergajitransport($id,date('Y'));
                                                        $komunikasi = mastergajikomunikasi($id,date('Y'));
                                                        
                                                        $jmlmasuk = jummasukbln($id,$getBulan);
                                                        $tot_tranport_awal = $jmlmasuk*$transport;
                                                        $pot_bln = potonganumbln($id,$getBulan);
                                                        $um = $tot_tranport_awal - $pot_bln;
                                                        $totalgajiutama = $gajipokok+$gajijabatan+$gajikinerja+$um+$komunikasi;
                                                        $debit = totgajidebit($id,$getBulan,$getTahun)+$totalgajiutama;
                                                        $kredit = totgajikredit($id,$getBulan,$getTahun);
                                                        $tot_gaji =$debit - $kredit;
                                                        ?>
                                                        <tr>
                                                            <td><?= $no ?></td>
                                                            <td><?= $data['nip'] ?></td>
                                                            <td><?= $data['nama_ptk'] ?></td>
                                                            <td><?= $data['nama_jenis_ptk'] ?></td>
                                                            <td><?= rupiah($debit) ?></td>
                                                            <td><?= rupiah($kredit) ?></td>
                                                            <td><?= rupiah($tot_gaji);?></td>
                                                            <td>
                                                                <?php 
                                                                //cek status approve gaji
                                                                $builder_approve = $db->table('gaji_approve');
                                                                $builder_approve->where('id_ptk', $id);
                                                                $builder_approve->where('bln', $getBulan);
                                                                $builder_approve->where('thn', $getTahun);
                                                                $all_approve =  $builder_approve->countAllResults();

                                                                //cek apakah sudah entri gaji di bulan terpilih kecuali kasbon
                                                                $builder_gaji = $db->table('gaji');
                                                                $builder_gaji->where('id_ptk', $id);
                                                                $builder_gaji->where('bln', $getBulan);
                                                                $builder_gaji->where('thn', $getTahun);
                                                                $builder_gaji->where('id_kat_gaji !=', 6);
                                                                $all_gaji =  $builder_gaji->countAllResults();
                                                                if($all_approve>0){
                                                                ?>
                                                                    <button class="btn btn-success btn-sm" type="submit" disabled><i class="feather icon-plus"></i></button>
                                                                   
                                                                    <button class="btn btn-info btn-sm" type="submit" disabled><i class="feather icon-eye"></i></button>
                                                                    <button class="btn btn-warning btn-sm" type="submit" disabled><i class="feather icon-edit-2"></i></button>
                                                                    <button class="btn btn-danger btn-sm" type="submit" disabled><i class="feather icon-trash"></i></button>
                                                                <?php
                                                                }else{
                                                                ?>
                                                                        <button class="btn btn-success btn-sm" type="submit" data-toggle="modal" data-target="#add<?=$id;?>" <?php if($all_gaji>0){ ?>disabled <?php } ?>><i class="feather icon-plus"></i></button>
                                                                       
                                                                       <button class="btn btn-info btn-sm" type="submit" data-toggle="modal" data-target="#detail<?=$id;?>"><i class="feather icon-eye"></i></button>
                                                                       <button class="btn btn-warning btn-sm" type="submit" data-toggle="modal" data-target="#edit<?=$id;?>" <?php if($all_gaji==0){ ?>disabled <?php } ?>><i class="feather icon-edit-2"></i></button>
                                                                       <button class="btn btn-danger btn-sm" type="submit" data-toggle="modal" data-target="#delete<?=$id;?>"><i class="feather icon-trash"></i></button>
                                                                <?php }?>
                                                                

                                                                <!-- add The Modal -->
                                                                <div class="modal fade" id="add<?=$id;?>">
                                                                    <div class="modal-dialog modal-xl">
                                                                    <div class="modal-content">
                                                                                
                                                                    <!-- Modal Header -->
                                                                    <div class="modal-header">
                                                                    <h4 class="modal-title">Entri Penggajian</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                    </div>
                                                                                    
                                                                    <!-- Modal body -->
                                                                    <form method="post" action="<?= base_url('Gaji/add'); ?>">
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                                <div class="col-6">
                                                                                    <div class="col-12">
                                                                                        <div class="form-group row">
                                                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Gaji Pokok</label>
                                                                                            <div class="col-sm-7">
                                                                                                <div class="input-group input-group-sm mb-3">
                                                                                                    <div class="input-group-prepend">
                                                                                                        <span class="input-group-text" id="inputGroup-sizing-sm">Rp.</span>
                                                                                                    </div>
                                                                                                    <input type="text" value="<?= rupiah2($gajipokok) ?>" disabled class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-12">
                                                                                        <div class="form-group row">
                                                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Tunjangan Jabatan</label>
                                                                                            <div class="col-sm-7">
                                                                                                <div class="input-group input-group-sm mb-3">
                                                                                                    <div class="input-group-prepend">
                                                                                                        <span class="input-group-text" id="inputGroup-sizing-sm">Rp.</span>
                                                                                                    </div>
                                                                                                    <input type="text" value="<?= rupiah2($gajijabatan) ?>" disabled class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
                                                                                                    
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-12">
                                                                                        <div class="form-group row">
                                                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Tunjangan Kinerja</label>
                                                                                            <div class="col-sm-7">
                                                                                                <div class="input-group input-group-sm mb-3">
                                                                                                    <div class="input-group-prepend">
                                                                                                        <span class="input-group-text" id="inputGroup-sizing-sm">Rp.</span>
                                                                                                    </div>
                                                                                                    <input type="text" value="<?= rupiah2($gajikinerja) ?>" disabled class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
                                                                                                    
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-12">
                                                                                        <div class="form-group row">
                                                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Uang Makan</label>
                                                                                            
                                                                                            <div class="col-sm-7">
                                                                                                <div class="input-group input-group-sm mb-3">
                                                                                                    <div class="input-group-prepend">
                                                                                                        <span class="input-group-text" id="inputGroup-sizing-sm">Rp.</span>
                                                                                                    </div>
                                                                                                    <input type="text" value="<?= rupiah2($um) ?>" disabled class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
                                                                                                    
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-12">
                                                                                        <div class="form-group row">
                                                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Tunjangan Kemahalan</label>
                                                                                            
                                                                                            <div class="col-sm-7">
                                                                                                <div class="input-group input-group-sm mb-3">
                                                                                                    <div class="input-group-prepend">
                                                                                                        <span class="input-group-text" id="inputGroup-sizing-sm">Rp.</span>
                                                                                                    </div>
                                                                                                    <input type="text" value="<?= rupiah2($komunikasi) ?>" disabled class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
                                                                                                    
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                <?php foreach ($getKatgajidebit as $data1) { 
                                                                                $id_kat = $data1['id_kat_gaji'];
                                                                                ?>
                                                                                   
                                                                                    <div class="col-12">
                                                                                        <div class="form-group row">
                                                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">
                                                                                                <?php if($data1['sts_normal']==1){?>
                                                                                                    <?= wordwrap($data1['nm_kat_gaji'],30,"<br>\n"); ?>
                                                                                                <?php }else{ ?>
                                                                                                    <?= wordwrap($data1['nm_kat_gaji'],30,"<br>\n"); ?> <br> (<?= $data1['prosentase']; ?>% karyawan)
                                                                                                <?php } ?>
                                                                                                
                                                                                            </label>
                                                                                            <div class="col-sm-7">
                                                                                                <div class="input-group input-group-sm mb-3">
                                                                                                    <div class="input-group-prepend">
                                                                                                        <span class="input-group-text" id="inputGroup-sizing-sm">Rp.</span>
                                                                                                    </div>
                                                                                                    <?php if($data1['sts_normal']==1){?>
                                                                                                        <input type="number"  name="nominal[]" class="form-control" value="0" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
                                                                                                        <input type="hidden" class="form-control" name="id_kat[]" value="<?= $data1['id_kat_gaji'] ?>"> 
                                                                                                    <?php }else{ ?>
                                                                                                        <input type="text" value="<?= rupiah2(($data1['prosentase']*$gajipokok)/100); ?>" class="form-control"  disabled aria-label="Small" aria-describedby="inputGroup-sizing-sm"> 
                                                                                                    <?php } ?>    
                                                                                                    
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                            
                                                                                    </div>
                                                                                <?php } ?>
                                                                                   
                                                                                </div>
                                                                                <div class="col-6">
                                                                                    <div class="col-12">
                                                                                        <div class="form-group row">
                                                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Kasbon</label>
                                                                                            <div class="col-sm-7">
                                                                                                <div class="input-group input-group-sm mb-3">
                                                                                                    <div class="input-group-prepend">
                                                                                                        <span class="input-group-text" id="inputGroup-sizing-sm">Rp.</span>
                                                                                                    </div>
                                                                                                    <input type="text" value="<?= rupiah2(nominalbayarkasbon($id,$getBulan,$getTahun)) ?>" disabled class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
                                                                                                    
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                <?php foreach ($getKatgajikredit as $data1) { 
                                                                                 $id_kat = $data1['id_kat_gaji'];
                                                                                ?>
                                                                                    <div class="col-12">
                                                                                        <div class="form-group row">
                                                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">
                                                                                                <?php if($data1['sts_normal']==1){?>
                                                                                                    <?= wordwrap($data1['nm_kat_gaji'],30,"<br>\n"); ?>
                                                                                                <?php }else{ ?>
                                                                                                    <?= wordwrap($data1['nm_kat_gaji'],30,"<br>\n"); ?> <br> (<?= $data1['prosentase']; ?>% karyawan)
                                                                                                <?php } ?>
                                                                                                
                                                                                            </label>
                                                                                            <div class="col-sm-7">
                                                                                                <div class="input-group input-group-sm mb-3">
                                                                                                    <div class="input-group-prepend">
                                                                                                        <span class="input-group-text" id="inputGroup-sizing-sm">Rp.</span>
                                                                                                    </div>
                                                                                                    <?php if($data1['sts_normal']==1){?>
                                                                                                        <input type="number"  name="nominal[]" value="0" class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
                                                                                                        <input type="hidden" class="form-control" name="id_kat[]" value="<?= $data1['id_kat_gaji'] ?>"> 
                                                                                                    <?php }else{ ?>
                                                                                                        <input type="text" value="<?= rupiah2(($data1['prosentase']*$gajipokok)/100); ?>" class="form-control"  disabled aria-label="Small" aria-describedby="inputGroup-sizing-sm"> 
                                                                                                    <?php } ?> 
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                            
                                                                                    </div>
                                                                                <?php } ?>
                                                                                </div>
                                                                                
                                                                               
                                                                            </div>
                                                                            <input type="hidden" class="form-control" name="id" value="<?= $id ?>" required>   
                                                                            <input type="hidden" class="form-control" name="bln" value="<?= $getBulan ?>" required>
                                                                            <input type="hidden" class="form-control" name="thn" value="<?= $getTahun ?>" required>
                                                                            <input type="hidden" class="form-control" name="jenis" value="<?= $Jenis ?>" required>
                                                                            
                                                                            <button type="submit" class="btn btn-danger">Save</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                                </div>
                                                                </div>
                                                                
                                                                <!-- edit The Modal -->
                                                                <div class="modal fade" id="edit<?=$id;?>">
                                                                    <div class="modal-dialog modal-xl">
                                                                    <div class="modal-content">
                                                                                
                                                                    <!-- Modal Header -->
                                                                    <div class="modal-header">
                                                                    <h4 class="modal-title">Edit Data Penggajian</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                    </div>
                                                                                    
                                                                    <!-- Modal body -->
                                                                    <form method="post" action="<?= base_url('Gaji/update'); ?>">
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                                <div class="col-6">
                                                                                    <div class="col-12">
                                                                                        <div class="form-group row">
                                                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Gaji Pokok</label>
                                                                                            <div class="col-sm-7">
                                                                                                <div class="input-group input-group-sm mb-3">
                                                                                                    <div class="input-group-prepend">
                                                                                                        <span class="input-group-text" id="inputGroup-sizing-sm">Rp.</span>
                                                                                                    </div>
                                                                                                    <input type="text" value="<?= rupiah($gajipokok) ?>" disabled class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
                                                                                                    
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-12">
                                                                                        <div class="form-group row">
                                                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Tunjangan Jabatan</label>
                                                                                            <div class="col-sm-7">
                                                                                                <div class="input-group input-group-sm mb-3">
                                                                                                    <div class="input-group-prepend">
                                                                                                        <span class="input-group-text" id="inputGroup-sizing-sm">Rp.</span>
                                                                                                    </div>
                                                                                                    <input type="text" value="<?= rupiah($gajijabatan) ?>" disabled class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
                                                                                                    
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-12">
                                                                                        <div class="form-group row">
                                                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Tunjangan Kinerja</label>
                                                                                            <div class="col-sm-7">
                                                                                                <div class="input-group input-group-sm mb-3">
                                                                                                    <div class="input-group-prepend">
                                                                                                        <span class="input-group-text" id="inputGroup-sizing-sm">Rp.</span>
                                                                                                    </div>
                                                                                                    <input type="text" value="<?= rupiah($gajikinerja) ?>" disabled class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
                                                                                                    
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-12">
                                                                                        <div class="form-group row">
                                                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Uang Makan</label>
                                                                                            
                                                                                            <div class="col-sm-7">
                                                                                                <div class="input-group input-group-sm mb-3">
                                                                                                    <div class="input-group-prepend">
                                                                                                        <span class="input-group-text" id="inputGroup-sizing-sm">Rp.</span>
                                                                                                    </div>
                                                                                                    <input type="text" value="<?= rupiah2($um) ?>" disabled class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
                                                                                                    
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-12">
                                                                                        <div class="form-group row">
                                                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Tunjangan Kemahalan</label>
                                                                                           
                                                                                            <div class="col-sm-7">
                                                                                                <div class="input-group input-group-sm mb-3">
                                                                                                    <div class="input-group-prepend">
                                                                                                        <span class="input-group-text" id="inputGroup-sizing-sm">Rp.</span>
                                                                                                    </div>
                                                                                                    <input type="text" value="<?= rupiah2($komunikasi) ?>" disabled class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
                                                                                                    
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                <?php foreach ($getKatgajidebit as $data1) { 
                                                                                $id_kat = $data1['id_kat_gaji'];
                                                                                ?>
                                                                                   
                                                                                    <div class="col-12">
                                                                                        <div class="form-group row">
                                                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">
                                                                                                <?php if($data1['sts_normal']==1){?>
                                                                                                    <?= wordwrap($data1['nm_kat_gaji'],30,"<br>\n"); ?>
                                                                                                <?php }else{ ?>
                                                                                                    <?= wordwrap($data1['nm_kat_gaji'],30,"<br>\n"); ?> <br> (<?= $data1['prosentase']; ?>% karyawan)
                                                                                                <?php } ?>
                                                                                                
                                                                                            </label>
                                                                                            <div class="col-sm-7">
                                                                                                <div class="input-group input-group-sm mb-3">
                                                                                                    <div class="input-group-prepend">
                                                                                                        <span class="input-group-text" id="inputGroup-sizing-sm">Rp.</span>
                                                                                                    </div>
                                                                                                    <?php if($data1['sts_normal']==1){?>
                                                                                                        <input type="number"  name="nominal[]" value="<?= gajidetail($id,$getBulan,$getTahun,$id_kat) ?>" class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
                                                                                                        <input type="hidden" class="form-control" name="id_kat[]" value="<?= $data1['id_kat_gaji'] ?>"> 
                                                                                                    <?php }else{ ?>
                                                                                                        <input type="text" value="<?= rupiah(($data1['prosentase']*$gajipokok)/100); ?>" class="form-control"  disabled aria-label="Small" aria-describedby="inputGroup-sizing-sm"> 
                                                                                                    <?php } ?>    
                                                                                                    
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                            
                                                                                    </div>
                                                                                <?php } ?>
                                                                                </div>
                                                                                <div class="col-6">
                                                                                    <div class="col-12">
                                                                                        <div class="form-group row">
                                                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Kasbon</label>
                                                                                            <div class="col-sm-7">
                                                                                                <div class="input-group input-group-sm mb-3">
                                                                                                    <div class="input-group-prepend">
                                                                                                        <span class="input-group-text" id="inputGroup-sizing-sm">Rp.</span>
                                                                                                    </div>
                                                                                                    <input type="text" value="<?= rupiah(nominalbayarkasbon($id,$getBulan,$getTahun)) ?>" disabled class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
                                                                                                    
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                <?php foreach ($getKatgajikredit as $data1) { 
                                                                                 $id_kat = $data1['id_kat_gaji'];
                                                                                ?>
                                                                                    <div class="col-12">
                                                                                        <div class="form-group row">
                                                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">
                                                                                                <?php if($data1['sts_normal']==1){?>
                                                                                                    <?= wordwrap($data1['nm_kat_gaji'],30,"<br>\n"); ?>
                                                                                                <?php }else{ ?>
                                                                                                    <?= wordwrap($data1['nm_kat_gaji'],30,"<br>\n"); ?> <br> (<?= $data1['prosentase']; ?>% karyawan)
                                                                                                <?php } ?>
                                                                                                
                                                                                            </label>
                                                                                            <div class="col-sm-7">
                                                                                                <div class="input-group input-group-sm mb-3">
                                                                                                    <div class="input-group-prepend">
                                                                                                        <span class="input-group-text" id="inputGroup-sizing-sm">Rp.</span>
                                                                                                    </div>
                                                                                                    <?php if($data1['sts_normal']==1){?>
                                                                                                        <input type="number"  name="nominal[]" class="form-control" value="<?= gajidetail($id,$getBulan,$getTahun,$id_kat) ?>" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
                                                                                                        <input type="hidden" class="form-control" name="id_kat[]" value="<?= $data1['id_kat_gaji'] ?>"> 
                                                                                                    <?php }else{ ?>
                                                                                                        <input type="text" value="<?= rupiah(($data1['prosentase']*$gajipokok)/100); ?>" class="form-control"  disabled aria-label="Small" aria-describedby="inputGroup-sizing-sm"> 
                                                                                                    <?php } ?> 
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                            
                                                                                    </div>
                                                                                <?php } ?>
                                                                                </div>
                                                                                
                                                                               
                                                                            </div>
                                                                            <input type="hidden" class="form-control" name="id" value="<?= $id ?>" required>   
                                                                            <input type="hidden" class="form-control" name="bln" value="<?= $getBulan ?>" required>
                                                                            <input type="hidden" class="form-control" name="thn" value="<?= $getTahun ?>" required>
                                                                            <input type="hidden" class="form-control" name="jenis" value="<?= $Jenis ?>" required>
                                                                            
                                                                            <button type="submit" class="btn btn-danger">Save</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                                </div>
                                                                </div>

                                                                <!-- add The Modal -->
                                                                <div class="modal fade" id="detail<?=$id;?>">
                                                                    <div class="modal-dialog modal-xl">
                                                                    <div class="modal-content">
                                                                                
                                                                    <!-- Modal Header -->
                                                                    <div class="modal-header">
                                                                    <h4 class="modal-title">Detail Penggajian</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                    </div>
                                                                                    
                                                                    <!-- Modal body -->
                                                                   
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                                <div class="col-6">
                                                                                    <div class="col-12">
                                                                                        <div class="form-group row">
                                                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Gaji Pokok</label>
                                                                                            <div class="col-sm-7">
                                                                                                <div class="input-group input-group-sm mb-3">
                                                                                                    <div class="input-group-prepend">
                                                                                                        <span class="input-group-text" id="inputGroup-sizing-sm">Rp.</span>
                                                                                                    </div>
                                                                                                    <input type="text" value="<?= rupiah($gajipokok) ?>" disabled class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
                                                                                                    
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-12">
                                                                                        <div class="form-group row">
                                                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Tunjangan Jabatan</label>
                                                                                            <div class="col-sm-7">
                                                                                                <div class="input-group input-group-sm mb-3">
                                                                                                    <div class="input-group-prepend">
                                                                                                        <span class="input-group-text" id="inputGroup-sizing-sm">Rp.</span>
                                                                                                    </div>
                                                                                                    <input type="text" value="<?= rupiah($gajijabatan) ?>" disabled class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
                                                                                                    
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-12">
                                                                                        <div class="form-group row">
                                                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Tunjangan Kinerja</label>
                                                                                            <div class="col-sm-7">
                                                                                                <div class="input-group input-group-sm mb-3">
                                                                                                    <div class="input-group-prepend">
                                                                                                        <span class="input-group-text" id="inputGroup-sizing-sm">Rp.</span>
                                                                                                    </div>
                                                                                                    <input type="text" value="<?= rupiah($gajikinerja) ?>" disabled class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
                                                                                                    
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    
                                                                                    <div class="col-12">
                                                                                        <div class="form-group row">
                                                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Uang Makan</label>
                                                                                            
                                                                                            <div class="col-sm-7">
                                                                                                <div class="input-group input-group-sm mb-3">
                                                                                                    <div class="input-group-prepend">
                                                                                                        <span class="input-group-text" id="inputGroup-sizing-sm">Rp.</span>
                                                                                                    </div>
                                                                                                    <input type="text" value="<?= rupiah2($um) ?>" disabled class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
                                                                                                    
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-12">
                                                                                        <div class="form-group row">
                                                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Tunjangan Kemahalan</label>
                                                                                           
                                                                                            <div class="col-sm-7">
                                                                                                <div class="input-group input-group-sm mb-3">
                                                                                                    <div class="input-group-prepend">
                                                                                                        <span class="input-group-text" id="inputGroup-sizing-sm">Rp.</span>
                                                                                                    </div>
                                                                                                    <input type="text" disabled value="<?= rupiah($komunikasi) ?>" disabled class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
                                                                                                    
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                <?php foreach ($getKatgajidebit as $data1) { 
                                                                                $id_kat = $data1['id_kat_gaji'];
                                                                                ?>
                                                                                   
                                                                                    <div class="col-12">
                                                                                        <div class="form-group row">
                                                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">
                                                                                                <?php if($data1['sts_normal']==1){?>
                                                                                                    <?= wordwrap($data1['nm_kat_gaji'],30,"<br>\n"); ?>
                                                                                                <?php }else{ ?>
                                                                                                    <?= wordwrap($data1['nm_kat_gaji'],30,"<br>\n"); ?> <br> (<?= $data1['prosentase']; ?>% karyawan)
                                                                                                <?php } ?>
                                                                                                
                                                                                            </label>
                                                                                            <div class="col-sm-7">
                                                                                                <div class="input-group input-group-sm mb-3">
                                                                                                    <div class="input-group-prepend">
                                                                                                        <span class="input-group-text" id="inputGroup-sizing-sm">Rp.</span>
                                                                                                    </div>
                                                                                                    <?php if($data1['sts_normal']==1){?>
                                                                                                        <input type="text"  value="<?= rupiah(gajidetail($id,$getBulan,$getTahun,$id_kat)) ?>" disabled class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
                                                                                                        
                                                                                                    <?php }else{ ?>
                                                                                                        <input type="text" value="<?= rupiah(($data1['prosentase']*$gajipokok)/100); ?>" class="form-control"  disabled aria-label="Small" aria-describedby="inputGroup-sizing-sm"> 
                                                                                                    <?php } ?>    
                                                                                                    
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                            
                                                                                    </div>
                                                                                <?php } ?>
                                                                                </div>
                                                                                <div class="col-6">
                                                                                    <div class="col-12">
                                                                                        <div class="form-group row">
                                                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Kasbon</label>
                                                                                            <div class="col-sm-7">
                                                                                                <div class="input-group input-group-sm mb-3">
                                                                                                    <div class="input-group-prepend">
                                                                                                        <span class="input-group-text" id="inputGroup-sizing-sm">Rp.</span>
                                                                                                    </div>
                                                                                                    <input type="text" value="<?= rupiah(nominalbayarkasbon($id,$getBulan,$getTahun)) ?>" disabled class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm">
                                                                                                    
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                <?php foreach ($getKatgajikredit as $data1) { 
                                                                                 $id_kat = $data1['id_kat_gaji'];
                                                                                ?>
                                                                                    <div class="col-12">
                                                                                        <div class="form-group row">
                                                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">
                                                                                                <?php if($data1['sts_normal']==1){?>
                                                                                                    <?= wordwrap($data1['nm_kat_gaji'],30,"<br>\n"); ?>
                                                                                                <?php }else{ ?>
                                                                                                    <?= wordwrap($data1['nm_kat_gaji'],30,"<br>\n"); ?> <br> (<?= $data1['prosentase']; ?>% karyawan)
                                                                                                <?php } ?>
                                                                                                
                                                                                            </label>
                                                                                            <div class="col-sm-7">
                                                                                                <div class="input-group input-group-sm mb-3">
                                                                                                    <div class="input-group-prepend">
                                                                                                        <span class="input-group-text" id="inputGroup-sizing-sm">Rp.</span>
                                                                                                    </div>
                                                                                                    <?php if($data1['sts_normal']==1){?>
                                                                                                        <input type="text"  value="<?= rupiah(gajidetail($id,$getBulan,$getTahun,$id_kat)) ?>" disabled class="form-control" aria-label="Small" aria-describedby="inputGroup-sizing-sm"> 
                                                                                                    <?php }else{ ?>
                                                                                                        <input type="text" value="<?= rupiah(($data1['prosentase']*$gajipokok)/100); ?>" class="form-control"  disabled aria-label="Small" aria-describedby="inputGroup-sizing-sm"> 
                                                                                                    <?php } ?> 
                                                                                                </div>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                            
                                                                                    </div>
                                                                                <?php } ?>
                                                                                </div>
                                                                                
                                                                               
                                                                            </div>
                                                                            
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                                </div>
                                                                </div>

                                                             
                                                                <!-- delete The Modal -->
                                                                <div class="modal fade" id="delete<?=$id?>">
                                                                    <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                                
                                                                    <!-- Modal Header -->
                                                                    <div class="modal-header">
                                                                    <h4 class="modal-title">Hapus Data</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                    </div>
                                                                                    
                                                                    <!-- Modal body -->
                                                                    <form method="post" action="<?= base_url('Gaji/hapus'); ?>">
                                                                        <div class="modal-body">
                                                                            Apakah anda yakin ingin menghapus Data Gaji <?= $data['nama_ptk'] ?>?
                                                                            <input type="hidden" name="id" value="<?=$id;?>">
                                                                            <input type="hidden" name="bln" value="<?=$getBulan;?>">
                                                                            <input type="hidden" name="thn" value="<?=$getTahun;?>">
                                                                            <input type="hidden" name="jenis" value="<?= $Jenis ?>" required>
                                                                            <br>
                                                                            <br>
                                                                            <button type="submit" class="btn btn-danger">Delete</button>
                                                                        </div>
                                                                    </form>
                                                                    </div>
                                                                </div>
                                                                </div>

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

<!-- copy The Modal -->
                                                                <!--Bulk insert modal-->
                                                                <div class="modal fade" id="importExcel">
                                                                    <div class="modal-dialog">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h4 class="modal-title">Import Data Gaji dari Excel</h4>
                                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                            </div>
                                                                            <form method="post" action="<?= base_url('Gaji/importExcel'); ?>" enctype="multipart/form-data">
                                                                            <div class="modal-body">
                                                                                    <div class="form-group">
                                                                                        <label>Pilih File Excel (.xls / .xlsx)</label>
                                                                                        <input type="file" name="file_excel" class="form-control" required accept=".xls, .xlsx">
                                                                                    </div>
                                                                                    <input type="hidden" name="bln" value="<?=$getBulan;?>">
                                                                                    <input type="hidden" name="thn" value="<?=$getTahun;?>">
                                                                                    <input type="hidden" name="jenis" value="<?= $Jenis ?>">
                                                                                    
                                                                                    <p class="text-muted mt-2 text-sm">
                                                                                        * Pastikan NIP berada di Kolom A dan tidak boleh dobel.<br>
                                                                                        * Kolom Gaji Pokok (B) wajib diisi.<br>
                                                                                        * Sel nominal lainnya yang kosong otomatis dibaca Rp. 0.
                                                                                    </p>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="submit" class="btn btn-success">Import Data</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
<div class="modal fade" id="add">
<div class="modal-dialog">
<div class="modal-content">

            
<!-- Modal Header -->
<div class="modal-header">
<h4 class="modal-title">Copy Data Gaji</h4>
<button type="button" class="close" data-dismiss="modal">&times;</button>
</div>
                
<!-- Modal body -->
<form class="was-validated" method="post" action="<?= base_url('Gaji/copy'); ?>">
    <div class="modal-body">
        Apakah anda yakin ingin mengcopy Data Gaji <?=bulan($getBulan-1);?>?<br>
        (data akan diambil dari data keseluruhan jabatan)
        <br>
        <br>
        <input type="hidden" name="bln" value="<?=$getBulan;?>">
        <input type="hidden" name="thn" value="<?=$getTahun;?>">
        <input type="hidden" name="jenis" value="<?= $Jenis ?>" required>
        <button type="submit" class="btn btn-danger">Proses</button>
    </div>
</form>

</div>
</div>
</div>

<!-- approve The Modal -->
<div class="modal fade" id="approve">
<div class="modal-dialog">
<div class="modal-content">
            
<!-- Modal Header -->
<div class="modal-header">
<h4 class="modal-title">Approve Data Gaji</h4>
<button type="button" class="close" data-dismiss="modal">&times;</button>
</div>
                
<!-- Modal body -->
<form method="post" action="<?= base_url('Gaji/approve'); ?>">
    <div class="modal-body">
        Apakah anda yakin ingin melakukan APPROVE gaji bulan <?=bulan($getBulan) ?>?<br>
        (data yang tampil akan di approve semua. dan tombol aksi akan terkunci)
        <br>
        <br>
        <?php 
        foreach ($getPegawai as $data) {  
        $id = $data['id_ptk'];
        ?>
            <input type="hidden" name="approve[]" value="<?=$id;?>">
        <?php
        }
        ?>
        <input type="hidden" name="bln" value="<?=$getBulan;?>">
        <input type="hidden" name="thn" value="<?=$getTahun;?>">
        <input type="hidden" name="jenis" value="<?= $Jenis ?>" required>
        <button type="submit" class="btn btn-danger">Proses</button>
    </div>
</form>

</div>
</div>
</div>


<script>
    <?php foreach ($getKatgajikredit as $data1) { 
    $id = $data1['id_kat_gaji'];
    ?>
        var rupiah<?= $id?> = document.getElementById("rupiah<?= $id?>");
        rupiah<?= $id?>.addEventListener("keyup", function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiah<?= $id?>.value = formatRupiah(this.value, "");
        });
    <?php } ?>

    <?php foreach ($getKatgajidebit as $data1) { 
    $id = $data1['id_kat_gaji'];
    ?>
        var rupiah<?= $id?> = document.getElementById("rupiah<?= $id?>");
        rupiah<?= $id?>.addEventListener("keyup", function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiah<?= $id?>.value = formatRupiah(this.value, "");
        });
    <?php } ?>

        var bulanan = document.getElementById("bulanan");
        bulanan.addEventListener("keyup", function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        bulanan.value = formatRupiah(this.value, "");
        });

        /* Fungsi formatRupiah */
        function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, "").toString(),
            split = number_string.split(","),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? "." : "";
            rupiah += separator + ribuan.join(".");
        }

        rupiah = split[1] != undefined ? rupiah + "," + split[1] : rupiah;
        return prefix == undefined ? rupiah : rupiah ? "" + rupiah : "";
        }
</script>
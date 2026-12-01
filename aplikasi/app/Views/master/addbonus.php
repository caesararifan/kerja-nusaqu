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
                                                <li class="breadcrumb-item"><a href="#!"> Bonus</a></li>
                                                <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>">Add Bonus</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- [ breadcrumb ] end -->
                            <div class="row">
                                <!-- [ static-layout ] start -->
                                <div class="col-sm-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-6">
                                                <h5>Filter Data</h5>
                                                </div>
                                                
                                            </div>
                                            
                                        </div>
                                        <form method="post" action="<?= base_url('Bonus/admin'); ?>">
                                        <div class="card-body table-border-style">
                                            <div class="row">
                                                <div class="col-12">
                                                    <select class="form-control" name="bln" onchange="this.form.submit()" required>
                                                        <option>Pilih Bulan</option>
                                                        <option value="1" <?php if($idBulan==1){?>selected=""<?php } ?>>Januari</option>
                                                        <option value="2" <?php if($idBulan==2){?>selected=""<?php } ?>>Februari</option>
                                                        <option value="3" <?php if($idBulan==3){?>selected=""<?php } ?>>Maret</option>
                                                        <option value="4" <?php if($idBulan==4){?>selected=""<?php } ?>>April</option>
                                                        <option value="5" <?php if($idBulan==5){?>selected=""<?php } ?>>Mei</option>
                                                        <option value="6" <?php if($idBulan==6){?>selected=""<?php } ?>>Juni</option>
                                                        <option value="7" <?php if($idBulan==7){?>selected=""<?php } ?>>Juli</option>
                                                        <option value="8" <?php if($idBulan==8){?>selected=""<?php } ?>>Agustus</option>
                                                        <option value="9" <?php if($idBulan==9){?>selected=""<?php } ?>>September</option>
                                                        <option value="10" <?php if($idBulan==10){?>selected=""<?php } ?>>Oktober</option>
                                                        <option value="11" <?php if($idBulan==11){?>selected=""<?php } ?>>November</option>
                                                        <option value="12" <?php if($idBulan==12){?>selected=""<?php } ?>>Desember</option>
                                                    </select>
                                                </div>
                                               
                                            </div>
                                        </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="card bg-warning text-white text-center">
                                                <div class="card-body">
                                                    <blockquote class="blockquote mb-0">
                                                        <?php 
                                                        $db = \Config\Database::connect();
                                                        $builder = $db->table('bonus');
                                                        $builder->select('sum(nominal*jml_tindakan) as total');
                                                        $builder->join('r_bonus','r_bonus.id_jenis_bonus = bonus.id_jenis_bonus');
                                                      
                                                        $builder->where('month(tgl_bonus)', $idBulan);
                                                        $builder->where('year(tgl_bonus)', date('Y'));
                                                        $builder->where('approve', 0);
                                                        $query =  $builder->get();
                                                        $databonus = $query->getRow();
                                                        ?>
                                                        <h4 class="text-white"><?= rupiah($databonus->total) ?></h1>
                                                        <footer class="blockquote-footer text-white">
                                                            <small>Bonus Menunggu Approve</small>
                                                        </footer>
                                                    </blockquote>
                                                </div>
                                            </div>
                                        </div>   
                                        <div class="col-sm-6">
                                            <div class="card bg-success text-white text-center">
                                                <div class="card-body">
                                                    <blockquote class="blockquote mb-0">
                                                        <?php 
                                                        $builder_approve = $db->table('bonus');
                                                        $builder_approve->select('sum(nominal*jml_tindakan) as total');
                                                        $builder_approve->join('r_bonus','r_bonus.id_jenis_bonus = bonus.id_jenis_bonus');
                                                        
                                                        $builder_approve->where('month(tgl_bonus)', $idBulan);
                                                        $builder_approve->where('year(tgl_bonus)', date('Y'));
                                                        $builder_approve->where('approve', 1);
                                                        $query_approve =  $builder_approve->get();
                                                        $databonus_approve = $query_approve->getRow();
                                                        ?>
                                                        <h4 class="text-white"><?= rupiah($databonus_approve->total) ?></h1>
                                                        <footer class="blockquote-footer text-white">
                                                            <small>Bonus Sudah Approve</small>
                                                        </footer>
                                                    </blockquote>
                                                </div>
                                            </div>
                                        </div>   
                                       
                                    </div>
                                </div>
                                <!-- [ static-layout ] end -->
                            </div>
                            <!-- [ Main Content ] start -->
                            <div class="row">
                                <!-- [ static-layout ] start -->
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-10">
                                                <h5>Tabel Bonus Bulan <?= bulan($idBulan)?> <?= date('Y')?></h5>
                                                </div>
                                                <div class="col-2">
                                                    <button class="btn btn-primary btn-sm" type="submit" data-toggle="modal" data-target="#add"><i class="feather icon-plus"></i> Tambah</button>
                                                </div>
                                            </div>
                                            
                                      
                                        </div>
                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                            <table class="table table-striped table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Nama Pegawai</th>
                                                            <th>Tanggal Entri</th>
                                                            <th>Jenis Bonus</th>
                                                            <th>Jumlah Tindakan</th>
                                                            <th>Nominal1</th>
                                                            <th>Keterangan</th>
                                                            <th>Status Approve</th>
                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        $no=0;
                                                        foreach ($getBonus as $data) {  
                                                            $id = $data['id_bonus'];
                                                        $no++;
                                                        ?>
                                                        <tr>
                                                            <td><?= $no ?></td>
                                                            <td><?= $data['nama_ptk'] ?></td>
                                                            <td><?= formatTanggal($data['tgl_bonus']) ?></td>
                                                            <td><?= $data['nm_jenis_bonus'] ?></td>
                                                            <td><?= $data['jml_tindakan'] ?></td>
                                                            <td><?= rupiah($data['nominal']) ?></td>
                                                            <td><?= $data['ket_bonus'] ?></td>
                                                            <td>
                                                                <?php if($data['approve']==1){ ?>
                                                                    <span class="badge badge-pill badge-success">Approve</span>
                                                                
                                                                <?php }else{ ?>
                                                                    <span class="badge badge-pill badge-warning">Waiting</span>
                                                                <?php } ?>
                                                            </td>
                                                            <td>
                                                                <button class="btn btn-warning btn-sm" <?php  if($data['approve']==1){?>disabled<?php } ?> type="submit" data-toggle="modal" data-target="#edit<?=$id;?>"><i class="feather icon-edit-2"></i></button>
                                                                <button class="btn btn-danger btn-sm" <?php  if($data['approve']==1){?>disabled<?php } ?> type="submit" data-toggle="modal" data-target="#delete<?=$id;?>"><i class="feather icon-trash"></i></button>
                                                            
                                                                <!-- Edit The Modal -->
                                                                <div class="modal fade" id="edit<?=$id;?>">
                                                                    <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                                
                                                                    <!-- Modal Header -->
                                                                    <div class="modal-header">
                                                                    <h4 class="modal-title">Edit Data</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                    </div>
                                                                                    
                                                                    <!-- Modal body -->
                                                                    <form method="post" action="<?= base_url('Bonus/updateadmin'); ?>">
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                               
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Tanggal Bonus</label>
                                                                                        <input type="date" class="form-control" name="tgl" value="<?=$data['tgl_bonus']?>" required>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>JUmlah Tindakan</label>
                                                                                        <input type="number" class="form-control" name="jml" value="<?=$data['jml_tindakan']?>" required>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Keterangan</label>
                                                                                        <input type="text" class="form-control" name="ket" value="<?=$data['ket_bonus']?>" required>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <input type="hidden" class="form-control" name="id" value="<?=$id;?>" required>
                                                                            <input type="hidden" class="form-control" name="bln" value="<?=$idBulan;?>" required>   
                                                                            <button type="submit" class="btn btn-danger">Save</button>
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
                                                                    <form method="post" action="<?= base_url('Bonus/hapusadmin'); ?>">
                                                                        <div class="modal-body">
                                                                            Apakah anda yakin ingin menghapus Data bonus ?
                                                                            <input type="hidden" name="id" value="<?=$id;?>">
                                                                            <input type="hidden" class="form-control" name="bln" value="<?=$idBulan;?>" required>   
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

    
<!-- Edit The Modal -->
<div class="modal fade" id="add">
<div class="modal-dialog">
<div class="modal-content">
            
<!-- Modal Header -->
<div class="modal-header">
<h4 class="modal-title">Tambah Data </h4>
<button type="button" class="close" data-dismiss="modal">&times;</button>
</div>
                
<!-- Modal body -->
<form class="was-validated" method="post" action="<?= base_url('Bonus/addadmin'); ?>">
    <div class="modal-body">
        <div class="row">
            <div class="col-sm-12">
                <div class="form-group">
                    <label>Pegawai</label>
                    <select class="form-control" name="id_ptk" required>
                        <option selected disabled value="">Pilih</option>
                        <?php foreach ($getPegawai as $data) { ?>
                        <option value="<?=$data['id_ptk'] ?>"><?=$data['nama_ptk'] ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="form-group">
                    <label>Jenis Bonus</label>
                    <select class="form-control" name="jenis" required>
                        <option selected disabled value="">Pilih</option>
                        <?php foreach ($getJenis as $data) { ?>
                        <option value="<?=$data['id_jenis_bonus'] ?>"><?=$data['nm_jenis_bonus'] ?> - <?=$data['nominal_jenis_bonus'] ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            
            <div class="col-sm-12">
                <div class="form-group">
                    <label>Jumlah Tindakan</label>
                    <input type="number" class="form-control" name="jml" required>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="form-group">
                    <label>Tanggal Bonus</label>
                    <input type="date" class="form-control" name="tgl" value="<?= date('Y-m-d')?>" required>
                </div>
            </div> 
            <div class="col-sm-12">
                <div class="form-group">
                    <label>Keterangan</label>
                    <input type="text" class="form-control" name="ket" required>
                </div>
            </div>
        </div>
        <input type="hidden" class="form-control" name="bln" value="<?=$idBulan;?>" required>   
        <button type="submit" class="btn btn-danger">Save</button>
    </div>
</form>

</div>
</div>
</div>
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
                                                <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>">Jadwal Shift Tanggal</a></li>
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
                                                <div class="col-12">
                                                <h5>Filter Data</h5>
                                                </div>
                                               
                                            </div>
                                               
                                        </div> 
                                        <form method="post" action="<?= base_url('Jadwaltgl'); ?>">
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
                                                <div class="col-12">
                                                <h5>Tabel Jadwal Absensi Shift Tanggal Bulan <?= bulan($getBulan) ?> </h5>
                                                </div>
                                                
                                            </div>
                                                <?php if(session()->get('success')) : ?>
                                                    <div class="alert alert-success alert-dismissible">
                                                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                                    <center><h5><i class="icon fas fa-check"></i> Data sukses <strong><?= session()->getFlashdata('success'); ?></strong></h5></center> 
                                                    </div>
                                                <?php endif; ?>

                                                <?php if(session()->get('error')) : ?>
                                                    <div class="alert alert-danger alert-dismissible">
                                                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                                    <center><h5><i class="icon fas fa-check"></i> Data gagal <strong><?= session()->getFlashdata('error'); ?></strong></h5></center> 
                                                    </div>
                                                <?php endif; ?>
                                        </div>

                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                                <table id="example" class="table table-striped table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th rowspan="3" class="bg-warning align-middle">#</th>
                                                            <th rowspan="3" class="bg-warning align-middle text-center">Aksi</th>
                                                            <th rowspan="3" class="bg-warning align-middle">Nama Pegawai</th>
                                                            <th colspan="<?= $Jumlahhari ?>" class="bg-info text-center">Tanggal</th>
                                                             
                                                        </tr>
                                                        <tr class="text-center">
                                                            <?php 
                                                            $i=1;
                                                            for($i;$i<=$Jumlahhari;$i++){
                                                            $tanggal = date('Y').'-'.$getBulan.'-'.$i;
                                                            $namahari = date('l', strtotime($tanggal));
                                                            ?>
                                                            <th <?php if($namahari=="Sunday"){?> class="bg-danger text-center" <?php }else{?>class="bg-success text-center" <?php } ?>><?= hari($namahari) ?></th>
                                                            <?php } ?>
                                                        </tr>
                                                        <tr class="text-center">
                                                            <?php 
                                                            $i=1;
                                                            for($i;$i<=$Jumlahhari;$i++){
                                                            $tanggal = date('Y').'-'.$getBulan.'-'.$i;
                                                            $namahari = date('l', strtotime($tanggal));
                                                            ?>
                                                            <th <?php if($namahari=="Sunday"){?> class="bg-danger" <?php }else{?>class="bg-success" <?php } ?>>&emsp;&emsp;&emsp;<?= $i ?>&emsp;&emsp;&emsp;</th>
                                                            <?php } ?>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php  
                                                        $no=0;
                                                        foreach ($getPegawai as $data) {  
                                                        $id = $data['id_ptk'];
                                                        $no++;
                                                        ?>
                                                        
                                                        <tr>
                                                            <td class="text-center"><?= $no ?></td>
                                                            <td class="text-center">
                                                                <?php
                                                                $db = \Config\Database::connect();
                                                                $builder = $db->table('jadwal_absen');
                                                                $builder->where('id_ptk', $id);
                                                                $builder->where('bulan', $getBulan);
                                                                $jml =  $builder->countAllResults();
                                                                if($jml>0){
                                                                ?>
                                                                <form method="post" action="<?= base_url('Jadwaltgl/update'); ?>">
                                                                    <input type="hidden" class="form-control" name="bln" value="<?=$getBulan;?>" required> 
                                                                    <input type="hidden" class="form-control" name="id_ptk" value="<?=$id;?>" required> 
                                                                   
                                                                    <button class="btn btn-warning btn-sm">Edit</button>
                                                                    <input type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#delete<?=$id;?>" value="Hapus">

                                                                <?php }else{ ?>
                                                                <form method="post" action="<?= base_url('Jadwaltgl/add'); ?>">
                                                                    <input type="hidden" class="form-control" name="bln" value="<?=$getBulan;?>" required> 
                                                                    <input type="hidden" class="form-control" name="id_ptk" value="<?=$id;?>" required> 
                                                               
                                                                    <button type="submit" class="btn btn-info">Save</button>
                                                                <?php } ?>
                                                            </td>
                                                            <td><?= $data['nama_ptk'] ?></td>
                                                            <?php 
                                                            $i=1;
                                                            for($i ;$i<=$Jumlahhari;$i++){
                                                                $tgl = date('Y').'-'.$getBulan.'-'.$i;
                                                            ?>
                                                            <td class="text-center">
                                                                <?php
                                                                if(shiftjadwal($id,$tgl)==""){
                                                                ?>
                                                                <select class="form-control" name="shift[]" required>
                                                                    <option>Pilih</option>
                                                                    <option value="99">Libur</option>
                                                                    <?php foreach ($getShift as $datash) { ?>
                                                                    <option value="<?=$datash['id_shift'] ?>"><?=$datash['nm_shift'] ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                                <?php
                                                                }else{
                                                                ?>
                                                                <select class="form-control" name="shift[]" required>
                                                                    <option>Pilih</option>
                                                                    <option value="99" <?php if(shiftjadwalid($id,$tgl)==99){?> selected="" <?php } ?>>Libur</option>
                                                                    <?php foreach ($getShift as $datash) { ?>
                                                                    <option value="<?=$datash['id_shift'] ?>" <?php if(shiftjadwalid($id,$tgl)==$datash['id_shift']){?> selected="" <?php } ?>><?=$datash['nm_shift'] ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                                <?php
                                                                }
                                                                ?>
                                                            </td>
                                                            <?php } ?>
                                                           
                                                        </tr>   
                                                        </form> 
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

<?php 
$no=0;
foreach ($getPegawai as $data) {  
$id = $data['id_ptk'];
$no++;
?>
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
    <form method="post" action="<?= base_url('Jadwaltgl/hapus'); ?>">
        <div class="modal-body">
        Apakah anda yakin ingin menghapus Data user <?=$data['nama_ptk'];?>?
        <input type="hidden" name="id" value="<?=$id;?>">
        <input type="hidden" name="bln" value="<?=$getBulan;?>">
       
        <br>
        <br>
        <button type="submit" class="btn btn-danger">Delete</button>
        </div>
    </form>
</div>
</div>
</div>
<?php } ?>
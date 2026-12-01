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
                                        <form method="post" action="<?= base_url('Mastergaji'); ?>">
                                        <div class="card-body table-border-style">
                                            <div class="row">
                                               
                                                <div class="col-3">
                                                    <div class="form-group">
                                                        
                                                        <input type="number" name="thn" class="form-control" value="<?= date('Y')?>" required>
                                                    </div>
                                                </div>
                                                <div class="col-2">
                                                <button type="submit" class="btn btn-danger">Lihat Data</button>
                                                </div>
                                            </div>
                                        </div>
                                        </form>
                                    </div>
                                </div>
                                <!-- [ static-layout ] end -->
                            </div>
                            <?php if($Tahun>0){?>
                            <!-- [ Main Content ] start -->
                            <div class="row">
                                <!-- [ static-layout ] start -->
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-10">
                                                <h5>Tabel Data Master Gaji Pegawai Tahun <?= $Tahun ?></h5>
                                                </div>
                                              
                                            </div>
                                            
                                        
                                        </div>
                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                                <table id="example" class="table table-striped table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>   
                                                            <th>Aksi</th>                                                     
                                                            <th>NIP</th> 
                                                            <th>Nama Pegawai</th>
                                                            <th>Divisi</th>                                                 
                                                            <th>Gaji Pokok</th>
                                                            <th>Jabatan</th>
                                                            <th>Kinerja</th>
                                                            <th>Uang Makan (hari)</th>
                                                            <th>Tunjangan Kemahalan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        $no=0;
                                                        foreach ($getPegawai as $data) {  
                                                            $id = $data['id_ptk'];
                                                        $no++;
                                                        $cek = cekmastergaji($id,$Tahun);
                                                        ?>
                                                        <tr> 
                                                            <td><?= $no ?></td>
                                                            <td>
                                                                <?php if($cek>0){?>
                                                                    <button class="btn btn-warning btn-sm" type="submit" data-toggle="modal" data-target="#edit<?=$id;?>"><i class="feather icon-edit-2"></i></button>
                                                                    <button class="btn btn-danger btn-sm" type="submit" data-toggle="modal" data-target="#delete<?=$id;?>"><i class="feather icon-trash"></i></button>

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
                                                                    <form method="post" action="<?= base_url('Mastergaji/update'); ?>">
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                               
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                    <label for="exampleInputUsername1">Gaji Pokok</label>
                                                                                    <input type="number" name="gajipokok" value="<?= mastergajipokok($id,$Tahun) ?>" class="form-control" required>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                    <label for="exampleInputUsername1">Jabatan</label>
                                                                                    <input type="number" name="jabatan" value="<?= mastergajijabatan($id,$Tahun) ?>" class="form-control" required>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                    <label for="exampleInputUsername1">Kinerja</label>
                                                                                    <input type="number" name="kinerja"  value="<?= mastergajikinerja($id,$Tahun) ?>" class="form-control" required>
                                                                                    </div>
                                                                                </div> 
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                    <label for="exampleInputUsername1">Uang Makan (Hari)</label>
                                                                                    <input type="number" name="transport"  value="<?= mastergajitransport($id,$Tahun) ?>" class="form-control" required>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                    <label for="exampleInputUsername1">Tunjangan Kemahalan</label>
                                                                                    <input type="number" name="komunikasi"  value="<?= mastergajikomunikasi($id,$Tahun) ?>" class="form-control" required>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <input type="hidden" class="form-control" name="id" value="<?=$id;?>" required>   
                                                                            <input type="hidden" name="tahun" value="<?=$Tahun;?>">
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
                                                                    <form method="post" action="<?= base_url('Mastergaji/hapus'); ?>">
                                                                        <div class="modal-body">
                                                                            Apakah anda yakin ingin menghapus Data master gaji <?=$data['nama_ptk'];?>?
                                                                            <input type="hidden" name="id" value="<?=$id;?>">
                                                                            <input type="hidden" name="tahun" value="<?=$Tahun;?>">
                                                                            <br>
                                                                            <br>
                                                                            <button type="submit" class="btn btn-danger">Delete</button>
                                                                        </div>
                                                                    </form>
                                                                    </div>
                                                                </div>
                                                                </div>

                                                                <?php }else{ ?>
                                                                    <button class="btn btn-primary btn-sm" type="submit" data-toggle="modal" data-target="#add<?= $id?>"><i class="feather icon-plus"></i> Tambah</button>

                                                                    <!-- Add The Modal -->
                                                                    <div class="modal fade" id="add<?= $id?>">
                                                                    <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                                
                                                                    <!-- Modal Header -->
                                                                    <div class="modal-header">
                                                                    <h4 class="modal-title">Tambah Data Master Gaji <br><?= $data['nama_ptk'] ?></h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                    </div>
                                                                                    
                                                                    <!-- Modal body -->
                                                                    <form class="was-validated" method="post" action="<?= base_url('Mastergaji/add'); ?>">
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                    <label for="exampleInputUsername1">Gaji Pokok</label>
                                                                                    <input type="number" name="gajipokok" class="form-control" required>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                    <label for="exampleInputUsername1">Jabatan</label>
                                                                                    <input type="number" name="jabatan" class="form-control" required>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                    <label for="exampleInputUsername1">Kinerja</label>
                                                                                    <input type="number" name="kinerja" class="form-control" required>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                    <label for="exampleInputUsername1">Uang Makan (hari)</label>
                                                                                    <input type="number" name="transport" class="form-control" required>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                    <label for="exampleInputUsername1">Tunjangan Kemahalan</label>
                                                                                    <input type="number" name="komunikasi" class="form-control" required>
                                                                                    </div>
                                                                                </div>
                                                                            
                                                                            </div>
                                                                            <input type="hidden" name="id" value="<?=$id;?>">
                                                                            <input type="hidden" name="tahun" value="<?=$Tahun;?>">
                                                                            <button type="submit" class="btn btn-danger">Save</button>
                                                                        </div>
                                                                    </form>

                                                                    </div>
                                                                    </div>
                                                                    </div>
                                                                <?php } ?>
                                                            </td>
                                                            <td><?= $data['nip'] ?></td>                                                         
                                                            <td><?= $data['nama_ptk'] ?></td>
                                                            <td><?= $data['nm_divisi'] ?></td>
                                                            <?php if($cek>0){?>
                                                            <td><?= rupiah(mastergajipokok($id,$Tahun)) ?></td>
                                                            <td><?= rupiah(mastergajijabatan($id,$Tahun)) ?></td>
                                                            <td><?= rupiah(mastergajikinerja($id,$Tahun)) ?></td>
                                                            <td><?= rupiah(mastergajitransport($id,$Tahun)) ?></td>
                                                            <td><?= rupiah(mastergajikomunikasi($id,$Tahun)) ?></td>
                                                            <?php }else{?>
                                                            <td></td>  
                                                            <td></td> 
                                                            <td></td> 
                                                            <td></td> 
                                                            <td></td> 
                                                            <?php } ?>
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
                           <?php } ?>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

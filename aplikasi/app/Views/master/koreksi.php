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
                                                <div class="col-10">
                                                    <h5>Filter Data</h5>
                                                </div>
                                            </div>
                                     
                                        </div>
                                        <form method="post" action="<?= base_url('Absensi/koreksi'); ?>">
                                        <div class="card-body table-border-style">
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-sm">
                                                        <div class="form-group">
                                                            <label>Jenis Pegawai</label>
                                                            <select class="form-control" name="jenis" required>
                                                                <option>Pilih</option>    
                                                                <?php foreach ($getJenis as $data) { ?>
                                                                <option value="<?=$data['id_jenis_ptk'] ?>"><?=$data['nama_jenis_ptk'] ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm">
                                                        <div class="form-group">
                                                            <label>Tanggal</label>
                                                            <input type="date" class="form-control" name="tgl" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm">
                                                        <button type="submit" class="btn btn-danger">Lihat Data</button>
                                                    </div>
                                                    <div class="col-sm text-right">
                                                        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalImport">
                                                            <i class="feather icon-upload"></i> Import Koreksi Absen Excel
                                                        </button>
                                                    </div>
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
                                                <div class="col-10">
                                                <h5>Tabel Data Koreksi Absensi Tanggal <?= formatTanggal($getTanggal) ?></h5>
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
                                                            <th>#</th>
                                                            <th>NIP</th>
                                                            <th>Nama Pegawai</th>
                                                            <th>Jam Masuk</th>
                                                            <th>Jam Pulang</th>
                                                            <th>Status Absen</th>
                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                       
                                                        $no=0;
                                                        foreach ($getPegawai as $data) {  
                                                            $id = $data['id_ptk'];
                                                            $stsabs = sts_absen($id,$getTanggal);
                                                            $jammasuk = jammasuk($id,$getTanggal);
                                                            $jampulang = jampulang($id,$getTanggal);
                                                        $no++;
                                                        ?>
                                                        <tr>
                                                            <td><?= $no ?></td>
                                                            <td><?= $data['nip'] ?></td>
                                                            <td><?= $data['nama_ptk'] ?></td>
                                                            <td><?= $jammasuk ?></td>
                                                            <td><?= $jampulang ?></td>
                                                            <td>
                                                                <?php 
                                                                if($stsabs=='Masuk'){
                                                                ?>
                                                                  <span class="badge badge-pill badge-success"><?= $stsabs ?></span>
                                                                <?php  
                                                                }elseif($stsabs=='Sakit' || $stsabs=='Izin'){
                                                                ?>
                                                                    <span class="badge badge-pill badge-info"><?= $stsabs ?></span>
                                                                <?php 
                                                                }elseif($stsabs=='Terlambat'){
                                                                ?>
                                                                        <span class="badge badge-pill badge-warning"><?= $stsabs ?></span>
                                                                <?php 
                                                                }else{
                                                                ?>   
                                                                    <span class="badge badge-pill badge-danger"><?= $stsabs ?></span>
                                                                <?php
                                                                }
                                                                ?>
                                                            </td>
                                                            <td>
                                                               <button class="btn btn-success btn-sm" type="submit" <?php if($stsabs=='Sakit' || $stsabs=='Izin' || (!empty($jammasuk) AND !empty($jampulang))){?> disabled <?php } ?> data-toggle="modal" data-target="#editmasuk<?=$id ?>" title="Edit Absen Masuk">
                                                                    <i class="feather icon-log-in"></i>
                                                                </button>
                                                                
                                                                <button class="btn btn-info btn-sm" type="submit" <?php if($stsabs == 'Masuk' || $stsabs == 'Terlambat' || $stsabs == 'Libur HB'){ echo ''; }else{ echo 'disabled'; } ?> data-toggle="modal" data-target="#editjam<?=$id ?>" title="Edit Jam Kehadiran">
                                                                    <i class="feather icon-clock"></i>
                                                                </button>
                                                                
                                                                <?php if($stsabs=='Alpha' || $stsabs=='Sakit' || $stsabs=='Izin' || $stsabs =='Libur HB'){?>
                                                                    <button class="btn btn-warning btn-sm" type="submit" data-toggle="modal" data-target="#edittidak<?=$id ?>" title="Edit Status Ketidakhadiran">
                                                                        <i class="feather icon-file-text"></i>
                                                                    </button>
                                                                <?php }else{ ?>
                                                                    <button class="btn btn-warning btn-sm" type="submit" disabled title="Edit Status Ketidakhadiran">
                                                                        <i class="feather icon-file-text"></i>
                                                                    </button>
                                                                <?php } ?>
                                                                
                                                                <button class="btn btn-dark btn-sm" type="submit" <?php if($stsabs =='Terlambat'){ }else{?> disabled <?php } ?> data-toggle="modal" data-target="#validasi<?=$id ?>" title="Validasi Terlambat">
                                                                    <i class="feather icon-check-circle"></i>
                                                                </button>
                                                                
                                                                <button class="btn btn-danger btn-sm" type="submit" <?php if(($stsabs =='Libur' || $stsabs =='Libur HB') AND !empty($jammasuk)){ }else{?> disabled <?php } ?> data-toggle="modal" data-target="#nonlibur<?=$id ?>" title="Validasi Libur Pengganti">
                                                                    <i class="feather icon-refresh-cw"></i>
                                                                </button>

                                                                <!-- Edit The Modal -->
                                                                <div class="modal fade" id="editmasuk<?=$id ?>">
                                                                <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                                
                                                                    <!-- Modal Header -->
                                                                    <div class="modal-header">
                                                                    <h4 class="modal-title">Edit Absen Masuk</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                    </div>
                                                                                    
                                                                    <!-- Modal body -->
                                                                    <form method="post" action="<?= base_url('Absensi/updatemasuk'); ?>">
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                                
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Nama</label>
                                                                                        <input type="text" class="form-control" readonly value="<?= $data['nama_ptk'] ?>" required>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Ubah Status Absen</label>
                                                                                        <select class="form-control" name="status" required>
                                                                                                <option>Pilih</option>
                                                                                                <?php if(empty($jammasuk) AND empty($jampulang)){?>
                                                                                                    <option value="0" <?php if(!empty($jammasuk)){?>disabled<?php } ?>>Masuk</option>
                                                                                                    <option value="1" <?php if(!empty($jampulang)){?>disabled<?php } ?>>Pulang</option>
                                                                                                <?php }elseif(empty($jammasuk)) {?>
                                                                                                    <option value="0" <?php if(!empty($jammasuk)){?>disabled<?php } ?>>Masuk</option>
                                                                                                    
                                                                                                <?php }else{?>
                                                                                                    <option value="1" <?php if(!empty($jampulang)){?>disabled<?php } ?>>Pulang</option>
                                                                                                <?php } ?>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Jam</label>
                                                                                        <input type="time" class="form-control" name="jam" required>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <input type="hidden" class="form-control" name="id" value="<?= $id ?>" required> 
                                                                            <input type="hidden" class="form-control" name="tgl" value="<?= $getTanggal ?>" required>
                                                                            <input type="hidden" class="form-control" name="jenis" value="<?= $Jenis ?>" required> 
                                                                            <input type="hidden" class="form-control" name="sts" value="<?= sts_absen($id,$getTanggal) ?>" required> 
                                                                            <input type="hidden" class="form-control" name="nomor_absensi" value="<?= $data['nomor_absensi'] ?>" required>  
                                                                            <button type="submit" class="btn btn-danger">Save</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                                </div>
                                                                </div>
                                                                
                                                                 <!-- Edit The Modal -->
                                                                 <div class="modal fade" id="editjam<?=$id ?>">
                                                                <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                                
                                                                    <!-- Modal Header -->
                                                                    <div class="modal-header">
                                                                    <h4 class="modal-title">Edit Jam Kehadiran</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                    </div>
                                                                                    
                                                                    <!-- Modal body -->
                                                                    <form method="post" action="<?= base_url('Absensi/updatejam'); ?>">
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                                
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Nama</label>
                                                                                        <input type="text" class="form-control" readonly value="<?= $data['nama_ptk'] ?>" required>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Ubah Status Absen</label>
                                                                                        <select class="form-control" name="status" required>
                                                                                            <option>Pilih</option>
                                                                                            <option value="0" <?php if(empty($jammasuk)){?>disabled<?php } ?>>Masuk</option>
                                                                                            <option value="1" <?php if(empty($jampulang)){?>disabled<?php } ?>>Pulang</option>
                                                                                            
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Jam</label>
                                                                                        <input type="time" class="form-control" name="jam" required>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <input type="hidden" class="form-control" name="id" value="<?= $id ?>" required> 
                                                                            <input type="hidden" class="form-control" name="tgl" value="<?= $getTanggal ?>" required>
                                                                            <input type="hidden" class="form-control" name="jenis" value="<?= $Jenis ?>" required> 
                                                                            <input type="hidden" class="form-control" name="sts" value="<?= sts_absen($id,$getTanggal) ?>" required> 
                                                                            <input type="hidden" class="form-control" name="nomor_absensi" value="<?= $data['nomor_absensi'] ?>" required>  
                                                                            <button type="submit" class="btn btn-danger">Save</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                                </div>
                                                                </div>

                                                                <!-- Edit The Modal -->
                                                              <div class="modal fade" id="edittidak<?=$id ?>">
                                                                <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                                
                                                                    <!-- Modal Header -->
                                                                    <div class="modal-header">
                                                                    <h4 class="modal-title">Edit Absen Tidak Masuk</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                    </div>
                                                                                    
                                                                    <!-- Modal body -->
                                                                    <form method="post" action="<?= base_url('Absensi/updatetidakmasuk'); ?>">
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                                
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Nama</label>
                                                                                        <input type="text" class="form-control" readonly value="<?= $data['nama_ptk'] ?>" required>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Ubah Status Absen</label>
                                                                                        <select class="form-control" name="sts" required>
                                                                                            <option>Pilih</option>
                                                                                            <option value="2">Sakit</option>
                                                                                            <option value="3">Izin</option>
                                                                                            <option value="4">Alpha</option>
                                                                                            <option value="5">Dinas</option>
                                                                                            <option value="6">Libur</option>
                                                                                            <option value="7">Ganti Libur</option>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Keterangan</label>
                                                                                        <input type="text" class="form-control" name="keterangan" required>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <input type="hidden" class="form-control" name="id" value="<?= $id ?>" required> 
                                                                            <input type="hidden" class="form-control" name="tgl" value="<?= $getTanggal ?>" required>
                                                                            <input type="hidden" class="form-control" name="jenis" value="<?= $Jenis ?>" required> 
                                                                            <input type="hidden" class="form-control" name="status" value="<?= sts_absen($id,$getTanggal) ?>" required>
                                                                            <input type="hidden" class="form-control" name="nomor_absensi" value="<?= $data['nomor_absensi'] ?>" required>   
                                                                            <button type="submit" class="btn btn-danger">Save</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                                </div>
                                                                </div>
                                                                
                                                                <!--Modal import koreksi absensi-->
                                                                <div class="modal fade" id="modalImport" tabindex="-1" role="dialog" aria-hidden="true">
                                                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h5 class="modal-title">Import Koreksi Absensi</h5>
                                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                    <span aria-hidden="true">&times;</span>
                                                                                </button>
                                                                            </div>
                                                                            <form action="<?= base_url('Absensi/importKoreksi'); ?>" method="post" enctype="multipart/form-data">
                                                                                <div class="modal-body">
                                                                                    <div class="form-group">
                                                                                        <label>Pilih File Excel (.xls / .xlsx)</label>
                                                                                        <input type="file" name="file_excel" class="form-control" accept=".xls,.xlsx" required>
                                                                                    </div>
                                                                                    <div class="alert alert-info">
                                                                                        <h6>Format Excel:</h6>
                                                                                        <p>Kolom A: NIP<br>Kolom B: Tanggal (YYYY-MM-DD)<br>Kolom C: Jam Masuk (HH:mm:ss)</p>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                                                    <button type="submit" class="btn btn-primary">Proses Import</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                
                                                                <!-- validasi The Modal -->
                                                                <div class="modal fade" id="validasi<?=$id?>">
                                                                    <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                                
                                                                    <!-- Modal Header -->
                                                                    <div class="modal-header">
                                                                    <h4 class="modal-title">Validasi Terlambat</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                    </div>
                                                                                    
                                                                    <!-- Modal body -->
                                                                    <form method="post" action="<?= base_url('Absensi/validasi'); ?>">
                                                                        <div class="modal-body">
                                                                            Apakah anda yakin ingin memvalidasi keterlambatan<br> <?=$data['nama_ptk'];?>?
                                                                            <input type="hidden" name="id" value="<?=$id;?>">
                                                                            <input type="hidden" class="form-control" name="tgl" value="<?= $getTanggal ?>" required>
                                                                            <input type="hidden" class="form-control" name="jenis" value="<?= $Jenis ?>" required> 
                                                                            <br>
                                                                            <br>
                                                                            <button type="submit" class="btn btn-danger">Proses Validasi</button>
                                                                        </div>
                                                                    </form>
                                                                    </div>
                                                                </div>
                                                                </div>

                                                                <!-- validasi nonlibur The Modal -->
                                                                <div class="modal fade" id="nonlibur<?=$id?>">
                                                                    <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                                
                                                                    <!-- Modal Header -->
                                                                    <div class="modal-header">
                                                                    <h4 class="modal-title">Validasi Libur Pengganti</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                    </div>
                                                                                    
                                                                    <!-- Modal body -->
                                                                    <form method="post" action="<?= base_url('Absensi/nonlibur'); ?>">
                                                                        <div class="modal-body">
                                                                            Apakah anda yakin ingin merubah status libur ke masuk<br>
                                                                            atas nama <?=$data['nama_ptk'];?> ? <br>
                                                                            Otomatis akan menambahkan jumlah jatah libur pengganti <br><br>
                                                                            Note : Status akan berubah masuk jika tetep ada jam masuk
                                                                            
                                                                            <input type="hidden" name="id" value="<?=$id;?>">
                                                                            <input type="hidden" class="form-control" name="tgl" value="<?= $getTanggal ?>" required>
                                                                            <input type="hidden" class="form-control" name="jenis" value="<?= $Jenis ?>" required> 
                                                                            <br>
                                                                            <br>
                                                                            <button type="submit" class="btn btn-danger">Proses Validasi</button>
                                                                        </div>
                                                                    </form>
                                                                    </div>
                                                                </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <?php } 
                                                        ?>
                                                    </tbody>
                                                </table>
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
    </div>

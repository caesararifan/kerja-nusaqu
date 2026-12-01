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
                                               
                                                <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>">Pengajuan Ijin</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- [ breadcrumb ] end -->
                            <!-- [ Main Content ] start -->
                            <div class="row">
                                <!-- [ static-layout ] start -->
                                <div class="col-sm-4">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-10">
                                                <h5>Pengajuan Ijin</h5>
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
                                        <form class="was-validated" method="post" action="<?= base_url('Pengajuanijin/add'); ?>" enctype="multipart/form-data">
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label>Tanggal Pengajuan izin</label>
                                                    <input type="date" class="form-control" value="<?=date('Y-m-d');?>" name="tgl" required>
                                                </div>
                                           
                                                <div class="form-group">
                                                    <label>Tanggal Mulai Izin</label>
                                                    <input type="date" class="form-control" name="tgl_mulai" required>
                                                </div>

                                                <div class="form-group">
                                                    <label>Tanggal Selesai Izin</label>
                                                    <input type="date" class="form-control" name="tgl_selesai" required>
                                                </div>
                                                <div class="form-group">
                                                    <label>Pilih Status</label>
                                                    <select class="form-control" name="sts_ijin" required>
                                                        <option value="" selected disabled>-- Pilih Status --</option>
                                                        <option value="2">Sakit</option>
                                                        <option value="3">Izin</option>
                                                        <option value="5">Dinas</option>
                                                        <option value="6">Libur</option>
                                                        <option value="7">Ganti Libur</option>
                                                    </select>
                                                    <div class="invalid-feedback">
                                                        Status wajib dipilih terlebih dahulu.
                                                    </div>
                                                </div>
                                            </div> 

                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label>Alasan</label>
                                                    <input type="text" class="form-control" name="alasan" required>
                                                </div>
                                                
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label>File Lampiran (pdf)</label>
                                                    <div class="custom-file">
                                                        <input type="file" name="file" class="custom-file-input" required>
                                                        <label class="custom-file-label">Pilih file...</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-danger">Save</button>
                                        </form>
                                        </div>
                                    </div>
                                   
                                </div>
                                <!-- [ static-layout ] end -->
                                <div class="col-sm-8">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-10">
                                                <h5>Daftar Pengajuan Ijin</h5>
                                                </div>
                                                
                                            </div>
                                      
                                        </div>
                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                          
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Tgl Entri</th>
                                                            <th>Periode Izin</th>

                                                            <th>Tanggal Approve</th>
                                                            <th>Status Izin</th>
                                                            <th>Alasan</th>
                                                            <th>File</th>
                                                            <th>Status Approve</th>
                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        $no=0;
                                                        foreach ($getIjin as $data) {  
                                                            $id = $data['id_ajuan'];
                                                        $no++;
                                                        ?>
                                                        <tr>
                                                            <td><?=$no;?></td>
                                                            <td><?= formatTanggal($data['tgl_pengajuan']); ?></td>

                                                            <td>
                                                                <?= formatTanggal($data['tgl_mulai']); ?>
                                                                <?php if ($data['tgl_mulai'] != $data['tgl_selesai']) : ?>
                                                                    s/d <?= formatTanggal($data['tgl_selesai']); ?>
                                                                <?php endif; ?>
                                                            </td>

                                                            <td>
                                                                <?php 
                                                                if($data['tgl_approve']=='0000-00-00'){
                                                                    echo "";
                                                                }else{
                                                                    echo formatTanggal($data['tgl_approve']);
                                                                }
                                                                ?>
                                                              
                                                            </td>
                                                            <td><?=stsizin($data['sts_ijin']);?></td>
                                                            <td><?=$data['alasan'];?></td>
                                                            <td>
                                                                <?php if(isset($data['file'])) { ?>
                                                                    <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#file<?=$id;?>"><i class="feather icon-eye"></i></button>
                                                                
                                                                    <!-- file The Modal -->
                                                                    <div class="modal fade" id="file<?=$id?>">
                                                                    <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                                                                        
                                                                        <!-- Modal Header -->
                                                                        <div class="modal-header">
                                                                        <h4 class="modal-title">File PDF</h4>
                                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                        </div>
                                                                                                                            
                                                                        <!-- Modal body -->                              
                                                                        <div class="modal-body">
                                                                            <embed src="<?=base_url()?>/file/<?= $data['file'] ?>" frameborder="0" width="100%" height="400px">
                                                                        </div>
                                                                                                        
                                                                    </div>
                                                                    </div>
                                                                    </div>
                                                                <?php }else{ ?>
                                                                    <button class="btn btn-danger btn-sm"><i class="feather icon-eye"></i></button>
                                                                <?php } ?>
                                                            </td>
                                                            <td>
                                                                <?php if($data['sts_ajuan']==1){ ?>
                                                                    <span class="badge badge-pill badge-info"><?= stsajuan($data['sts_ajuan']) ?></span>
                                                                <?php }elseif($data['sts_ajuan']==2){ ?>
                                                                    <span class="badge badge-pill badge-success"><?= stsajuan($data['sts_ajuan']) ?></span>
                                                                <?php }elseif($data['sts_ajuan']==3){ ?>
                                                                    <span class="badge badge-pill badge-danger"><?= stsajuan($data['sts_ajuan']) ?></span>
                                                                <?php } ?>
                                                            </td>
                                                            <td>
                                                                <button class="btn btn-warning btn-sm" <?php if($data['sts_ajuan']!=1){?>disabled<?php } ?> type="submit" data-toggle="modal" data-target="#edit<?=$id;?>"><i class="feather icon-edit-2"></i></button>
                                                                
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
                                                                    <form method="post" action="<?= base_url('Pengajuanijin/update'); ?>" enctype="multipart/form-data">
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                               
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Tanggal Pengajuan</label>
                                                                                        <input type="date" class="form-control" name="tgl" value="<?=$data['tgl_pengajuan']?>" required>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Tanggal Mulai Izin</label>
                                                                                        <input type="date" class="form-control" name="tgl_mulai"
                                                                                            value="<?= $data['tgl_mulai']; ?>" required>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Tanggal Selesai Izin</label>
                                                                                        <input type="date" class="form-control" name="tgl_selesai"
                                                                                            value="<?= $data['tgl_selesai']; ?>" required>
                                                                                    </div>
                                                                                </div>
                                                                                
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Pilih Status</label>
                                                                                        <select class="form-control" name="sts_ijin" required>
                                                                                            <option value="" disabled>-- Pilih Status --</option>
                                                                                            <option value="2" <?= ($data['sts_ijin']==2 ? 'selected' : ''); ?>>Sakit</option>
                                                                                            <option value="3" <?= ($data['sts_ijin']==3 ? 'selected' : ''); ?>>Izin</option>
                                                                                            <option value="5" <?= ($data['sts_ijin']==5 ? 'selected' : ''); ?>>Dinas</option>
                                                                                            <option value="6" <?= ($data['sts_ijin']==6 ? 'selected' : ''); ?>>Libur</option>
                                                                                            <option value="7" <?= ($data['sts_ijin']==7 ? 'selected' : ''); ?>>Ganti Libur</option>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                                
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Alasan</label>
                                                                                        <input type="text" class="form-control" name="alasan"
                                                                                            value="<?= $data['alasan']; ?>" required>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>File (kosongi jika tidak ada perubahan)</label>
                                                                                        <input type="file" class="form-control" name="file">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <input type="hidden" class="form-control" name="id" value="<?=$id;?>" required>   
                                                                            <button type="submit" class="btn btn-danger">Save</button>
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

                            </div>
                            <!-- [ Main Content ] end -->
                           
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

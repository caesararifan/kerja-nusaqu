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
                           
                            
          <div class="row"> 
            <div class="col-sm-4">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Pengajuan Libur Pengganti</h4>
                    <form class="was-validated" class="forms-sample" action="<?= base_url('Pengajuanlibur/add'); ?>" method="post">
                    <div class="form-group">
                      <label>Sisa Libur</label>
                      <input type="number" value="<?= $Sisa ?>" class="form-control" disabled>
                      <input type="hidden" value="<?= $Sisa ?>" name="sisa" class="form-control">
                    </div>
                    <div class="form-group">
                      <label>Total Libur di ambil</label>
                      <input type="number" value="<?= totallibur($Id_ptk, date('Y'))?>" class="form-control" disabled>
                    </div>
                    <div class="form-group">
                      <label>Tanggal Libur Awal</label>
                      <input type="date" name="tgl" class="form-control" required>
                    </div>
                    <div class="form-group">
                      <label>Tanggal Libur Akhir</label>
                      <input type="date" name="tgl_akhir" class="form-control" required>
                    </div>
                    <div class="form-group">
                      <label>Alasan</label>
                      <input type="text" name="alasan" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-danger" <?php if($Sisa==0){?>disabled <?php } ?>>Save</button>
                    </form>
                  </div>
                </div>
              </div>
              
              <div class="col-lg-8">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Tabel History Libur Pengganti <?= date('Y') ?></h4>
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
                  <div class="card-body table-border-style">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                        <thead>
                          <tr>
                            <th>No</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Tanggal Mulai Libur</th>
                            <th>Tanggal Akhir Libur</th>
                            <th>Jumlah Libur</th>
                            <th>Keterangan</th>
                            <th>Approve ManLine</th>
                            <th>Approve HRD</th>
                            <th>Aksi</th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php
                        $no=0;
                          foreach ($getAjuanlibur as $data) { 
                          $id= $data['id_libur'];
                          $no++;
    
                        ?>
                          <tr>
                            <td><?=$no;?></td>
                            <td><?=formatTanggal($data['tgl_entri']);?></td>
                            <td><?=formatTanggal($data['tgl_libur']);?></td>
                            <td><?=formatTanggal($data['tgl_akhirlibur']);?></td>
                            <td><?=$data['jml_libur'];?> hari</td>
                            <td><?=$data['alasan'];?></td>
                            <td>
                              <?php if($data['sts_approve_manajer']==2){ ?>
                                  <span class="badge badge-pill badge-success"><?= sts_cuti($data['sts_approve_manajer']) ?></span>
                              <?php }elseif($data['sts_approve_manajer']==1){ ?>
                                  <span class="badge badge-pill badge-warning"><?= sts_cuti($data['sts_approve_manajer']) ?></span>
                              <?php }else{ ?>
                                  <span class="badge badge-pill badge-danger"><?= sts_cuti($data['sts_approve_manajer']) ?></span>
                              <?php } ?>
                            </td>
                            <td>
                            <?php if($data['sts_approve_manajer']==3){ ?>
                              <span class="badge badge-pill badge-danger">Reject</span>
                            <?php }else{ 

                              if($data['sts_approve']==2){ ?>
                                  <span class="badge badge-pill badge-success"><?= sts_cuti($data['sts_approve']) ?></span>
                              <?php }elseif($data['sts_approve']==1){ ?>
                                  <span class="badge badge-pill badge-warning"><?= sts_cuti($data['sts_approve']) ?></span>
                              <?php }else{ ?>
                                  <span class="badge badge-pill badge-danger"><?= sts_cuti($data['sts_approve']) ?></span>
                              <?php } 
                              }
                              ?>
                            </td>
                            <td>
                              <?php 
                              if($data['sts_approve']==1 AND $data['sts_approve_manajer']==1 ){
                              ?>
                                <button class="btn btn-warning btn-sm" type="submit" data-toggle="modal" data-target="#edit<?=$id;?>"><i class="feather icon-edit-2"></i></button>
                                <button class="btn btn-danger btn-sm" type="submit" data-toggle="modal" data-target="#delete<?=$id;?>"><i class="feather icon-trash"></i></button>
                              <?php 
                              }
                              ?>
                                  <!-- edit Data The Modal -->
                                  <div class="modal fade" id="edit<?=$id;?>">
                                      <div class="modal-dialog">
                                        <div class="modal-content">
                                                                                          
                                        <!-- Modal Header -->
                                        <div class="modal-header">
                                        <h4 class="modal-title">Edit Data</h4>
                                          <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        </div>
                                                                                              
                                        <!-- Modal body -->
                                        <form method="post" action="<?= base_url('Pengajuanlibur/update'); ?>">
                                        <div class="modal-body">
                                          <label>Tanggal Libur</label>                                                   
                                          <input type="date" name="tgl" value="<?=$data['tgl_libur'];?>" class="form-control">
                                          <br>        
                                          <label>Alasan</label>                                                   
                                          <input type="text" name="alasan" value="<?=$data['alasan'];?>" class="form-control">
                                          <br>      
                                           
                                          <input type="hidden" name="id" value="<?=$id;?>">
                                        <button type="submit" class="btn btn-primary">Save</button>
                                        </div>
                                        </form>
                                                                                          
                                        </div>
                                      </div>
                                  </div>
  
  
                                   
                              <!-- delete The Modal -->
                              <div class="modal fade" id="delete<?=$id;?>">
                                  <div class="modal-dialog">
                                    <div class="modal-content">
                                                
                                    <!-- Modal Header -->
                                    <div class="modal-header">
                                    <h4 class="modal-title">Hapus Data</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                                  
                                    <!-- Modal body -->
                                    <form method="post" action="<?= base_url('Pengajuanlibur/hapus'); ?>">
                                    <div class="modal-body">
                                    Apakah anda yakin ingin menghapus Data libur?
                                    <input type="hidden" name="id" value="<?=$id;?>">
                                   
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
                          <?php 
                            }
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
          <!-- content-wrapper ends -->

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
           
              <div class="col-lg-12">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Tabel Pengajuan Cuti <?= date('Y') ?></h4>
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
                            <th>Nama Pegawai</th>
                            <th>Sisa Cuti Tahunan</th>
                            <th>Jml Ajuan</th>
                            <th>Jenis Cuti</th>
                            <th>Tanggal Awal Cuti</th>
                            <th>Tanggal Akhir Cuti</th>
                            <th>Alasan</th>
                            <th>Foto</th>
                            <th>Approve Line</th>
                            <th>Status Approve</th>
                            <th>Approve</th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php
                        $no=0;
                          foreach ($getCuti as $data) { 
                          $id= $data['id_cuti'];
                          $no++;
    
                        ?>
                          <tr>
                            <td><?=$no;?></td>
                            <td><?=$data['nama_ptk'];?></td>
                            <td><?=sisacuti($data['id_ptk'],date('Y'));?> hari</td>
                            <td><?=$data['jml_cuti'];?> hari</td>
                            <td><?=$data['nm_cuti'];?></td>
                            <td><?=formatTanggal($data['tgl_cuti']);?></td>
                            <td><?=formatTanggal($data['tgl_akhircuti']);?></td>
                            <td><?=$data['alasan'];?></td>
                            <td>
                              <?php if(empty($data['foto'])){?>
                                <img class="img-thumbnail" src="<?=base_url()?>/image/pegawai/noimage.png" width="50">
                              <?php }else{ ?>
                                <a href="<?=base_url()?>/image/cuti/<?=$data['foto'];?>" data-lightbox="photos">
                                  <button type="button" class="btn btn-success btn-rounded btn-icon"><i class="feather icon-eye"></i></button>
                                </a>
                              <?php } ?>
                            </td> 
                            <td>
                              <?php 
                              if(empty($data['tgl_approve_line'])){ 
                                echo "";  
                              
                              }else{ ?>
                                <?=date('d-m-Y H:i:s', strtotime($data['tgl_approve_line']));?>
                              <?php }
                              ?>
                              
                            </td>
                            <td>
                              <?php if($data['sts_approve']==2){ ?>
                                  <span class="badge badge-pill badge-success"><?= sts_cuti($data['sts_approve']) ?></span>
                              <?php }elseif($data['sts_approve']==1){ ?>
                                  <span class="badge badge-pill badge-warning"><?= sts_cuti($data['sts_approve']) ?></span>
                              <?php }else{ ?>
                                  <span class="badge badge-pill badge-danger"><?= sts_cuti($data['sts_approve']) ?></span>
                              <?php } ?>
                            </td>
                            <td>
                             
                                <button class="btn btn-success btn-sm" type="submit" data-toggle="modal" data-target="#approve<?=$id;?>"><i class="feather icon-check-circle"></i></button>
                                <button class="btn btn-danger btn-sm" type="submit" data-toggle="modal" data-target="#reject<?=$id;?>"><i class="feather icon-trash"></i></button>
                           
                              <!-- approve The Modal -->
                              <div class="modal fade" id="approve<?=$id;?>">
                                  <div class="modal-dialog">
                                    <div class="modal-content">
                                                
                                    <!-- Modal Header -->
                                    <div class="modal-header">
                                    <h4 class="modal-title">Approve</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                                   
                                    <!-- Modal body -->
                                    <form method="post" action="<?= base_url('Cuti/prosesapprove'); ?>">
                                    <div class="modal-body">
                                    Apakah anda yakin ingin menyetujui pengajuan cuti <?=$data['nama_ptk'];?> ?
                                    <input type="hidden" name="id" value="<?=$id;?>">
                                    <input type="hidden" name="id_ptk" value="<?=$data['id_ptk'];?>">
                                    <input type="hidden" name="hp" value="<?=$data['no_hp'];?>">
                                    <input type="hidden" name="nm" value="<?=$data['nama_ptk'];?>">
                                    <input type="hidden" name="tgl1" value="<?=formatTanggal($data['tgl_cuti']);?>">
                                    <input type="hidden" name="tgl2" value="<?=formatTanggal($data['tgl_akhircuti']);?>">
                                    <br>
                                    <br>
                                    <button type="submit" class="btn btn-danger">Approve</button>
                                    </div>
                                    </form>
                                    </div>
                                  </div>
                              </div>

                              <!-- reject The Modal -->
                              <div class="modal fade" id="reject<?=$id;?>">
                                  <div class="modal-dialog">
                                    <div class="modal-content">
                                                
                                    <!-- Modal Header -->
                                    <div class="modal-header">
                                    <h4 class="modal-title">Reject</h4>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                                  
                                    <!-- Modal body -->
                                    <form method="post" action="<?= base_url('Cuti/prosesreject'); ?>">
                                    <div class="modal-body">
                                    Apakah anda yakin ingin menolak pengajuan cuti ?
                                    <input type="hidden" name="id" value="<?=$id;?>">
                                   
                                    <br>
                                    <br>
                                    <button type="submit" class="btn btn-danger">Reject</button>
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


          <div class="row"> 
           
              <div class="col-lg-12">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Tabel Pengajuan Cuti Disetujui Bulan <?= bulan(date('m')) ?> <?= date('Y') ?></h4>
                 
                  <div class="card-body table-border-style">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                        <thead>
                          <tr>
                            <th>No</th>
                            <th>Nama Pegawai</th>
                            <th>Jml Ajuan</th>
                            <th>Jenis Cuti</th>
                            <th>Tanggal Awal Cuti</th>
                            <th>Tanggal Akhir Cuti</th>
                            <th>Alasan</th>
                            <th>Approve Line</th>
                            <th>Status Approve</th>
                        
                          </tr>
                        </thead>
                        <tbody>
                        <?php
                        $no=0;
                          foreach ($getCutiapprove as $data) { 
                          $id= $data['id_cuti'];
                          $no++;
    
                        ?>
                          <tr>
                            <td><?=$no;?></td>
                            <td><?=$data['nama_ptk'];?></td>
                            <td><?=$data['jml_cuti'];?> hari</td>
                            <td><?=$data['nm_cuti'];?></td>
                            <td><?=formatTanggal($data['tgl_cuti']);?></td>
                            <td><?=formatTanggal($data['tgl_akhircuti']);?></td>
                            <td><?=$data['alasan'];?></td>
                            <td>
                              <?php 
                              if(empty($data['tgl_approve_line'])){ 
                                echo "";  
                              
                              }else{ ?>
                                <?=date('d-m-Y H:i:s', strtotime($data['tgl_approve_line']));?>
                              <?php }
                              ?>
                             
                            <td>
                              <?php if($data['sts_approve']==2){ ?>
                                  <span class="badge badge-pill badge-success"><?= sts_cuti($data['sts_approve']) ?></span>
                              <?php }elseif($data['sts_approve']==1){ ?>
                                  <span class="badge badge-pill badge-warning"><?= sts_cuti($data['sts_approve']) ?></span>
                              <?php }else{ ?>
                                  <span class="badge badge-pill badge-danger"><?= sts_cuti($data['sts_approve']) ?></span>
                              <?php } ?>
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


          <div class="row"> 
           
              <div class="col-lg-12">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Tabel Pengajuan Cuti Ditolak Bulan <?= bulan(date('m')) ?> <?= date('Y') ?></h4>
                 
                  <div class="card-body table-border-style">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                        <thead>
                          <tr>
                            <th>No</th>
                            <th>Nama Pegawai</th>
                            <th>Jml Ajuan</th>
                            <th>Jenis Cuti</th>
                            <th>Tanggal Awal Cuti</th>
                            <th>Tanggal Akhir Cuti</th>
                            <th>Alasan</th>
                            <th>Approve Line</th>
                            <th>Status Approve</th>
                        
                          </tr>
                        </thead>
                        <tbody>
                        <?php
                        $no=0;
                          foreach ($getCutireject as $data) { 
                          $id= $data['id_cuti'];
                          $no++;
    
                        ?>
                          <tr>
                            <td><?=$no;?></td>
                            <td><?=$data['nama_ptk'];?></td>
                            <td><?=$data['jml_cuti'];?> hari</td>
                            <td><?=$data['nm_cuti'];?></td>
                            <td><?=formatTanggal($data['tgl_cuti']);?></td>
                            <td><?=formatTanggal($data['tgl_akhircuti']);?></td>
                            <td><?=$data['alasan'];?></td>
                            <td>
                              <?php 
                              if(empty($data['tgl_approve_line'])){ 
                                echo "";  
                              
                              }else{ ?>
                                <?=date('d-m-Y H:i:s', strtotime($data['tgl_approve_line']));?>
                              <?php }
                              ?>
                            </td>
                            <td>
                              <?php if($data['sts_approve']==2){ ?>
                                  <span class="badge badge-pill badge-success"><?= sts_cuti($data['sts_approve']) ?></span>
                              <?php }elseif($data['sts_approve']==1){ ?>
                                  <span class="badge badge-pill badge-warning"><?= sts_cuti($data['sts_approve']) ?></span>
                              <?php }else{ ?>
                                  <span class="badge badge-pill badge-danger"><?= sts_cuti($data['sts_approve']) ?></span>
                              <?php } ?>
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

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
                                               
                                                <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>">Pengajuan Kasbon</a></li>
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
                                                <h5>Pengajuan Kasbon</h5>
                                                </div>
                                                
                                            </div>
                                            
                                      
                                        </div>
                                        <div class="card-body table-border-style">
                                        <form class="was-validated" method="post" action="<?= base_url('Pengajuankasbon/add'); ?>" enctype="multipart/form-data">
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label>Nominal Kasbon</label>
                                                    <input type="text" id="rupiah" class="form-control" name="nominal" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label>Usulan Tenor (Maks 36 kali)</label>
                                                    <input type="number" class="form-control" name="tenor" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label>Maks. Nominal Bulanan</label>
                                                    <input type="text" id="bulanan" class="form-control" name="bulanan" required>
                                                </div>
                                            </div> 
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label>Keterangan</label>
                                                    <input type="text" class="form-control" name="keterangan" required>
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
                                                <h5>Daftar Pengajuan Kasbon</h5>
                                                </div>
                                                
                                            </div>
                                      
                                        </div>
                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                          
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Tanggal Pengajuan</th>
                                                            <th>Nominal</th>
                                                            <th>Usulan Tenor</th>
                                                            <th>Maks. Bulanan</th>
                                                            <th>Tanggal Approve</th>
                                                            <th>Status</th>
                                                            <th>Keterangan</th>
                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        $no=0;
                                                        foreach ($getKasbon as $data) {  
                                                            $id = $data['id_kasbon'];
                                                        $no++;
                                                        ?>
                                                        <tr>
                                                            <td><?=$no;?></td>
                                                            <td><?=formatTanggal($data['tgl_kasbon']);?></td>
                                                            <td><?=rupiah($data['nominal']);?></td>
                                                            <td><?=$data['usulan_tenor'];?></td>
                                                            <td><?=rupiah($data['bulanan']);?></td>
                                                            <td>
                                                                <?php 
                                                                if($data['tgl_approve']==NULL){
                                                                    echo "";
                                                                }else{
                                                                    echo formatTanggal($data['tgl_approve']);
                                                                }
                                                                ?>
                                                              
                                                            </td>
                                                            
                                                            <td>
                                                                <?php if($data['sts_kasbon']==1){ ?>
                                                                    <span class="badge badge-pill badge-info"><?= stsajuan($data['sts_kasbon']) ?></span>
                                                                <?php }elseif($data['sts_kasbon']==2){ ?>
                                                                    <span class="badge badge-pill badge-success"><?= stsajuan($data['sts_kasbon']) ?></span>
                                                                <?php }elseif($data['sts_kasbon']==3){ ?>
                                                                    <span class="badge badge-pill badge-danger"><?= stsajuan($data['sts_kasbon']) ?></span>
                                                                <?php } ?>
                                                            </td>
                                                            
                                                            <td><?=$data['keterangan'];?></td>
                                                            <td>
                                                                <button class="btn btn-warning btn-sm" <?php if($data['sts_kasbon']!=1){?>disabled<?php } ?> type="submit" data-toggle="modal" data-target="#edit<?=$id;?>"><i class="feather icon-edit-2"></i></button>
                                                                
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
                                                                    <form method="post" class="was-validated" action="<?= base_url('Pengajuankasbon/update'); ?>" enctype="multipart/form-data">
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                               
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Nominal Kasbon</label>
                                                                                        <input type="number" class="form-control" name="nominal" value="<?=$data['nominal']?>" required>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Usulan Tenor (Maks 36 Kali)</label>
                                                                                        <input type="number" class="form-control" max="36" name="tenor" value="<?=$data['usulan_tenor']?>" required>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Nominal Bulanan</label>
                                                                                        <input type="number" class="form-control" name="bulanan" value="<?=$data['bulanan']?>" required>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Keterangan</label>
                                                                                        <input type="text" class="form-control" name="keterangan" value="<?=$data['keterangan']?>" required>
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

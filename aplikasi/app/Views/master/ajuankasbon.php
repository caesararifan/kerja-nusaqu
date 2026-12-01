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
                                                <li class="breadcrumb-item"><a href="#!">Kasbon</a></li>
                                                <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>">Pengajuan</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- [ breadcrumb ] end -->
                            <!-- [ Main Content ] start -->
                            <div class="row">
                               
                                <div class="col-sm-12">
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
                                                            <th>Nama Pegawai</th>
                                                            <th>Nominal Kasbon</th>
                                                            <th>Usulan Tenor</th>
                                                            <th>Usulan Bulanan</th>
                                                            <th>Keterangan</th>
                                                            <th>Status</th>
                                                            <th>Approve</th>
                                                            <th>Ditolak</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        $no=0;
                                                        foreach ($getKasbon as $data) {  
                                                        $id =$data['id_kasbon'];  
                                                        $no++;
                                                       
                                                        ?>
                                                        <tr>
                                                            <td><?=$no;?></td>
                                                            <td><?=formatTanggal($data['tgl_kasbon']);?></td>
                                                            <td><?= $data['nama_ptk'] ?></td>
                                                            <td><?= rupiah($data['nominal']) ?></td>
                                                            <td><?= $data['usulan_tenor'] ?></td>
                                                            <td><?= rupiah($data['bulanan']) ?></td>
                                                            <td><?=$data['keterangan'];?></td>
                                                            <td>
                                                                <?php if($data['sts_kasbon']==1){ ?>
                                                                    <span class="badge badge-pill badge-info"><?= stsajuan($data['sts_kasbon']) ?></span>
                                                                <?php }elseif($data['sts_kasbon']==2){ ?>
                                                                    <span class="badge badge-pill badge-success"><?= stsajuan($data['sts_kasbon']) ?></span>
                                                                <?php }elseif($data['sts_kasbon']==3){ ?>
                                                                    <span class="badge badge-pill badge-danger"><?= stsajuan($data['sts_kasbon']) ?></span>
                                                                <?php } ?>
                                                            </td>
                                                            <td>
                                                                
                                                                <button class="btn btn-success btn-sm" type="submit" data-toggle="modal" data-target="#approve<?=$id;?>"><i class="feather icon-check-square"></i></button>

                                                                <!-- approve The Modal -->
                                                                <div class="modal fade" id="approve<?=$id;?>">
                                                                    <div class="modal-dialog">
                                                                        <div class="modal-content">
                                                                                    
                                                                        <!-- Modal Header -->
                                                                        <div class="modal-header">
                                                                        <h4 class="modal-title">Approve Kasbon</h4>
                                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                        </div>
                                                                                    
                                                                        <!-- Modal body -->
                                                                        <form method="post" class="was-validated" action="<?= base_url('Kasbon/approve'); ?>">
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Nominal Kasbon Disetujui</label>
                                                                                        <input type="number" class="form-control" name="nominal" value="<?=$data['nominal']?>" required>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Tenor Disetujui (Maks. 36)</label>
                                                                                        <input type="number" class="form-control" name="tenor" value="<?=$data['usulan_tenor']?>" required>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Angsuran Bulanan</label>
                                                                                        <input type="number" class="form-control" name="bulanan" value="<?=$data['bulanan']?>" required>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        Dengan ini kami menuyetujui untuk memproses pengajuan kasbon.
                                                                                    </div>
                                                                                </div>
                                                                                
                                                                                <input type="hidden" class="form-control" name="id" value="<?=$id;?>" required>    
                                                                                <input type="hidden" class="form-control" name="id_ptk" value="<?=$data['id_ptk'];?>" required>   
                                                                            </div>
                                                                                
                                                                            <button type="submit" class="btn btn-danger">Approve</button>
                                                                            
                                                                            </div>
                                                                    </form>
                                                                </div>
                                                                </div>
                                                                </div>
                                                            </td>
                                                            <td align="center">
                                                               
                                                                <form method="post" action="<?= base_url('Kasbon/reject'); ?>">
                                                                    <input type="hidden" class="form-control" name="id" value="<?=$id;?>" required>   
                                                                    <button class="btn btn-danger btn-sm" type="submit"><i class="feather icon-x-square"></i></button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                        <?php } ?>
                                                        
                                                    </footer>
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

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
                                                <li class="breadcrumb-item"><a href="#!">Lembur</a></li>
                                                <li class="breadcrumb-item"><a href="<?= base_url('User'); ?>"><?=$nav;?></a></li>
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
                                                <h5>Daftar Pengajuan Lembur</h5>
                                                </div>
                                                
                                            </div>
                                      
                                        </div>
                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                                <form method="post" action="<?= base_url('Pengajuanlembur/approve'); ?>">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Tanggal Pengajuan</th>
                                                            <th>Nama Pegawai</th>
                                                            <th>Jenis Kerja</th>
                                                            <th>Jam Pengajuan</th>
                                                            <th>Alasan</th>
                                                            <th>Status</th>
                                                            <th>Approve Line</th>
                                                            <th>Approve</th>
                                                            <th>Ditolak</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        $no=0;
                                                        foreach ($getLembur as $data) {  
                                                        $id =$data['id_ajuan'];  
                                                        $no++;
                                                       
                                                        ?>
                                                        <tr>
                                                            <td><?=$no;?></td>
                                                            <td><?=formatTanggal($data['tgl_pengajuan']);?></td>
                                                            <td><?= $data['nama_ptk'] ?></td>
                                                            <td><?= $data['nama_jenis_ptk'] ?></td>
                                                            <td><?=$data['jam1'];?> - <?=$data['jam2'];?></td>
                                                            <td><?=$data['alasan'];?></td>
                                                            <td>
                                                                <?php if($data['sts_ajuan']==1){ ?>
                                                                    <span class="badge badge-pill badge-info"><?= stsajuan($data['sts_ajuan']) ?></span>
                                                                <?php }elseif($data['sts_ajuan']==2){ ?>
                                                                    <span class="badge badge-pill badge-success"><?= stsajuan($data['sts_ajuan']) ?></span>
                                                                <?php }elseif($data['sts_ajuan']==3){ ?>
                                                                    <span class="badge badge-pill badge-danger"><?= stsajuan($data['sts_ajuan']) ?></span>
                                                                <?php } ?>
                                                            </td>
                                                            <td><?= !empty($data['tgl_approve_line']) ? date('d-m-Y H:i:s', strtotime($data['tgl_approve_line'])) : ''; ?>
</td>
                                                            <td align="center">
                                                                <form method="post" action="<?= base_url('Pengajuanlembur/approve'); ?>">
                                                                    <input type="hidden" class="form-control" name="id" value="<?=$id;?>" required>   
                                                                    <input type="hidden" class="form-control" name="sts" value="2" required> 
                                                                    <button class="btn btn-success btn-sm" type="submit" ><i class="feather icon-check-square"></i></button>
                                                                </form>

                                                            </td>
                                                            <td align="center">
                                                               
                                                                <form method="post" action="<?= base_url('Pengajuanlembur/reject'); ?>">
                                                                    <input type="hidden" class="form-control" name="id" value="<?=$id;?>" required>   
                                                                    <input type="hidden" class="form-control" name="sts" value="3" required>
                                                                    <button class="btn btn-danger btn-sm" type="submit"><i class="feather icon-x-square"></i></button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                        <?php } ?>
                                                        
                                                    </footer>
                                                    </tbody>
                                                </table>
                                                </form>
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

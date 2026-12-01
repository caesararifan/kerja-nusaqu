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
                                                <div class="col-6">
                                                <h5>Filter Data</h5>
                                                </div>
                                                
                                            </div>
                                            
                                        </div>
                                        <form method="post" action="<?= base_url('Lembur/report'); ?>">
                                        <div class="card-body table-border-style">
                                            <div class="row">
                                                <div class="col-3">
                                                    Dari <input type="date" class="form-control" name="tgl1" required>
                                                </div>
                                                <div class="col-3">
                                                   Sampai <input type="date" class="form-control" name="tgl2" required>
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
                                                <div class="col-10">
                                                <h5>Tabel Data Lembur Tanggal <?=formatTanggal($getTanggal1);?> s/d <?=formatTanggal($getTanggal2);?></h5>
                                                </div>
                                               
                                            </div>
                                        
                                        </div>
                                        <form method="post" action="<?= base_url('Lembur/add'); ?>">
                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                                <table id="example2" class="table table-striped table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Nama Pegawai</th>
                                                            <th>Tanggal Lembur</th>
                                                            <th>Tanggal Approve</th>
                                                            <th>Jam Ajuan</th>
                                                            <th>Jam Absen Lembur</th>
                                                            <th>Total Jam</th>
                                                            <th>Alasan</th>
                                                            <th>Status</th>
                                                            <th>History Approve</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                       <?php 
                                                        $no=0;
                                                        foreach ($getLembur as $data) {
                                                        $no++;
                                                        $id = $data['id_ajuan'];
                                                       ?>
                                                        <tr>
                                                            <td><?= $no ?></td>
                                                            <td><?= $data['nama_ptk'] ?></td>
                                                            <td><?=formatTanggal($data['tgl_pengajuan']);?></td>
                                                            <td>
                                                                <?php 
                                                                if($data['tgl_approve']=='0000-00-00'){
                                                                    echo "";
                                                                }else{
                                                                    echo date('d-m-Y H:i:s', strtotime($data['tgl_approve']));
                                                                }
                                                                ?>
                                                             
                                                            </td>
                                                            <td><?=$data['jam1'];?> - <?=$data['jam2'];?></td>
                                                            <td>
                                                                <?php 
                                                                //data shift
                                                                $db = \Config\Database::connect();
                                                                $id_ptk = $data['id_ptk'];
                                                                $id_shift = stsshift($id_ptk);
                                                                if($id_shift==1){
                                                                    $query = $db->query("SELECT jam_pulang FROM t_anggota_shift JOIN r_shift ON r_shift.id_shift = t_anggota_shift.id_shift where id_ptk='$id_ptk'");
                                                                    $row = $query->getRow();
                                                                    $jp = $row->jam_pulang;
                                                                }else{
                                                                    $hari = hari_ini();
                                                                    $query = $db->query("SELECT jampulang FROM r_hari where nm_hari='$hari'");
                                                                    $row = $query->getRow();
                                                                    $jp = $row->jampulang;
                                                                }
                                                                $jamabsenpulang = jampulang($id_ptk,$data['tgl_pengajuan']);
                                                                ?> 
                                                                 <?=$jp;?> - <?=$jamabsenpulang;?>
                                                            </td>
                                                            <td>
                                                                <?php 
                                                                $selisih = strtotime($jamabsenpulang) - strtotime($jp);
                                                                $jam    =floor($selisih / (60 * 60));
                                                               
                                                                echo $jam;
                                                                ?> jam
                                                            </td>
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
                                                            <td>
                                                                <button class="btn btn-success btn-sm" type="button" data-toggle="modal" data-target="#history<?=$id;?>"><i class="feather icon-aperture"></i></button>
                                                                
                                                                <!-- approve The Modal -->
                                                                <div class="modal fade" id="history<?=$id;?>">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                                
                                                                    <!-- Modal Header -->
                                                                    <div class="modal-header">
                                                                    <h4 class="modal-title">History Approve Lembur</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                    </div>
                                                                                
                                                                    <!-- Modal body -->
                                                                
                                                                    <div class="modal-body">
                                                                        <div class="table-responsive">
                                                                            <table class="table table-striped table-hover">
                                                                                <tr>
                                                                                    <td>
                                                                                        <b>
                                                                                        <?php if($data['sts_ajuan']==2){?>
                                                                                            Disetujui
                                                                                        <?php }elseif($data['sts_ajuan']==3){?>
                                                                                            Ditolak
                                                                                        <?php } ?>
                                                                                        </b>
                                                                                        <br>
                                                                                        <?=date('d-m-Y H:i:s', strtotime($data['tgl_approve']));?>
                                                                                        
                                                                                    </td>
                                                                                    <td>
                                                                                        Dengan<br>
                                                                                        <b><?= $data['nama'] ?></b><br>
                                                                                        <i>Approved By HR Administrator</i>
                                                                                    </td>
                                                                                </tr>
                                                                                
                                                                                <tr>
                                                                                    <td>
                                                                                        <b>
                                                                                        <?php if($data['sts_approve_manajer']==2){?>
                                                                                            Disetujui
                                                                                        <?php }elseif($data['sts_approve_manajer']==3){?>
                                                                                            Ditolak
                                                                                        <?php } ?>
                                                                                        </b>
                                                                                        <br>
                                                                                        <?=date('d-m-Y H:i:s', strtotime($data['tgl_approve_line']));?>
                                                                                        
                                                                                    </td>
                                                                                    <td>
                                                                                        Dengan<br>
                                                                                        <b><?= nmpegawai($data['id_user_line']) ?></b><br>
                                                                                        <i>Approved as Line Manager</i>
                                                                                    </td>
                                                                                </tr>
                                                                            </table>
                                                                        </div>

                                                                    </div>
                                                                
                                                                    </div>
                                                                </div>
                                                                </div>
                                                            </td>
                                                        </tr>    
                                                       <?php 
                                                        } ?>

                                                    </tbody>
                                                   
                                                </table>
                                            </div>
                                        </div>
                                        </form>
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

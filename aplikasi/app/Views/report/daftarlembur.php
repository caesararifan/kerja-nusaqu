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
                                                <h5>Daftar Lembur</h5>
                                                </div>
                                                
                                            </div>
                                      
                                        </div>
                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                          
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Tanggal Lembur</th>
                                                            <th>Tanggal Approve</th>
                                                            <th>Jam Lembur</th>
                                                            <th>Total Jam Lembur</th>
                                                            <th>Alasan</th>
                                                            <th>Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        $no=0;
                                                        foreach ($getLembur as $data) {  
                                                          
                                                        $no++;
                                                        $id =session()->get('id_user');
                                                       
                                                        ?>
                                                        <tr>
                                                            <td><?=$no;?></td>
                                                            <td><?=formatTanggal($data['tgl_pengajuan']);?></td>
                                                            <td>
                                                                <?php 
                                                                if($data['tgl_approve']=='0000-00-00'){
                                                                    echo "";
                                                                }else{
                                                                    echo formatTanggal($data['tgl_approve']);
                                                                }
                                                                ?>
                                                              
                                                            </td>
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

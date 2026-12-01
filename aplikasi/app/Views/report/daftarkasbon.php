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
                                                            <th>Tanggal Approve HRD</th>
                                                            <th>Tanggal Approve Line</th>
                                                            <th>Status HRD</th>
                                                            <th>Status Man.Line</th>
                                                            <th>Keterangan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        $no=0;
                                                        foreach ($getKasbon as $data) { 
                                                          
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
                                                                <?php 
                                                                if($data['tgl_approve_line']==NULL){
                                                                    echo "";
                                                                }else{
                                                                    echo formatTanggal($data['tgl_approve_line']);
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
                                                            <td>
                                                                <?php if($data['sts_kasbon_line']==1){ ?>
                                                                    <span class="badge badge-pill badge-info"><?= stsajuan($data['sts_kasbon_line']) ?></span>
                                                                <?php }elseif($data['sts_kasbon_line']==2){ ?>
                                                                    <span class="badge badge-pill badge-success"><?= stsajuan($data['sts_kasbon_line']) ?></span>
                                                                <?php }elseif($data['sts_kasbon_line']==3){ ?>
                                                                    <span class="badge badge-pill badge-danger"><?= stsajuan($data['sts_kasbon_line']) ?></span>
                                                                <?php } ?>
                                                            </td>
                                                            <td><?=$data['keterangan'];?></td>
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

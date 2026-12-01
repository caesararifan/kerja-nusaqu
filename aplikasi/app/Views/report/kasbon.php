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
                                                <li class="breadcrumb-item"><a href="#!"> Kasbon</a></li>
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
                                        <form method="post" action="<?= base_url('Kasbon/report'); ?>">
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
                                                <h5>Tabel Data Pengajuan Kasbon Tanggal <?=formatTanggal($getTanggal1);?> s/d <?=formatTanggal($getTanggal2);?></h5>
                                                </div>
                                                
                                            </div>
                                        
                                        </div>
                                       
                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                                <table id="example2" class="table table-striped table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Nama Pegawai</th>
                                                            <th>Tanggal Kasbon</th>
                                                            <th>Tgl Approve HRD</th>
                                                            <th>Tgl Approve Manline</th>
                                                            <th>Nominal Kasbon</th>
                                                            <th>Nominal Bulanan</th>
                                                            <th>Usulan Tenor</th>
                                                            <th>Keterangan</th>
                                                            <th>Status HRD</th>
                                                            <th>Status Manline</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                       <?php 
                                                        $no=0;
                                                        foreach ($getKasbon as $data) {
                                                        $no++;
                                                        $id = $data['id_kasbon'];
                                                       ?>
                                                        <tr>
                                                            <td><?= $no ?></td>
                                                            <td><?= $data['nama_ptk'] ?></td>
                                                            <td><?=formatTanggal($data['tgl_kasbon']);?></td>
                                                            <td>
                                                                <?php 
                                                                if($data['tgl_approve']=='0000-00-00' || empty($data['tgl_approve'])){
                                                                    echo "";
                                                                }else{
                                                                    echo date('d-m-Y H:i:s', strtotime($data['tgl_approve']));
                                                                }
                                                                ?>
                                                              
                                                            </td>
                                                            <td>
                                                                <?php 
                                                                if($data['tgl_approve_line']=='0000-00-00' || empty($data['tgl_approve_line'])){
                                                                    echo "";
                                                                }else{
                                                                    echo date('d-m-Y H:i:s', strtotime($data['tgl_approve_line']));
                                                                }
                                                                ?>
                                                              
                                                            </td>
                                                            <td><?= rupiah($data['nominal']) ?></td>
                                                            <td><?= rupiah($data['bulanan']) ?></td>
                                                            <td><?= $data['usulan_tenor'] ?></td>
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
                                                                <?php if($data['sts_kasbon_line']==1){ ?>
                                                                    <span class="badge badge-pill badge-info"><?= stsajuan($data['sts_kasbon_line']) ?></span>
                                                                <?php }elseif($data['sts_kasbon_line']==2){ ?>
                                                                    <span class="badge badge-pill badge-success"><?= stsajuan($data['sts_kasbon_line']) ?></span>
                                                                <?php }elseif($data['sts_kasbon_line']==3){ ?>
                                                                    <span class="badge badge-pill badge-danger"><?= stsajuan($data['sts_kasbon_line']) ?></span>
                                                                <?php } ?>
                                                            </td>
                                                        </tr>    
                                                       <?php 
                                                        } ?>

                                                    </tbody>
                                                   
                                                </table>
                                            </div>
                                        </div>
                                        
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

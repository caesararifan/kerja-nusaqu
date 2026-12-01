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
                                <div class="col-sm-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-10">
                                                <h5>Cari Data Pegawai</h5>
                                                </div>
                                              
                                            </div>
                                      
                                        </div>
                                        <form method="post" action="<?= base_url('Kasbon/pegawai'); ?>">
                                        <div class="card-body table-border-style">
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="form-group">
                                                            <label>Nama Pegawai</label>
                                                            <select class="form-control" id="single-select-field" name="id_ptk" required>
                                                                <option>Pilih</option>    
                                                                <?php foreach ($getPegawai as $data) { ?>
                                                                <option value="<?=$data['id_ptk'] ?>"><?=$data['nama_ptk'] ?> - <?=$data['nomor_absensi'] ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                   
                                                    <div class="col-sm">
                                                        <button type="submit" class="btn btn-danger">Lihat Data</button>
                                                    </div>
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
                                                <div class="col">
                                                <h5>Tabel Pengajuan Kasbon <?= $getNamaptk ?></h5>
                                                </div>
                                                
                                               
                                            </div>
                                            
                                        </div>
                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                                <table id="example2" class="table table-striped table-hover">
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
                                                        $id = $data['id_kasbon'];
                                                        ?>
                                                        <tr>
                                                            <td><?= $no ?></td>
                                                            <td><?=formatTanggal($data['tgl_kasbon']);?></td>
                                                            <td><?=rupiah($data['nominal']);?></td>
                                                            <td><?=$data['usulan_tenor'];?></td>
                                                            <td><?=rupiah($data['bulanan']);?></td>
                                                            <td>
                                                                <?php 
                                                                if($data['tgl_approve']==NULL){
                                                                    echo "";
                                                                }else{
                                                                    echo date('d-m-Y H:i:s', strtotime($data['tgl_approve']));
                                                                }
                                                                ?>
                                                              
                                                            </td>
                                                            <td>
                                                                <?php 
                                                                if($data['tgl_approve_line']==NULL){
                                                                    echo "";
                                                                }else{
                                                                    echo date('d-m-Y H:i:s', strtotime($data['tgl_approve_line']));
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
                                <!-- [ static-layout ] end -->
                            </div>
                            <!-- [ Main Content ] end -->
                            <div class="row">
                                <!-- [ static-layout ] start -->
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col">
                                                <h5>Tabel Kasbon Disetujui <?= $getNamaptk ?></h5>
                                                </div>
                                                
                                                <div class="col-md-auto">
                                                    <a href="<?= base_url('Kasbon/printkasbonperpegawai'); ?>/?id_ptk=<?=$getPtk;?>" target="_blank">
                                                        <button class="btn btn-danger btn-sm" type="submit"><i class="feather icon-printer"></i> PDF</button>
                                                    </a>
                                                </div>
                                            </div>
                                            
                                        </div>
                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                                <table id="example" class="table table-striped table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Tanggal Approve</th>
                                                            <th>Nominal Kasbon</th>
                                                            <th>Tenor</th>
                                                            <th>Angsuran Bulanan</th>
                                                            <th>Jumlah Bayar (kali)</th>
                                                            <th>Total Pembayaran</th>
                                                            <th>Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        $no=0;
                                                        foreach ($getKasbonkaryawan as $data) {  
                                                        $no++;
                                                        $id = $data['id_kasbon_karyawan'];
                                                        $total = totbayarkasbon($id);
                                                        ?>
                                                        <tr>
                                                            <td><?= $no ?></td>
                                                            <td>
                                                                <?php 
                                                                    if(empty($data['tgl_approve'])){
                                                                        echo "";
                                                                    }else{
                                                                        echo date('d-m-Y H:i:s', strtotime($data['tgl_approve']));
                                                                    }
                                                                ?>
                                                               
                                                            </td>
                                                            <td><?= rupiah($data['nominal_kasbon']) ?></td>
                                                            <td><?= $data['tenor'] ?></td>
                                                            <td><?= rupiah($data['nominal_bulanan']) ?></td>
                                                            <td><?= jmlbayarkasbon($id) ?></td>
                                                            <td><?= rupiah($total) ?></td>
                                                            <td>
                                                                <?php if($data['nominal_kasbon']<=$total){ ?>
                                                                    <span class="badge badge-pill badge-success">Lunas</span>
                                                                <?php }else{ ?>
                                                                    <span class="badge badge-pill badge-warning">Belum Lunas</span>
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
                                <!-- [ static-layout ] end -->
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

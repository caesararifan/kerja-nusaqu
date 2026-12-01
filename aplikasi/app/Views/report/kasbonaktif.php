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
                                                <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>">Kasbon Aktif</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- [ breadcrumb ] end -->
                            
                           
                            <div class="row">
                                <!-- [ static-layout ] start -->
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col">
                                                <h5>Tabel Kasbon Aktif <br><font color="red">(Harap Non aktifkan bagi kasbon yang sudah lunas, biar tidak terjadi data ganda. dengan cara klik tombol status kasbon)</font></h5>
                                                </div>
                                                
                                               
                                            </div>
                                            
                                        </div>
                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                                <table id="example2" class="table table-striped table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Nama Karyawan</th>
                                                            <th>Nominal Kasbon</th>
                                                            <th>Tenor</th>
                                                            <th>Jumlah Bayar (kali)</th>
                                                            <th>Total Pembayaran</th>
                                                            <th>Status Bayar</th>
                                                            <th>Status Kasbon</th>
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
                                                            <td><?= $data['nama_ptk'] ?></td>
                                                            <td><?= rupiah($data['nominal_kasbon']) ?></td>
                                                            <td><?= $data['tenor'] ?></td>
                                                            <td><?= jmlbayarkasbon($id) ?></td>
                                                            <td><?= rupiah($total) ?></td>
                                                            <td>
                                                                <?php if($data['nominal_kasbon']<=$total){ ?>
                                                                    <span class="badge badge-pill badge-success">Lunas</span>
                                                                <?php }else{ ?>
                                                                    <span class="badge badge-pill badge-warning">Belum Lunas</span>
                                                                <?php } ?>
                                                            </td>
                                                            <td>
                                                                <?php if($data['sts_bayarkasbon']!=1){ ?>
                                                                    <span class="badge badge-pill badge-success" data-toggle="modal" data-target="#edit<?=$id;?>">Aktif</span>

                                                                    <!-- edit The Modal -->
                                                                    <div class="modal fade" id="edit<?=$id;?>">
                                                                        <div class="modal-dialog">
                                                                            <div class="modal-content">
                                                                                        
                                                                            <!-- Modal Header -->
                                                                            <div class="modal-header">
                                                                            <h4 class="modal-title">Edit Status kasbon</h4>
                                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                            </div>
                                                                                        
                                                                            <!-- Modal body -->
                                                                            <form method="post" action="<?= base_url('Kasbon/updatestatus'); ?>">
                                                                            <div class="modal-body">
                                                                            Apakah anda yakin ingin merubah status kasbon <?= $data['nama_ptk'] ?>? <br>
                                                                            Pastikan pembayaran sudah lunas, <br>
                                                                            krena proses ini tidak bisa di kembalikan lagi.<br>
                                                                            Dan bulan berikutnya sudah tidak tertagih lagi.
                                                                            <input type="hidden" name="id" value="<?=$id;?>">
                                                                        
                                                                            <br>
                                                                            <br>
                                                                            <button type="submit" class="btn btn-danger">Proses</button>
                                                                            </div>
                                                                            </form>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                <?php }else{ ?>
                                                                    <span class="badge badge-pill badge-warning">Non Aktif</span>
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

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
                                               
                                                <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>">Kasbon Aktif</a></li>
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
                                                <h5>Kasbon Aktif</h5>
                                                </div>
                                                
                                            </div>
                                            
                                      
                                        </div>
                                        <div class="card-body table-border-style">
                                       <?php foreach ($getKasbonkaryawan as $data) { ?>
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label>Nominal Kasbon</label>
                                                    <input type="text" class="form-control" value="<?= rupiah($data['nominal_kasbon']) ?>" readonly>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label>Tenor</label>
                                                    <input type="number" max="36" class="form-control" value="<?= $data['tenor'] ?>" readonly>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label>Nominal Bulanan</label>
                                                    <input type="text" class="form-control" value="<?= rupiah($data['nominal_bulanan']) ?>" readonly>
                                                </div>
                                            </div>
                                           
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label>Total Bayar</label>
                                                    <input type="text" class="form-control" value="<?= rupiah(totbayarkasbon($data['id_kasbon_karyawan'])) ?>" readonly>
                                                </div>
                                                
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label>Sisa Kasbon</label>
                                                    <input type="text" class="form-control" value="<?= rupiah(sisakasbon(session()->get('id_user'))) ?>" readonly>
                                                </div>
                                                
                                            </div>
                                        <?php } ?>
                                        
                                        </div>
                                    </div>
                                   
                                </div>
                                <!-- [ static-layout ] end -->
                                <div class="col-sm-8">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-10">
                                                <h5>History Pembayaran</h5>
                                                </div>
                                                
                                            </div>
                                      
                                        </div>
                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                          
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>Angsuran Ke</th>
                                                            <th>Tanggal Bayar</th>
                                                            <th>Nominal</th>
                                                           
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php 
                                                    $no = 0;
                                                    foreach ($getBayar as $data) { 
                                                    $no++;
                                                    ?>
                                                        <tr>
                                                            <td><?= $no ?></td>
                                                            <td><?= formatTanggal($data['tgl_bayar']) ?></td>
                                                            <td><?= rupiah($data['nominal_bayar']) ?></td>
                                                            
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

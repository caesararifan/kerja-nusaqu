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
                                                <li class="breadcrumb-item"><a href="#!"> Transaksi</a></li>
                                                <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>"><?=$nav;?></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- [ breadcrumb ] end -->
                           
                           
                            <div class="row">
            
                            <div class="col-sm-4">
                                <div class="card">
                                  <div class="card-body">
                                    <h4 class="card-title">History</h4>
                                    <form class="forms-sample" action="<?= base_url('History/proses'); ?>" method="post">
                                    <div class="form-group">
                                      <select class="form-control" name="id_asset">
                                        <option>Pilih Asset</option>
                                        <?php foreach ($getAsset as $data_as) { ?>
                                        <option value="<?=$data_as['id_barang'];?>"><?=$data_as['nm_barang'];?></option>
                                        <?php } ?>
                                      </select>
                                    </div>
                                   
                                      <button type="submit" class="btn btn-primary">Save</button>
                                    </form>
                                  </div>
                                </div>
                              </div>
                              
                              <div class="col-lg-8">
                                <div class="card">
                                  <div class="card-body">
                                    <h4 class="card-title">Tabel History Asset</h4>
                                  <?php if(session()->get('success')) : ?>
                                      <div class="alert alert-success alert-dismissible">
                                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                        <center><h5><i class="icon fas fa-check"></i> Data sukses <strong><?= session()->getFlashdata('success'); ?></strong></h5></center> 
                                      </div>
                                  <?php endif; ?>
                  
                                  <?php if(session()->get('error')) : ?>
                                      <div class="alert alert-danger alert-dismissible">
                                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                        <center><h5><i class="icon fas fa-check"></i> Data gagal <strong><?= session()->getFlashdata('error'); ?></strong></h5></center> 
                                      </div>
                                  <?php endif; ?>
                                  <div class="card-body table-border-style">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover">
                                        <thead>
                                          <tr>
                                            <th>No</th>
                                            <th>Kode Asset</th>
                                            <th>Nama Asset</th>
                                            <th>Status</th>
                                            <th>Jumlah</th>
                                            <th>Keterangan</th>
                                            <th>Tanggal Transaksi</th>
                                          </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        if($Cari>0){
                                        $no=0;
                                        foreach ($getHistory as $data) { 
                                          $id= $data['id_transaksi'];
                                          $no++;
                    
                                        ?>
                                          <tr>
                                            <td><?=$no;?></td>
                                            <td><?=$data['kode_barang'];?></td>
                                            <td><?=$data['nm_barang'];?></td>
                                            <td><?=sts_barang($data['sts_transaksi']);?></td>
                                            <td>
                                              <?php 
                                              if($data['sts_transaksi']==2){
                                                echo $data['jml_pinjam'];
                                              }elseif($data['sts_transaksi']==3){
                                                echo $data['jml_kembali'];
                                              }else{
                                                echo $data['jml_hapus'];
                                              }
                                              ?>
                                           
                                            </td>
                                            <td><?=$data['keterangan'];?></td>
                                            <td><?=formatTanggal($data['tgl_transaksi']);?></td>
                                          </tr>
                                          <?php 
                                            }
                                          }
                                          ?>
                                        </tbody>
                                      </table>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                  
                            </div>
                          </div>
                          <!-- content-wrapper ends -->

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

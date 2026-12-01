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
                                                <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>">Bayar Kasbon</a></li>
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
                                                <div class="col-12">
                                                <h5>Filter Data</h5>
                                                </div>
                                                
                                            </div>
                                            
                                        </div>
                                        <form method="post" action="<?= base_url('Kasbon/bayar'); ?>">
                                        <div class="card-body table-border-style">
                                            <div class="row">
                                                <div class="col-3">
                                                    
                                                    <select class="form-control" name="bln" required>
                                                        <option>Pilih Bulan</option>
                                                        <option value="1">Januari</option>
                                                        <option value="2">Februari</option>
                                                        <option value="3">Maret</option>
                                                        <option value="4">April</option>
                                                        <option value="5">Mei</option>
                                                        <option value="6">Juni</option>
                                                        <option value="7">Juli</option>
                                                        <option value="8">Agustus</option>
                                                        <option value="9">September</option>
                                                        <option value="10">Oktober</option>
                                                        <option value="11">November</option>
                                                        <option value="12">Desember</option>
                                                    </select>
                                                </div>
                                                <div class="col-3">
                                                    <div class="form-group">
                                                        
                                                        <input type="number" name="thn" class="form-control" value="<?= date('Y')?>" required>
                                                    </div>
                                                </div>
                                                <div class="col-2">
                                                <button type="submit" class="btn btn-danger">Lihat Data</button>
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
                                                <h5>Bayar Kasbon (Potong Gaji) Bulan <?=bulan($Bulan);?> <?= $Tahun ?></h5>
                                                </div>
                                               
                                            </div>
                                           
                                        </div>
                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                            <form method="post" action="<?= base_url('Kasbon/addbayar'); ?>">
                                                <table id="example" class="table table-striped table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Nama Karyawan</th>
                                                            <th>Tenor</th>
                                                            <th>Jumlah Bayar (kali)</th>
                                                            <th>Nominal Bulanan</th>
                                                            <th>Potong Gaji</th>
                                                            <th>
                                                                
                                                                Bayar
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        $no=0;
                                                        foreach ($getKasbonkaryawan as $data) {  
                                                        $no++;
                                                        $id = $data['id_kasbon_karyawan'];
                                                        $sisa = sisakasbon($data['id_ptk']);
                                                        $nominal_bulanan = $data['nominal_bulanan'];
                                                        if($sisa<$nominal_bulanan){
                                                            $angsuran = $sisa;
                                                        }else{
                                                            $angsuran = $nominal_bulanan;
                                                        }
                                                        ?>
                                                        <tr>
                                                            <td><?= $no ?></td>
                                                            <td><?= $data['nama_ptk'] ?></td>
                                                            <td><?= $data['tenor'] ?></td>
                                                            <td><?= jmlbayarkasbon($id) ?></td>
                                                            <td><?= rupiah($angsuran) ?></td>
                                                            <td>
                                                                <?php if(cekbayar($id,$Bulan,$Tahun)==0){?>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" name="sts[]" value="<?=$id;?>" type="checkbox">
                                                                    
                                                                </div> 
                                                                
                                                                <?php } ?>
                                                            </td>
                                                            <td>
                                                                <?php if(cekbayar($id,$Bulan,$Tahun)==0){?>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" name="id[]" value="<?=$id;?>" type="checkbox">
                                                                </div> 
                                                                
                                                                <?php } ?>
                                                            </td>
                                                        </tr>    
                                                       <?php } ?>
                                                    </tbody>
                                                    <footer>
                                                        <tr>
                                                            <input type="hidden" name="bln" class="form-control" value="<?= $Bulan ?>" required>
                                                            <input type="hidden" name="thn" class="form-control" value="<?= $Tahun ?>" required>
                                                            <td colspan="9" align="center"><button type="submit" class="btn btn-info">Proses Bayar</button></td>
                                                        </tr>
                                                    </footer>
                                                </table> 
                                                </form>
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

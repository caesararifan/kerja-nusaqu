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
                                                <li class="breadcrumb-item"><a href="#!"> Info Gaji</a></li>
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
                                        <form method="post" action="<?= base_url('Gaji/report'); ?>">
                                        <div class="card-body table-border-style">
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="form-group">
                                                            <label>Nama Pegawai</label>
                                                            <select class="form-control" id="single-select-field" name="id_ptk" required>
                                                                <option>Pilih</option>    
                                                                <?php foreach ($getPegawai as $data) { ?>
                                                                <option value="<?=$data['id_ptk'] ?>"><?=$data['nama_ptk'] ?> - <?=$data['nip'] ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Bulan</label>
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
                            
                            <?php if($getId>0){?>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-9">
                                                <h3>Slip Gaji Pegawai </h3>
                                                <h5>Periode <?=bulan($getBulan);?> <?=$getTahun;?></h5>
                                                
                                                </div>
                                                <div class="col-3">
                                                <?php if(approvegaji($getId,$getBulan,$getTahun)>0) {?>
                                                    <a href="<?= base_url('Gaji/cetakpegawai'); ?>/?id=<?=$getId;?>&bln=<?=$getBulan;?>&thn=<?=$getTahun;?>" target="_blank">
                                                        <button class="btn btn-primary btn-sm" type="submit"><i class="feather icon-printer"></i> Print</button>
                                                    </a>
                                                <?php } ?>
                                                </div>
                                            </div>
                                      
                                        </div>
                                       
                                        <div class="card-body table-border-style">
                                            <div class="container">
                                                <div class="row">
                                                   
                                                    <div class="col-6">
                                                        <div class="form-group row">
                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Nama</label>
                                                            <div class="col-sm-7">
                                                                <input type="text" class="form-control" value="<?= $getNama?>">
                                                            </div>
                                                        </div>                       
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-group row">
                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Jabatan</label>
                                                            <div class="col-sm-7">
                                                                <input type="text" class="form-control" value="<?= $getJenis?>">
                                                            </div>
                                                        </div>                       
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-group row">
                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">NIP</label>
                                                            <div class="col-sm-7">
                                                                <input type="text" class="form-control" value="<?= $getNip?>">
                                                            </div>
                                                        </div>                       
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-group row">
                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Tanggal Bergabung</label>
                                                            <div class="col-sm-7">
                                                                <input type="text" class="form-control" value="<?= formatTanggal($getJoin)?>">
                                                            </div>
                                                        </div>                       
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-group row">
                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Divisi</label>
                                                            <div class="col-sm-7">
                                                                <input type="text" class="form-control" value="<?= $getDivisi?>">
                                                            </div>
                                                        </div>                       
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-group row">
                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Lama Kerja</label>
                                                            <div class="col-sm-7">
                                                            <?php 
                                                            $tgl1 = strtotime($getJoin); 
                                                            $tgl2 = strtotime(date('Y-m-d')); 

                                                            $jarak = $tgl2 - $tgl1;

                                                            $hari = $jarak / 60 / 60 / 24;
                                                            $bulan = floor($hari/30);
                                                            $tahun = $bulan/12;
                                                            if($tahun<1){
                                                                $thn = 0;
                                                                $bln = $bulan;
                                                            }else{
                                                                $thn = floor($tahun);
                                                                $sisabln = $bulan - ($thn*12);
                                                                $bln = $sisabln;
                                                            }
                                                            ?>
                                                                <input type="text" class="form-control" value="<?= $thn ?> tahun, <?= $bln ?> bulan">
                                                            </div>
                                                        </div>                       
                                                    </div>
                                                </div>
                                                <?php  
                                                $gajipokok =mastergajipokok($getId,date('Y'));
                                                $gajijabatan = mastergajijabatan($getId,date('Y'));
                                                $gajikinerja = mastergajikinerja($getId,date('Y'));
                                                $transport = mastergajitransport($getId,date('Y'));
                                                $komunikasi = mastergajikomunikasi($getId,date('Y'));
                                                
                                                $jmlmasuk = jummasukbln($getId,$getBulan);
                                                $tot_tranport_awal = $jmlmasuk*$transport;
                                                $pot_bln = potonganumbln($getId,$getBulan);
                                                $um = $tot_tranport_awal - $pot_bln;
                                                $totalgajiutama = $gajipokok+$gajijabatan+$gajikinerja+$um+$komunikasi;
                                                $debit = totgajidebit($getId,$getBulan,$getTahun)+$totalgajiutama;
                                                $kredit = totgajikredit($getId,$getBulan,$getTahun);
                                                $tot_gaji =$debit - $kredit;
                                                ?>
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="table-responsive">
                                                            <table class="table table-inverse">
                                                                <thead>
                                                                    <tr>
                                                                        <th class="bg-info">#</th>
                                                                        <th class="bg-info">Pendapatan</th>
                                                                        <th class="bg-info">Jumlah</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr>
                                                                        <td>1.</td>
                                                                        <td>Gaji Pokok</td>
                                                                        <td><?= rupiah($gajipokok);?></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>2.</td>
                                                                        <td>Tunjangan Jabatan</td>
                                                                        <td><?= rupiah($gajijabatan);?></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>3.</td>
                                                                        <td>Tunjangan Kinerja</td>
                                                                        <td><?= rupiah($gajikinerja);?></td>
                                                                    </tr> 
                                                                    
                                                                    <tr>
                                                                        <td>4.</td>
                                                                        <td>Uang Makan</td>
                                                                        <td><?= rupiah($um);?></td>
                                                                    </tr> 
                                                                    <tr>
                                                                        <td>5.</td>
                                                                        <td>Tunjangan Kemahalan</td>
                                                                        <td><?= rupiah($komunikasi);?></td>
                                                                    </tr> 
                                                                <?php 
                                                                $no=6;
                                                                foreach ($getKetgajidebit as $data) {  
                                                                    $id = $data['id_kat_gaji'];
                                                                $no++;
                                                                if($data['sts_normal']==1){
                                                                    $gajidetail = gajidetail($getId,$getBulan,$getTahun,$id);
                                                                }else{
                                                                    $gajidetail = (($data['prosentase']*$gajipokok)/100);
                                                                }
                                                                $tot_gajidebit[] =$gajidetail;
                                                                ?>
                                                                    <tr>
                                                                        <td><?= $no ?></td>
                                                                        <td><?= $data['nm_kat_gaji'] ?></td>
                                                                        <td><?= rupiah($gajidetail);?></td>
                                                                    </tr>
                                                                <?php } ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="table-responsive">
                                                            <table class="table table-striped table-hover">
                                                                <thead>
                                                                    <tr>
                                                                        <th class="bg-info">#</th>
                                                                        <th class="bg-info">Potongan</th>
                                                                        <th class="bg-info">Jumlah</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody> 
                                                                    <?php 
                                                                    $kasbon = nominalbayarkasbon($getId,$getBulan,$getTahun);
                                                                    ?>
                                                                    <tr>
                                                                        <td>1.</td>
                                                                        <td>Kasbon</td>
                                                                        <td><?= rupiah($kasbon) ?></td>
                                                                    </tr>
                                                                <?php 
                                                                $no=1;
                                                                foreach ($getKetgajikredit as $data) {  
                                                                    $id = $data['id_kat_gaji'];
                                                                $no++;
                                                                if($data['sts_normal']==1){
                                                                    $gajidetail = gajidetail($getId,$getBulan,$getTahun,$id);
                                                                }else{
                                                                    $gajidetail = (($data['prosentase']*$gajipokok)/100);
                                                                }
                                                                
                                                                $tot_gajikredit[] =$gajidetail;
                                                                ?>
                                                                    <tr>
                                                                        <td><?= $no ?></td>
                                                                        <td><?= $data['nm_kat_gaji'] ?></td>
                                                                        <td><?= rupiah($gajidetail);?></td>
                                                                    </tr>
                                                                <?php } 
                                                                
                                                                ?> 
                                                                   
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                               
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="table-responsive">
                                                            <table class="table table-striped table-hover">
                                                                <thead>
                                                                    <tr>
                                                                        <th class="bg-info" colspan="2">TOTAL GAJI YANG DI TERIMA <i>(Take Home Pay)</i></th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr>
                                                                        <td>Jumlah</td>
                                                                        <td><?= rupiah($tot_gaji) ?></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Terbilang</td>
                                                                        <td><i><?= terbilang($tot_gaji) ?></i></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Status Gaji</td>
                                                                        <td>
                                                                            <?php if(approvegaji($getId,$getBulan,$getTahun)>0) {?>
                                                                                <button type="button" class="btn btn-success">Approved</button>
                                                                            <?php }else{ ?>
                                                                                <button type="button" class="btn btn-danger">Waiting for approval</button>  
                                                                            <?php } ?>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div> 
                                                <hr>
                                                <div class="row">
                                                    <div class="col-12">
                                                        *) Keterangan : Pajak PPh 21 ditanggung perusahaan. <br>
                                                        <i>Slip gaji ini tidak membutuhkan tanda tangan, untuk konfirmasi silahkan hubungi HRD</i>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>  
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

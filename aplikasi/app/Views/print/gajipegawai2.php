<?php 
 //ambildata logo
 $db = \Config\Database::connect();
 $query = $db->query("SELECT logo FROM t_setting_aplikasi");
 $row = $query->getRow();
 $logo = $row->logo;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Absensi Online</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href='main.css'>
    <script src='main.js'></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
</head>
<body onload="window.print();">

<div class="card-body table-border-style">
                          
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-8">
                                                <h3>Slip Gaji Pegawai </h3>
                                                <h5>Periode <?=bulan($getBulan);?> <?=$getTahun;?></h5>
                                                
                                                </div>
                                                <div class="col-4">
                                                    <img src="<?=base_url()?>/image/<?= $logo ?>" width="200">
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
                                                                : <?= $getNama?>
                                                            </div>
                                                        </div>                       
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-group row">
                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Jabatan</label>
                                                            <div class="col-sm-7">
                                                                : <?= $getJenis?>
                                                            </div>
                                                        </div>                       
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-group row">
                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">NIP</label>
                                                            <div class="col-sm-7">
                                                                : <?= $getNip?>
                                                            </div>
                                                        </div>                       
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-group row">
                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Tanggal Bergabung</label>
                                                            <div class="col-sm-7">
                                                                : <?= formatTanggal($getJoin)?>
                                                            </div>
                                                        </div>                       
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-group row">
                                                            <label for="inputEmail3" class="col-sm-5 col-form-label">Divisi</label>
                                                            <div class="col-sm-7">
                                                                : <?= $getDivisi?>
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
                                                                : <?= $thn ?> tahun, <?= $bln ?> bulan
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
                                                                    
                                                                    <!--<tr>-->
                                                                    <!--    <td>4.</td>-->
                                                                    <!--    <td>Uang Makan</td>-->
                                                                    <!--    <td><?= rupiah($um);?></td>-->
                                                                    <!--</tr> -->
                                                                    <tr>
                                                                        <td>5.</td>
                                                                        <td>Tunjangan Kemahalan</td>
                                                                        <td><?= rupiah($komunikasi);?></td>
                                                                    </tr> 
                                                                <?php 
                                                                $no=5;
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
                                                            <table class="table">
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
                                                                    <!--<tr>-->
                                                                    <!--    <td>1.</td>-->
                                                                    <!--    <td>Kasbon</td>-->
                                                                    <!--    <td><?= rupiah($kasbon) ?></td>-->
                                                                    <!--</tr>-->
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
                                                        *) Keterangan : <i>Slip gaji ini bersifat rahasia, tidak boleh di sebar luas kan kecuali untuk kepentingan perusahaan. Apabila sengaja menyebar luas kan, maka akan mendapatkan sanksi.</i><br>
                                                        <i>Slip gaji ini tidak membutuhkan tanda tangan, untuk konfirmasi silahkan hubungi HRD</i>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                               
</div>

</body>
</html>
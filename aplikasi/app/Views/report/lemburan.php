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
                                                <li class="breadcrumb-item"><a href="#!"> Penggajian</a></li>
                                                <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>">Lemburan</a></li>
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
                                        <form method="post" action="<?= base_url('Lemburan'); ?>">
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
                                                    <select class="form-control" name="jenis" required>
                                                        <option>Pilih Jenis Ketenagaan</option>
                                                        <option value="All">All</option>
                                                        <?php foreach ($getJenis as $data) { ?>
                                                        <option value="<?=$data['id_jenis_ptk'] ?>"><?=$data['nama_jenis_ptk'] ?></option>
                                                        <?php } ?>
                                                    </select>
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
                                                <div class="col">
                                                <h5>Tabel Data Total jam Lembur Bulan <?=bulan($getBulan);?></h5>
                                                </div>
                                               
                                                <div class="col-md-auto">
                                                    <a href="<?= base_url('Lemburan/print'); ?>/?bln=<?=$getBulan;?>&jen=<?=$Jenis;?>" target="_blank">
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
                                                          
                                                            <th>Nip</th>
                                                            <th>Nama Pegawai</th>
                                                            <th>Jenis Kerja</th>
                                                            <th>Total Jam Lembur</th>
                                                            <th>Nominal</th>
                                                            
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        $no=0;
                                                        foreach ($getPegawai as $data) {  
                                                        $no++;
                                                       
                                                        $id =$data['id_ptk'];
                                                        //total lembur
                                                        $masuk = totjamefektif($id,$getBulan);
                                                        $jamlemburjam1 = totlemburhb1($id,$getBulan) - $masuk;
                                                        $tollemburhb = ($jamlemburjam1*1.5) + (totlemburhb2($id,$getBulan)*2);
                                                        if($tollemburhb>0){
                                                            $lb1 = $tollemburhb;
                                                        }else{
                                                            $lb1 = 0;
                                                        }

                                                        $totlbhl1 = totlemburhl1($id,$getBulan);
                                                        $jmlhari = $totlbhl1/8;
                                                        $jam1 = $jmlhari*7;
                                                        $jam2 = $jmlhari;
                                                        $totlbhl2 = totlemburhl2($id,$getBulan);
                                                        $lb2 = ($jam1*2) + ($jam2*3) + ($totlbhl2*4);

                                                        $totliburjumsab1 = totlemburlibjumsab1($id,$getBulan);
                                                        $jmlhari = $totliburjumsab1/8;
                                                        $jam1 = $jmlhari*5;
                                                        $jam2 = $jmlhari;
                                                        $jam3 = $jmlhari*2;
                                                        $lb3 = ($jam1*2) + ($jam2*3) + ($jam3*4);
                                                        $totjam = $lb1+$lb2+$lb3;
                                                        ?>
                                                        <tr>
                                                            <td><?= $no ?></td>
                                                           
                                                            <td><?= $data['nip'] ?></td>
                                                            <td><?= $data['nama_ptk'] ?></td>
                                                            <td><?= $data['nama_jenis_ptk'] ?></td>
                                                            <td><?= $totjam ?> jam</td>
                                                            <td>
                                                                <?php 
                                                                //ambil gaji pokok
                                                                $gajipokok = gajipokok($id,$getBulan,date('Y'));
                                                                $tariflembur = $gajipokok/173;
                                                                $gajilembur = $tariflembur*$totjam ;
                                                                echo rupiah(round($gajilembur));
                                                                ?>
                                                              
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
                            <!-- [ Main Content ] end -->
                           
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

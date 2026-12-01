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
                                                <li class="breadcrumb-item"><a href="#!"> Cuti</a></li>
                                                <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>">Potong Cuti</a></li>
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
                                        <form method="post" action="<?= base_url('Cuti/potong'); ?>">
                                        <div class="card-body table-border-style">
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="form-group">
                                                            <label>Nama Pegawai</label>
                                                            <select class="form-control" id="single-select-field" name="id_ptk" onchange="this.form.submit()" required>
                                                                <option>Pilih</option>    
                                                                <?php foreach ($getPegawai as $data) { ?>
                                                                <option value="<?=$data['id_ptk'] ?>"><?=$data['nama_ptk'] ?> - <?=$data['nomor_absensi'] ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                   
                                                    
                                                </div>
                                            </div>
                                        </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-10">
                                                <h5>Proses Pemotongan Cuti <font color="red"><?= $getNamaptk ?></font></h5>
                                                </div>
                                              
                                            </div>
                                      
                                        </div>
                                        <?php 
                                        if($getPtk>0){
                                        ?>
                                        <form method="post" action="<?= base_url('Cuti/prosespotong'); ?>">
                                        <div class="card-body table-border-style">
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="card text-white bg-info mb-3" style="max-width: 18rem;">
                                                            <div class="card-header">Sisa Cuti</div>
                                                            <div class="card-body">
                                                                <h2 class="card-title">
                                                                    <?php 
                                                                    $sisa = sisacuti($getPtk,date('Y'));
                                                                    $totalcuti = totalcuti($getPtk);
                                                                    if($sisa==100){
                                                                        echo "-";
                                                                    }elseif($sisa==99){
                                                                        echo "~";
                                                                    }else{
                                                                        echo $sisa;
                                                                    }
                                                                    ?>
                                                                   </h2>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="card text-white bg-warning mb-3" style="max-width: 18rem;">
                                                            <div class="card-header">Total Cuti Terambil</div>
                                                            <div class="card-body">
                                                                <h2 class="card-title"><?= $totalcuti ?></h2>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                   
                                                    <div class="col-12">
                                                        
                                                        <div class="form-group">
                                                            <label>Tanggal Cuti Awal</label>
                                                            <input type="date" name="tgl" class="form-control" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Tanggal Cuti Akhir</label>
                                                            <input type="date" name="tgl_akhir" class="form-control" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Alasan</label>
                                                            <input type="text" name="alasan" class="form-control" required>
                                                        </div>
                                                        
                                                    </div>
                                                   
                                                    <div class="col-sm">
                                                        <input type="hidden" value="<?= $sisa ?>" name="sisa" class="form-control">
                                                        <input type="hidden" value="<?= $totalcuti ?>" name="total" class="form-control">
                                                        <input type="hidden" value="<?= $getPtk ?>" name="id_ptk" class="form-control">
                                                        <button type="submit" class="btn btn-danger" <?php if($sisa==100){?>disabled <?php } ?>>Proses</button>
                                                    </div>
                                                   
                                                </div>
                                            </div>
                                        </div>
                                        </form>
                                        <?php } ?>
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
                                                <h5>Tabel Data Cuti <?= $getNamaptk ?></h5>
                                                </div>
                                                
                                                <div class="col-md-auto">
                                                    <a href="<?= base_url('Cuti/printperpegawai'); ?>/?id_ptk=<?=$getPtk;?>" target="_blank">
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
                                                            <th>Jumlah Hari</th>
                                                            <th>Tanggal Awal Cuti</th>
                                                            <th>Tanggal Akhir Cuti</th>
                                                            <th>Alasan</th>
                                                            <th>History Approve</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        $no=0;
                                                        foreach ($getCuti as $data) {  
                                                        $no++;
                                                        $id = $data['id_cuti'];
                                                        ?>
                                                        <tr>
                                                            <td><?= $no ?></td>
                                                            <td><?=$data['jml_cuti'];?> hari</td>
                                                            <td><?=formatTanggal($data['tgl_cuti']);?></td>
                                                            <td><?=formatTanggal($data['tgl_akhircuti']);?></td>
                                                            <td><?=$data['alasan'];?></td>
                                                            <td>
                                                                <button class="btn btn-success btn-sm" type="submit" data-toggle="modal" data-target="#history<?=$id;?>"><i class="feather icon-aperture"></i></button>
                                                                
                                                                <!-- approve The Modal -->
                                                                <div class="modal fade" id="history<?=$id;?>">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                                
                                                                    <!-- Modal Header -->
                                                                    <div class="modal-header">
                                                                    <h4 class="modal-title">History Approve Cuti</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                    </div>
                                                                                
                                                                    <!-- Modal body -->
                                                                
                                                                    <div class="modal-body">
                                                                        <div class="table-responsive">
                                                                            <table class="table table-striped table-hover">
                                                                                <tr>
                                                                                    <td>
                                                                                        <b>
                                                                                        <?php if($data['sts_approve']==2){?>
                                                                                            Disetujui
                                                                                        <?php }elseif($data['sts_approve']==3){?>
                                                                                            Ditolak
                                                                                        <?php } ?>
                                                                                        </b>
                                                                                        <br>
                                                                                        <?=date('d-m-Y H:i:s', strtotime($data['tgl_approve']));?>
                                                                                        
                                                                                    </td>
                                                                                    <td>
                                                                                        Dengan<br>
                                                                                        <b><?= $data['nama'] ?></b><br>
                                                                                        <i>Approved By HR Administrator</i>
                                                                                    </td>
                                                                                </tr>
                                                                                
                                                                                <tr>
                                                                                    <td>
                                                                                        <b>
                                                                                        <?php if($data['sts_approve_manajer']==2){?>
                                                                                            Disetujui
                                                                                        <?php }elseif($data['sts_approve_manajer']==3){?>
                                                                                            Ditolak
                                                                                        <?php } ?>
                                                                                        </b>
                                                                                        <br>
                                                                                        <?=date('d-m-Y H:i:s', strtotime($data['tgl_approve_line']));?>
                                                                                        
                                                                                    </td>
                                                                                    <td>
                                                                                        Dengan<br>
                                                                                        <b><?= nmpegawai($data['id_user_line']) ?></b><br>
                                                                                        <i>Approved as Line Manager</i>
                                                                                    </td>
                                                                                </tr>
                                                                            </table>
                                                                        </div>

                                                                    </div>
                                                                
                                                                    </div>
                                                                </div>
                                                                </div>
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

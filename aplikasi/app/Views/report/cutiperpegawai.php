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
                                        <form method="post" action="<?= base_url('Cuti/reportperpegawai'); ?>">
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
                                                            <th>Jenis Cuti</th>
                                                            <th>Tanggal Awal Cuti</th>
                                                            <th>Tanggal Akhir Cuti</th>
                                                            <th>Alasan</th>
                                                            <th>History Approve</th>
                                                            <th>Aksi</th>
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
                                                            <td><?=$data['nm_cuti'];?></td>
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
                                                                                        <?php if(empty($data['tgl_approve'])){
                                                                                            echo "";
                                                                                        }else{
                                                                                            echo date('d-m-Y H:i:s', strtotime($data['tgl_approve']));
                                                                                        } ?>
                                                                                        
                                                                                    </td>
                                                                                    <td>
                                                                                        Dengan<br>
                                                                                        <b><?= nmpegawai($data['id_user']) ?></b><br>
                                                                                        <i>Approved By Direktur</i>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>
                                                                                        <b>
                                                                                        <?php if($data['sts_approve_spv']==2){?>
                                                                                            Disetujui
                                                                                        <?php }elseif($data['sts_approve_spv']==3){?>
                                                                                            Ditolak
                                                                                        <?php }else{ ?>
                                                                                            Tidak ada
                                                                                        <?php } ?>
                                                                                        </b>
                                                                                        <br>
                                                                                        <?php if(empty($data['tgl_approve_spv'])){
                                                                                            echo "";
                                                                                        }else{
                                                                                            echo date('d-m-Y H:i:s', strtotime($data['tgl_approve_spv']));
                                                                                        } ?>
                                                                                        
                                                                                        
                                                                                    </td>
                                                                                  
                                                                                    <td>
                                                                                        Dengan<br>
                                                                                        <b><?= nmpegawai($data['id_user_spv']) ?></b><br>
                                                                                        <i>Approved as SPV</i>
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
                                                                                        <?php if(empty($data['tgl_approve_line'])){
                                                                                            echo "";
                                                                                        }else{
                                                                                            echo date('d-m-Y H:i:s', strtotime($data['tgl_approve_line']));
                                                                                        } ?>
                                                                                        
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
                                                            <td>
                                                                <button class="btn btn-warning btn-sm" type="submit" data-toggle="modal" data-target="#edit<?=$id;?>"><i class="feather icon-edit-2"></i></button>
                                                                <button class="btn btn-danger btn-sm" type="submit" data-toggle="modal" data-target="#delete<?=$id;?>"><i class="feather icon-trash"></i></button>
                                                            
                                                                <!-- Edit The Modal -->
                                                                <div class="modal fade" id="edit<?=$id;?>">
                                                                    <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                                
                                                                    <!-- Modal Header -->
                                                                    <div class="modal-header">
                                                                    <h4 class="modal-title">Edit Data</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                    </div>
                                                                                    
                                                                    <!-- Modal body -->
                                                                    <form method="post" action="<?= base_url('Cuti/updateadmin'); ?>">
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                               
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                    <label>ALasan</label>                                                   
                                                                                    <input type="text" name="alasan" value="<?=$data['alasan'];?>" class="form-control" required>
                                                                                    <br>   
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <input type="hidden" class="form-control" name="id" value="<?=$id;?>" required>  
                                                                            <input type="hidden" class="form-control" name="id_ptk" value="<?=$getPtk;?>" required> 
                                                                            <button type="submit" class="btn btn-danger">Save</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                                </div>
                                                                </div>

                                                             
                                                                <!-- delete The Modal -->
                                                                <div class="modal fade" id="delete<?=$id?>">
                                                                    <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                                
                                                                    <!-- Modal Header -->
                                                                    <div class="modal-header">
                                                                    <h4 class="modal-title">Hapus Data</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                    </div>
                                                                                    
                                                                    <!-- Modal body -->
                                                                    <form method="post" action="<?= base_url('Cuti/hapusadmin'); ?>">
                                                                        <div class="modal-body">
                                                                            Apakah anda yakin ingin menghapus Data cuti ?
                                                                            <input type="hidden" name="id" value="<?=$id;?>">
                                                                            <input type="hidden" class="form-control" name="id_ptk" value="<?=$getPtk;?>" required>
                                                                            <br>
                                                                            <br>
                                                                            <button type="submit" class="btn btn-danger">Delete</button>
                                                                        </div>
                                                                    </form>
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

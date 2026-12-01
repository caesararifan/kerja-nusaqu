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
                                                <li class="breadcrumb-item"><a href="#!">Ijin</a></li>
                                                <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>">Pengajuan</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- [ breadcrumb ] end -->
                            <!-- [ Main Content ] start -->
                            <div class="row">
                               
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-10">
                                                <h5>Daftar Pengajuan Ijin</h5>
                                                </div>
                                                
                                            </div>
                                      
                                        </div>
                                        <div class="card-body table-border-style">
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label class="font-weight-bold">Filter Status Izin:</label>
                                                    <select id="filterStatusIzin" class="form-control">
                                                        <option value="">-- Semua Status (All) --</option>
                                                        <option value="Sakit">Sakit</option>
                                                        <option value="Izin">Izin</option>
                                                        <option value="Dinas">Dinas</option>
                                                        <option value="Libur">Libur</option>
                                                        <option value="Ganti Libur">Ganti Libur</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="table-responsive">
                                                <table id="example" class="table table-hover table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Tgl Entri</th>
                                                            <th>Periode Izin</th>
                                                            <th>Jumlah Hari</th>

                                                            <th>Nama Pegawai</th>
                                                            <th>Jenis Kerja</th>
                                                            <th>Status Izin</th>
                                                            <th>Alasan</th>
                                                            <th>File</th>
                                                            <th>Status Approve</th>
                                                            <th>Approve</th>
                                                            <th>Ditolak</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        $no=0;
                                                        foreach ($getIjin as $data) {  
                                                        $id =$data['id_ajuan'];  
                                                        $no++;
                                                       
                                                        ?>
                                                        <tr>
                                                            <td><?=$no;?></td>
                                                            <td><?=formatTanggal($data['tgl_pengajuan']);?></td>
                                                            <td>
                                                                <?= formatTanggal($data['tgl_mulai']); ?>
                                                                <?php if ($data['tgl_mulai'] != $data['tgl_selesai']) : ?>
                                                                    s/d <?= formatTanggal($data['tgl_selesai']); ?>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td align="center">
                                                                <?php
                                                                    $hari = (strtotime($data['tgl_selesai']) - strtotime($data['tgl_mulai'])) / 86400 + 1;
                                                                ?>
                                                                <span class="badge badge-info"><?= $hari; ?> hari</span>
                                                            </td>


                                                            <td><?= $data['nama_ptk'] ?></td>
                                                            <td><?= $data['nama_jenis_ptk'] ?></td>
                                                            <td><?=stsizin($data['sts_ijin']);?></td>
                                                            <td><?=$data['alasan'];?></td>
                                                            <td>
                                                                <?php if(isset($data['file'])) { ?>
                                                                    <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#file<?=$id;?>"><i class="feather icon-eye"></i></button>
                                                                
                                                                    <!-- file The Modal -->
                                                                    <div class="modal fade" id="file<?=$id?>">
                                                                    <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                                                                        
                                                                        <!-- Modal Header -->
                                                                        <div class="modal-header">
                                                                        <h4 class="modal-title">File PDF</h4>
                                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                        </div>
                                                                                                                            
                                                                        <!-- Modal body -->                              
                                                                        <div class="modal-body">
                                                                            <embed src="<?=base_url()?>/file/<?= $data['file'] ?>" frameborder="0" width="100%" height="400px">
                                                                        </div>
                                                                                                        
                                                                    </div>
                                                                    </div>
                                                                    </div>
                                                                <?php }else{ ?>
                                                                    <button class="btn btn-danger btn-sm"><i class="feather icon-eye"></i></button>
                                                                <?php } ?>
                                                            </td>
                                                            <td>
                                                                <?php if($data['sts_ajuan']==1){ ?>
                                                                    <span class="badge badge-pill badge-info"><?= stsajuan($data['sts_ajuan']) ?></span>
                                                                <?php }elseif($data['sts_ajuan']==2){ ?>
                                                                    <span class="badge badge-pill badge-success"><?= stsajuan($data['sts_ajuan']) ?></span>
                                                                <?php }elseif($data['sts_ajuan']==3){ ?>
                                                                    <span class="badge badge-pill badge-danger"><?= stsajuan($data['sts_ajuan']) ?></span>
                                                                <?php } ?>
                                                            </td>
                                                            <td align="center">
                                                                <form method="post" action="<?= base_url('Ijin/approve'); ?>">
                                                                    <input type="hidden" class="form-control" name="id" value="<?=$id;?>" required>   
                                                                    <input type="hidden" class="form-control" name="nomor_absensi" value="<?=$data['nomor_absensi'];?>" required>   
                                                                    <input type="hidden" class="form-control" name="id_ptk" value="<?=$data['id_ptk'];?>" required>   
                                                                    <input type="hidden" class="form-control" name="tgl" value="<?=$data['tgl_pengajuan'];?>" required>  
                                                                    <input type="hidden" class="form-control" name="tgl1" value="<?=formatTanggal($data['tgl_pengajuan']);?>" required>  
                                                                    <input type="hidden" class="form-control" name="alasan" value="<?=$data['alasan'];?>" required>  
                                                                    <input type="hidden" class="form-control" name="sts" value="<?= $data['sts_ijin'] ?>" required> 
                                                                    <input type="hidden" name="hp" value="<?=$data['no_hp'];?>">
                                                                    <input type="hidden" name="nm" value="<?=$data['nama_ptk'];?>">
                                                                    <input type="hidden" name="tgl_mulai" value="<?=$data['tgl_mulai'];?>">
                                                                    <input type="hidden" name="tgl_selesai" value="<?=$data['tgl_selesai'];?>">

                                                                    <button class="btn btn-success btn-sm" type="submit" ><i class="feather icon-check-square"></i></button>
                                                                </form>

                                                            </td>
                                                            <td align="center">
                                                               
                                                                <form method="post" action="<?= base_url('Ijin/reject'); ?>">
                                                                    <input type="hidden" class="form-control" name="id" value="<?=$id;?>" required>   
                                                                    <button class="btn btn-danger btn-sm" type="submit"><i class="feather icon-x-square"></i></button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                        <?php } ?>
                                                        
                                                    </footer>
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
    
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        
        var table;
        if ($.fn.DataTable.isDataTable('#example')) {
            table = $('#example').DataTable();
        } else {
            table = $('#example').DataTable();
        }
    
        $('#filterStatusIzin').on('change', function() {
            var statusYangDipilih = $(this).val();
            
            table.column(6).search(statusYangDipilih ? '^' + statusYangDipilih + '$' : '', true, false).draw();
        });
        
    });
    </script>
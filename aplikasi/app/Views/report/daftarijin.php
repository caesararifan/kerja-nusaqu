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
                                                <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>">Daftar Ijin</a></li>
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
                                                    <table class="table table-hover" id="example2">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Tanggal Pengajuan</th>
                                                            <th>Nama Pegawai</th>
                                                            <th>Jenis Kerja</th>
                                                            <th>Status Izin</th>
                                                            <th>Alasan</th>
                                                            <th>File</th>
                                                            <th>Status Approve</th>
                                                           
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
        if ($.fn.DataTable.isDataTable('#example2')) {
            table = $('#example2').DataTable();
        } else {
            table = $('#example2').DataTable();
        }
    
        $('#filterStatusIzin').on('change', function() {
            var statusYangDipilih = $(this).val();
            
            table.column(4).search(statusYangDipilih ? '^' + statusYangDipilih + '$' : '', true, false).draw();
        });
    });
    </script>

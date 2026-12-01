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
                                                <li class="breadcrumb-item"><a href="#!"> Bonus</a></li>
                                                <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>">Perpegawai</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- [ breadcrumb ] end -->
                            <div class="row">
                                <!-- [ static-layout ] start -->
                                <div class="col-sm-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-6">
                                                <h5>Filter Data</h5>
                                                </div>
                                                
                                            </div>
                                            
                                        </div>
                                        <form method="post" action="<?= base_url('Bonus/perpegawai'); ?>">
                                        <div class="card-body table-border-style">
                                            <div class="row">
                                                <div class="col-12">
                                                    <label>Nama Pegawai</label>
                                                    <select class="form-control" id="single-select-field" onchange="this.form.submit()" name="id_ptk" required>
                                                        <option>Pilih</option>    
                                                        <?php foreach ($getPegawai as $data) { ?>
                                                        <option value="<?=$data['id_ptk'] ?>"><?=$data['nama_ptk'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                               
                                            </div>
                                        </div>
                                        </form>
                                    </div>
                                </div>
                                <?php if($idPtk>0){?>
                                <div class="col-sm-6">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="card bg-warning text-white text-center">
                                                <div class="card-body">
                                                    <blockquote class="blockquote mb-0">
                                                        <?php 
                                                        $db = \Config\Database::connect();
                                                        $builder = $db->table('bonus');
                                                        $builder->select('sum(nominal*jml_tindakan) as total');
                                                        $builder->join('r_bonus','r_bonus.id_jenis_bonus = bonus.id_jenis_bonus');
                                                        $builder->where('id_ptk', $idPtk);
                                                        
                                                        $builder->where('approve', 0);
                                                        $query =  $builder->get();
                                                        $databonus = $query->getRow();
                                                        ?>
                                                        <h4 class="text-white"><?= rupiah($databonus->total) ?></h1>
                                                        <footer class="blockquote-footer text-white">
                                                            <small>Bonus Menunggu Approve</small>
                                                        </footer>
                                                    </blockquote>
                                                </div>
                                            </div>
                                        </div>   
                                        <div class="col-sm-6">
                                            <div class="card bg-success text-white text-center">
                                                <div class="card-body">
                                                    <blockquote class="blockquote mb-0">
                                                        <?php 
                                                        $builder_approve = $db->table('bonus');
                                                        $builder_approve->select('sum(nominal*jml_tindakan) as total');
                                                        $builder_approve->join('r_bonus','r_bonus.id_jenis_bonus = bonus.id_jenis_bonus');
                                                        $builder_approve->where('id_ptk', $idPtk);
                                                       
                                                        $builder_approve->where('approve', 1);
                                                        $query_approve =  $builder_approve->get();
                                                        $databonus_approve = $query_approve->getRow();
                                                        ?>
                                                        <h4 class="text-white"><?= rupiah($databonus_approve->total) ?></h1>
                                                        <footer class="blockquote-footer text-white">
                                                            <small>Bonus Sudah Approve</small>
                                                        </footer>
                                                    </blockquote>
                                                </div>
                                            </div>
                                        </div>   
                                       
                                    </div>
                                </div>
                                <?php } ?>
                                <!-- [ static-layout ] end -->
                            </div>
                            <!-- [ Main Content ] start -->
                             <?php if($idPtk>0){?>
                            <div class="row">
                                <!-- [ static-layout ] start -->
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-10">
                                                <h5>Tabel Bonus <?= nmpegawai($idPtk)?></h5>
                                                </div>
                                              
                                            </div>
                                            
                                      
                                        </div>
                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                            <table class="table table-striped table-hover" id="example2">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                           
                                                            <th>Tanggal Entri</th>
                                                            <th>Jenis Bonus</th>
                                                            <th>Jumlah Tindakan</th>
                                                            <th>Nominal1</th>
                                                            <th>Keterangan</th>
                                                            <th>Status Approve</th>
                                                           
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        $no=0;
                                                        foreach ($getBonus as $data) {  
                                                            $id = $data['id_bonus'];
                                                        $no++;
                                                        ?>
                                                        <tr>
                                                            <td><?= $no ?></td>
                                                           
                                                            <td><?= formatTanggal($data['tgl_bonus']) ?></td>
                                                            <td><?= $data['nm_jenis_bonus'] ?></td>
                                                            <td><?= $data['jml_tindakan'] ?></td>
                                                            <td><?= rupiah($data['nominal']) ?></td>
                                                            <td><?= $data['ket_bonus'] ?></td>
                                                            <td>
                                                                <?php if($data['approve']==1){ ?>
                                                                    <span class="badge badge-pill badge-success">Approve</span>
                                                                
                                                                <?php }else{ ?>
                                                                    <span class="badge badge-pill badge-warning">Waiting</span>
                                                                <?php } ?>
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
                           <?php } ?>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

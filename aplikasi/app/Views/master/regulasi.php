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
                                               
                                                <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>">Add Dokumen Regulasi</a></li>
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
                                                <div class="col-10">
                                                <h5>Entri <?= $title ?></h5>
                                                </div>
                                                
                                            </div>
                                            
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
                                        </div>
                                        <div class="card-body table-border-style">
                                        <form class="was-validated" method="post" action="<?= base_url('Regulasi/add'); ?>" enctype="multipart/form-data">
                                            <div class="row">
                                                
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label>Kementrian/Badan</label>
                                                        <input type="text" class="form-control" name="badan" required>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label>Hirarki</label>
                                                        <input type="text" class="form-control" name="hirarki" required>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label>Subject</label>
                                                        <input type="text" class="form-control" name="subjek" required>
                                                    </div>
                                                </div>
                                               
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label>Tahun</label>
                                                        <input type="number" class="form-control" name="tahun" required>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label>Nomor Peraturan</label>
                                                        <input type="text" class="form-control" name="no_peraturan" required>
                                                    </div>
                                                </div>
                                               
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label>Judul Peraturan</label>
                                                        <input type="text" class="form-control" name="judul" required>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label>Pasal/Lampiran</label>
                                                        <input type="text" class="form-control" name="pasal" required>
                                                    </div>
                                                </div> 
                                                <div class="col-4">
                                                    <div class="form-group">
                                                        <label>Divisi</label>
                                                        <select class="form-control" id="single-select-field" name="id_divisi" required>
                                                        <option selected disabled value="">Pilih</option>    
                                                        <?php foreach ($getDivisi as $data) { ?>
                                                        <option value="<?=$data['id_divisi'] ?>"><?=$data['nm_divisi'] ?></option>
                                                        <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <label>File Dokumen</label>
                                                    <div class="form-group">                                   
                                                        <div class="custom-file">
                                                            <input type="file" name="file" class="custom-file-input" required>
                                                            <label class="custom-file-label">Pilih Foto</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label>Deskripsi</label>
                                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="deskripsi" required></textarea>
                                                    </div>
                                                </div> 
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label>Aksi Dan Tindak Lanjur</label>
                                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="aksi" required></textarea>
                                                    </div>
                                                </div> 
                                                
                                                
                                            </div>
                                            <button type="submit" class="btn btn-danger">Save</button>
                                        </form>
                                        </div>
                                    </div>
                                   
                                </div>
                                <!-- [ static-layout ] end -->
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-10">
                                                <h5>Daftar Dokumen Regulasi</h5>
                                                </div>
                                                
                                            </div>
                                      
                                        </div>
                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                          
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Status</th>
                                                            <th>Download File</th>
                                                            <th>Kementrian/Badan</th>
                                                            <th>Hirarki</th>
                                                            <th>Subject</th>
                                                            <th>Tahun</th>
                                                            <th>Nomor Peraturan</th>
                                                            <th>Judul Peraturan</th>
                                                            <th>Pasal/Lampiran</th>
                                                            <th>Deskripsi</th>
                                                            <th>Aksi Tindak lanjut</th>
                                                            <th>Divisi Terkait</th>
                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        $no=0;
                                                        foreach ($getRegulasi as $data) {  
                                                            $id = $data['id_regulasi'];
                                                        $no++;
                                                        ?>
                                                        <tr>
                                                            <td><?=$no;?></td>
                                                            <td>
                                                                <?php if($data['sts_publish']==1){ ?>
                                                                    <span class="badge badge-pill badge-success"><?= stspublish($data['sts_publish']) ?></span>
                                                                <?php }else{ ?>
                                                                    <span class="badge badge-pill badge-danger"><?= stspublish($data['sts_publish']) ?></span>
                                                                <?php } ?>
                                                               
                                                            </td>
                                                            <td>
                                                                <?php if (isset($data['file'])) { ?>
                                                                    <a href="<?=base_url()?>/file/<?=$data['file']?>" target="_blank">
                                                                        <button class="btn btn-info btn-sm"><i class="feather icon-eye"></i></button>
                                                                    </a>

                                                                    
                                                                <?php } else { ?>
                                                                    <button class="btn btn-danger btn-sm"><i
                                                                            class="feather icon-eye"></i></button>
                                                                <?php } ?>
                                                            </td>
                                                            <td><?=$data['badan'];?></td>
                                                            <td><?=$data['hirarki'];?></td>
                                                            <td><?=$data['subjek'];?></td>
                                                            <td><?=$data['tahun'];?></td>
                                                            <td><?=$data['no_peraturan'];?></td>
                                                            <td><?=$data['judul'];?></td>
                                                            <td><?=$data['pasal'];?></td>
                                                            <td><?=$data['deskripsi'];?></td>
                                                            <td><?=$data['aksi'];?></td>
                                                            <td><?=$data['nm_divisi'];?></td>
                                                            <td>
                                                                <button class="btn btn-warning btn-sm" type="submit" data-toggle="modal" data-target="#edit<?=$id;?>"><i class="feather icon-edit-2"></i></button>
                                                                <button class="btn btn-danger btn-sm" type="submit" data-toggle="modal" data-target="#delete<?=$id;?>"><i class="feather icon-trash"></i></button>
                                                            
                                                                <!-- Edit The Modal -->
                                                                <div class="modal fade" id="edit<?=$id;?>">
                                                                    <div class="modal-dialog modal-lg">
                                                                    <div class="modal-content">
                                                                                
                                                                    <!-- Modal Header -->
                                                                    <div class="modal-header">
                                                                    <h4 class="modal-title">Edit Data</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                    </div>
                                                                                    
                                                                    <!-- Modal body -->
                                                                    <form method="post" action="<?= base_url('Regulasi/update'); ?>" enctype="multipart/form-data">
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                               
                                                                                <div class="col-sm-4">
                                                                                    <div class="form-group">
                                                                                        <label>Kementrian/Badan</label>
                                                                                        <input type="text" class="form-control" name="badan" value="<?=$data['badan']?>" required>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-4">
                                                                                    <div class="form-group">
                                                                                        <label>Hirarki</label>
                                                                                        <input type="text" class="form-control" name="hirarki" value="<?=$data['hirarki']?>" required>
                                                                                    </div>
                                                                                </div>  
                                                                               
                                                                                <div class="col-sm-4">
                                                                                    <div class="form-group">
                                                                                        <label>Subject</label>
                                                                                        <input type="text" class="form-control" name="subjek" value="<?=$data['subjek']?>" required>
                                                                                    </div>
                                                                                </div> 
                                                                                <div class="col-sm-4">
                                                                                    <div class="form-group">
                                                                                        <label>Tahun</label>
                                                                                        <input type="number" class="form-control" name="tahun" value="<?=$data['tahun']?>" required>
                                                                                    </div>
                                                                                </div> 
                                                                                <div class="col-sm-4">
                                                                                    <div class="form-group">
                                                                                        <label>Nomor Peraturan</label>
                                                                                        <input type="text" class="form-control" name="no_peraturan" value="<?=$data['no_peraturan']?>" required>
                                                                                    </div>
                                                                                </div> 
                                                                                <div class="col-sm-4">
                                                                                    <div class="form-group">
                                                                                        <label>Judul Peraturan</label>
                                                                                        <input type="text" class="form-control" name="judul" value="<?=$data['judul']?>" required>
                                                                                    </div>
                                                                                </div> 
                                                                                <div class="col-sm-4">
                                                                                    <div class="form-group">
                                                                                        <label>Pasal/Lampiran</label>
                                                                                        <input type="text" class="form-control" name="pasal" value="<?=$data['pasal']?>" required>
                                                                                    </div>
                                                                                </div> 
                                                                                <div class="col-sm-4">
                                                                                    <div class="form-group">
                                                                                        <label>Divisi</label>
                                                                                        <select class="form-control" name="id_divisi" required>
                                                                                            <?php foreach ($getDivisi as $data_jenis) { ?>
                                                                                            <option value="<?=$data_jenis['id_divisi'] ?>" <?php if($data_jenis['id_divisi']==$data['id_divisi']) { ?> selected="" <?php } ?>><?=$data_jenis['nm_divisi'] ?></option>
                                                                                            <?php } ?>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-4">
                                                                                    <div class="form-group">
                                                                                        <label>Status Publish</label>
                                                                                        <select class="form-control" name="sts_publish" required>
                                                                                            <option>Pilih</option>
                                                                                            <option value="1" <?php if($data['sts_publish']==1) { ?> selected="" <?php } ?>>Publish</option>
                                                                                            <option value="0" <?php if($data['sts_publish']==0) { ?> selected="" <?php } ?>>Draft</option>
                                                                                        </select>
                                                                                    </div>
                                                                                </div> 
                                                                                <div class="col-sm-6">
                                                                                    <div class="form-group">
                                                                                        <label>Deskripsi</label>
                                                                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="deskripsi"><?=$data['deskripsi']?></textarea>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-6">
                                                                                    <div class="form-group">
                                                                                        <label>Aksi Dan Tindak Lanjut</label>
                                                                                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="aksi"><?=$data['aksi']?></textarea>
                                                                                    </div>
                                                                                </div>
                                                                                
                                                                                
                                                                                <div class="col-sm-6">
                                                                                    <label>File Dokumen (PDF)</label>
                                                                                    <div class="form-group">
                                                                                        
                                                                                        <div class="custom-file">
                                                                                            <input type="file" name="file" class="custom-file-input">
                                                                                            <label class="custom-file-label">Pilih Foto (kosongi jika tidak ada perubahan)...</label>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <input type="hidden" class="form-control" name="id" value="<?=$id;?>" required>   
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
                                                                    <form method="post" action="<?= base_url('Regulasi/hapus'); ?>">
                                                                        <div class="modal-body">
                                                                            Apakah anda yakin ingin menghapus Data ?
                                                                            <input type="hidden" name="id" value="<?=$id;?>">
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

                            </div>
                            <!-- [ Main Content ] end -->
                           
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

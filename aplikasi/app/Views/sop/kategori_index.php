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
                                            <h5 class="m-b-10"><?= $title; ?></h5>
                                        </div>
                                        <ul class="breadcrumb">
                                            <li class="breadcrumb-item">
                                                <a href="<?= base_url('Home'); ?>"><i class="feather icon-home"></i></a>
                                            </li>
                                            <li class="breadcrumb-item"><a href="#!"> SOP</a></li>
                                            <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>">Kategori SOP</a></li>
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
                                                <h5>Tabel Kategori SOP</h5>
                                            </div>
                                            <div class="col-2">
                                                <button class="btn btn-primary btn-sm" type="button" data-toggle="modal" data-target="#add">
                                                    <i class="feather icon-plus"></i> Tambah
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body table-border-style">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Nama Kategori</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    $no=0;
                                                    foreach ($getKategori as $data) {  
                                                        $id = $data['id'];
                                                        $no++;
                                                    ?>
                                                    <tr>
                                                        <td><?= $no ?></td>
                                                        <td><?= $data['nama_kategori'] ?></td>
                                                        <td>
                                                            <button class="btn btn-warning btn-sm" type="button" data-toggle="modal" data-target="#edit<?=$id;?>">
                                                                <i class="feather icon-edit-2"></i>
                                                            </button>
                                                            <button class="btn btn-danger btn-sm" type="button" data-toggle="modal" data-target="#delete<?=$id;?>">
                                                                <i class="feather icon-trash"></i>
                                                            </button>

                                                            <!-- Edit Modal -->
                                                            <div class="modal fade" id="edit<?=$id;?>">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title">Edit Data</h4>
                                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                        </div>
                                                                        <form method="post" action="<?= base_url('Sopkategori/update'); ?>">
                                                                            <div class="modal-body">
                                                                                <div class="form-group">
                                                                                    <label>Nama Kategori</label>
                                                                                    <input type="text" class="form-control" name="nama" value="<?=$data['nama_kategori']?>" required>
                                                                                </div>
                                                                                <input type="hidden" name="id" value="<?=$id;?>">   
                                                                                <button type="submit" class="btn btn-danger">Save</button>
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- Delete Modal -->
                                                            <div class="modal fade" id="delete<?=$id?>">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title">Hapus Data</h4>
                                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                        </div>
                                                                        <form method="post" action="<?= base_url('Sopkategori/hapus'); ?>">
                                                                            <div class="modal-body">
                                                                                Apakah anda yakin ingin menghapus <b><?=$data['nama_kategori'];?></b>?
                                                                                <input type="hidden" name="id" value="<?=$id;?>">
                                                                                <br><br>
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

<!-- Add Modal -->
<div class="modal fade" id="add">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tambah Data</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="post" action="<?= base_url('Sopkategori/add'); ?>">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Kategori SOP</label>
                        <input type="text" class="form-control" name="nama" required>
                    </div>
                    <button type="submit" class="btn btn-danger">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

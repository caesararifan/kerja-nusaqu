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
                                            <li class="breadcrumb-item"><a href="#!">Kegiatan</a></li>
                                            <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>">Non Rutin</a></li>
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
                                                <h5>Tabel Kegiatan Non Rutin</h5>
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
                                                        <th>Kode</th>
                                                        <th>Projek</th>
                                                        <th>Deskripsi</th>
                                                        <th>Mulai</th>
                                                        <th>Pelaksanaan</th>
                                                        <th>Status</th>
                                                        <th>PIC</th>
                                                        <th>RAB</th>
                                                        <th>Realisasi RAB</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    $no=0;
                                                    foreach ($getKegiatan as $data) {  
                                                        $id = $data['id'];
                                                        $no++;
                                                    ?>
                                                    <tr>
                                                        <td><?= $no ?></td>
                                                        <td><?= $data['kode'] ?></td>
                                                        <td><?= $data['projek'] ?></td>
                                                        <td><?= $data['deskripsi'] ?></td>
                                                        <td><?= $data['mulai'] ?></td>
                                                        <td><?= $data['pelaksanaan'] ?></td>
                                                        <td><?= $data['status'] ?></td>
                                                        <td><?= $data['pic'] ?></td>
                                                        <td><?= rupiah($data['rab'])?></td>
                                                        <td><?= rupiah($data['realisasi_rab']) ?></td>
                                                        <td>
                                                            <button class="btn btn-warning btn-sm" type="button" data-toggle="modal" data-target="#edit<?=$id;?>">
                                                                <i class="feather icon-edit-2"></i>
                                                            </button>
                                                            <button class="btn btn-danger btn-sm" type="button" data-toggle="modal" data-target="#delete<?=$id;?>">
                                                                <i class="feather icon-trash"></i>
                                                            </button>

                                                            <!-- Edit Modal -->
                                                            <div class="modal fade" id="edit<?=$id;?>">
                                                                <div class="modal-dialog modal-lg">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title">Edit Kegiatan</h4>
                                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                        </div>
                                                                        <form method="post" action="<?= base_url('Kegiatan/update'); ?>">
                                                                            <div class="modal-body">
                                                                                <div class="form-group">
                                                                                    <label>Kode</label>
                                                                                    <input type="text" class="form-control" name="kode" value="<?=$data['kode']?>" required>
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <label>Projek</label>
                                                                                    <input type="text" class="form-control" name="projek" value="<?=$data['projek']?>" required>
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <label>Deskripsi</label>
                                                                                    <textarea class="form-control" name="deskripsi" required><?=$data['deskripsi']?></textarea>
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <label>Mulai</label>
                                                                                    <input type="date" class="form-control" name="mulai" value="<?=$data['mulai']?>" required>
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <label>Pelaksanaan</label>
                                                                                    <input type="date" class="form-control" name="pelaksanaan" value="<?=$data['pelaksanaan']?>" required>
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <label>Status</label>
                                                                                    <select class="form-control" name="status" required>
                                                                                        <option value="Belum" <?= ($data['status'] == 'Belum') ? 'selected' : '' ?>>Belum</option>
                                                                                        <option value="Proses" <?= ($data['status'] == 'Proses') ? 'selected' : '' ?>>Proses</option>
                                                                                        <option value="Selesai" <?= ($data['status'] == 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                                                                                    </select>
                                                                                </div>

                                                                                <div class="form-group">
                                                                                    <label>PIC</label>
                                                                                    <input type="text" class="form-control" name="pic" value="<?=$data['pic']?>" required>
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <label>RAB</label>
                                                                                    <input type="number" class="form-control" name="rab" value="<?=$data['rab']?>" required>
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <label>Realisasi RAB</label>
                                                                                    <input type="number" class="form-control" name="realisasi_rab" value="<?=$data['realisasi_rab']?>" required>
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
                                                                        <form method="post" action="<?= base_url('Kegiatan/hapus'); ?>">
                                                                            <div class="modal-body">
                                                                                Apakah anda yakin ingin menghapus <b><?=$data['projek'];?></b>?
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
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tambah Kegiatan</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="post" action="<?= base_url('Kegiatan/add'); ?>">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kode</label>
                        <input type="text" class="form-control" name="kode" required>
                    </div>
                    <div class="form-group">
                        <label>Projek</label>
                        <input type="text" class="form-control" name="projek" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Mulai</label>
                        <input type="date" class="form-control" name="mulai" required>
                    </div>
                    <div class="form-group">
                        <label>Pelaksanaan</label>
                        <input type="date" class="form-control" name="pelaksanaan" required>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select class="form-control" name="status" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="Belum">Belum</option>
                            <option value="Proses">Proses</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>PIC</label>
                        <input type="text" class="form-control" name="pic" required>
                    </div>
                    <div class="form-group">
                        <label>RAB</label>
                        <input type="number" class="form-control" name="rab" required>
                    </div>
                    <div class="form-group">
                        <label>Realisasi RAB</label>
                        <input type="number" class="form-control" name="realisasi_rab" required>
                    </div>
                    <button type="submit" class="btn btn-danger">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

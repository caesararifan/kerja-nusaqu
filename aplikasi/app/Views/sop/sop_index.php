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
                                            <li class="breadcrumb-item"><a href="<?= base_url('Home'); ?>"><i class="feather icon-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="#!"> SOP</a></li>
                                            <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>">Daftar SOP</a></li>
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
                                                <h5>Tabel Daftar SOP</h5>
                                            </div>
                                            <div class="col-2">
                                                <button class="btn btn-primary btn-sm" type="submit" data-toggle="modal" data-target="#add"><i class="feather icon-plus"></i> Tambah</button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-body table-border-style">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover" id="example2">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Nomor SOP</th>
                                                        <th>JUDUL</th>
                                                        <th>Kategori</th>
                                                        <th>File</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    $no=0;
                                                    foreach ($getSop as $data) {  
                                                        $id = $data['id'];
                                                        $no++;
                                                    ?>
                                                    <tr>
                                                        <td><?= $no ?></td>
                                                        <td><?= $data['judul'] ?></td>
                                                        <td><?= $data['deskripsi'] ?></td>
                                                        <td><?= $data['nama_kategori'] ?></td>
                                                        <td>
                                                            <?php if ($data['file_path']) { ?>
                                                                <a href="<?= base_url('uploads/sop/'.$data['file_path']); ?>" target="_blank" class="btn btn-info btn-sm">
                                                                    Lihat File
                                                                </a>
                                                            <?php } else { ?>
                                                                <span class="text-danger">Belum ada file</span>
                                                            <?php } ?>
                                                        </td>
                                                        <td>
                                                            <!-- Tombol Edit -->
                                                            <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#edit<?= $id; ?>"><i class="feather icon-edit-2"></i></button>
                                                            <!-- Tombol Hapus -->
                                                            <button class="btn btn-danger btn-sm" data-toggle="modal" data-target="#delete<?= $id; ?>"><i class="feather icon-trash"></i></button>

                                                            <!-- Edit Modal -->
                                                            <div class="modal fade" id="edit<?= $id; ?>">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                        <form method="post" action="<?= base_url('Sop/update'); ?>" enctype="multipart/form-data">
                                                                            <div class="modal-header">
                                                                                <h4 class="modal-title">Edit Data</h4>
                                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                            </div>
                                                                            
                                                                            <div class="modal-body">
                                                                                <div class="form-group">
                                                                                    <label>Judul SOP</label>
                                                                                    <input type="text" class="form-control" name="judul" value="<?= $data['judul'] ?>" required>
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <label>Deskripsi</label>
                                                                                    <textarea class="form-control" name="deskripsi" required><?= $data['deskripsi'] ?></textarea>
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <label>Kategori</label>
                                                                                    <select class="form-control" name="kategori_id" required>
                                                                                        <option value="">-- Pilih Kategori --</option>
                                                                                        <?php foreach ($getKategori as $kat) { ?>
                                                                                            <option value="<?= $kat['id']; ?>" <?= ($kat['id'] == $data['kategori_id']) ? 'selected' : '' ?>>
                                                                                                <?= $kat['nama_kategori']; ?>
                                                                                            </option>
                                                                                        <?php } ?>
                                                                                    </select>
                                                                                </div>
                                                                                <div class="form-group">
                                                                                    <label>Upload File SOP (PDF/DOC)</label>
                                                                                    <input type="file" class="form-control" name="file_path" accept=".pdf,.doc,.docx">
                                                                                    <?php if ($data['file_path']) { ?>
                                                                                        <small>File saat ini: <a href="<?= base_url('uploads/sop/'.$data['file_path']); ?>" target="_blank"><?= $data['file_path']; ?></a></small>
                                                                                    <?php } ?>
                                                                                </div>

                                                                                <input type="hidden" name="id" value="<?= $id; ?>">   
                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <button type="submit" class="btn btn-primary">Save</button>
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- Delete Modal -->
                                                            <div class="modal fade" id="delete<?= $id; ?>">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                        <form method="post" action="<?= base_url('Sop/hapus'); ?>">
                                                                            <div class="modal-header">
                                                                                <h4 class="modal-title">Hapus Data</h4>
                                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                            </div>
                                                                            
                                                                            <div class="modal-body">
                                                                                Apakah anda yakin ingin menghapus SOP <b><?= $data['judul']; ?></b> ?
                                                                                <input type="hidden" name="id" value="<?= $id; ?>">
                                                                            </div>
                                                                            <div class="modal-footer">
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

<!-- Add Modal -->
<div class="modal fade" id="add">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="<?= base_url('Sop/add'); ?>" enctype="multipart/form-data">
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Data</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                
                <div class="modal-body">
                    <div class="form-group">
                        <label>Judul SOP</label>
                        <input type="text" class="form-control" name="judul" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select class="form-control" name="kategori_id" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($getKategori as $kat) { ?>
                                <option value="<?= $kat['id']; ?>"><?= $kat['nama_kategori']; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Upload File SOP (PDF/DOC)</label>
                        <input type="file" class="form-control" name="file_path" accept=".pdf,.doc,.docx" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

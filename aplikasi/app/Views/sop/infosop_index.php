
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
                                        <h5>Tabel Daftar SOP</h5>
                                    </div>

                                    <div class="card-body table-border-style">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover" id="example2">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Judul</th>
                                                        <th>Deskripsi</th>
                                                        <th>Kategori</th>
                                                        <th>File</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    $no=0;
                                                    foreach ($getSop as $data) {  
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
                                                                    <i class="feather icon-download"></i> Download
                                                                </a>
                                                            <?php } else { ?>
                                                                <span class="text-danger">Belum ada file</span>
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
                        </div>
                        <!-- [ Main Content ] end -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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
                                            <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>">Laporan</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- [ breadcrumb ] end -->

                        <!-- [ Main Content ] start -->
                        <div class="row">
                            <!-- [ Filter Card ] start -->
                            <div class="col-sm-12 mb-3">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Filter Laporan</h5>
                                    </div>
                                    <div class="card-body">
                                        <form method="get" action="<?= base_url('Kegiatan/report'); ?>">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <label>Bulan</label>
                                                    <select class="form-control" name="bulan">
                                                        <?php 
                                                        for ($i=1; $i<=12; $i++) { 
                                                            $selected = ($bulan == $i) ? 'selected' : '';
                                                            echo "<option value='$i' $selected>".date('F', mktime(0,0,0,$i,10))."</option>";
                                                        } 
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Tahun</label>
                                                    <select class="form-control" name="tahun">
                                                        <?php 
                                                        $tahunSekarang = date('Y');
                                                        for ($t=$tahunSekarang-5; $t<=$tahunSekarang+1; $t++) {
                                                            $selected = ($tahun == $t) ? 'selected' : '';
                                                            echo "<option value='$t' $selected>$t</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-4 d-flex align-items-end">
                                                    <button type="submit" class="btn btn-primary">Tampilkan</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!-- [ Filter Card ] end -->

                            <!-- [ Table Card ] start -->
                            <div class="col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Tabel Laporan Kegiatan Non Rutin</h5>
                                    </div>
                                    <div class="card-body table-border-style">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover" id="example2">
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
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    $no=0;
                                                    if (!empty($getKegiatan)) {
                                                        foreach ($getKegiatan as $data) {  
                                                            $no++;
                                                    ?>
                                                    <tr>
                                                        <td><?= $no ?></td>
                                                        <td><?= $data['kode'] ?></td>
                                                        <td><?= $data['projek'] ?></td>
                                                        <td><?= $data['deskripsi'] ?></td>
                                                        <td><?= date('d-m-Y', strtotime($data['mulai'])) ?></td>
                                                        <td><?= date('d-m-Y', strtotime($data['pelaksanaan'])) ?></td>
                                                        <td><?= $data['status'] ?></td>
                                                        <td><?= $data['pic'] ?></td>
                                                        <td><?= rupiah($data['rab'])?></td>
                                                        <td><?= rupiah($data['realisasi_rab']) ?></td>
                                                    </tr>
                                                    <?php 
                                                        }
                                                    } else {
                                                        echo "<tr><td colspan='10' class='text-center'>Tidak ada data kegiatan</td></tr>";
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- [ Table Card ] end -->
                        </div>
                        <!-- [ Main Content ] end -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

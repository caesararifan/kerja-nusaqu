<style>
    /* Biar teks panjang di kolom Indikator KPI turun ke bawah */
    .table td, .table th {
        vertical-align: middle;
        word-wrap: break-word;
        white-space: normal;
    }

    /* Batasi lebar kolom Indikator KPI agar tidak terlalu lebar */
    .col-kpi {
        width: 40%;
    }
</style>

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
                                            <li class="breadcrumb-item"><a href="#!">KPI</a></li>
                                            <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>"><?= $nav; ?></a></li>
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
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5>Tabel KPI Kuantitatif Bulan <?= bulan($idBulan)?> <?= $Tahun ?></h5>

                                        <a href="<?= base_url('Kpi/infokuantitatif?bln='.$idBulan.'&tahun='.$Tahun.'&jenis='.$Jenis) ?>" 
                                        class="btn btn-sm btn-secondary">
                                            <i class="feather icon-arrow-left"></i> Back
                                        </a>

                                    </div>

                                    <div class="card-body table-border-style">
                                        <div class="table-responsive">
                                            <form method="post" action="<?= base_url('Kpi/updatenilai'); ?>">
                                                <table class="table table-striped table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th style="width:5%;">#</th>
                                                            <th class="col-kpi">Indikator KPI</th>
                                                            <th style="width:15%;">Isian</th>
                                                            <th style="width:15%;">Tgl Entri</th>
                                                            <th style="width:15%;">Tgl Nilai</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        $no = 0;
                                                        foreach ($getKpi as $data) {  
                                                            $id = $data['id_kpi'];
                                                           
                                                            $nilai = nilaihasilkpikuantitatifthn($id_ptk, $idBulan, $Tahun, $id);

                                                            $tgl_entri = tglentrikpikuantitatifthn($id_ptk, $idBulan, $Tahun);
                                                            $tgl_nilai = tglnilaikpikuantitatifthn($id_ptk, $idBulan, $Tahun);

                                                            $no++;

                                                            if ($nilai !== "" && $nilai !== null) {
                                                        ?>
                                                        <tr>
                                                            <td><?= $no ?></td>
                                                            <td><?= htmlspecialchars($data['nm_kpi'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td>
                                                                <input type="number" class="form-control" value="<?= $nilai ?>" name="nilai[]" required>
                                                                <input type="hidden" name="id_kpi[]" value="<?= $id; ?>">
                                                            </td>
                                                            <td><?= ($tgl_entri && $tgl_entri != '0000-00-00') ? date('d-m-Y', strtotime($tgl_entri)) : '-' ?></td>
                                                            <td><?= ($tgl_nilai && $tgl_nilai != '0000-00-00') ? date('d-m-Y', strtotime($tgl_nilai)) : '-' ?></td>
                                                        </tr>
                                                        <?php 
                                                            } 
                                                        } ?>
                                                    </tbody>
                                                </table>

                                                <div class="text-center mt-3">
                                                    <input type="hidden" name="id_ptk" value="<?= $id_ptk; ?>">
                                                    <input type="hidden" name="bln" value="<?= $idBulan; ?>">
                                                    <input type="hidden" name="tahun" value="<?= $Tahun; ?>">
                                                    <input type="hidden" name="jenis" value="<?= $Jenis; ?>">
                                                    <button type="submit" class="btn btn-info">Update</button>
                                                </div>
                                            </form>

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

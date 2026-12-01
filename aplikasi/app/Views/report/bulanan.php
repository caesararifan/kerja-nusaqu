 <style>
    #example2 thead.thead-dark th {
        background-color: #343a40 !important;
        color: #fff !important;
        border-color: #454d55 !important;
    }
</style>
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
                                                <li class="breadcrumb-item"><a href="#!"> Info Absensi</a></li>
                                                <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>"><?=$nav;?></a></li>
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
                                                <div class="col-6">
                                                <h5>Filter Data</h5>
                                                </div>
                                                
                                            </div>
                                            
                                        </div>
                                        <form method="post" action="<?= base_url('Absensi/bulanan'); ?>">
                                        <div class="card-body table-border-style">
                                            <form method="post" action="<?= base_url('Absensi/bulanan'); ?>">
                                                <div class="row mb-3">
                                                    <div class="col-md-3 col-6 mb-2 mb-md-0">
                                                        <label class="small mb-1">Bulan Awal</label>
                                                        <select class="form-control" name="bln_awal" required>
                                                            <option>Pilih Bulan</option>
                                                            <option value="1"  <?=(1==$getBlnAwal?'selected':'');?>>Januari</option>
                                                            <option value="2"  <?=(2==$getBlnAwal?'selected':'');?>>Februari</option>
                                                            <option value="3"  <?=(3==$getBlnAwal?'selected':'');?>>Maret</option>
                                                            <option value="4"  <?=(4==$getBlnAwal?'selected':'');?>>April</option>
                                                            <option value="5"  <?=(5==$getBlnAwal?'selected':'');?>>Mei</option>
                                                            <option value="6"  <?=(6==$getBlnAwal?'selected':'');?>>Juni</option>
                                                            <option value="7"  <?=(7==$getBlnAwal?'selected':'');?>>Juli</option>
                                                            <option value="8"  <?=(8==$getBlnAwal?'selected':'');?>>Agustus</option>
                                                            <option value="9"  <?=(9==$getBlnAwal?'selected':'');?>>September</option>
                                                            <option value="10" <?=(10==$getBlnAwal?'selected':'');?>>Oktober</option>
                                                            <option value="11" <?=(11==$getBlnAwal?'selected':'');?>>November</option>
                                                            <option value="12" <?=(12==$getBlnAwal?'selected':'');?>>Desember</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3 col-6 mb-2 mb-md-0">
                                                        <label class="small mb-1">Tahun Awal</label>
                                                        <select class="form-control" name="thn_awal" required>
                                                            <?php for($t=date('Y'); $t>=2022; $t--){ ?>
                                                                <option value="<?=$t;?>" <?=($t==$getThnAwal?'selected':'');?>>
                                                                    <?=$t;?>
                                                                </option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3 col-6">
                                                        <label class="small mb-1">Bulan Akhir</label>
                                                        <select class="form-control" name="bln_akhir" required>
                                                            <option>Pilih Bulan</option>
                                                            <option value="1"  <?=(1==$getBlnAkhir?'selected':'');?>>Januari</option>
                                                            <option value="2"  <?=(2==$getBlnAkhir?'selected':'');?>>Februari</option>
                                                            <option value="3"  <?=(3==$getBlnAkhir?'selected':'');?>>Maret</option>
                                                            <option value="4"  <?=(4==$getBlnAkhir?'selected':'');?>>April</option>
                                                            <option value="5"  <?=(5==$getBlnAkhir?'selected':'');?>>Mei</option>
                                                            <option value="6"  <?=(6==$getBlnAkhir?'selected':'');?>>Juni</option>
                                                            <option value="7"  <?=(7==$getBlnAkhir?'selected':'');?>>Juli</option>
                                                            <option value="8"  <?=(8==$getBlnAkhir?'selected':'');?>>Agustus</option>
                                                            <option value="9"  <?=(9==$getBlnAkhir?'selected':'');?>>September</option>
                                                            <option value="10" <?=(10==$getBlnAkhir?'selected':'');?>>Oktober</option>
                                                            <option value="11" <?=(11==$getBlnAkhir?'selected':'');?>>November</option>
                                                            <option value="12" <?=(12==$getBlnAkhir?'selected':'');?>>Desember</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3 col-6">
                                                        <label class="small mb-1">Tahun Akhir</label>
                                                        <select class="form-control" name="thn_akhir" required>
                                                            <?php for($t=date('Y'); $t>=2022; $t--){ ?>
                                                                <option value="<?=$t;?>" <?=($t==$getThnAkhir?'selected':'');?>>
                                                                    <?=$t;?>
                                                                </option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                        
                                                <div class="row">
                                                    <div class="col-md-5 col-12 mb-2 mb-md-0">
                                                        <select class="form-control" name="jenis" required>
                                                            <option value="All" <?=($Jenis == 0 || $Jenis == "All" ? 'selected' : '');?>>All</option>
                                                            <?php foreach ($getJenis as $data) { ?>
                                                            <option value="<?=$data['id_jenis_ptk'] ?>" <?=($Jenis == $data['id_jenis_ptk'] ? 'selected' : '');?>><?=$data['nama_jenis_ptk'] ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-5 col-12 mb-2 mb-md-0">
                                                        <select class="form-control" name="shift" required>
                                                            <option value="All" <?=($Shift == 0 || $Shift == "All" ? 'selected' : '');?>>All</option>
                                                            <?php foreach ($getShift as $data) { ?>
                                                            <option value="<?=$data['id_shift'] ?>" <?=($Shift == $data['id_shift'] ? 'selected' : '');?>><?=$data['nm_shift'] ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-2 col-12">
                                                        <button type="submit" class="btn btn-danger btn-block">Cari Data</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        </form>
                                    </div>
                                </div>
                                <!-- [ static-layout ] end -->
                            </div>
                            <div class="row">
                                <!-- [ static-layout ] start -->
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col">
                                                    <h5>Tabel Data Absensi Periode <?=bulan($getBlnAwal);?> <?=$getThnAwal;?> s/d <?=bulan($getBlnAkhir);?> <?=$getThnAkhir;?></h5>
                                                </div>
                                                
                                            </div>
                                            
                                        </div>
                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                                <table id="example2" class="table table-striped table-hover">
                                                    <thead class="thead-dark">
                                                        <tr class="text-center">
                                                            <th>#</th>
                                                            <th>NIP</th>
                                                            <th>Nama Pegawai</th>
                                                            <th>Jenis Kerja</th>
                                                            <th>Masuk</th>
                                                            <th>Terlambat</th>
                                                            <th>Sakit</th>
                                                            <th>Izin</th>
                                                            <th>Alpha</th>
                                                            <th>Cuti</th>
                                                            <th>Menit Keterlambatan</th>
                                                            <th>Persen Keterlambatan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                       <?php 
                                                            $no = 1;
                                                            foreach ($getPegawai as $data):  
                                                                $id = $data['id_ptk'];
                                                                $r  = $getRekap[$id] ?? [
                                                                    'masuk'=>0,'terlambat'=>0,'sakit'=>0,'izin'=>0,
                                                                    'alpha'=>0,'cuti'=>0,'tot_menit'=>0,'pros_terlambat'=>0
                                                                ];
                                                            ?>
                                                            <tr>
                                                                <td><?= $no++ ?></td>
                                                                <td><?= $data['nip'] ?></td>
                                                                <td><?= $data['nama_ptk'] ?></td>
                                                                <td><?= $data['nama_jenis_ptk'] ?></td>
                                                                <td class="text-center"><?= $r['masuk'] ?></td>
                                                                <td class="text-center"><?= $r['terlambat'] ?></td>
                                                                <td class="text-center"><?= $r['sakit'] ?></td>
                                                                <td class="text-center"><?= $r['izin'] ?></td>
                                                                <td class="text-center"><?= $r['alpha'] ?></td>
                                                                <td class="text-center"><?= $r['cuti'] ?></td>
                                                                <td class="text-center text-danger font-weight-bold"><?= $r['tot_menit'] ?> menit terlambat</td>
                                                                <td class="text-center text-primary font-weight-bold"><?= $r['pros_terlambat'] ?></td>
                                                            </tr>
                                                        <?php endforeach; ?>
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
    <script>
    $(document).ready(function() {
        // destroy instance default dari footer.php dulu
        if ($.fn.DataTable.isDataTable('#example2')) {
            $('#example2').DataTable().destroy();
        }
        
        new DataTable('#example2', {
            orderCellsTop: true,
            layout: {
                topStart: {
                    buttons: [
                        {
                            extend: 'excelHtml5',
                            text: '<i class="fas fa-file-excel"></i> Export Excel',
                            className: 'btn btn-success btn-sm',
                            title: 'Laporan Absensi Pegawai',
                            exportOptions: {
                                columns: [0,1,2,3,4,5,6,7,8,9,10,11],
                                format: {
                                    body: function (inner, rowidx, colidx, node) {
                                        if (colidx === 10) {
                                            return '\u200C' + inner.trim();
                                        }
                                        return inner;
                                    }
                                }
                            }
                        },
                        'copy', 'pdf', 'colvis'
                    ]
                }
            }
        });
    });
    </script>

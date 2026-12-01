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
                                        <form method="post" action="<?= base_url('Absensi'); ?>">
                                        <div class="card-body table-border-style">
                                            <div class="row">
                                                <div class="col-3">
                                                    <input type="date" class="form-control" name="tgl" required>
                                                </div>
                                                <div class="col-3">
                                                    <select class="form-control" name="jenis" required>
                                                        <option>Pilih Jenis Ketenagaan</option>
                                                        <option value="All">All</option>
                                                        <?php foreach ($getJenis as $data) { ?>
                                                        <option value="<?=$data['id_jenis_ptk'] ?>"><?=$data['nama_jenis_ptk'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <div class="col-3">
                                                    <select class="form-control" name="shift" required>
                                                        <option>Pilih Shift</option>
                                                        <option value="All">All</option>
                                                        <?php foreach ($getShift as $data) { ?>
                                                        <option value="<?=$data['id_shift'] ?>"><?=$data['nm_shift'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <div class="col-2">
                                                <button type="submit" class="btn btn-danger">Cari Data</button>
                                                </div>
                                            </div>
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
                                                <div class="col-8">
                                                <h5>Tabel Data Absensi Tanggal <?=formatTanggal($getTanggal);?></h5>
                                                </div>
                                               
                                            </div>
                                            
                                        </div>
                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                                <table id="example2" class="table table-striped table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>NIP</th>
                                                            <th>Nama Pegawai</th>
                                                            <th>Jenis Kerja</th>
                                                            <th>Jam Masuk</th>
                                                            <th>Foto</th>
                                                            <th>Lokasi</th>
                                                            <th>Koordinat</th>
                                                            <th>Status</th>
                                                            <th>Jam Pulang</th>
                                                            <th>Status Pulang</th>
                                                            <th>Keterangan</th>
                                                            <th>Foto</th>
                                                            <th>Lokasi</th>
                                                            <th>Koordinat</th>
                                                            <th>Total Jam</th>
                                                            <th>Total Jam Terlambat</th>
                                                        </tr>
                                                    </thead> 
                                                    <tbody>
                                                        <?php 
                                                        $no=0;
                                                        $tgl = date('Y-m-d');
                                                        foreach ($getAbsensi as $data) {  
                                                        $no++;
                                                        $induk =$data['nomor_absensi'];
                                                        $id =$data['id_ptk'];
                                                        $jm = jammasuk($id, $getTanggal);
                                                        $jampulang = jampulang($id,$getTanggal);
 
                                                        //ambil absen masuk
                                                        $db = \Config\Database::connect();
                                                        $builder_masuk = $db->table('tweb_pegawai_hadir');
                                                        $builder_masuk -> select('JAM,foto,longtitude');
                                                        $builder_masuk -> where('ID_PEGAWAI', $id);
                                                        $builder_masuk -> where('TANGGAL', $getTanggal);
                                                        $builder_masuk -> where('STATUS', 0);
                                                        $query_masuk =  $builder_masuk->get();
                                                        $row_masuk = $query_masuk->getRow();
                                                       
                                                        //ambil absen pulang
                                                        $builder_pulang = $db->table('tweb_pegawai_hadir');
                                                        $builder_pulang -> select('JAM,foto,longtitude,alasan_pulang');
                                                        $builder_pulang -> where('ID_PEGAWAI', $id);
                                                        $builder_pulang -> where('TANGGAL', $getTanggal);
                                                        $builder_pulang -> where('STATUS', 1);
                                                        $query_pulang =  $builder_pulang->get();
                                                        $row_pulang = $query_pulang->getRow();
                                                        

                                                        if(empty($jampulang || empty($jm))){

                                                        }else{
                                                            $diff    =strtotime($jampulang) - strtotime($jm);
                                                            $jam    =floor($diff / (60 * 60));
                                                            $menit    =$diff - $jam * (60 * 60);
                                                        }

                                                        //data shift
                                                        $id_shift = stsshift($id);
                                                        if($id_shift==1){
                                                            $query = $db->query("SELECT jam_masuk,jam_pulang FROM t_anggota_shift JOIN r_shift ON r_shift.id_shift = t_anggota_shift.id_shift where id_ptk='$id'");
                                                            $row = $query->getRow();
                                                            $jp = $row->jam_pulang;
                                                            $jam_masuk_aktual = $row->jam_masuk;
                                                        }else{
                                                            $hari = hari_ini();
                                                            $query = $db->query("SELECT jammasuk,jampulang FROM r_hari where nm_hari='$hari'");
                                                            $row = $query->getRow();
                                                            $jp = $row->jampulang;
                                                            $jam_masuk_aktual = $row->jammasuk;
                                                        } 

                                                        $tot_menit_terlambat =  totalMenitTerlambatPertanggal($id,$tgl,$tgl);
                                                        $pros_terlambat = 3*($tot_menit_terlambat/480);
                                                        $masterkinerja = mastergajikinerja($id,date('Y'));
                                                        $pot_kinerja =  ($masterkinerja*$pros_terlambat)/100;
                                                        ?>
                                                        <tr>
                                                            <td><?= $no ?></td>
                                                            <td><?= $data['nip'] ?></td>
                                                            <td><?= $data['nama_ptk'] ?></td>
                                                            <td><?= $data['nama_jenis_ptk'] ?></td>
                                                            <td>
                                                                <?php 
                                                                if($row_masuk){
                                                                    echo $row_masuk->JAM ;
                                                                }
                                                                ?>
                                                            </td>
                                                            <td>
                                                                <?php 
                                                                if($row_masuk){
                                                                    if(empty($row_masuk->foto)){
                                                                 ?>
                                                                    <button type="button" class="btn btn-warning btn-rounded btn-icon">
                                                                    <i class="feather icon-image"></i>
                                                                    </button>
                                                                <?php
                                                                    }else{
                                                                ?>
                                                                    <a href="<?=base_url()?>/image/selfi/<?=$row_masuk->foto;?>" data-lightbox="photos">
                                                                        <button type="button" class="btn btn-success btn-rounded btn-icon"><i class="feather icon-eye"></i></button>
                                                                    </a> 
                                                                <?php
                                                                    }
                                                                }
                                                                ?>
                                                            </td>
                                                            <td> 
                                                                <?php 
                                                                if($row_masuk){
                                                                ?>
                                                                <a href="<?= base_url('Absensi/map'); ?>/?lat=<?= $row_masuk->longtitude ?>" target="_blank">
                                                                    <button type="button" class="btn btn-warning btn-rounded btn-icon" <?php if(empty($row_masuk->longtitude)){?>disabled <?php } ?>>
                                                                        <i class="feather icon-map-pin"></i>
                                                                    </button>
                                                                </a>
                                                                <?php } ?>
                                                            </td>
                                                            <td>
                                                                <?php 
                                                                if($row_masuk){
                                                                    echo $row_masuk->longtitude;
                                                                }
                                                                ?>
                                                            </td>
                                                            <td><?= sts_absen($id,$getTanggal) ?></td>
                                                            <td>
                                                                <?php 
                                                                
                                                                   echo $jampulang;
                                                               
                                                                ?>
                                                            </td>
                                                            <td>
                                                                <?php 
                                                               
                                                                    if(($jampulang)<$jp){
                                                                        echo "Pulang Cepat";
                                                                    }else{
                                                                        echo "Pulang Normal";
                                                                    }
                                                               
                                                                ?>
                                                            </td>
                                                            <td>
                                                                <?php 
                                                                if($row_pulang){
                                                                    if(($row_pulang->JAM)<$jp){
                                                                        echo $row_pulang->alasan_pulang;
                                                                    }else{
                                                                        echo "";
                                                                    }
                                                                }
                                                                ?>
                                                            </td>
                                                            <td>
                                                                <?php 
                                                              
                                                                    if(empty($row_pulang->foto)){
                                                                 ?>
                                                                    <button type="button" class="btn btn-warning btn-rounded btn-icon">
                                                                    <i class="feather icon-image"></i>
                                                                    </button>
                                                                <?php
                                                                    }else{
                                                                ?>
                                                                    <a href="<?=base_url()?>/image/selfi/<?=$row_pulang->foto;?>" data-lightbox="photos">
                                                                        <button type="button" class="btn btn-success btn-rounded btn-icon"><i class="feather icon-eye"></i></button>
                                                                    </a> 
                                                                <?php
                                                                    }
                                                                
                                                                ?>
                                                            </td>
                                                            <td> 
                                                                <?php 
                                                                if(empty($jampulang)){

                                                                }else{
                                                                ?>
                                                                <a href="<?= base_url('Absensi/map'); ?>/?lat=<?= $row_pulang->longtitude ?>" target="_blank">
                                                                    <button type="button" class="btn btn-warning btn-rounded btn-icon" <?php if(empty($row_pulang->longtitude)){?>disabled <?php } ?>>
                                                                        <i class="feather icon-map-pin"></i>
                                                                    </button>
                                                                </a>
                                                                <?php } ?>
                                                            </td>
                                                            <td>
                                                                <?php 
                                                                if(empty($jampulang)){

                                                                }else{
                                                                    echo $row_pulang->longtitude;
                                                                }
                                                                ?>
                                                            </td>
                                                            <td>
                                                                <?php 
                                                                if(empty($jampulang || empty($jm))){
                                                                    echo "";
                                                                }else{
                                                                ?>
                                                                <?= $jam ?> jam, <?= floor( $menit / 60 )  ?> menit
                                                                <?php } ?>
                                                            </td>
                                                            <td>
                                                                <?= $tot_menit_terlambat ?> menit ( <?= round($pros_terlambat,2) ?>%) <br>
                                                                <?= rupiah($pot_kinerja) ?>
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
                                        if (colidx === 11) {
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

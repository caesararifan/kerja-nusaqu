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
                                                <li class="breadcrumb-item"><a href="#!"> Uang Makan</a></li>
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
                                        <form method="post" action="<?= base_url('Uangmakan/harian'); ?>">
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
                                                <h5>Tabel Data Uang Makan Tanggal <?=formatTanggal($getTanggal);?></h5>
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
                                                            <th>Jam Pulang</th>
                                                            <th>Total Jam</th>
                                                            <th>UM Awal</th>
                                                            <th>Potongan</th>
                                                            <th>UM Diperoleh</th>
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
                                                        $jampulang = jampulang($id,$getTanggal);

                                                        if(empty($jampulang)){

                                                        }else{
                                                            $diff    =strtotime($row_pulang->JAM) - strtotime($row_masuk->JAM);
                                                            $jam    =floor($diff / (60 * 60));
                                                            $menit    =$diff - $jam * (60 * 60);
                                                        }

                                                       
                                                        
                                                        //data shift
                                                        $id_shift = stsshift($id);
                                                        if($id_shift==1){
                                                            $query = $db->query("SELECT jam_pulang FROM t_anggota_shift JOIN r_shift ON r_shift.id_shift = t_anggota_shift.id_shift where id_ptk='$id'");
                                                            $row = $query->getRow();
                                                            $jp = $row->jam_pulang;
                                                        }else{
                                                            $hari = hari_ini();
                                                            $query = $db->query("SELECT jampulang FROM r_hari where nm_hari='$hari'");
                                                            $row = $query->getRow();
                                                            $jp = $row->jampulang;
                                                        } 

                                                        $transport = mastergajitransport($id,date('Y'));
                                                        $potum = potonganumharian($row_masuk->JAM);
                                                        $um = $transport - $potum;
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
                                                                
                                                                   echo $jampulang;
                                                               
                                                                ?>
                                                            </td>
                                                            <td>
                                                                <?php 
                                                                if(empty($jampulang)){
                                                                    echo "";
                                                                }else{
                                                                ?>
                                                                <?= $jam ?> jam, <?= floor( $menit / 60 )  ?> menit
                                                                <?php } ?>
                                                            </td>
                                                            <td><?= rupiah($transport) ?></td>
                                                            <td><?= rupiah($potum) ?></td>
                                                            <td><?= rupiah($um) ?></td>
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

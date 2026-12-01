<div class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="pcoded-inner-content">
                <div class="main-body">
                    <div class="page-wrapper">
                        <div class="page-header">
                            <div class="page-block">
                                <div class="row align-items-center">
                                    <div class="col-md-12">
                                        <div class="page-header-title">
                                            <h5 class="m-b-10"><?=$title;?></h5>
                                        </div>
                                        <ul class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="<?= base_url('Home'); ?>"><i class="feather icon-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="#!"> Master</a></li>
                                            <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>"><?=$nav;?></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-6">
                                <div class="card">
                                    <div class="card-body">
                                        <form method="get">
                                            <input type="hidden" name="sts_ptk" value="<?= $filterStatus ?>">
                                            <div class="form-row align-items-center">
                                                <div class="col-md-8">
                                                    <select class="form-control" name="cabang" required>
                                                        <option value="">-- Pilih Cabang --</option>
                                                        <?php foreach($getCabang as $cabang): ?>
                                                            <option value="<?= $cabang['id'] ?>" <?= ($filterCabang==$cabang['id'])?'selected':'' ?>>
                                                                <?= $cabang['nama_cabang'] ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-auto">
                                                    <button class="btn btn-primary">Tampilkan</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="card bg-info text-white">
                                    <div class="card-body">
                                        <h6>Jumlah Pegawai</h6>
                                        <h3>
                                            <?php 
                                                if($filterCabang){
                                                    $jmlPegawai = 0;
                                                    foreach($getPegawai as $p){
                                                        if($p['id_cabang'] == $filterCabang) $jmlPegawai++;
                                                    }
                                                    echo $jmlPegawai;
                                                } else {
                                                    echo '-';
                                                }
                                            ?>
                                        </h3>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php if($filterCabang): ?>
                        
                        <?php if(!empty($getKandidat)): ?>
                        <div class="row mb-4">
                            <div class="col-sm-12">
                                <div class="card border-warning" style="border-width: 2px;">
                                    <div class="card-header bg-warning text-dark">
                                        <h5 class="mb-0 text-dark"><i class="feather icon-bell"></i> Menunggu Approval (Karyawan Baru)</h5>
                                    </div>
                                    <div class="card-body table-border-style p-3">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover mb-0">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>Aksi</th>
                                                        <th>Nama Lengkap</th>
                                                        <th>KTP / No HP</th>
                                                        <th>Cabang (Request)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($getKandidat as $kandidat): ?>
                                                    <tr>
                                                        <td>
                                                            <button class="btn btn-success btn-sm" title="Review & Approve" data-toggle="modal" data-target="#modalApprove<?= $kandidat['id_ptk'] ?>">
                                                                <i class="feather icon-check-circle"></i> Review
                                                            </button>
                                                            <a href="<?= base_url('Pegawai/tolak_kandidat/'.$kandidat['id_ptk']) ?>" class="btn btn-danger btn-sm" title="Tolak / Hapus" onclick="return confirm('Tolak dan hapus data ini?')">
                                                                <i class="feather icon-trash-2"></i> Tolak
                                                            </a>
                                                        </td>
                                                        <td><strong><?= $kandidat['nama_ptk'] ?></strong></td>
                                                        <td>
                                                            <small>
                                                                NIK: <?= $kandidat['nik'] ?><br>
                                                                WA: <?= $kandidat['no_hp'] ?>
                                                            </small>
                                                        </td>
                                                        <td>
                                                            <?php 
                                                                if(!empty($kandidat['id_cabang'])) {
                                                                    echo "<span class='badge badge-info'>Ditentukan by Link</span>";
                                                                } else {
                                                                    echo "<span class='badge badge-secondary'>Belum Ditentukan</span>";
                                                                }
                                                            ?>
                                                        </td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="row align-items-center">
                                            <div class="col-sm-6">
                                                <h5 class="mb-2">Tabel Data Pegawai</h5>
                                                <div class="btn-group" role="group">
                                                    <a href="<?= base_url('Pegawai?cabang='.$filterCabang.'&sts_ptk=1') ?>" class="btn btn-sm <?= ($filterStatus == 1) ? 'btn-primary' : 'btn-outline-primary' ?>">
                                                        <i class="feather icon-user-check"></i> Aktif
                                                    </a>
                                                    <a href="<?= base_url('Pegawai?cabang='.$filterCabang.'&sts_ptk=2') ?>" class="btn btn-sm <?= ($filterStatus == 2) ? 'btn-danger' : 'btn-outline-danger' ?>">
                                                        <i class="feather icon-user-x"></i> Resign
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 text-right">
                                                <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#add">
                                                    <i class="feather icon-plus"></i> Tambah Data
                                                </button>
                                                <button class="btn btn-outline-primary btn-sm" data-toggle="modal" data-target="#modalGenerateLink">
                                                    <i class="feather icon-link"></i> Generate Link
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body table-border-style">
                                        <div class="table-responsive">
                                            <table id="example" class="table table-striped table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Aksi</th>
                                                        <th>Nama Pegawai</th>
                                                        <th>Divisi</th>
                                                        <th>Jabatan</th>
                                                        <th>No. BPJS</th>
                                                        <th>Alamat</th>
                                                        <th>Golongan Darah</th>
                                                        <th>Jenis Kelamin</th>
                                                        <th>Nomor HP</th>
                                                        <th>TTL</th>
                                                        <th>Tanggal Join</th>
                                                        <th>Maks Cuti</th>
                                                        <th>Status Pegawai</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    $no=0;
                                                    foreach ($getPegawai as $data) {  
                                                        $id = $data['id_ptk'];
                                                        $no++;
                                                    ?>
                                                    <tr> 
                                                        <td><?= $no ?></td>
                                                        <td>
                                                            <button class="btn btn-warning btn-sm" type="submit" data-toggle="modal" data-target="#edit<?=$id;?>" title="Edit"><i class="feather icon-edit-2"></i></button>
                                                            <button class="btn btn-info btn-sm" type="submit" data-toggle="modal" data-target="#editpass<?=$id;?>" title="Ganti Password"><i class="feather icon-lock"></i></button>
                                                            <button class="btn btn-secondary btn-sm" data-toggle="modal" data-target="#modalGantiCabang<?=$id?>" title="Ganti Cabang">
                                                                <i class="feather icon-repeat"></i>
                                                            </button>
                                                            <button class="btn btn-danger btn-sm" type="submit" data-toggle="modal" data-target="#delete<?=$id;?>" title="Hapus Permanen"><i class="feather icon-trash"></i></button>
                                                            
                                                            <?php if($data['status_ptk'] == 1): ?>
                                                            <button class="btn btn-dark btn-sm" type="submit" data-toggle="modal" data-target="#resign<?=$id;?>" title="Keluarkan Pegawai">
                                                                <i class="feather icon-log-out"></i>
                                                            </button>
                                                            <?php endif; ?>
                                                            
                                                            <?php if($data['status_ptk'] == 2): ?>
                                                            <button class="btn btn-success btn-sm" type="submit" data-toggle="modal" data-target="#reactivate<?=$id;?>" title="Aktifkan Kembali Pegawai">
                                                                <i class="feather icon-user-check"></i>
                                                            </button>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <?php if(empty($data['photo'])): ?>
                                                                    <img src="<?= base_url('image/pegawai/noimage.png') ?>" class="img-thumbnail mr-2" width="50">
                                                                <?php else: ?>
                                                                    <img src="<?= base_url('image/pegawai/'.$data['photo']) ?>" class="img-thumbnail mr-2" width="50">
                                                                <?php endif; ?>
                                                                <div style="line-height:1.3">
                                                                    <strong><?= $data['nama_ptk'] ?></strong><br>
                                                                    <small class="text-muted">
                                                                        <?= $data['nama_panggilan'] ?><br>
                                                                        NIP: <?= $data['nip'] ?> | NIK: <?= $data['nik'] ?>
                                                                    </small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td><?= $data['nm_divisi'] ?></td>
                                                        <td><?= $data['nama_jenis_ptk'] ?></td>
                                                        <td>
                                                            <small>
                                                                <strong>BPJS TK:</strong> <?= $data['no_bpjs_ketenagakerjaan'] ?: '-' ?><br>
                                                                <strong>BPJS Kes:</strong> <?= $data['no_bpjs_kesehatan'] ?: '-' ?>
                                                            </small>
                                                        </td>
                                                        <td>
                                                            <small>
                                                                <strong>Alamat KTP:</strong><br> <?= !empty($data['alamat']) ? $data['alamat'] : '-' ?><br>
                                                                <strong>Domisili:</strong><br> <?= !empty($data['alamat_domisili']) ? $data['alamat_domisili'] : '-' ?>
                                                            </small>
                                                        </td>
                                                        <td><?= goldarah($data['gol_darah']) ?></td>
                                                        <td><?= jk($data['kd_jenis_kelamin']) ?></td>
                                                        <td><?= $data['no_hp'] ?></td>
                                                        <td><?= $data['tempat_lahir'] ?>, <?= formatTanggal($data['tgl_lahir']) ?></td>
                                                        <td><?= empty($data['tgl_join']) ? "" : formatTanggal($data['tgl_join']) ?></td>
                                                        <td><?= $data['batas_cuti']==0 ? "Tidak ada" : $data['batas_cuti']." hari" ?></td>
                                                        <td>
                                                            <?php if($data['status_ptk']==1){ ?>
                                                                <span class="badge badge-success"><?= stsptk($data['status_ptk']) ?></span>
                                                            <?php }else{ ?>
                                                                <span class="badge badge-danger"><?= stsptk($data['status_ptk']) ?></span>
                                                            <?php } ?>
                                                            <br>
                                                            <?php if($data['sts_lokasi']==1){ ?>
                                                                <span class="badge badge-info"><i class="feather icon-map-pin"></i> Lokasi ON</span>
                                                            <?php }else{ ?>
                                                                <span class="badge badge-secondary"><i class="feather icon-slash"></i> Lokasi OFF</span>
                                                            <?php } ?>
                                                        </td>
                                                    </tr>

                                                    <div class="modal fade" id="edit<?=$id;?>">
                                                        <div class="modal-dialog modal-xl">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h4 class="modal-title">Edit Data</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                </div>
                                                                <form method="post" action="<?= base_url('Pegawai/update'); ?>" enctype="multipart/form-data">
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-sm-3">
                                                                                <div class="form-group">
                                                                                    <label>NIP</label>
                                                                                    <input type="number" class="form-control" name="nip" value="<?= $data['nip'] ?>" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3">
                                                                                <div class="form-group">
                                                                                    <label>NO KTP</label>
                                                                                    <input type="number" class="form-control" name="nik" value="<?= $data['nik'] ?>" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-4">
                                                                                <div class="form-group">
                                                                                    <label>Nama Pegawai</label>
                                                                                    <input type="text" class="form-control" name="nama" value="<?= $data['nama_ptk'] ?>" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-2">
                                                                                <div class="form-group">
                                                                                    <label>Inisial</label>
                                                                                    <input type="text" class="form-control" name="nm_panggilan" value="<?= $data['nama_panggilan'] ?>" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-6">
                                                                                <div class="form-group">
                                                                                    <label>Alamat Ktp</label>
                                                                                    <input type="text" class="form-control" name="alamat" value="<?= $data['alamat'] ?>" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-6">
                                                                                <div class="form-group">
                                                                                    <label>Alamat Domisili</label>
                                                                                    <input type="text" class="form-control" name="alamat_domisili" value="<?= $data['alamat_domisili'] ?>" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3">
                                                                                <div class="form-group">
                                                                                    <label>No BPJS Ketenagakerjaan</label>
                                                                                    <input type="number" class="form-control" name="bpjs_ketenagakerjaan" value="<?= $data['no_bpjs_ketenagakerjaan'] ?>" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3">
                                                                                <div class="form-group">
                                                                                    <label>No BPJS Kesehatan</label>
                                                                                    <input type="number" class="form-control" name="bpjs_kesehatan" value="<?= $data['no_bpjs_kesehatan'] ?>" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3">
                                                                                <div class="form-group">
                                                                                    <label>Golongan Darah</label>
                                                                                    <select class="form-control" name="gol_darah" required>
                                                                                        <option selected disabled value="">Pilih</option>
                                                                                        <option value="1" <?php if($data['gol_darah']==1) { ?> selected="" <?php } ?>>A</option>
                                                                                        <option value="2" <?php if($data['gol_darah']==2) { ?> selected="" <?php } ?>>B</option>
                                                                                        <option value="3" <?php if($data['gol_darah']==3) { ?> selected="" <?php } ?>>AB</option>
                                                                                        <option value="4" <?php if($data['gol_darah']==4) { ?> selected="" <?php } ?>>O</option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3">
                                                                                <div class="form-group">
                                                                                    <label>Jenis Kelamin</label>
                                                                                    <select class="form-control" name="jk" required>
                                                                                        <option>Pilih</option>
                                                                                        <option value="1" <?php if($data['kd_jenis_kelamin']==1) { ?> selected="" <?php } ?>>Laki-laki</option>
                                                                                        <option value="2" <?php if($data['kd_jenis_kelamin']==2) { ?> selected="" <?php } ?>>Perempuan</option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3">
                                                                                <div class="form-group">
                                                                                    <label>Nomor HP</label>
                                                                                    <input type="number" class="form-control" name="hp" value="<?= $data['no_hp'] ?>" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3">
                                                                                <div class="form-group">
                                                                                    <label>Tempat Lahir</label>
                                                                                    <input type="text" class="form-control" name="tempat_lahir" value="<?= $data['tempat_lahir'] ?>" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3">
                                                                                <div class="form-group">
                                                                                    <label>Tanggal Lahir</label>
                                                                                    <input type="date" class="form-control" name="tgl_lahir" value="<?= $data['tgl_lahir'] ?>" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3">
                                                                                <div class="form-group">
                                                                                    <label>Divisi</label>
                                                                                    <select class="form-control" name="divisi" required>
                                                                                        <?php foreach ($getDivisi as $data_jenis) { ?>
                                                                                        <option value="<?=$data_jenis['id_divisi'] ?>" <?php if($data_jenis['id_divisi']==$data['id_divisi']) { ?> selected="" <?php } ?>><?=$data_jenis['nm_divisi'] ?></option>
                                                                                        <?php } ?>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3">
                                                                                <div class="form-group">
                                                                                    <label>Jenis Kerja</label>
                                                                                    <select class="form-control" name="jenis" required>
                                                                                        <?php foreach ($getJenis as $data_jenis) { ?>
                                                                                        <option value="<?=$data_jenis['id_jenis_ptk'] ?>" <?php if($data_jenis['id_jenis_ptk']==$data['id_jenis_ptk']) { ?> selected="" <?php } ?>><?=$data_jenis['nama_jenis_ptk'] ?></option>
                                                                                        <?php } ?>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3">
                                                                                <div class="form-group">
                                                                                    <label>Tanggal Join</label>
                                                                                    <input type="date" class="form-control" name="tgl_join" value="<?= $data['tgl_join'] ?>" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3">
                                                                                <div class="form-group">
                                                                                    <label>Maksimal Cuti (hari)</label>
                                                                                    <input type="number" class="form-control" name="maks_cuti"  value="<?= $data['batas_cuti'] ?>" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3">
                                                                                <div class="form-group">
                                                                                    <label>Status Pegawai</label>
                                                                                    <select class="form-control" name="sts" required>
                                                                                        <option>Pilih</option>
                                                                                        <option value="1" <?php if($data['status_ptk']==1) { ?> selected="" <?php } ?>>Aktif</option>
                                                                                        <option value="2" <?php if($data['status_ptk']==2) { ?> selected="" <?php } ?>>Resign</option>
                                                                                        <option value="3" <?php if($data['status_ptk']==3) { ?> selected="" <?php } ?>>PHK</option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-3">
                                                                                <div class="form-group">
                                                                                    <label>Lokasi Absensi</label>
                                                                                    <select class="form-control" name="sts_lokasi" required>
                                                                                        <option value="1" <?= ($data['sts_lokasi']==1)?'selected':'' ?>>ON (Wajib Lokasi)</option>
                                                                                        <option value="0" <?= ($data['sts_lokasi']==0)?'selected':'' ?>>OFF (Tanpa Lokasi)</option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-6">
                                                                                <label>Foto Pegawai</label>
                                                                                <div class="form-group">
                                                                                    <div class="custom-file">
                                                                                        <input type="file" name="file" class="custom-file-input">
                                                                                        <label class="custom-file-label">Pilih Foto (kosongi jika tidak ada perubahan)...</label>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <input type="hidden" class="form-control" name="cabang" value="<?=$filterCabang;?>" required> 
                                                                        <input type="hidden" class="form-control" name="id" value="<?=$id;?>" required>   
                                                                        <button type="submit" class="btn btn-danger">Save</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="modal fade" id="editpass<?=$id;?>">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h4 class="modal-title">Edit Data Password</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                </div>
                                                                <form method="post" action="<?= base_url('Pegawai/updatepassword'); ?>">
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-sm-12">
                                                                                <div class="form-group">
                                                                                    <label>Nama</label>
                                                                                    <input type="text" class="form-control" readonly value="<?=$data['nama_ptk']?>" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-12">
                                                                                <div class="form-group">
                                                                                    <label>Password</label>
                                                                                    <input type="text" class="form-control" name="password1" required>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-12">
                                                                                <div class="form-group">
                                                                                    <label>Ulangi Password</label>
                                                                                    <input type="text" class="form-control" name="password2" required>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <input type="hidden" class="form-control" name="id" value="<?=$id;?>" required> 
                                                                        <input type="hidden" class="form-control" name="cabang" value="<?=$filterCabang;?>" required>   
                                                                        <button type="submit" class="btn btn-danger">Save</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="modal fade" id="modalGantiCabang<?=$id?>" tabindex="-1" role="dialog">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <!-- Ubah action form agar tidak menggunakan URL Segment -->
                                                                <form method="post" action="<?= base_url('Pegawai/gantiCabang') ?>">
                                                                    
                                                                    <!-- Ganti nama input hidden menjadi id_ptk (bukan id_cabang) -->
                                                                    <input type="hidden" name="id_ptk" value="<?= $data['id_ptk'] ?>">
                                                                    
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">Ganti Cabang Pegawai</h5>
                                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="form-group">
                                                                            <label>Nama Pegawai</label>
                                                                            <input type="text" class="form-control" value="<?= $data['nama_ptk'] ?>" readonly>
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <!-- Dropdown ini yang akan mengirimkan nilai id_cabang baru -->
                                                                            <label>Pilih Cabang Baru</label>
                                                                            <select name="id_cabang" class="form-control" required>
                                                                                <option value="">-- Pilih Cabang --</option>
                                                                                <?php foreach($getCabang as $c): ?>
                                                                                    <option value="<?= $c['id'] ?>" <?= ($data['id_cabang']==$c['id'])?'selected':'' ?>>
                                                                                        <?= $c['nama_cabang'] ?>
                                                                                    </option>
                                                                                <?php endforeach; ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="submit" class="btn btn-success"><i class="feather icon-save"></i> Simpan</button>
                                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="feather icon-x"></i> Batal</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="modal fade" id="delete<?=$id?>">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h4 class="modal-title">Hapus Data</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                </div>
                                                                <form method="post" action="<?= base_url('Pegawai/hapus'); ?>">
                                                                    <div class="modal-body">
                                                                        Apakah anda yakin ingin menghapus Data user <?=$data['nama_ptk'];?>?
                                                                        <input type="hidden" name="id" value="<?=$id;?>">
                                                                        <input type="hidden" class="form-control" name="cabang" value="<?=$filterCabang;?>" required> 
                                                                        <br><br>
                                                                        <button type="submit" class="btn btn-danger">Delete</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                </div>
                                            </div>

                                            <div class="modal fade" id="resign<?=$id?>">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-dark text-white">
                                                            <h4 class="modal-title text-white">Keluarkan Pegawai</h4>
                                                            <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                                        </div>
                                                        <form method="post" action="<?= base_url('Pegawai/resign'); ?>">
                                                            <div class="modal-body">
                                                                <div class="alert alert-warning">
                                                                    Apakah anda yakin ingin memberhentikan/mengeluarkan pegawai <b><?=$data['nama_ptk'];?></b>? 
                                                                    <br><br><i>Status pegawai ini akan diubah menjadi Resign dan datanya akan dipindahkan ke tab Resign.</i>
                                                                </div>
                                                                <input type="hidden" name="id" value="<?=$id;?>">
                                                                <input type="hidden" class="form-control" name="cabang" value="<?=$filterCabang;?>"> 
                                                                <br>
                                                                <div class="text-right">
                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                                    <button type="submit" class="btn btn-dark">Ya, Keluarkan</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="modal fade" id="reactivate<?=$id?>">
                                                <div class="modal-dialog">
                                                    <div class="modal-content border-success">
                                                        <div class="modal-header bg-success text-white">
                                                            <h4 class="modal-title text-white">Aktifkan Kembali Pegawai</h4>
                                                            <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                                        </div>
                                                        <form method="post" action="<?= base_url('Pegawai/reactivate'); ?>">
                                                            <div class="modal-body">
                                                                <div class="alert alert-success">
                                                                    Apakah anda yakin ingin mengaktifkan kembali pegawai <b><?=$data['nama_ptk'];?></b>? 
                                                                    <br><br><i>Status pegawai ini akan diubah kembali menjadi Aktif dan datanya akan dipindahkan ke tab Aktif.</i>
                                                                </div>
                                                                <input type="hidden" name="id" value="<?=$id;?>">
                                                                <input type="hidden" class="form-control" name="cabang" value="<?=$filterCabang;?>"> 
                                                                <br>
                                                                <div class="text-right">
                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                                    <button type="submit" class="btn btn-success">Ya, Aktifkan</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                                <?php } ?> 
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="alert alert-info">Silakan pilih cabang terlebih dahulu untuk menampilkan pegawai.</div>
                        <?php endif; ?>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modalGenerateLink" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Buat Link Form Karyawan Baru</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Pilih Penempatan Cabang</label>
                    <select id="pilihCabangLink" class="form-control">
                        <option value="">-- Bebas / Belum Ditentukan (Set nanti) --</option>
                        <?php foreach($getCabang as $cabang): ?>
                            <option value="<?= $cabang['id'] ?>"><?= $cabang['nama_cabang'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <small class="text-muted d-block mt-1">Jika dikosongkan, HR pusat bisa menentukan cabang saat melakukan verifikasi Approval.</small>
                </div>
                
                <div class="form-group mt-3" id="areaHasilLink" style="display:none;">
                    <label class="text-success font-weight-bold">Link Berhasil Dibuat:</label>
                    <textarea id="teksLinkKaryawan" class="form-control" rows="2" readonly></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" onclick="eksekusiGenerateLink()">
                    <i class="feather icon-copy"></i> Generate & Copy
                </button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="add">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tambah Data Pegawai</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form class="was-validated" method="post" action="<?= base_url('Pegawai/add'); ?>" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>NIP</label>
                                <input type="number" class="form-control" name="nip" required>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>NO KTP</label>
                                <input type="number" class="form-control" name="nik" required>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label>Nama Pegawai</label>
                                <input type="text" class="form-control" name="nama" required>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label>Inisial</label>
                                <input type="text" class="form-control" name="nm_panggilan" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Alamat Ktp</label>
                                <input type="text" class="form-control" name="alamat" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Alamat Domisili</label>
                                <input type="text" class="form-control" name="alamat_domisili" required>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>No BPJS Ketenagakerjaan</label>
                                <input type="number" class="form-control" name="bpjs_ketenagakerjaan" required>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>No BPJS Kesehatan</label>
                                <input type="number" class="form-control" name="bpjs_kesehatan" required>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Golongan Darah</label>
                                <select class="form-control" name="gol_darah" required>
                                    <option selected disabled value="">Pilih</option>
                                    <option value="1">A</option>
                                    <option value="2">B</option>
                                    <option value="3">AB</option>
                                    <option value="4">O</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Jenis Kelamin</label>
                                <select class="form-control" name="jk" required>
                                    <option selected disabled value="">Pilih</option>
                                    <option value="1">Laki-laki</option>
                                    <option value="2">Perempuan</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Nomor HP</label>
                                <input type="number" class="form-control" name="hp" required>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Tempat Lahir</label>
                                <input type="text" class="form-control" name="tempat_lahir" required>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Tanggal Lahir</label>
                                <input type="date" class="form-control" name="tgl_lahir" required>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Divisi</label>
                                <select class="form-control" name="divisi" required>
                                    <option selected disabled value="">Pilih</option>
                                    <?php foreach ($getDivisi as $data) { ?>
                                    <option value="<?=$data['id_divisi'] ?>"><?=$data['nm_divisi'] ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Jenis Kerja</label>
                                <select class="form-control" name="jenis" required>
                                    <option selected disabled value="">Pilih</option>
                                    <?php foreach ($getJenis as $data) { ?>
                                    <option value="<?=$data['id_jenis_ptk'] ?>"><?=$data['nama_jenis_ptk'] ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Tanggal Join</label>
                                <input type="date" class="form-control" name="tgl_join" required>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Maksimal Cuti (hari)</label>
                                <input type="number" class="form-control" name="maks_cuti" required>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Status Pegawai</label>
                                <select class="form-control" name="sts" required>
                                    <option selected disabled value="">Pilih</option>
                                    <option value="1">Aktif</option>
                                    <option value="2">Resign</option>
                                    <option value="3">PHK</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Lokasi Absensi</label>
                                <select class="form-control" name="sts_lokasi" required>
                                    <option value="1" selected>ON (Wajib Lokasi)</option>
                                    <option value="0">OFF (Tanpa Lokasi)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <div class="custom-file">
                                    <input type="file" name="file" class="custom-file-input" required>
                                    <label class="custom-file-label">Pilih Foto...</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" class="form-control" name="cabang" value="<?=$filterCabang;?>" required> 
                    <button type="submit" class="btn btn-primary">Save Manual</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if(!empty($getKandidat)): ?>
    <?php foreach ($getKandidat as $kandidat): ?>
    <div class="modal fade" id="modalApprove<?= $kandidat['id_ptk'] ?>">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-success">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title text-white"><i class="feather icon-user-check"></i> Verifikasi & Approve: <?= $kandidat['nama_ptk'] ?></h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                
                <form action="<?= base_url('Pegawai/approve_kandidat') ?>" method="post">
                    <input type="hidden" name="id_ptk" value="<?= $kandidat['id_ptk'] ?>">
                    <input type="hidden" name="nik" value="<?= $kandidat['nik'] ?>">
                    
                    <div class="modal-body">
                        <div class="alert alert-warning py-2">
                            <small><b>Perhatian:</b> Silakan lengkapi data administratif perusahaan di bawah ini. Setelah di-approve, sistem akan membuatkan password otomatis.</small>
                        </div>
                        
                        <div class="row">
                            <div class="col-sm-6 form-group">
                                <label>Pilih Penempatan Cabang <span class="text-danger">*</span></label>
                                <select class="form-control" name="id_cabang" required>
                                    <option value="">-- Pilih Cabang --</option>
                                    <?php foreach($getCabang as $cab): ?>
                                        <option value="<?= $cab['id'] ?>" <?= ($kandidat['id_cabang'] == $cab['id']) ? 'selected' : '' ?>>
                                            <?= $cab['nama_cabang'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-sm-6 form-group">
                                <label>NIP (Nomor Induk Pegawai) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="nip" required placeholder="Generate NIP">
                            </div>
                            
                            <div class="col-sm-6 form-group">
                                <label>Divisi <span class="text-danger">*</span></label>
                                <select class="form-control" name="divisi" required>
                                    <option selected disabled value="">Pilih</option>
                                    <?php foreach ($getDivisi as $div) { ?>
                                        <option value="<?=$div['id_divisi'] ?>"><?=$div['nm_divisi'] ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-sm-6 form-group">
                                <label>Jenis Kerja <span class="text-danger">*</span></label>
                                <select class="form-control" name="jenis" required>
                                    <option selected disabled value="">Pilih</option>
                                    <?php foreach ($getJenis as $jn) { ?>
                                        <option value="<?=$jn['id_jenis_ptk'] ?>"><?=$jn['nama_jenis_ptk'] ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="col-sm-4 form-group">
                                <label>Tanggal Join Efektif <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="tgl_join" required>
                            </div>
                            <div class="col-sm-4 form-group">
                                <label>Batas Cuti (Hari) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="maks_cuti" required value="12">
                            </div>
                            <div class="col-sm-4 form-group">
                                <label>Lokasi Absensi <span class="text-danger">*</span></label>
                                <select class="form-control" name="sts_lokasi" required>
                                    <option value="1" selected>ON (Wajib Lokasi)</option>
                                    <option value="0">OFF (Tanpa Lokasi)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success"><i class="feather icon-check-circle"></i> Approve & Simpan</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>

<script>
function eksekusiGenerateLink() {
    let idCabang = document.getElementById('pilihCabangLink').value;
    
    let currentTime = Math.floor(Date.now() / 1000); 
    let randomStr = Math.random().toString(36).substr(2, 6);
    
    let rawToken = randomStr + "_" + currentTime;
    
    let secureToken = btoa(rawToken); 
    
    let finalLink = "<?= base_url('Kandidat/isi_data?token=') ?>" + secureToken;
    
    if(idCabang !== "") {
        finalLink += "&cabang=" + idCabang;
    }
    
    document.getElementById('areaHasilLink').style.display = 'block';
    let textareaResult = document.getElementById('teksLinkKaryawan');
    textareaResult.value = finalLink;
    
    textareaResult.select();
    textareaResult.setSelectionRange(0, 99999); 
    
    navigator.clipboard.writeText(finalLink).then(function() {
        alert("Sukses! \nLink ini akan otomatis kadaluarsa dalam waktu 3 Hari.");
    }, function(err) {
        alert("Berhasil membuat link, silakan copy manual teks di kolom.");
    });
}
</script>
</script>
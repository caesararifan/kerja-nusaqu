<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body { background-color: #f4f7fa; }
        .card { border-radius: 10px; border: none; }
        .card-header { border-radius: 10px 10px 0 0 !important; }
    </style>
</head>
<body>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white text-center">
                    <h5 class="mb-0 text-white">Lengkapi Data Diri Anda</h5>
                    <small>Form Data Diri Karyawan Baru</small>
                </div>
                <div class="card-body">
                    <div class="alert alert-info py-2">
                        <small>Silakan isi form berikut dengan teliti. Data bertanda <span class="text-danger">*</span> wajib diisi.</small>
                    </div>

                    <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger font-weight-bold">
                        <?= session()->getFlashdata('error'); ?>
                    </div>
                    <?php endif; ?>
                    <form method="post" action="<?= base_url('Kandidat/save_data'); ?>" enctype="multipart/form-data">
                        <input type="hidden" name="token" value="<?= $token; ?>">
                        <input type="hidden" name="id_cabang" value="<?= $cabang; ?>">

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Nomor KTP (NIK) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="nik" required placeholder="16 Digit Angka">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Nama Lengkap (Sesuai KTP) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nama" required>
                            </div>
                            
                            <div class="col-md-6 form-group">
                                <label>Nama Panggilan</label>
                                <input type="text" class="form-control" name="nm_panggilan">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Jenis Kelamin <span class="text-danger">*</span></label>
                                <select class="form-control" name="jk" required>
                                    <option selected disabled value="">-- Pilih --</option>
                                    <option value="1">Laki-laki</option>
                                    <option value="2">Perempuan</option>
                                </select>
                            </div>

                            <div class="col-md-12 form-group">
                                <label>Alamat Sesuai KTP <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="alamat" rows="2" required></textarea>
                            </div>
                            <div class="col-md-12 form-group">
                                <label>Alamat Domisili (Saat ini)</label>
                                <textarea class="form-control" name="alamat_domisili" rows="2"></textarea>
                                <small class="text-muted">Kosongi jika sama dengan alamat KTP.</small>
                            </div>

                            <div class="col-md-6 form-group">
                                <label>Tempat Lahir <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="tempat_lahir" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Tanggal Lahir <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="tgl_lahir" required>
                            </div>

                            <div class="col-md-6 form-group">
                                <label>Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="hp" required placeholder="08xxxxxxxx">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Golongan Darah</label>
                                <select class="form-control" name="gol_darah">
                                    <option selected disabled value="">-- Pilih --</option>
                                    <option value="1">A</option>
                                    <option value="2">B</option>
                                    <option value="3">AB</option>
                                    <option value="4">O</option>
                                </select>
                            </div>

                            <div class="col-md-6 form-group">
                                <label>No BPJS Ketenagakerjaan</label>
                                <input type="number" class="form-control" name="bpjs_ketenagakerjaan">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>No BPJS Kesehatan</label>
                                <input type="number" class="form-control" name="bpjs_kesehatan">
                            </div>

                            <div class="col-md-12 form-group mt-2">
                                <label>Upload Foto Diri (Maks 2MB) <span class="text-danger">*</span></label><br>
                                <input type="file" name="file" class="form-control-file" required accept=".jpg,.jpeg,.png">
                            </div>
                        </div>

                        <hr>
                        <button type="submit" class="btn btn-primary btn-block btn-lg mt-3">Kirim Data Diri</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
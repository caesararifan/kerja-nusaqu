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
                                                <li class="breadcrumb-item"><a href="#!"> KPI</a></li>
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
                                            <div class="alert alert-info">
                                                <b>Total Bobot:</b> <span id="totalBobot"><?= array_sum(array_column($getKpi, 'bobot')) ?></span>% 
                                                <span id="warningBobot" class="text-danger font-weight-bold"></span>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <form method="get" action="<?= base_url('Kpi'); ?>">
                                                        <div class="form-inline">
                                                            <label class="mr-2">Filter Divisi</label>
                                                            <select name="divisi" class="form-control" onchange="this.form.submit()">
                                                                <option value="">-- Semua Divisi --</option>
                                                                <?php foreach($divisi as $d): ?>
                                                                    <option value="<?= $d['id_divisi']; ?>" 
                                                                        <?= ($id_divisi == $d['id_divisi']) ? 'selected' : ''; ?>>
                                                                        <?= $d['nm_divisi']; ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="col-md-6 text-right">
                                                    <button class="btn btn-primary btn-sm" <?php if($id_divisi==0){?>disabled <?php } ?> type="button" data-toggle="modal" data-target="#add">
                                                        <i class="feather icon-plus"></i> Tambah
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-10">
                                                <h5>Tabel Kpi Kuantitatif</h5>
                                                </div>
                                               
                                            </div>
                                            
                                       
                                        </div>
                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                                <table class="table table-striped table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Indikator KPI</th>
                                                            <th>Skala Nilai</th>
                                                            <th>Bobot (%)</th>
                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        $no=0;
                                                        foreach ($getKpi as $data) {  
                                                            $id = $data['id_kpi'];
                                                        $no++;
                                                        ?>
                                                        <tr>
                                                            <td><?= $no ?></td>
                                                          
                                                            <td><?= htmlspecialchars($data['nm_kpi'], ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td>
                                                                <?php 
                                                                $db = \Config\Database::connect();
                                                                $builder = $db->table('skala');
                                                                $builder->where('id_kpi', $id);
                                                                $all =  $builder->countAllResults();
                                                                ?>
                                                                <form method="post" action="<?= base_url('Kpi/skala'); ?>">
                                                                <input type="hidden" class="form-control" name="id" value="<?=$id;?>" required>
                                                                <button type="submit" class="btn  btn-icon btn-info"><?=$all;?></button>
                                                                </form>
                                                            </td>
                                                            <td><?= $data['bobot'] ?></td>
                                                            <td>
                                                                <button class="btn btn-warning btn-sm" type="submit" data-toggle="modal" data-target="#edit<?=$id;?>"><i class="feather icon-edit-2"></i></button>
                                                                <button class="btn btn-danger btn-sm" type="submit" data-toggle="modal" data-target="#delete<?=$id;?>"><i class="feather icon-trash"></i></button>
                                                            
                                                                <!-- Edit The Modal -->
                                                                <div class="modal fade" id="edit<?=$id;?>">
                                                                    <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                                
                                                                    <!-- Modal Header -->
                                                                    <div class="modal-header">
                                                                    <h4 class="modal-title">Edit Data</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                    </div>
                                                                                    
                                                                    <!-- Modal body -->
                                                                    <form method="post" action="<?= base_url('Kpi/update'); ?>">
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                               
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Nama Indikator</label>
                                                                                        <input type="text" class="form-control" name="nama" value="<?=$data['nm_kpi']?>" required>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-sm-12">
                                                                                    <div class="form-group">
                                                                                        <label>Bobot</label>
                                                                                        <input type="number" class="form-control" name="bobot" value="<?=$data['bobot']?>" required>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <input type="hidden" name="divisi" value="<?=$id_divisi;?>">
                                                                            <input type="hidden" class="form-control" name="id" value="<?=$id;?>" required>   
                                                                            <button type="submit" class="btn btn-danger">Save</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                                </div>
                                                                </div>

                                                             
                                                                <!-- delete The Modal -->
                                                                <div class="modal fade" id="delete<?=$id?>">
                                                                    <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                                
                                                                    <!-- Modal Header -->
                                                                    <div class="modal-header">
                                                                    <h4 class="modal-title">Hapus Data</h4>
                                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                    </div>
                                                                                    
                                                                    <!-- Modal body -->
                                                                    <form method="post" action="<?= base_url('Kpi/hapus'); ?>">
                                                                        <div class="modal-body">
                                                                            Apakah anda yakin ingin menghapus Data <?=$data['nm_kpi'];?>?
                                                                            <input type="hidden" name="id" value="<?=$id;?>">
                                                                            <input type="hidden" name="divisi" value="<?=$id_divisi;?>">
                                                                            <br>
                                                                            <br>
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

<!-- Edit The Modal -->
<div class="modal fade" id="add">
<div class="modal-dialog">
<div class="modal-content">
            
<!-- Modal Header -->
<div class="modal-header">
<h4 class="modal-title">Tambah Data</h4>
<button type="button" class="close" data-dismiss="modal">&times;</button>
</div>
                
<!-- Modal body -->
<form class="was-validated" method="post" action="<?= base_url('Kpi/add'); ?>">
    <div class="modal-body">
        <div class="row">
            <div class="col-sm-12">
                <div class="form-group">
                    <label>Nama Indikator</label>
                    <input type="text" class="form-control" name="nama" required>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="form-group">
                    <label>Bobot</label>
                    <input type="number" class="form-control" name="bobot" required>
                </div>
            </div>
        </div>
        <input type="hidden" name="divisi" value="<?=$id_divisi;?>">
        <button type="submit" class="btn btn-danger">Save</button>
    </div>
</form>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    let totalLama = parseInt(document.getElementById("totalBobot").textContent);

    // 🚀 VALIDASI INPUT DI MODAL TAMBAH KPI
    document.querySelector("#add form")?.addEventListener("submit", function(e) {
        let bobotBaru = parseInt(document.querySelector("#add input[name='bobot']").value);

        if (totalLama + bobotBaru > 100) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Bobot Melebihi 100%',
                text: 'Total bobot seluruh KPI tidak boleh melebihi 100%.',
                confirmButtonColor: '#d33'
            });
        }
    });

    // 🚀 VALIDASI INPUT DI MODAL EDIT KPI
    document.querySelectorAll("[id^='edit']").forEach(modal => {
        modal.querySelector("form")?.addEventListener("submit", function(e) {

            let bobotLama = parseInt(this.querySelector("input[name='bobot']").getAttribute("value"));
            let bobotBaru = parseInt(this.querySelector("input[name='bobot']").value);

            let totalSesudah = totalLama - bobotLama + bobotBaru;

            if (totalSesudah > 100) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Bobot Melebihi 100%',
                    text: 'Total bobot setelah perubahan tidak boleh lebih dari 100%.',
                    confirmButtonColor: '#d33'
                });
            }
        });
    });

    // 🚨 MARKING JIKA TOTAL SUDAH MELEBIHI 100 (ANTISIPASI)
    if (totalLama > 100) {
        document.getElementById("warningBobot").textContent = " (MELEBIHI BATAS!)";
        document.getElementById("warningBobot").style.color = "red";
    }
});
</script>

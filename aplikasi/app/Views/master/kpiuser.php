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
                            <div class="row">
                                <!-- [ static-layout ] start -->
                                <div class="col-sm-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-6">
                                                <h5>Filter Data</h5>
                                                </div>
                                                
                                            </div>
                                            
                                        </div>
                                        <form method="post" action="<?= base_url('Kpiuser'); ?>">
                                            <div class="card-body table-border-style">
                                                <div class="row align-items-end">

                                                    <div class="col-md-6">
                                                        <label>Bulan</label>
                                                        <select class="form-control" name="bln" onchange="this.form.submit()" required>
                                                            <?php for($i=1;$i<=12;$i++): ?>
                                                                <option value="<?= $i ?>" <?= ($idBulan==$i)?'selected':'' ?>>
                                                                    <?= bulan($i) ?>
                                                                </option>
                                                            <?php endfor; ?>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label>Tahun</label>
                                                        <select class="form-control" name="thn" onchange="this.form.submit()" required>
                                                            <?php 
                                                            $tahun = date('Y');
                                                            for($t=$tahun-3;$t<=$tahun+1;$t++):
                                                            ?>
                                                                <option value="<?= $t ?>" <?= ($idTahun==$t)?'selected':'' ?>>
                                                                    <?= $t ?>
                                                                </option>
                                                            <?php endfor; ?>
                                                        </select>
                                                    </div>

                                                </div>
                                            </div>
                                            </form>

                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="card bg-success text-white text-center">
                                                <div class="card-body">
                                                    <blockquote class="blockquote mb-0">
                                                        <?php 
                                                        $db = \Config\Database::connect();
                                                        $builder = $db->table('hasil_kpi_kuantitatif');
                                                        $builder->where('id_ptk', session()->get('id_user'));
                                                        $builder->where('bln', $idBulan);
                                                        $builder->where('thn', date('Y'));
                                                        $builder->where('isian !=', 0);
                                                        $all =  $builder->countAllResults(false);
                                                        ?>
                                                        <h1 class="text-white"><?= $all ?></h1>
                                                        <footer class="blockquote-footer text-white">
                                                            <small>Indikator Terisi</small>
                                                        </footer>
                                                    </blockquote>
                                                </div>
                                            </div>
                                        </div>   
                                        <div class="col-sm-6">
                                            <div class="card bg-danger text-white text-center">
                                                <div class="card-body">
                                                    <blockquote class="blockquote mb-0">
                                                        <?php 
                                                        $builder2 = $db->table('hasil_kpi_kuantitatif');
                                                        $builder2->where('id_ptk', session()->get('id_user'));
                                                        $builder2->where('bln', $idBulan);
                                                        $builder2->where('thn', date('Y'));
                                                        $builder2->where('isian', 0);
                                                        $all2 =  $builder2->countAllResults();
                                                        ?>
                                                        <h1 class="text-white"><?= $all2 ?></h1>
                                                        <footer class="blockquote-footer text-white">
                                                            <small>Indikator Nilai 0</small>
                                                        </footer>
                                                    </blockquote>
                                                </div>
                                            </div>
                                        </div>   
                                       
                                    </div>
                                </div>
                                <!-- [ static-layout ] end -->
                            </div>
                            <!-- [ Main Content ] start -->
                            <div class="row">
                                <!-- [ static-layout ] start -->
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-10">
                                                <h5>Tabel Kpi Kuantitatif Bulan <?= bulan($idBulan)?> <?= date('Y')?></h5>
                                                </div>
                                               
                                            </div>
                                            
                                      
                                        </div>
                                        <div class="card-body table-border-style">
                                            <div class="table-responsive">
                                                <?php 
                                                $cek = hasilkpikuantitatif(session()->get('id_user'),$idBulan);
                                                $ceksts = stskpikuantitatif(session()->get('id_user'),$idBulan);
 
                                                if($cek>0){?>
                                                    <form class="was-validated" method="post" action="<?= base_url('Kpiuser/update'); ?>">
                                                <?php }else{ ?>
                                                    <form class="was-validated" method="post" action="<?= base_url('Kpiuser/add'); ?>">
                                                <?php } ?>
                                                <table class="table table-striped table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Indikator KPI</th>
                                                            <th>Isian</th>
                                                           
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        $no=0;
                                                        
                                                        foreach ($getKpi as $data) {  
                                                            $id = $data['id_kpi'];
                                                            $nilai = nilaihasilkpikuantitatif(session()->get('id_user'),$idBulan,$id);
                                                        $no++;
                                                        ?>
                                                        <tr>
                                                            <td><?= $no ?></td>
                                                            <td><?= $data['nm_kpi'] ?></td>
                                                            <td>
                                                                <?php if($nilai>0){ ?>
                                                                    <input type="number" class="form-control" value="<?= $nilai ?>" name="nilai[]" required>
                                                                <?php }else{ ?>
                                                                    <input type="number" class="form-control" value="0" name="nilai[]" required>
                                                                <?php } ?>
                                                            </td>
                                                          
                                                            <input type="hidden" class="form-control" name="id_kpi[]" value="<?=$id;?>" required>
                                                        </tr>
        
                                                       <?php } ?>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <input type="hidden" class="form-control" name="bln" value="<?=$idBulan;?>" required>
                                                            <td colspan="5">
                                                                <center>
                                                                    <?php if($cek>0){?>
                                                                        <button type="submit" <?php if($ceksts>0){ ?>disabled<?php } ?> class="btn btn-info">UPDATE</button>
                                                                    <?php }else{ ?>
                                                                        <button type="submit" class="btn btn-danger">SIMPAN</button>
                                                                    <?php } ?>
                                                                   
                                                                </center>
                                                            </td>
                                                        </tr>
                                                        
                                                    </tfoot>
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

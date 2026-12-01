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
                                               
                                                <li class="breadcrumb-item"><a href="<?= base_url('User'); ?>"><?=$nav;?></a></li>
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
                                                <div class="col-10">
                                                <h5><?= $getNamasts ?></h5>
                                                </div>
                                                
                                            </div>
                                            
                                        <?php if(session()->get('success')) : ?>
                                            <div class="alert alert-success alert-dismissible">
                                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                            <center><h5><i class="icon fas fa-check"></i> Absensi sukses <strong><?= session()->getFlashdata('success'); ?></strong></h5></center> 
                                            </div>
                                        <?php endif; ?>

                                        <?php if(session()->get('error')) : ?>
                                            <div class="alert alert-danger alert-dismissible">
                                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                            <center><h5><i class="icon fas fa-check"></i> Absensi gagal <strong><?= session()->getFlashdata('error'); ?></strong></h5></center> 
                                            </div>
                                        <?php endif; ?>
                                        </div>
                                        <div class="card-body table-border-style">
                                        <?php if($Aktif==1){?>
                                        <form name="form1" class="was-validated" method="post" action="<?= base_url('Absenselfi/add'); ?>" enctype="multipart/form-data">
                                            
                                               
                                                <?php if($getNamasts=='Absen Pulang Cepat'){?>
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label>Alasan Pulang Cepat</label>
                                                        <input type="text" class="form-control"  name="alasan" required >
                                                    </div>
                                                </div>
                                                <?php } ?>
                                                <div class="col-sm-12">
                                                    <div class="row">
                                                        <div class="col-sm-5 col-12 text-center">
                                                            <div class="webcam-capture"></div>
                                                        </div>
                                                        <div class="col-sm-2 col-12 d-flex justify-content-center">
                                                            <button type="button" class="btn btn-info" onClick="take_snapshot()">Ambil Foto</button>
                                                        </div>
                                                        <div class="col-sm-5 col-12 text-center">
                                                            <div id="results"></div>
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                                <br>
                                                <div class="col-sm-12">   
                                                    <input type="hidden" class="form-control"  id="lat" name="latlong" required >
                                                    <input type="hidden" name="file" class="image-tag">
                                                    <input type="hidden" name="sts" value="<?= $getStatus ?>">
                                                    <button type="submit" class="btn btn-danger" onClick="captureimage(0)">Save</button>
                                                </div>
                                                
                                            </div>
                                        </form>
                                        <?php }else{ ?>
                                                    <div class="card text-white bg-danger mb-3" style="max-width: 500rem;">
                                                        <div class="card-header">Halaman tidak tersedia</div>
                                                        <div class="card-body">
                                                            <p class="card-text">Anda mungkin sudah melakukan absen masuk dan pulang hari ini</p>
                                                        </div>
                                                    </div>
                                                <?php } ?>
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

    
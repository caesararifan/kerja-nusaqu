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
                                                <li class="breadcrumb-item"><a href="<?= base_url($nav); ?>">Absen Masuk</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div> 
                            </div> 
                            <!-- [ breadcrumb ] end -->
                            <!-- [ Main Content ] start -->
                            <div class="row">
                                <!-- [ static-layout ] start -->
                                <div class="col-sm-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-10">
                                                <h5><?= $sts ?></h5>
                                                </div>
                                               
                                            </div>
                                            
                                        </div>
                                          
                                        <div class="card-body table-border-style">
                                            <div class="container">
                                                <div class="row">
                                                    <?php 
                                                    date_default_timezone_set('Asia/Jakarta');
                                                    if($sts=='Absen Masuk'){
                                                    ?>
                                                        <div class="col-12 col-sm-12">
                                                            <div  id="reader"></div>
                                                        </div>
                                                        <audio id="myAudio1">
                                                        <source src="<?=base_url()?>/mp3/berhasil.mp3" type="audio/ogg">
                                                        </audio>
                                                        <audio id="myAudio2">
                                                        <source src="<?=base_url()?>/mp3/gagal.mp3" type="audio/ogg">
                                                        </audio>
                                                    <?php }else{
                                                        $jamnow = date('H:i:s');
                                                        //data shift
                                                        $db = \Config\Database::connect();
                                                        $idptk = session()->get('id_user');
                                                        $query = $db->query("SELECT jam_pulang FROM t_anggota_shift JOIN r_shift ON r_shift.id_shift = t_anggota_shift.id_shift where id_ptk='$idptk'");
                                                        $row = $query->getRow();
                                                        $jampulang = $row->jam_pulang;
                                                        if($jamnow>=$jampulang){
                                                        ?>
                                                                <div class="col-12 col-sm-12">
                                                                    <div  id="reader"></div>
                                                                </div>
                                                                <audio id="myAudio1">
                                                                <source src="<?=base_url()?>/mp3/berhasil.mp3" type="audio/ogg">
                                                                </audio>
                                                                <audio id="myAudio2">
                                                                <source src="<?=base_url()?>/mp3/gagal.mp3" type="audio/ogg">
                                                                </audio>
                                                        <?php 
                                                        }else{
                                                        ?>
                                                            <div class="alert alert-danger alert-dismissible">
                                                                <center><h5><i class="icon fas fa-check"></i> <strong>Maaf</strong> Absen pulang hanya bisa dilakukan tepat atau melebihi jam <?= $jampulang ?>, Jam sekarang <?= $jamnow ?></h5></center> 
                                                            </div> 
                                                        <?php }
                                                    } ?>
                                                    </div>
                                                </div>
                                        </div>
                                        
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-10">
                                                <h5>SCAN RESULT</h5>
                                                </div>
                                              
                                            </div>
                                      
                                        </div>
                                        
                                        <div class="card-body table-border-style">
                                            <div class="container">
                                                
                                                <div class="form-group">
                                                    
                                                    <input type="hidden" name="start" class="input" id="result" onkeyup="showHint(this.value)" placeholder="result here" readonly="" />
                                                    <span id="txtHint"></span>
                                                   
                                                   
                                                    <script type="text/javascript">
                                                        function onScanSuccess(qrCodeMessage) {
                                                            document.getElementById("result").value = qrCodeMessage;
                                                            showHint(qrCodeMessage);
                                                        playAudio();

                                                        }
                                                        function onScanError(errorMessage) {
                                                        //handle scan error
                                                        }
                                                        var html5QrcodeScanner = new Html5QrcodeScanner(
                                                            "reader", { fps: 10, qrbox: 250 });
                                                        html5QrcodeScanner.render(onScanSuccess, onScanError);

                                                    </script>
                                                </div>
                                               
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                                <!-- [ static-layout ] end -->
                            </div>
                           
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

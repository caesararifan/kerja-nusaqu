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
                                <div class="col-sm-12 d-flex justify-content-center">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="spinner-border text-primary">
                                                <span class="sr-only">Pengecekan Latitude & longitude...</span>
                                            </div>
                                            <form name="form1" class="was-validated" method="post" action="<?= base_url('Absenselfi'); ?>" id="myform">
                                            
                                            <input type="hidden" id="lat" name="latlong" required>
                                             
                                            </form>
                                        </div>

                                        
                                    </div>
                                </div>
                               
                            </div>
                           
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


<script>

    var auto_refresh = setInterval(
    function()
    {
    submitform();
    }, 4000);

    function submitform()
    {
        document.getElementById("myform").submit();
    }
    </script>
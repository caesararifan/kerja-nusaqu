<div class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="pcoded-inner-content">
                <div class="main-body">
                    <div class="page-wrapper">

                        <!-- Breadcrumb -->
                        <div class="page-header">
                            <div class="page-block">
                                <div class="row align-items-center">
                                    <div class="col-md-12">
                                        <div class="page-header-title">
                                            <h5 class="m-b-10">Edit Cabang</h5>
                                        </div>
                                        <ul class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="<?= base_url('Home'); ?>"><i class="feather icon-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="<?= base_url('Cabang'); ?>">Master Cabang</a></li>
                                            <li class="breadcrumb-item"><a href="#!">Edit</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Edit Cabang -->
                        <div class="card">
                            <div class="card-header"><h5>Edit Cabang</h5></div>
                            <div class="card-body">
                                <form method="post" action="<?= base_url('Cabang/update'); ?>" class="was-validated">
                                    <input type="hidden" name="id" value="<?= $cabang['id']; ?>">
                                    
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label>Nama Cabang</label>
                                            <input type="text" name="nama_cabang" class="form-control" value="<?= $cabang['nama_cabang']; ?>" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Status</label>
                                            <select name="status" class="form-control" required>
                                                <option value="aktif" <?= $cabang['status']=='aktif'?'selected':''; ?>>Aktif</option>
                                                <option value="nonaktif" <?= $cabang['status']=='nonaktif'?'selected':''; ?>>Nonaktif</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Alamat</label>
                                        <input type="text" name="alamat" class="form-control" value="<?= $cabang['alamat']; ?>">
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label>Kota</label>
                                            <input type="text" name="kota" class="form-control" value="<?= $cabang['kota']; ?>">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Telepon</label>
                                            <input type="text" name="telepon" class="form-control" value="<?= $cabang['telepon']; ?>">
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label>Latitude</label>
                                            <input type="text" name="lat" class="form-control" value="<?= $cabang['lat']; ?>" readonly required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Longitude</label>
                                            <input type="text" name="lng" class="form-control" value="<?= $cabang['lng']; ?>" readonly required>
                                        </div>
                                    </div>

                                    <div id="mapEdit" class="map-container mb-2"></div>

                                    <button type="submit" class="btn btn-primary">Update</button>
                                    <a href="<?= base_url('Cabang'); ?>" class="btn btn-secondary">Batal</a>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Leaflet JS & CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<style>
.map-container {
    width: 100%;
    height: 400px;
    margin-bottom: 10px;
}
</style>

<script>
// Map Edit Cabang
var map = L.map('mapEdit').setView([<?= $cabang['lat'] ?: -6.200000; ?>, <?= $cabang['lng'] ?: 106.816666; ?>], 13);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// Marker Draggable
var markerEdit = L.marker([<?= $cabang['lat'] ?: -6.200000; ?>, <?= $cabang['lng'] ?: 106.816666; ?>], {draggable:true}).addTo(map);
markerEdit.bindPopup("Cabang: <?= $cabang['nama_cabang']; ?>").openPopup();

// Update input saat marker drag
markerEdit.on('dragend', function() {
    var latlng = markerEdit.getLatLng();
    document.querySelector('input[name="lat"]').value = latlng.lat;
    document.querySelector('input[name="lng"]').value = latlng.lng;
});

// Update marker saat klik map
map.on('click', function(e){
    markerEdit.setLatLng(e.latlng);
    document.querySelector('input[name="lat"]').value = e.latlng.lat;
    document.querySelector('input[name="lng"]').value = e.latlng.lng;
});
</script>

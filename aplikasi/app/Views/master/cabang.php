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
                                            <h5 class="m-b-10">Cabang</h5>
                                        </div>
                                        <ul class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="<?= base_url('Home'); ?>"><i class="feather icon-home"></i></a></li>
                                            <li class="breadcrumb-item"><a href="#!"> Master</a></li>
                                            <li class="breadcrumb-item"><a href="<?= base_url('Cabang'); ?>">Cabang</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Tambah Cabang + Peta -->
                        <div class="card mb-3">
                            <div class="card-header"><h5>Tambah Cabang & Peta Semua Cabang</h5></div>
                            <div class="card-body">
                                <form method="post" action="<?= base_url('Cabang/add'); ?>" class="was-validated mb-3">
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label>Nama Cabang</label>
                                            <input type="text" name="nama_cabang" class="form-control" placeholder="Nama Cabang" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Status</label>
                                            <select name="status" class="form-control" required>
                                                <option value="aktif" selected>Aktif</option>
                                                <option value="nonaktif">Nonaktif</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Alamat</label>
                                        <input type="text" name="alamat" class="form-control" placeholder="Alamat">
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label>Kota</label>
                                            <input type="text" name="kota" class="form-control" placeholder="Kota">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Telepon</label>
                                            <input type="text" name="telepon" class="form-control" placeholder="Telepon">
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label>Latitude</label>
                                            <input type="text" name="lat" class="form-control" readonly required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Longitude</label>
                                            <input type="text" name="lng" class="form-control" readonly required>
                                        </div>
                                    </div>

                                    <div id="mapAll" class="map-container mb-2"></div>
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </form>
                            </div>
                        </div>

                        <!-- Tabel Cabang -->
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="card">
                                    <div class="card-header"><h5>Tabel Cabang</h5></div>
                                    <div class="card-body table-border-style">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Id Cabang</th>
                                                        <th>Nama Cabang</th>
                                                        <th>Alamat</th>
                                                        <th>Kota</th>
                                                        <th>Telepon</th>
                                                        <th>Status</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $no=1; foreach($getCabang as $data): ?>
                                                    <tr>
                                                        <td><?= $no++; ?></td>
                                                        <td><?= $data['id']; ?></td>
                                                        <td><?= $data['nama_cabang']; ?></td>
                                                        <td><?= $data['alamat']; ?></td>
                                                        <td><?= $data['kota']; ?></td>
                                                        <td><?= $data['telepon']; ?></td>
                                                        <td><?= ucfirst($data['status']); ?></td>
                                                        <td>
                                                            <a href="<?= base_url('Cabang/edit/'.$data['id']); ?>" class="btn btn-warning btn-sm"><i class="feather icon-edit-2"></i></a>
                                                            <a href="<?= base_url('Cabang/hapus/'.$data['id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah yakin dihapus?')"><i class="feather icon-trash"></i></a>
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
.map-container { width: 100%; height: 400px; margin-bottom: 10px; }
</style>

<script>
// Peta Semua Cabang + Marker Add Cabang Draggable
var map = L.map('mapAll').setView([-6.200000, 106.816666], 13);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// Marker semua cabang
<?php foreach($getCabang as $cabang): ?>
    <?php if($cabang['lat'] && $cabang['lng']): ?>
        L.marker([<?= $cabang['lat']; ?>, <?= $cabang['lng']; ?>])
         .addTo(map)
         .bindPopup("<b><?= $cabang['nama_cabang']; ?></b><br><?= $cabang['alamat']; ?>");
    <?php endif; ?>
<?php endforeach; ?>

// Marker Add Cabang (draggable)
var markerAdd = L.marker([-6.200000, 106.816666], {draggable:true}).addTo(map);
markerAdd.bindPopup("Cabang Baru").openPopup();

map.on('click', function(e){
    markerAdd.setLatLng(e.latlng);
    document.querySelector('input[name="lat"]').value = e.latlng.lat;
    document.querySelector('input[name="lng"]').value = e.latlng.lng;
});

markerAdd.on('dragend', function(){
    var latlng = markerAdd.getLatLng();
    document.querySelector('input[name="lat"]').value = latlng.lat;
    document.querySelector('input[name="lng"]').value = latlng.lng;
});
</script>

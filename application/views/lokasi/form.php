<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar', ['active'=>'lokasi']); ?>
<?php $this->load->view('templates/topbar', ['title'=> isset($edit)?'Edit Lokasi':'Tambah Lokasi Pemasangan','breadcrumb'=>[['label'=>'Lokasi','url'=>base_url('lokasi')],['label'=>isset($edit)?'Edit':'Tambah','active'=>true]]]); ?>

<div class="row">
    <div class="col-xl-5">
        <div class="card">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-map-marker-alt"></i></div>
                <span class="card-title"><?= isset($edit) ? 'Edit Lokasi' : 'Data Lokasi Baru' ?></span>
            </div>
            <div class="card-body">
                <form method="post" action="<?= base_url(isset($edit) ? 'lokasi/update/'.$edit['id'] : 'lokasi/store') ?>">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

                    <div class="form-group">
                        <label>Nama Lokasi <span class="text-danger">*</span></label>
                        <input type="text" name="nama_lokasi" class="form-control" required placeholder="Contoh: Jl. Sudirman No.45" value="<?= isset($edit) ? $edit['nama_lokasi'] : '' ?>">
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label>Kecamatan</label>
                                <input type="text" name="kecamatan" class="form-control" placeholder="Kecamatan" value="<?= isset($edit) ? $edit['kecamatan'] : '' ?>">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label>Kota / Kabupaten</label>
                                <input type="text" name="kotamadya" class="form-control" value="<?= isset($edit) ? ($edit['kotamadya']??'Jakarta') : 'Jakarta' ?>">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label>Latitude <span class="text-danger">*</span></label>
                                <input type="text" name="latitude" id="fieldLat" class="form-control" required placeholder="-6.2088" value="<?= isset($edit) ? $edit['latitude'] : '' ?>">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label>Longitude <span class="text-danger">*</span></label>
                                <input type="text" name="longitude" id="fieldLng" class="form-control" required placeholder="106.8456" value="<?= isset($edit) ? $edit['longitude'] : '' ?>">
                            </div>
                        </div>
                    </div>
                    <div class="alert alert-info py-2" style="font-size:12px;border-radius:8px">
                        <i class="fas fa-info-circle mr-1"></i> Klik pada peta untuk mengisi koordinat secara otomatis.
                    </div>
                    <div class="form-group">
                        <label>Jenis Reklame</label>
                        <select name="jenis_reklame" class="custom-select">
                            <option value="">-- Pilih Jenis --</option>
                            <?php foreach(['Billboard','Neon Box','LED Display','Spanduk/Banner','Running Text','Videotron'] as $j): ?>
                            <option value="<?= $j ?>" <?= (isset($edit) && $edit['jenis_reklame']==$j)?'selected':'' ?>><?= $j ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label>Kapasitas (unit)</label>
                                <input type="number" name="kapasitas" class="form-control" min="1" value="<?= isset($edit) ? $edit['kapasitas'] : 1 ?>">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="custom-select">
                                    <option value="active"   <?= (isset($edit) && $edit['status']=='active')  ?'selected':'' ?>>Aktif</option>
                                    <option value="pending"  <?= (isset($edit) && $edit['status']=='pending') ?'selected':'' ?>>Pending</option>
                                    <option value="inactive" <?= (isset($edit) && $edit['status']=='inactive')?'selected':'' ?>>Tidak Aktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Deskripsi lokasi, arah hadap, dll."><?= isset($edit) ? $edit['keterangan'] : '' ?></textarea>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <a href="<?= base_url('lokasi') ?>" class="btn btn-outline-secondary"><i class="fas fa-arrow-left mr-1"></i>Kembali</a>
                        <button type="submit" class="btn btn-primary-custom"><i class="fas fa-save mr-1"></i>Simpan Lokasi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-xl-7">
        <div class="card">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-map"></i></div>
                <span class="card-title">Pilih Titik di Peta</span>
                <small class="ml-2 text-muted">Klik untuk menandai koordinat</small>
            </div>
            <div class="card-body p-2">
                <div id="mapPicker" style="height:500px;border-radius:10px"></div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>

<script>
const initLat = <?= isset($edit) && $edit['latitude'] ? $edit['latitude'] : -6.2088 ?>;
const initLng = <?= isset($edit) && $edit['longitude'] ? $edit['longitude'] : 106.8456 ?>;

const mapPicker = L.map('mapPicker').setView([initLat, initLng], 12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap'}).addTo(mapPicker);

let marker = null;

<?php if(isset($edit) && $edit['latitude']): ?>
marker = L.marker([<?= $edit['latitude'] ?>, <?= $edit['longitude'] ?>]).addTo(mapPicker);
<?php endif; ?>

mapPicker.on('click', function(e) {
    const lat = e.latlng.lat.toFixed(7);
    const lng = e.latlng.lng.toFixed(7);
    document.getElementById('fieldLat').value = lat;
    document.getElementById('fieldLng').value = lng;
    if(marker) mapPicker.removeLayer(marker);
    marker = L.marker([lat, lng], {
        icon: L.divIcon({
            html: '<div style="background:#e8480c;width:20px;height:20px;border-radius:50%;border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,.5)"></div>',
            className:'', iconSize:[20,20], iconAnchor:[10,10]
        })
    }).addTo(mapPicker)
    .bindPopup(`<strong>Lokasi Dipilih</strong><br>Lat: ${lat}<br>Lng: ${lng}`).openPopup();
});

// Sync dari input ke peta
function syncFromInput() {
    const lat = parseFloat(document.getElementById('fieldLat').value);
    const lng = parseFloat(document.getElementById('fieldLng').value);
    if(lat && lng) {
        mapPicker.setView([lat, lng], 15);
        if(marker) mapPicker.removeLayer(marker);
        marker = L.marker([lat, lng]).addTo(mapPicker);
    }
}
document.getElementById('fieldLat').addEventListener('blur', syncFromInput);
document.getElementById('fieldLng').addEventListener('blur', syncFromInput);
</script>

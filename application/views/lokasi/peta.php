<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar', ['active'=>'peta']); ?>
<?php $this->load->view('templates/topbar', ['title'=>'Peta Lokasi Reklame', 'breadcrumb'=>[['label'=>'Peta','active'=>true]]]); ?>

<div class="row mb-3">
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-layer-group"></i></div>
                <span class="card-title">Filter Lokasi</span>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label>Status Lokasi</label>
                    <div>
                        <div class="custom-control custom-checkbox mb-1">
                            <input type="checkbox" class="custom-control-input filter-check" id="fc-active" value="active" checked>
                            <label class="custom-control-label" for="fc-active"><span style="color:#00a36e">●</span> Aktif</label>
                        </div>
                        <div class="custom-control custom-checkbox mb-1">
                            <input type="checkbox" class="custom-control-input filter-check" id="fc-pending" value="pending" checked>
                            <label class="custom-control-label" for="fc-pending"><span style="color:#f4a100">●</span> Pending</label>
                        </div>
                        <div class="custom-control custom-checkbox mb-1">
                            <input type="checkbox" class="custom-control-input filter-check" id="fc-inactive" value="inactive" checked>
                            <label class="custom-control-label" for="fc-inactive"><span style="color:#aaa">●</span> Tidak Aktif</label>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Jenis Reklame</label>
                    <select class="custom-select custom-select-sm" id="filterJenis">
                        <option value="">Semua</option>
                        <option>Billboard</option>
                        <option>Neon Box</option>
                        <option>LED Display</option>
                        <option>Spanduk</option>
                        <option>Running Text</option>
                        <option>Videotron</option>
                    </select>
                </div>
                <button class="btn btn-primary-custom btn-sm btn-block" id="btnTerapkan"><i class="fas fa-filter mr-1"></i>Terapkan</button>
                <button class="btn btn-outline-secondary btn-sm btn-block mt-2" id="btnReset">Reset Filter</button>

                <hr>
                <div class="font-weight-bold mb-2" style="font-size:12px;color:var(--text-muted)">LEGENDA</div>
                <div style="font-size:12px">
                    <div class="mb-1"><span style="display:inline-block;width:12px;height:12px;border-radius:50%;background:#00a36e;border:2px solid #fff;box-shadow:0 1px 3px rgba(0,0,0,.3);vertical-align:middle;margin-right:6px"></span>Aktif / Terpasang</div>
                    <div class="mb-1"><span style="display:inline-block;width:12px;height:12px;border-radius:50%;background:#f4a100;border:2px solid #fff;box-shadow:0 1px 3px rgba(0,0,0,.3);vertical-align:middle;margin-right:6px"></span>Pending Proses</div>
                    <div class="mb-1"><span style="display:inline-block;width:12px;height:12px;border-radius:50%;background:#aaa;border:2px solid #fff;box-shadow:0 1px 3px rgba(0,0,0,.3);vertical-align:middle;margin-right:6px"></span>Tidak Aktif</div>
                    <div class="mb-1"><span style="display:inline-block;width:12px;height:12px;border-radius:50%;background:#e03c31;border:2px solid #fff;box-shadow:0 1px 3px rgba(0,0,0,.3);vertical-align:middle;margin-right:6px"></span>Expired</div>
                </div>

                <hr>
                <div id="infoPanelLokasi" style="font-size:12px;display:none">
                    <div class="font-weight-bold mb-1">Detail Lokasi</div>
                    <div id="infoNama" class="font-weight-bold"></div>
                    <div id="infoAlamat" class="text-muted"></div>
                    <div id="infoJenis"></div>
                    <div id="infoStatus" class="mt-1"></div>
                    <a href="#" id="infoBtnPesan" class="btn btn-accent btn-sm btn-block mt-2"><i class="fas fa-file-alt mr-1"></i>Pesan di Lokasi ini</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-9">
        <div class="card">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-map-marked-alt"></i></div>
                <span class="card-title">Peta Sebaran Reklame — Jakarta</span>
                <div class="ml-auto d-flex gap-2" style="gap:8px">
                    <button class="btn btn-outline-secondary btn-sm" id="btnSatellite"><i class="fas fa-satellite mr-1"></i>Satelit</button>
                    <button class="btn btn-outline-secondary btn-sm" id="btnStreet"><i class="fas fa-road mr-1"></i>Street</button>
                    <a href="<?= base_url('lokasi/add') ?>" class="btn btn-primary-custom btn-sm"><i class="fas fa-plus mr-1"></i>Tambah Lokasi</a>
                </div>
            </div>
            <div class="card-body p-2">
                <div id="mapFull" style="height:600px;border-radius:10px"></div>
            </div>
        </div>
    </div>
</div>

<!-- Table Lokasi -->
<div class="card">
    <div class="card-header">
        <div class="card-icon"><i class="fas fa-list"></i></div>
        <span class="card-title">Daftar Lokasi Pemasangan</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover datatable mb-0">
                <thead>
                    <tr>
                        <th>Nama Lokasi</th>
                        <th>Kecamatan</th>
                        <th>Jenis Reklame</th>
                        <th>Koordinat</th>
                        <th>Status</th>
                        <th>Kapasitas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $dummy = [
                    ['Jl. Sudirman No.45','Tanah Abang','Billboard','-6.2088, 106.8178','active',3],
                    ['Jl. Thamrin Pusat','Gambir','LED Display','-6.1944, 106.8229','active',1],
                    ['Pondok Indah Mall','Kebayoran Baru','Neon Box','-6.2635, 106.7813','pending',5],
                    ['Jl. Gatot Subroto','Setiabudi','Billboard','-6.2241, 106.8176','active',2],
                    ['Cempaka Mas','Kemayoran','Running Text','-6.1712, 106.8612','active',4],
                    ['Ancol Timur','Pademangan','Spanduk','-6.1218, 106.8351','inactive',8],
                    ['Jl. Rasuna Said','Setiabudi','Billboard','-6.2160, 106.8293','pending',2],
                ];
                $lokasi_data = !empty($lokasi_list) ? $lokasi_list : $dummy;
                foreach($lokasi_data as $l):
                    if(is_array($l) && isset($l[0])): // dummy mode
                        [$nama,$kec,$jenis,$koord,$status,$kap] = $l;
                    else:
                        $nama=$l['nama_lokasi']; $kec=$l['kecamatan']; $jenis=$l['jenis_reklame']??'-'; $koord=$l['latitude'].', '.$l['longitude']; $status=$l['status']??'active'; $kap=$l['kapasitas']??'-';
                    endif;
                    $cls = ['active'=>'badge-approved','pending'=>'badge-pending','inactive'=>'badge-done'];
                    $lbl = ['active'=>'Aktif','pending'=>'Pending','inactive'=>'Tidak Aktif'];
                ?>
                <tr>
                    <td><strong><?= $nama ?></strong></td>
                    <td><?= $kec ?></td>
                    <td><?= $jenis ?></td>
                    <td style="font-size:11px;font-family:monospace"><?= $koord ?></td>
                    <td><span class="badge-status <?= $cls[$status]??'badge-done' ?>"><?= $lbl[$status]??$status ?></span></td>
                    <td><?= $kap ?> unit</td>
                    <td>
                        <a href="#" class="btn btn-sm btn-outline-primary mr-1"><i class="fas fa-map-marker-alt"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-secondary mr-1"><i class="fas fa-edit"></i></a>
                        <a href="<?= base_url('pemesanan/form?lokasi=1') ?>" class="btn btn-sm btn-outline-success"><i class="fas fa-file-alt"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>

<script>
// MAP
let tileLayers = {};
const mapFull = L.map('mapFull').setView([-6.2088, 106.8456], 11);
tileLayers.street = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution:'© OpenStreetMap' }).addTo(mapFull);
tileLayers.satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { attribution:'© Esri' });

$('#btnSatellite').on('click', function(){
    mapFull.removeLayer(tileLayers.street);
    mapFull.addLayer(tileLayers.satellite);
});
$('#btnStreet').on('click', function(){
    mapFull.removeLayer(tileLayers.satellite);
    mapFull.addLayer(tileLayers.street);
});

const lokasiData = [
    {id:1, nama:'Jl. Sudirman No.45', alamat:'Jakarta Pusat', jenis:'Billboard', lat:-6.2088, lng:106.8178, status:'active', kap:3},
    {id:2, nama:'Jl. Thamrin Pusat', alamat:'Jakarta Pusat', jenis:'LED Display', lat:-6.1944, lng:106.8229, status:'active', kap:1},
    {id:3, nama:'Pondok Indah Mall', alamat:'Jakarta Selatan', jenis:'Neon Box', lat:-6.2635, lng:106.7813, status:'pending', kap:5},
    {id:4, nama:'Jl. Gatot Subroto', alamat:'Jakarta Selatan', jenis:'Billboard', lat:-6.2241, lng:106.8176, status:'active', kap:2},
    {id:5, nama:'Cempaka Mas', alamat:'Jakarta Pusat', jenis:'Running Text', lat:-6.1712, lng:106.8612, status:'active', kap:4},
    {id:6, nama:'Ancol Timur', alamat:'Jakarta Utara', jenis:'Spanduk', lat:-6.1218, lng:106.8351, status:'inactive', kap:8},
    {id:7, nama:'Jl. Rasuna Said', alamat:'Jakarta Selatan', jenis:'Billboard', lat:-6.2160, lng:106.8293, status:'pending', kap:2},
    {id:8, nama:'Kelapa Gading', alamat:'Jakarta Utara', jenis:'Videotron', lat:-6.1565, lng:106.9065, status:'active', kap:1},
    {id:9, nama:'Pluit Junction', alamat:'Jakarta Utara', jenis:'Neon Box', lat:-6.1176, lng:106.7868, status:'active', kap:6},
    {id:10, nama:'Kalideres', alamat:'Jakarta Barat', jenis:'Billboard', lat:-6.1477, lng:106.7152, status:'inactive', kap:3},
    {id:11, nama:'Slipi Jaya', alamat:'Jakarta Barat', jenis:'LED Display', lat:-6.1886, lng:106.8008, status:'active', kap:2},
    {id:12, nama:'Lebak Bulus', alamat:'Jakarta Selatan', jenis:'Billboard', lat:-6.2887, lng:106.7849, status:'pending', kap:2},
];

const statusColor = {active:'#00a36e', pending:'#f4a100', inactive:'#aaa', expired:'#e03c31'};
let allMarkers = [];

function makeIcon(status) {
    const c = statusColor[status]||'#2557a7';
    return L.divIcon({
        html: `<div style="background:${c};width:16px;height:16px;border-radius:50%;border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,.4);cursor:pointer"></div>`,
        className:'', iconSize:[16,16], iconAnchor:[8,8]
    });
}

lokasiData.forEach(l => {
    const m = L.marker([l.lat, l.lng], { icon: makeIcon(l.status) })
        .addTo(mapFull)
        .bindPopup(`<div style="min-width:180px;font-family:sans-serif">
            <strong style="font-size:14px">${l.nama}</strong><br>
            <span style="font-size:12px;color:#666">${l.alamat}</span><br>
            <span style="font-size:12px"><b>Jenis:</b> ${l.jenis}</span><br>
            <span style="font-size:11px;margin-top:4px;display:inline-block;background:${statusColor[l.status]};color:#fff;padding:2px 8px;border-radius:10px">${l.status}</span><br>
            <a href="<?= base_url('pemesanan/form?lokasi=') ?>${l.id}" style="display:block;margin-top:8px;background:#e8480c;color:#fff;text-align:center;padding:5px;border-radius:6px;font-size:12px;text-decoration:none">Pesan Lokasi Ini</a>
        </div>`);
    m.on('click', function(){
        document.getElementById('infoPanelLokasi').style.display = '';
        document.getElementById('infoNama').textContent = l.nama;
        document.getElementById('infoAlamat').textContent = l.alamat;
        document.getElementById('infoJenis').textContent = 'Jenis: ' + l.jenis + ' | Kapasitas: ' + l.kap + ' unit';
        document.getElementById('infoStatus').innerHTML = `<span class="badge-status" style="background:${statusColor[l.status]};color:#fff;padding:3px 10px;border-radius:20px;font-size:11px">${l.status}</span>`;
        document.getElementById('infoBtnPesan').href = '<?= base_url("pemesanan/form?lokasi=") ?>' + l.id;
    });
    allMarkers.push({ data: l, marker: m });
});

// Cluster for many markers
// Filter
$('#btnTerapkan').on('click', applyFilter);
function applyFilter(){
    const aktif = document.querySelectorAll('.filter-check:checked');
    const aktifVals = [...aktif].map(c => c.value);
    const jenis = document.getElementById('filterJenis').value;
    allMarkers.forEach(({ data, marker }) => {
        const show = aktifVals.includes(data.status) && (!jenis || data.jenis === jenis);
        if(show) marker.addTo(mapFull); else mapFull.removeLayer(marker);
    });
}
$('#btnReset').on('click', function(){
    document.querySelectorAll('.filter-check').forEach(c => c.checked = true);
    document.getElementById('filterJenis').value = '';
    applyFilter();
});
</script>

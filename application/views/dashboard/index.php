<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar', ['active'=>'dashboard']); ?>
<?php $this->load->view('templates/topbar', ['title'=>'Dashboard']); ?>

<!-- STAT CARDS -->
<div class="row mb-4">
    <div class="col-sm-6 col-xl-3 mb-3">
        <div class="stat-card blue shadow">
            <div class="stat-icon" style="background:rgba(255,255,255,0.15)"><i class="fas fa-file-alt text-white"></i></div>
            <div class="stat-value"><?= $total_pemesanan ?? 0 ?></div>
            <div class="stat-label">Total Pemesanan</div>
            <div class="stat-bg"><i class="fas fa-file-alt"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 mb-3">
        <div class="stat-card orange shadow">
            <div class="stat-icon" style="background:rgba(255,255,255,0.15)"><i class="fas fa-clock text-white"></i></div>
            <div class="stat-value"><?= $total_pending ?? 0 ?></div>
            <div class="stat-label">Menunggu Proses</div>
            <div class="stat-bg"><i class="fas fa-clock"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 mb-3">
        <div class="stat-card green shadow">
            <div class="stat-icon" style="background:rgba(255,255,255,0.15)"><i class="fas fa-check-circle text-white"></i></div>
            <div class="stat-value"><?= $total_selesai ?? 0 ?></div>
            <div class="stat-label">Pesanan Selesai</div>
            <div class="stat-bg"><i class="fas fa-check-circle"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 mb-3">
        <div class="stat-card purple shadow">
            <div class="stat-icon" style="background:rgba(255,255,255,0.15)"><i class="fas fa-map-marker-alt text-white"></i></div>
            <div class="stat-value"><?= $total_lokasi ?? 0 ?></div>
            <div class="stat-label">Titik Pemasangan</div>
            <div class="stat-bg"><i class="fas fa-map-marker-alt"></i></div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <!-- Chart -->
    <div class="col-xl-8 mb-3">
        <div class="card h-100">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-chart-line"></i></div>
                <span class="card-title">Tren Pemesanan Reklame (6 Bulan)</span>
                <div class="ml-auto">
                    <select class="form-control form-control-sm" style="width:130px">
                        <option>Tahun ini</option>
                        <option>Tahun lalu</option>
                    </select>
                </div>
            </div>
            <div class="card-body">
                <canvas id="chartPemesanan" height="100"></canvas>
            </div>
        </div>
    </div>
    <!-- Status donut -->
    <div class="col-xl-4 mb-3">
        <div class="card h-100">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-chart-pie"></i></div>
                <span class="card-title">Status Pesanan</span>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                <canvas id="chartStatus" style="max-height:200px"></canvas>
                <div class="mt-3 w-100">
                    <div class="d-flex justify-content-between mb-1"><span style="font-size:12px"><span class="badge" style="background:#2557a7">&nbsp;&nbsp;</span> Menunggu</span><strong>8</strong></div>
                    <div class="d-flex justify-content-between mb-1"><span style="font-size:12px"><span class="badge" style="background:#f4a100">&nbsp;&nbsp;</span> Diproses</span><strong>12</strong></div>
                    <div class="d-flex justify-content-between mb-1"><span style="font-size:12px"><span class="badge" style="background:#00a36e">&nbsp;&nbsp;</span> Selesai</span><strong>34</strong></div>
                    <div class="d-flex justify-content-between"><span style="font-size:12px"><span class="badge" style="background:#e03c31">&nbsp;&nbsp;</span> Dibatalkan</span><strong>3</strong></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <!-- Peta Mini -->
    <div class="col-xl-7 mb-3">
        <div class="card">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-map"></i></div>
                <span class="card-title">Peta Sebaran Lokasi Reklame</span>
                <a href="<?= base_url('peta') ?>" class="btn btn-primary-custom btn-sm ml-auto">
                    <i class="fas fa-expand mr-1"></i> Peta Penuh
                </a>
            </div>
            <div class="card-body p-2">
                <div id="map"></div>
            </div>
        </div>
    </div>

    <!-- Lean KPIs -->
    <div class="col-xl-5 mb-3">
        <div class="card h-100">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-tachometer-alt"></i></div>
                <span class="card-title">KPI Lean Manufacturing</span>
            </div>
            <div class="card-body">
                <!-- Cycle Time -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span style="font-size:12px;font-weight:600">Cycle Time</span>
                        <span style="font-size:12px;color:var(--success)"><strong>3.2 Hari</strong> <small>(Target: 5)</small></span>
                    </div>
                    <div class="progress" style="height:8px;border-radius:4px">
                        <div class="progress-bar bg-success" style="width:64%"></div>
                    </div>
                </div>
                <!-- OEE -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span style="font-size:12px;font-weight:600">OEE (Efisiensi)</span>
                        <span style="font-size:12px;color:var(--primary-light)"><strong>78%</strong></span>
                    </div>
                    <div class="progress" style="height:8px;border-radius:4px">
                        <div class="progress-bar" style="width:78%;background:var(--primary-light)"></div>
                    </div>
                </div>
                <!-- Waste -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span style="font-size:12px;font-weight:600">Waste Reduction</span>
                        <span style="font-size:12px;color:var(--accent)"><strong>22%</strong> <small>waste tersisa</small></span>
                    </div>
                    <div class="progress" style="height:8px;border-radius:4px">
                        <div class="progress-bar" style="width:78%;background:var(--success)"></div>
                        <div class="progress-bar" style="width:22%;background:#e03c31"></div>
                    </div>
                </div>
                <!-- Throughput -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span style="font-size:12px;font-weight:600">Throughput / Bulan</span>
                        <span style="font-size:12px;font-weight:700">47 Unit</span>
                    </div>
                    <div class="progress" style="height:8px;border-radius:4px">
                        <div class="progress-bar bg-info" style="width:94%"></div>
                    </div>
                </div>
                <hr>
                <div class="row text-center mt-2">
                    <div class="col-4">
                        <div style="font-size:22px;font-weight:800;color:var(--success)">94%</div>
                        <div style="font-size:11px;color:var(--text-muted)">On-Time Delivery</div>
                    </div>
                    <div class="col-4">
                        <div style="font-size:22px;font-weight:800;color:var(--accent)">1.8%</div>
                        <div style="font-size:11px;color:var(--text-muted)">Defect Rate</div>
                    </div>
                    <div class="col-4">
                        <div style="font-size:22px;font-weight:800;color:var(--primary-light)">4.6/5</div>
                        <div style="font-size:11px;color:var(--text-muted)">Kepuasan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Pesanan Terbaru -->
<div class="card mb-4">
    <div class="card-header">
        <div class="card-icon"><i class="fas fa-list-alt"></i></div>
        <span class="card-title">Pesanan Terbaru</span>
        <a href="<?= base_url('pemesanan') ?>" class="btn btn-primary-custom btn-sm ml-auto">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Jenis Reklame</th>
                        <th>Lokasi</th>
                        <th>Tgl Pesan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($pesanan_terbaru)): foreach($pesanan_terbaru as $p): ?>
                    <tr>
                        <td><strong><?= $p['no_pesanan'] ?></strong></td>
                        <td><?= $p['nama_pelanggan'] ?></td>
                        <td><?= $p['jenis_reklame'] ?></td>
                        <td><i class="fas fa-map-marker-alt text-danger mr-1"></i><?= $p['nama_lokasi'] ?></td>
                        <td><?= date('d M Y', strtotime($p['tgl_pesan'])) ?></td>
                        <td>
                            <?php
                            $s = $p['status'];
                            $cls = ['pending'=>'badge-pending','approved'=>'badge-approved','process'=>'badge-process','done'=>'badge-done','rejected'=>'badge-rejected'];
                            $lbl = ['pending'=>'Pending','approved'=>'Disetujui','process'=>'Proses','done'=>'Selesai','rejected'=>'Ditolak'];
                            ?>
                            <span class="badge-status <?= $cls[$s] ?? 'badge-pending' ?>"><?= $lbl[$s] ?? $s ?></span>
                        </td>
                        <td>
                            <a href="<?= base_url('pemesanan/detail/'.$p['id']) ?>" class="btn-icon" style="display:inline-flex;width:28px;height:28px" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data pesanan</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>

<script>
// Chart Tren Pemesanan
const ctxLine = document.getElementById('chartPemesanan').getContext('2d');
new Chart(ctxLine, {
    type: 'line',
    data: {
        labels: ['Oktober','November','Desember','Januari','Februari','Maret'],
        datasets: [{
            label: 'Pemesanan',
            data: [18, 25, 30, 22, 35, 47],
            borderColor: '#2557a7',
            backgroundColor: 'rgba(37,87,167,0.08)',
            tension: 0.4, fill: true, pointRadius: 5,
            pointBackgroundColor: '#2557a7'
        },{
            label: 'Selesai',
            data: [15, 22, 27, 19, 30, 42],
            borderColor: '#00a36e',
            backgroundColor: 'rgba(0,163,110,0.08)',
            tension: 0.4, fill: true, pointRadius: 5,
            pointBackgroundColor: '#00a36e'
        }]
    },
    options: { plugins: { legend: { position: 'top' } }, scales: { y: { beginAtZero: true } } }
});
// Chart Status Donut
const ctxPie = document.getElementById('chartStatus').getContext('2d');
new Chart(ctxPie, {
    type: 'doughnut',
    data: {
        labels: ['Menunggu','Diproses','Selesai','Dibatalkan'],
        datasets: [{
            data: [8, 12, 34, 3],
            backgroundColor: ['#2557a7','#f4a100','#00a36e','#e03c31'],
            borderWidth: 0, hoverOffset: 6
        }]
    },
    options: { plugins: { legend: { display: false } }, cutout: '65%' }
});
// Leaflet Map
const map = L.map('map').setView([-6.2088, 106.8456], 11);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
}).addTo(map);

const icon = (color) => L.divIcon({
    html: `<div style="background:${color};width:14px;height:14px;border-radius:50%;border:3px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,.4)"></div>`,
    className: '', iconSize: [14,14], iconAnchor: [7,7]
});

const lokasiData = <?= json_encode(isset($lokasi_map) ? $lokasi_map : [
    ['nama'=>'Jl. Sudirman No.45','lat'=>-6.2088,'lng'=>106.8178,'status'=>'active','jenis'=>'Billboard'],
    ['nama'=>'Jl. Thamrin Pusat','lat'=>-6.1944,'lng'=>106.8229,'status'=>'active','jenis'=>'LED Display'],
    ['nama'=>'Pondok Indah Mall','lat'=>-6.2635,'lng'=>106.7813,'status'=>'pending','jenis'=>'Neon Box'],
    ['nama'=>'Jl. Gatot Subroto','lat'=>-6.2241,'lng'=>106.8176,'status'=>'active','jenis'=>'Billboard'],
    ['nama'=>'Ancol Timur','lat'=>-6.1218,'lng'=>106.8351,'status'=>'inactive','jenis'=>'Spanduk'],
    ['nama'=>'Cempaka Mas','lat'=>-6.1712,'lng'=>106.8612,'status'=>'active','jenis'=>'Running Text'],
    ['nama'=>'Jl. Rasuna Said','lat'=>-6.2160,'lng'=>106.8293,'status'=>'pending','jenis'=>'Billboard'],
]) ?>;

const statusColor = { active:'#00a36e', pending:'#f4a100', inactive:'#aaa' };
lokasiData.forEach(l => {
    L.marker([l.lat, l.lng], { icon: icon(statusColor[l.status]||'#2557a7') })
        .addTo(map)
        .bindPopup(`<div style="font-family:sans-serif;min-width:140px">
            <strong style="font-size:13px">${l.nama}</strong><br>
            <span style="font-size:12px;color:#666">${l.jenis}</span><br>
            <span class="badge" style="background:${statusColor[l.status]||'#ccc'};color:#fff;font-size:10px;padding:2px 7px;border-radius:10px;margin-top:4px;display:inline-block">${l.status}</span>
        </div>`);
});
</script>

<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar', ['active'=>'laporan']); ?>
<?php $this->load->view('templates/topbar', ['title'=>'Laporan & Statistik', 'breadcrumb'=>[['label'=>'Laporan','active'=>true]]]); ?>

<!-- Filter Periode -->
<div class="card mb-4">
    <div class="card-body py-2">
        <form method="get">
        <div class="row align-items-center">
            <div class="col-md-2 mb-2 mb-md-0">
                <label class="mb-1" style="font-size:11px;font-weight:700;color:var(--text-muted)">DARI TANGGAL</label>
                <input type="date" name="dari" class="form-control form-control-sm" value="<?= $this->input->get('dari') ?: date('Y-m-01') ?>">
            </div>
            <div class="col-md-2 mb-2 mb-md-0">
                <label class="mb-1" style="font-size:11px;font-weight:700;color:var(--text-muted)">SAMPAI TANGGAL</label>
                <input type="date" name="sampai" class="form-control form-control-sm" value="<?= $this->input->get('sampai') ?: date('Y-m-d') ?>">
            </div>
            <div class="col-md-2 mb-2 mb-md-0">
                <label class="mb-1" style="font-size:11px;font-weight:700;color:var(--text-muted)">STATUS</label>
                <select name="status" class="custom-select custom-select-sm">
                    <option value="">Semua</option>
                    <option>pending</option><option>approved</option><option>process</option><option>done</option>
                </select>
            </div>
            <div class="col-md-2 align-self-end mb-2 mb-md-0">
                <button type="submit" class="btn btn-primary-custom btn-sm"><i class="fas fa-chart-bar mr-1"></i>Tampilkan</button>
            </div>
            <div class="col-md-4 text-md-right align-self-end mb-2 mb-md-0">
                <a href="<?= base_url('laporan/export_pdf') ?>" class="btn btn-outline-danger btn-sm mr-1"><i class="fas fa-file-pdf mr-1"></i>PDF</a>
                <a href="<?= base_url('laporan/export_excel') ?>" class="btn btn-outline-success btn-sm"><i class="fas fa-file-excel mr-1"></i>Excel</a>
            </div>
        </div>
        </form>
    </div>
</div>

<!-- KPI Row -->
<div class="row mb-4">
    <?php
    $kpis = [
        ['label'=>'Total Pendapatan','value'=>'Rp 128,5 Jt','icon'=>'fa-dollar-sign','color'=>'blue','sub'=>'+12% dari bulan lalu'],
        ['label'=>'Pesanan Bulan Ini','value'=>'47','icon'=>'fa-file-alt','color'=>'orange','sub'=>'5 pending, 6 proses'],
        ['label'=>'Rata-rata Cycle Time','value'=>'3.2 Hari','icon'=>'fa-stopwatch','color'=>'green','sub'=>'Target: 5 hari'],
        ['label'=>'Tingkat OTD','value'=>'94%','icon'=>'fa-truck','color'=>'purple','sub'=>'On-Time Delivery'],
    ];
    foreach($kpis as $k):
    ?>
    <div class="col-sm-6 col-xl-3 mb-3">
        <div class="stat-card <?= $k['color'] ?> shadow">
            <div class="stat-icon" style="background:rgba(255,255,255,0.15)"><i class="fas <?= $k['icon'] ?> text-white"></i></div>
            <div class="stat-value"><?= $k['value'] ?></div>
            <div class="stat-label"><?= $k['label'] ?></div>
            <div style="font-size:11px;opacity:.7;margin-top:4px"><?= $k['sub'] ?></div>
            <div class="stat-bg"><i class="fas <?= $k['icon'] ?>"></i></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="row mb-4">
    <!-- Chart Pendapatan -->
    <div class="col-xl-8 mb-3">
        <div class="card h-100">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-chart-area"></i></div>
                <span class="card-title">Pendapatan Bulanan</span>
            </div>
            <div class="card-body"><canvas id="chartPendapatan" height="90"></canvas></div>
        </div>
    </div>
    <!-- Chart Jenis -->
    <div class="col-xl-4 mb-3">
        <div class="card h-100">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-chart-pie"></i></div>
                <span class="card-title">Per Jenis Reklame</span>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                <canvas id="chartJenis" style="max-height:200px"></canvas>
                <div class="mt-3 w-100" style="font-size:12px">
                    <?php
                    $jenis_data = [
                        ['Billboard','#2557a7',35],['LED Display','#00a36e',22],
                        ['Neon Box','#f4a100',18],['Spanduk','#6c3fc5',15],
                        ['Videotron','#e03c31',10],
                    ];
                    foreach($jenis_data as $j):
                    ?>
                    <div class="d-flex justify-content-between mb-1">
                        <span><span class="badge" style="background:<?= $j[1] ?>">&nbsp;&nbsp;</span> <?= $j[0] ?></span>
                        <strong><?= $j[2] ?>%</strong>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <!-- Lean Waste Analysis -->
    <div class="col-xl-6 mb-3">
        <div class="card h-100">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-recycle"></i></div>
                <span class="card-title">Analisis Waste (7 Jenis)</span>
            </div>
            <div class="card-body"><canvas id="chartWaste" height="160"></canvas></div>
        </div>
    </div>
    <!-- Top Lokasi -->
    <div class="col-xl-6 mb-3">
        <div class="card h-100">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-trophy"></i></div>
                <span class="card-title">Top 5 Lokasi Terpopuler</span>
            </div>
            <div class="card-body">
                <?php
                $tops = [
                    ['Jl. Sudirman No.45',18,90],
                    ['Jl. Thamrin Pusat',14,70],
                    ['Pondok Indah Mall',12,60],
                    ['Jl. Gatot Subroto',9,45],
                    ['Cempaka Mas',7,35],
                ];
                $colors = ['#2557a7','#e8480c','#00a36e','#f4a100','#6c3fc5'];
                foreach($tops as $i=>$t):
                ?>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span style="font-size:13px;font-weight:600"><span style="color:<?= $colors[$i] ?>;font-weight:800;margin-right:6px"><?= $i+1 ?>.</span><?= $t[0] ?></span>
                        <span style="font-size:13px;font-weight:700"><?= $t[1] ?> pesanan</span>
                    </div>
                    <div class="progress" style="height:7px;border-radius:4px">
                        <div class="progress-bar" style="width:<?= $t[2] ?>%;background:<?= $colors[$i] ?>"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Laporan -->
<div class="card">
    <div class="card-header">
        <div class="card-icon"><i class="fas fa-table"></i></div>
        <span class="card-title">Detail Laporan Pemesanan</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover datatable mb-0">
                <thead>
                    <tr>
                        <th>No. Pesanan</th><th>Pelanggan</th><th>Jenis</th>
                        <th>Lokasi</th><th>Tgl Pesan</th><th>Durasi</th>
                        <th>Nilai (Rp)</th><th>Status</th><th>Cycle Time</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $dummy = [
                    ['PO-2025-001','PT Sinar Mas','Billboard','Jl. Sudirman','10 Jan','3 bln','7.500.000','done','2 hari'],
                    ['PO-2025-002','CV Maju Jaya','LED Display','Jl. Thamrin','20 Jan','1 bln','2.100.000','done','3 hari'],
                    ['PO-2025-003','PT Telkom','Billboard','Jl. Gatot Sub','25 Jan','6 bln','15.000.000','process','5 hari'],
                    ['PO-2025-004','Siti Nurhaliza','Spanduk','Cempaka Mas','1 Mar','1 hr','300.000','approved','1 hari'],
                    ['PO-2025-005','Toko Elektronik','Neon Box','Pondok Indah','10 Mar','12 bln','3.600.000','pending','-'],
                ];
                $rows = !empty($laporan) ? $laporan : $dummy;
                foreach($rows as $r):
                    $s = is_array($r) ? ($r['status']??$r[7]) : '-';
                    $cls = ['pending'=>'badge-pending','approved'=>'badge-approved','process'=>'badge-process','done'=>'badge-done'];
                ?>
                <tr>
                    <?php if(is_array($r) && isset($r[0])): ?>
                    <td><strong><?= $r[0] ?></strong></td><td><?= $r[1] ?></td><td><?= $r[2] ?></td>
                    <td><?= $r[3] ?></td><td><?= $r[4] ?></td><td><?= $r[5] ?></td>
                    <td><?= $r[6] ?></td>
                    <td><span class="badge-status <?= $cls[$r[7]]??'badge-done' ?>"><?= ucfirst($r[7]) ?></span></td>
                    <td><?= $r[8] ?></td>
                    <?php else: ?>
                    <td><?= $r['no_pesanan'] ?></td><td><?= $r['nama_pelanggan'] ?></td><td><?= $r['jenis_reklame'] ?></td>
                    <td><?= $r['nama_lokasi'] ?></td><td><?= date('d M', strtotime($r['tgl_pesan'])) ?></td>
                    <td><?= $r['durasi'].' '.$r['satuan_durasi'] ?></td>
                    <td><?= number_format($r['tarif_total']??0,0,',','.') ?></td>
                    <td><span class="badge-status <?= $cls[$r['status']]??'badge-done' ?>"><?= ucfirst($r['status']) ?></span></td>
                    <td>-</td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>

<script>
// Pendapatan Chart
new Chart(document.getElementById('chartPendapatan').getContext('2d'), {
    type: 'bar',
    data: {
        labels: ['Okt','Nov','Des','Jan','Feb','Mar'],
        datasets: [{
            label: 'Pendapatan (juta)',
            data: [18.5, 22.3, 30.1, 19.8, 28.6, 9.2],
            backgroundColor: 'rgba(37,87,167,0.8)',
            borderRadius: 6,
        },{
            label: 'Target',
            data: [20,25,25,22,25,25],
            type: 'line',
            borderColor: '#e8480c',
            backgroundColor: 'transparent',
            tension: 0.4,
            pointRadius: 4,
            borderWidth: 2,
        }]
    },
    options: { plugins:{legend:{position:'top'}}, scales:{y:{beginAtZero:true}} }
});

// Jenis Chart
new Chart(document.getElementById('chartJenis').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: ['Billboard','LED Display','Neon Box','Spanduk','Videotron'],
        datasets: [{
            data: [35,22,18,15,10],
            backgroundColor: ['#2557a7','#00a36e','#f4a100','#6c3fc5','#e03c31'],
            borderWidth: 0, hoverOffset: 5,
        }]
    },
    options: { plugins:{legend:{display:false}}, cutout:'65%' }
});

// Waste Radar
new Chart(document.getElementById('chartWaste').getContext('2d'), {
    type: 'radar',
    data: {
        labels: ['Overproduction','Waiting','Transport','Overprocessing','Inventory','Motion','Defect'],
        datasets: [{
            label: 'Bulan Ini',
            data: [2, 15, 5, 8, 10, 3, 2],
            backgroundColor: 'rgba(232,72,12,0.15)',
            borderColor: '#e8480c',
            pointBackgroundColor: '#e8480c',
        },{
            label: 'Target Max',
            data: [5,10,5,5,8,5,5],
            backgroundColor: 'rgba(37,87,167,0.08)',
            borderColor: '#2557a7',
            borderDash: [5,5],
            pointRadius: 3,
        }]
    },
    options: { plugins:{legend:{position:'bottom'}}, scales:{r:{beginAtZero:true}} }
});
</script>

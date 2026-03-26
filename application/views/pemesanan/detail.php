<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar', ['active'=>'pemesanan']); ?>
<?php $this->load->view('templates/topbar', ['title'=>'Detail Pesanan', 'breadcrumb'=>[['label'=>'Pemesanan','url'=>base_url('pemesanan')],['label'=>$pesanan['no_pesanan'],'active'=>true]]]); ?>

<div class="row">
    <!-- Left Column -->
    <div class="col-xl-8">

        <!-- Status Bar -->
        <div class="card mb-4">
            <div class="card-body py-3">
                <div class="d-flex align-items-center justify-content-between flex-wrap">
                    <div>
                        <span style="font-size:11px;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:.5px">No. Pesanan</span>
                        <div style="font-family:'Plus Jakarta Sans',sans-serif;font-size:22px;font-weight:800;color:var(--text-main)"><?= $pesanan['no_pesanan'] ?></div>
                        <div style="font-size:13px;color:var(--text-muted)">Dipesan: <?= date('d F Y, H:i', strtotime($pesanan['tgl_pesan'])) ?></div>
                    </div>
                    <div class="d-flex align-items-center gap-3 mt-2 mt-md-0">
                        <?php
                        $st = $pesanan['status'];
                        $cls = ['pending'=>'badge-pending','approved'=>'badge-approved','process'=>'badge-process','done'=>'badge-done','rejected'=>'badge-rejected'];
                        $lbl = ['pending'=>'Pending','approved'=>'Disetujui','process'=>'Diproses','done'=>'Selesai','rejected'=>'Ditolak'];
                        ?>
                        <span class="badge-status <?= $cls[$st]??'badge-pending' ?>" style="font-size:14px;padding:6px 18px"><?= $lbl[$st]??$st ?></span>
                        <?php if(isset($is_admin) && $is_admin): ?>
                        <div class="dropdown">
                            <button class="btn btn-primary-custom btn-sm dropdown-toggle" data-toggle="dropdown">
                                <i class="fas fa-edit mr-1"></i> Ubah Status
                            </button>
                            <div class="dropdown-menu dropdown-menu-right shadow" style="border-radius:10px;min-width:200px">
                                <?php foreach(['approved'=>'Setujui','process'=>'Proses','done'=>'Selesai','rejected'=>'Tolak'] as $s=>$l): ?>
                                <a class="dropdown-item" href="#" onclick="ubahStatus('<?= $s ?>','<?= $l ?>')">
                                    <span class="badge-status <?= $cls[$s] ?> mr-2"><?= $l ?></span>
                                </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                        <a href="<?= base_url('pemesanan') ?>" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
                    </div>
                </div>

                <!-- Lean Stage Progress -->
                <div class="mt-4">
                    <div style="font-size:11px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px">Alur Lean Manufacturing</div>
                    <?php
                    $lean_stages = ['order'=>'Order Masuk','design'=>'Desain','prod'=>'Produksi','qc'=>'QC','install'=>'Pemasangan','done'=>'Selesai'];
                    $lean_icons  = ['order'=>'fa-inbox','design'=>'fa-pencil-ruler','prod'=>'fa-industry','qc'=>'fa-search-plus','install'=>'fa-tools','done'=>'fa-check-double'];
                    $stage_keys  = array_keys($lean_stages);
                    $cur_pos     = array_search($pesanan['lean_stage']??'order', $stage_keys);
                    ?>
                    <div class="steps-tracker" style="flex-wrap:nowrap;overflow-x:auto">
                        <?php foreach($lean_stages as $k=>$v):
                            $pos = array_search($k, $stage_keys);
                            $is_done   = $pos < $cur_pos;
                            $is_active = $pos == $cur_pos;
                        ?>
                        <div class="step-item flex-column" style="min-width:70px;text-align:center">
                            <div class="step-circle <?= $is_done?'done':($is_active?'active':'') ?>" style="margin:0 auto">
                                <?= $is_done ? '<i class="fas fa-check"></i>' : '<i class="fas '.$lean_icons[$k].'"></i>' ?>
                            </div>
                            <div class="step-label" style="font-size:10px;margin-top:4px;white-space:nowrap"><?= $v ?></div>
                        </div>
                        <?php if($k !== 'done'): ?><div class="step-connector <?= $is_done?'done':'' ?>" style="min-width:20px"></div><?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Pelanggan + Detail Reklame -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="card-icon"><i class="fas fa-user"></i></div>
                        <span class="card-title">Data Pelanggan</span>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-borderless mb-0" style="font-size:13px">
                            <tr><td style="width:110px;padding:10px 16px;color:var(--text-muted);font-weight:600">Nama</td><td style="padding:10px 16px"><?= $pesanan['nama_pelanggan'] ?></td></tr>
                            <tr style="background:#fafbff"><td style="padding:10px 16px;color:var(--text-muted);font-weight:600">Perusahaan</td><td style="padding:10px 16px"><?= $pesanan['perusahaan'] ?: '-' ?></td></tr>
                            <tr><td style="padding:10px 16px;color:var(--text-muted);font-weight:600">NIK</td><td style="padding:10px 16px;font-family:monospace"><?= $pesanan['nik'] ?: '-' ?></td></tr>
                            <tr style="background:#fafbff"><td style="padding:10px 16px;color:var(--text-muted);font-weight:600">Telepon</td><td style="padding:10px 16px"><?= $pesanan['telepon'] ?></td></tr>
                            <tr><td style="padding:10px 16px;color:var(--text-muted);font-weight:600">Email</td><td style="padding:10px 16px"><?= $pesanan['email'] ?: '-' ?></td></tr>
                            <tr style="background:#fafbff"><td style="padding:10px 16px;color:var(--text-muted);font-weight:600">NPWP</td><td style="padding:10px 16px"><?= $pesanan['npwp'] ?: '-' ?></td></tr>
                            <tr><td style="padding:10px 16px;color:var(--text-muted);font-weight:600">Alamat</td><td style="padding:10px 16px"><?= $pesanan['alamat'] ?: '-' ?></td></tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="card-icon"><i class="fas fa-image"></i></div>
                        <span class="card-title">Detail Reklame</span>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-borderless mb-0" style="font-size:13px">
                            <tr><td style="width:110px;padding:10px 16px;color:var(--text-muted);font-weight:600">Jenis</td><td style="padding:10px 16px"><?= $pesanan['jenis_reklame'] ?: '-' ?></td></tr>
                            <tr style="background:#fafbff"><td style="padding:10px 16px;color:var(--text-muted);font-weight:600">Nama</td><td style="padding:10px 16px;font-weight:600"><?= $pesanan['nama_reklame'] ?></td></tr>
                            <tr><td style="padding:10px 16px;color:var(--text-muted);font-weight:600">Ukuran</td><td style="padding:10px 16px"><?= $pesanan['lebar'] ?> × <?= $pesanan['tinggi'] ?> m <span class="text-muted">(<?= $pesanan['luas'] ?> m²)</span></td></tr>
                            <tr style="background:#fafbff"><td style="padding:10px 16px;color:var(--text-muted);font-weight:600">Jumlah</td><td style="padding:10px 16px"><?= $pesanan['jumlah'] ?> unit</td></tr>
                            <tr><td style="padding:10px 16px;color:var(--text-muted);font-weight:600">Material</td><td style="padding:10px 16px"><?= $pesanan['material'] ?: '-' ?></td></tr>
                            <tr style="background:#fafbff"><td style="padding:10px 16px;color:var(--text-muted);font-weight:600">Durasi</td><td style="padding:10px 16px"><?= $pesanan['durasi'] ?> <?= $pesanan['satuan_durasi'] ?></td></tr>
                            <tr><td style="padding:10px 16px;color:var(--text-muted);font-weight:600">Mulai</td><td style="padding:10px 16px"><?= date('d F Y', strtotime($pesanan['tgl_mulai'])) ?></td></tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lokasi Map -->
        <div class="card mb-4">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-map-marker-alt"></i></div>
                <span class="card-title">Lokasi Pemasangan: <?= $pesanan['nama_lokasi'] ?: 'Kustom' ?></span>
            </div>
            <div class="card-body p-2">
                <div id="mapDetail" style="height:320px;border-radius:10px"></div>
                <?php if(!empty($pesanan['alamat_pasang'])): ?>
                <div class="mt-2 px-2" style="font-size:13px"><i class="fas fa-map-pin mr-1 text-danger"></i><?= $pesanan['alamat_pasang'] ?></div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Keterangan -->
        <?php if(!empty($pesanan['keterangan'])): ?>
        <div class="card mb-4">
            <div class="card-header"><div class="card-icon"><i class="fas fa-sticky-note"></i></div><span class="card-title">Catatan</span></div>
            <div class="card-body" style="font-size:13px"><?= nl2br($pesanan['keterangan']) ?></div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Right Column -->
    <div class="col-xl-4">

        <!-- Ringkasan Biaya -->
        <div class="card mb-4">
            <div class="card-header"><div class="card-icon"><i class="fas fa-file-invoice-dollar"></i></div><span class="card-title">Ringkasan Biaya</span></div>
            <div class="card-body">
                <div class="d-flex justify-content-between py-2" style="font-size:13px;border-bottom:1px solid var(--border)">
                    <span class="text-muted">Tarif per m²</span>
                    <span>Rp <?= number_format(($pesanan['tarif_total'] / max($pesanan['luas'] * $pesanan['durasi'],1)),0,',','.') ?></span>
                </div>
                <div class="d-flex justify-content-between py-2" style="font-size:13px;border-bottom:1px solid var(--border)">
                    <span class="text-muted">Luas × Durasi</span>
                    <span><?= $pesanan['luas'] ?> m² × <?= $pesanan['durasi'] ?> <?= $pesanan['satuan_durasi'] ?></span>
                </div>
                <div class="d-flex justify-content-between py-2" style="font-size:13px;border-bottom:1px solid var(--border)">
                    <span class="text-muted">Jumlah Unit</span>
                    <span><?= $pesanan['jumlah'] ?> unit</span>
                </div>
                <div class="d-flex justify-content-between py-3 mt-1">
                    <span style="font-weight:700;font-size:15px">Total Estimasi</span>
                    <span style="font-family:'Plus Jakarta Sans',sans-serif;font-size:18px;font-weight:800;color:var(--accent)">
                        Rp <?= number_format($pesanan['tarif_total'] ?? 0, 0, ',', '.') ?>
                    </span>
                </div>
                <?php $bayar = $pesanan['status_bayar'] ?? 'belum'; ?>
                <div class="text-center py-2 rounded" style="background:<?= $bayar=='lunas'?'#e5f9f2':($bayar=='dp'?'#fff8e5':'#ffeaea') ?>;font-size:13px;font-weight:600;color:<?= $bayar=='lunas'?'#007a4d':($bayar=='dp'?'#b07a00':'#b00020') ?>">
                    <i class="fas <?= $bayar=='lunas'?'fa-check-circle':($bayar=='dp'?'fa-clock':'fa-times-circle') ?> mr-1"></i>
                    <?= $bayar=='lunas'?'Lunas':($bayar=='dp'?'Sudah DP':'Belum Dibayar') ?>
                </div>
                <?php if(isset($is_admin) && $is_admin): ?>
                <div class="mt-3">
                    <a href="#" class="btn btn-primary-custom btn-sm btn-block"><i class="fas fa-receipt mr-1"></i>Buat Invoice</a>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Timeline -->
        <div class="card mb-4">
            <div class="card-header"><div class="card-icon"><i class="fas fa-history"></i></div><span class="card-title">Riwayat Aktivitas</span></div>
            <div class="card-body">
                <div class="timeline">
                    <!-- Created -->
                    <div class="timeline-item">
                        <div class="timeline-dot" style="background:var(--primary);color:#fff"><i class="fas fa-plus" style="font-size:12px"></i></div>
                        <div class="timeline-body">
                            <div class="event">Pesanan Dibuat</div>
                            <div class="time"><?= date('d M Y H:i', strtotime($pesanan['tgl_pesan'])) ?></div>
                        </div>
                    </div>
                    <?php if(!empty($timeline)): foreach($timeline as $t): ?>
                    <div class="timeline-item">
                        <div class="timeline-dot" style="background:<?= $t['status']=='done'?'#00a36e':($t['status']=='rejected'?'#e03c31':'#f4a100') ?>;color:#fff">
                            <i class="fas <?= $t['status']=='done'?'fa-check':($t['status']=='rejected'?'fa-times':'fa-arrow-right') ?>" style="font-size:11px"></i>
                        </div>
                        <div class="timeline-body">
                            <div class="event"><?= ucfirst($t['status']) ?></div>
                            <?php if(!empty($t['catatan'])): ?><div style="font-size:12px;color:var(--text-muted)"><?= $t['catatan'] ?></div><?php endif; ?>
                            <div class="time"><?= date('d M Y H:i', strtotime($t['created_at'])) ?> — <?= $t['nama_user'] ?? 'System' ?></div>
                        </div>
                    </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>
        </div>

        <!-- Aksi -->
        <div class="card">
            <div class="card-header"><div class="card-icon"><i class="fas fa-cog"></i></div><span class="card-title">Aksi</span></div>
            <div class="card-body">
                <a href="<?= base_url('pemesanan/edit/'.$pesanan['id']) ?>" class="btn btn-outline-warning btn-sm btn-block mb-2"><i class="fas fa-edit mr-1"></i>Edit Pesanan</a>
                <a href="#" class="btn btn-outline-info btn-sm btn-block mb-2" onclick="window.print()"><i class="fas fa-print mr-1"></i>Cetak</a>
                <button onclick="hapus(<?= $pesanan['id'] ?>)" class="btn btn-outline-danger btn-sm btn-block"><i class="fas fa-trash mr-1"></i>Hapus</button>
            </div>
        </div>

    </div>
</div>

<!-- Modal Update Status -->
<div class="modal fade" id="modalStatus" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content" style="border-radius:12px">
            <form method="post" action="<?= base_url('pemesanan/update_status/'.$pesanan['id']) ?>">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                <input type="hidden" name="status" id="modalStatusVal">
                <div class="modal-header border-0"><h6 class="modal-title font-heading" id="modalStatusTitle">Ubah Status</h6><button type="button" class="close" data-dismiss="modal"><i class="fas fa-times"></i></button></div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Catatan (opsional)</label>
                        <textarea name="catatan" class="form-control" rows="3" placeholder="Tambahkan catatan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>

<script>
// Map detail
const lat = <?= $pesanan['latitude'] ?? ($pesanan['custom_lat'] ?? -6.2088) ?>;
const lng = <?= $pesanan['longitude'] ?? ($pesanan['custom_lng'] ?? 106.8456) ?>;
const mapDetail = L.map('mapDetail').setView([lat, lng], 15);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap'}).addTo(mapDetail);
L.marker([lat, lng], {
    icon: L.divIcon({html:'<div style="background:#e8480c;width:20px;height:20px;border-radius:50%;border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,.4)"></div>',className:'',iconSize:[20,20],iconAnchor:[10,10]})
}).addTo(mapDetail).bindPopup('<strong><?= addslashes($pesanan['nama_lokasi'] ?? 'Lokasi Pemasangan') ?></strong>').openPopup();

function ubahStatus(s, l) {
    document.getElementById('modalStatusVal').value = s;
    document.getElementById('modalStatusTitle').textContent = 'Ubah ke: ' + l;
    $('#modalStatus').modal('show');
}
function hapus(id) {
    Swal.fire({title:'Hapus?',text:'Pesanan akan dihapus permanen!',icon:'warning',showCancelButton:true,confirmButtonColor:'#e03c31',confirmButtonText:'Hapus!',cancelButtonText:'Batal'})
    .then(r => { if(r.isConfirmed) window.location='<?= base_url("pemesanan/hapus/") ?>'+id; });
}
</script>

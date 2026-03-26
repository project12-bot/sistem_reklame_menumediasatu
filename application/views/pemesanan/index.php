<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar', ['active'=>'pemesanan']); ?>
<?php $this->load->view('templates/topbar', ['title'=>'Daftar Pemesanan Reklame', 'breadcrumb'=>[['label'=>'Pemesanan','active'=>true]]]); ?>

<!-- Filter Bar -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="get" action="<?= base_url('pemesanan') ?>">
        <div class="row align-items-center">
            <div class="col-md-3 mb-2 mb-md-0">
                <select name="status" class="custom-select custom-select-sm">
                    <option value="">Semua Status</option>
                    <option value="pending" <?= $this->input->get('status')=='pending'?'selected':'' ?>>Pending</option>
                    <option value="approved" <?= $this->input->get('status')=='approved'?'selected':'' ?>>Disetujui</option>
                    <option value="process" <?= $this->input->get('status')=='process'?'selected':'' ?>>Diproses</option>
                    <option value="done" <?= $this->input->get('status')=='done'?'selected':'' ?>>Selesai</option>
                    <option value="rejected" <?= $this->input->get('status')=='rejected'?'selected':'' ?>>Ditolak</option>
                </select>
            </div>
            <div class="col-md-3 mb-2 mb-md-0">
                <input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari nama, no. pesanan..." value="<?= $this->input->get('cari') ?>">
            </div>
            <div class="col-md-2 mb-2 mb-md-0">
                <input type="date" name="dari" class="form-control form-control-sm" value="<?= $this->input->get('dari') ?>">
            </div>
            <div class="col-md-2 mb-2 mb-md-0">
                <input type="date" name="sampai" class="form-control form-control-sm" value="<?= $this->input->get('sampai') ?>">
            </div>
            <div class="col-md-2">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-custom btn-sm mr-2"><i class="fas fa-filter mr-1"></i>Filter</button>
                    <a href="<?= base_url('pemesanan') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </div>
        </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-header">
        <div class="card-icon"><i class="fas fa-file-alt"></i></div>
        <span class="card-title">Data Pemesanan</span>
        <div class="ml-auto d-flex gap-2">
            <a href="<?= base_url('pemesanan/export?'.http_build_query($_GET)) ?>" class="btn btn-outline-success btn-sm mr-2"><i class="fas fa-file-excel mr-1"></i>Export</a>
            <a href="<?= base_url('pemesanan/form') ?>" class="btn btn-accent btn-sm"><i class="fas fa-plus mr-1"></i>Tambah</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover datatable mb-0">
                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Jenis Reklame</th>
                        <th>Ukuran</th>
                        <th>Lokasi</th>
                        <th>Tgl Pesan</th>
                        <th>Mulai</th>
                        <th>Status</th>
                        <th>Alur Lean</th>
                        <th style="min-width:100px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(!empty($pemesanan)): foreach($pemesanan as $p): ?>
                <tr>
                    <td><strong style="font-size:12px"><?= $p['no_pesanan'] ?></strong></td>
                    <td>
                        <div style="font-weight:600"><?= $p['nama_pelanggan'] ?></div>
                        <?php if(!empty($p['perusahaan'])): ?><small class="text-muted"><?= $p['perusahaan'] ?></small><?php endif; ?>
                    </td>
                    <td><?= $p['jenis_reklame'] ?></td>
                    <td style="white-space:nowrap"><?= $p['lebar'] ?>×<?= $p['tinggi'] ?>m</td>
                    <td><i class="fas fa-map-marker-alt text-danger mr-1"></i><?= $p['nama_lokasi'] ?></td>
                    <td><?= date('d/m/Y', strtotime($p['tgl_pesan'])) ?></td>
                    <td><?= date('d/m/Y', strtotime($p['tgl_mulai'])) ?></td>
                    <td>
                        <?php
                        $cls = ['pending'=>'badge-pending','approved'=>'badge-approved','process'=>'badge-process','done'=>'badge-done','rejected'=>'badge-rejected'];
                        $lbl = ['pending'=>'Pending','approved'=>'Disetujui','process'=>'Proses','done'=>'Selesai','rejected'=>'Ditolak'];
                        $s = $p['status'];
                        ?>
                        <span class="badge-status <?= $cls[$s]??'badge-pending' ?>"><?= $lbl[$s]??$s ?></span>
                    </td>
                    <td>
                        <!-- Lean stage indicators -->
                        <?php
                        $stages = ['order'=>'O','design'=>'D','prod'=>'P','install'=>'I','done'=>'✓'];
                        $lean_stage = $p['lean_stage'] ?? 'order';
                        $stage_keys = array_keys($stages);
                        $stage_pos = array_search($lean_stage, $stage_keys);
                        ?>
                        <div class="d-flex gap-1">
                        <?php foreach($stages as $k=>$v):
                            $pos = array_search($k, $stage_keys);
                            $cls2 = $pos < $stage_pos ? 'bg-success' : ($pos == $stage_pos ? 'bg-primary' : 'bg-light border');
                            $tcls = $pos <= $stage_pos ? 'text-white' : 'text-muted';
                        ?>
                        <div title="<?= ucfirst($k) ?>" style="width:22px;height:22px;border-radius:4px;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700" class="<?= $cls2 ?> <?= $tcls ?>"><?= $v ?></div>
                        <?php endforeach; ?>
                        </div>
                    </td>
                    <td>
                        <a href="<?= base_url('pemesanan/detail/'.$p['id']) ?>" class="btn btn-sm btn-outline-primary mr-1" title="Detail"><i class="fas fa-eye"></i></a>
                        <?php if($p['status']=='pending'): ?>
                        <a href="<?= base_url('pemesanan/edit/'.$p['id']) ?>" class="btn btn-sm btn-outline-warning mr-1" title="Edit"><i class="fas fa-edit"></i></a>
                        <?php endif; ?>
                        <button onclick="hapus(<?= $p['id'] ?>)" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="10" class="text-center py-5 text-muted">Belum ada data pemesanan</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>
<script>
function hapus(id) {
    Swal.fire({
        title: 'Hapus Pesanan?',
        text: 'Data pesanan akan dihapus permanen!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e03c31',
        cancelButtonText: 'Batal',
        confirmButtonText: 'Ya, Hapus!'
    }).then(r => { if(r.isConfirmed) window.location = '<?= base_url("pemesanan/hapus/") ?>' + id; });
}
</script>

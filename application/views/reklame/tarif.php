<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar', ['active' => 'reklame', 'is_admin' => $is_admin]); ?>
<?php $this->load->view('templates/topbar', ['title' => 'Manajemen Tarif Reklame', 'breadcrumb' => $breadcrumb]); ?>

<div class="row">
    <!-- Form Tambah Tarif -->
    <?php if ($is_admin): ?>
    <div class="col-xl-4 mb-4">
        <div class="card">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-plus-circle"></i></div>
                <span class="card-title">Tambah Tarif Baru</span>
            </div>
            <div class="card-body">
                <form method="post" action="<?= base_url('reklame/tarif_store') ?>">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

                    <div class="form-group">
                        <label>Jenis Reklame <span class="text-danger">*</span></label>
                        <select name="jenis_reklame_id" class="custom-select" required>
                            <option value="">-- Pilih Jenis --</option>
                            <?php foreach ($jenis_list as $j): ?>
                            <option value="<?= $j['id'] ?>"><?= $j['nama'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Harga per m² <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text" style="border-radius:8px 0 0 8px;background:#f0f4fa;border-color:var(--border);font-size:13px">Rp</span>
                            </div>
                            <input type="number" name="harga_per_m2" class="form-control" required
                                   min="0" step="1000" placeholder="2500000"
                                   style="border-radius:0 8px 8px 0" id="inputHarga">
                        </div>
                        <small class="text-muted" id="previewHarga"></small>
                    </div>

                    <div class="form-group">
                        <label>Satuan Harga</label>
                        <select name="satuan" class="custom-select">
                            <option value="bulan">Per Bulan</option>
                            <option value="hari">Per Hari</option>
                            <option value="tahun">Per Tahun</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Berlaku Mulai</label>
                        <input type="date" name="berlaku_mulai" class="form-control" value="<?= date('Y-m-d') ?>">
                    </div>

                    <button type="submit" class="btn btn-primary-custom btn-block">
                        <i class="fas fa-save mr-1"></i>Simpan Tarif
                    </button>
                </form>
            </div>
        </div>

        <!-- Kalkulator estimasi -->
        <div class="card mt-3">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-calculator"></i></div>
                <span class="card-title">Kalkulator Tarif</span>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label>Pilih Jenis</label>
                    <select class="custom-select custom-select-sm" id="calcJenis">
                        <option value="">-- Pilih --</option>
                        <?php foreach ($tarif_list as $t): ?>
                        <option value="<?= $t['harga_per_m2'] ?>" data-satuan="<?= $t['satuan'] ?>">
                            <?= $t['nama_jenis'] ?> — Rp <?= number_format($t['harga_per_m2'],0,',','.') ?>/m²
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label>Lebar (m)</label>
                            <input type="number" class="form-control form-control-sm" id="calcLebar" min="0.1" step="0.1" value="4">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label>Tinggi (m)</label>
                            <input type="number" class="form-control form-control-sm" id="calcTinggi" min="0.1" step="0.1" value="8">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label>Durasi</label>
                            <input type="number" class="form-control form-control-sm" id="calcDurasi" min="1" value="1">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label>Satuan</label>
                            <select class="custom-select custom-select-sm" id="calcSatuan">
                                <option value="bulan">Bulan</option>
                                <option value="hari">Hari</option>
                                <option value="tahun">Tahun</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="p-3 rounded text-center" style="background:linear-gradient(135deg,#1a3c6e,#2557a7)">
                    <div style="font-size:11px;color:rgba(255,255,255,.6);text-transform:uppercase;letter-spacing:.5px">Estimasi Biaya</div>
                    <div id="calcResult" style="font-family:'Plus Jakarta Sans',sans-serif;font-size:22px;font-weight:800;color:#fff">Rp 0</div>
                    <div id="calcDetail" style="font-size:11px;color:rgba(255,255,255,.5)">—</div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Tabel Tarif -->
    <div class="col-xl-<?= $is_admin ? '8' : '12' ?>">
        <div class="card">
            <div class="card-header">
                <div class="card-icon"><i class="fas fa-tags"></i></div>
                <span class="card-title">Daftar Tarif</span>
                <a href="<?= base_url('reklame') ?>" class="btn btn-outline-secondary btn-sm ml-auto">
                    <i class="fas fa-arrow-left mr-1"></i>Master Reklame
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover datatable mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Jenis Reklame</th>
                                <th>Harga per m²</th>
                                <th>Satuan</th>
                                <th>Berlaku Mulai</th>
                                <th>Contoh Hitung (4×8m / 1 bln)</th>
                                <?php if ($is_admin): ?><th>Aksi</th><?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        // fallback dummy
                        if (empty($tarif_list)):
                            $tarif_list = [
                                ['id'=>1,'nama_jenis'=>'Billboard',      'harga_per_m2'=>2500000,'satuan'=>'bulan','berlaku_mulai'=>'2025-01-01'],
                                ['id'=>2,'nama_jenis'=>'Neon Box',       'harga_per_m2'=>1800000,'satuan'=>'bulan','berlaku_mulai'=>'2025-01-01'],
                                ['id'=>3,'nama_jenis'=>'LED Display',    'harga_per_m2'=>3500000,'satuan'=>'bulan','berlaku_mulai'=>'2025-01-01'],
                                ['id'=>4,'nama_jenis'=>'Spanduk/Banner', 'harga_per_m2'=>250000, 'satuan'=>'bulan','berlaku_mulai'=>'2025-01-01'],
                                ['id'=>5,'nama_jenis'=>'Running Text',   'harga_per_m2'=>1200000,'satuan'=>'bulan','berlaku_mulai'=>'2025-01-01'],
                                ['id'=>6,'nama_jenis'=>'Videotron',      'harga_per_m2'=>5000000,'satuan'=>'bulan','berlaku_mulai'=>'2025-01-01'],
                            ];
                        endif;
                        foreach ($tarif_list as $i => $t):
                            $contoh = $t['harga_per_m2'] * (4 * 8); // 4x8m 1 bulan
                        ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><strong><?= $t['nama_jenis'] ?></strong></td>
                            <td>
                                <span style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:var(--primary-light)">
                                    Rp <?= number_format($t['harga_per_m2'], 0, ',', '.') ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge-status badge-process">/ <?= $t['satuan'] ?></span>
                            </td>
                            <td><?= date('d M Y', strtotime($t['berlaku_mulai'])) ?></td>
                            <td>
                                <span style="font-weight:600;color:var(--accent)">
                                    Rp <?= number_format($contoh, 0, ',', '.') ?>
                                </span>
                                <small class="text-muted d-block">4×8m = 32m²</small>
                            </td>
                            <?php if ($is_admin): ?>
                            <td>
                                <button class="btn btn-sm btn-outline-warning mr-1"
                                        onclick="editTarif(<?= $t['id'] ?>, <?= $t['harga_per_m2'] ?>, '<?= $t['satuan'] ?>', '<?= $t['berlaku_mulai'] ?>')"
                                        title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="hapusTarif(<?= $t['id'] ?>)"
                                        class="btn btn-sm btn-outline-danger" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Tarif -->
<div class="modal fade" id="modalEditTarif" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content" style="border-radius:12px">
            <form id="formEditTarif" method="post">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                <div class="modal-header border-0">
                    <h6 class="modal-title font-heading">Edit Tarif</h6>
                    <button type="button" class="close" data-dismiss="modal"><i class="fas fa-times"></i></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Harga per m² (Rp)</label>
                        <input type="number" name="harga_per_m2" class="form-control" id="editHarga" required min="0" step="1000">
                    </div>
                    <div class="form-group">
                        <label>Satuan</label>
                        <select name="satuan" class="custom-select" id="editSatuan">
                            <option value="bulan">Per Bulan</option>
                            <option value="hari">Per Hari</option>
                            <option value="tahun">Per Tahun</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Berlaku Mulai</label>
                        <input type="date" name="berlaku_mulai" class="form-control" id="editBerlaku">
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
// Preview harga saat input
document.getElementById('inputHarga')?.addEventListener('input', function() {
    const val = parseInt(this.value) || 0;
    document.getElementById('previewHarga').textContent =
        val ? 'Rp ' + val.toLocaleString('id-ID') : '';
});

// Kalkulator tarif
function hitung() {
    const sel    = document.getElementById('calcJenis');
    const harga  = parseFloat(sel.value) || 0;
    const satuan = sel.options[sel.selectedIndex]?.dataset?.satuan || 'bulan';
    const lebar  = parseFloat(document.getElementById('calcLebar').value) || 0;
    const tinggi = parseFloat(document.getElementById('calcTinggi').value) || 0;
    const durasi = parseInt(document.getElementById('calcDurasi').value) || 1;
    const satD   = document.getElementById('calcSatuan').value;

    const luas = lebar * tinggi;
    let multiplier = durasi;
    if (satD === 'hari')  multiplier = durasi / 30;
    if (satD === 'tahun') multiplier = durasi * 12;

    const total = harga * luas * multiplier;
    document.getElementById('calcResult').textContent =
        'Rp ' + Math.round(total).toLocaleString('id-ID');
    document.getElementById('calcDetail').textContent =
        `${lebar}×${tinggi}m = ${luas}m² | ${durasi} ${satD}`;
}
['calcJenis','calcLebar','calcTinggi','calcDurasi','calcSatuan'].forEach(id => {
    document.getElementById(id)?.addEventListener('input', hitung);
    document.getElementById(id)?.addEventListener('change', hitung);
});

// Edit tarif modal
function editTarif(id, harga, satuan, berlaku) {
    document.getElementById('formEditTarif').action = '<?= base_url("reklame/tarif_update/") ?>' + id;
    document.getElementById('editHarga').value   = harga;
    document.getElementById('editSatuan').value  = satuan;
    document.getElementById('editBerlaku').value = berlaku;
    $('#modalEditTarif').modal('show');
}

function hapusTarif(id) {
    Swal.fire({
        title: 'Hapus Tarif?', icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e03c31',
        confirmButtonText: 'Hapus!',
        cancelButtonText: 'Batal'
    }).then(r => {
        if (r.isConfirmed) window.location = '<?= base_url("reklame/tarif_hapus/") ?>' + id;
    });
}
</script>

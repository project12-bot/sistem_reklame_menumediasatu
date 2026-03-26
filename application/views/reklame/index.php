<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar', ['active' => 'reklame', 'is_admin' => $is_admin]); ?>
<?php $this->load->view('templates/topbar', ['title' => 'Master Reklame', 'breadcrumb' => $breadcrumb]); ?>

<!-- Stat mini -->
<div class="row mb-4">
    <div class="col-sm-6 col-xl-3 mb-3">
        <div class="card p-3 d-flex flex-row align-items-center" style="gap:14px">
            <div style="width:46px;height:46px;border-radius:12px;background:#eef2ff;display:flex;align-items:center;justify-content:center;font-size:20px;color:#2557a7;flex-shrink:0">
                <i class="fas fa-layer-group"></i>
            </div>
            <div>
                <div style="font-size:22px;font-weight:800;font-family:'Plus Jakarta Sans',sans-serif;color:var(--text-main)"><?= count($reklame) ?></div>
                <div style="font-size:12px;color:var(--text-muted)">Total Jenis</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 mb-3">
        <div class="card p-3 d-flex flex-row align-items-center" style="gap:14px">
            <div style="width:46px;height:46px;border-radius:12px;background:#e5f9f2;display:flex;align-items:center;justify-content:center;font-size:20px;color:#00a36e;flex-shrink:0">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <div style="font-size:22px;font-weight:800;font-family:'Plus Jakarta Sans',sans-serif;color:var(--text-main)"><?= count(array_filter($reklame, fn($r) => $r['is_active'])) ?></div>
                <div style="font-size:12px;color:var(--text-muted)">Aktif</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 mb-3">
        <div class="card p-3 d-flex flex-row align-items-center" style="gap:14px">
            <div style="width:46px;height:46px;border-radius:12px;background:#ffeaea;display:flex;align-items:center;justify-content:center;font-size:20px;color:#e03c31;flex-shrink:0">
                <i class="fas fa-times-circle"></i>
            </div>
            <div>
                <div style="font-size:22px;font-weight:800;font-family:'Plus Jakarta Sans',sans-serif;color:var(--text-main)"><?= count(array_filter($reklame, fn($r) => !$r['is_active'])) ?></div>
                <div style="font-size:12px;color:var(--text-muted)">Tidak Aktif</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3 mb-3">
        <div class="card p-3 d-flex flex-row align-items-center" style="gap:14px">
            <div style="width:46px;height:46px;border-radius:12px;background:#fff8e5;display:flex;align-items:center;justify-content:center;font-size:20px;color:#f4a100;flex-shrink:0">
                <i class="fas fa-file-alt"></i>
            </div>
            <div>
                <div style="font-size:22px;font-weight:800;font-family:'Plus Jakarta Sans',sans-serif;color:var(--text-main)"><?= array_sum(array_column($reklame, 'total_pemesanan')) ?></div>
                <div style="font-size:12px;color:var(--text-muted)">Total Pemesanan</div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Jenis Reklame -->
<div class="card mb-4">
    <div class="card-header">
        <div class="card-icon"><i class="fas fa-image"></i></div>
        <span class="card-title">Daftar Jenis Reklame</span>
        <div class="ml-auto d-flex" style="gap:8px">
            <a href="<?= base_url('tarif') ?>" class="btn btn-outline-info btn-sm">
                <i class="fas fa-tags mr-1"></i>Kelola Tarif
            </a>
            <?php if ($is_admin): ?>
            <a href="<?= base_url('reklame/add') ?>" class="btn btn-accent btn-sm">
                <i class="fas fa-plus mr-1"></i>Tambah Jenis
            </a>
            <?php endif; ?>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover datatable mb-0">
                <thead>
                    <tr>
                        <th style="width:50px">#</th>
                        <th>Nama Jenis Reklame</th>
                        <th>Deskripsi</th>
                        <th>Total Pemesanan</th>
                        <th>Status</th>
                        <?php if ($is_admin): ?><th style="width:160px">Aksi</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                <?php
                $icons = [
                    'Billboard'     => 'fa-columns',
                    'Neon Box'      => 'fa-lightbulb',
                    'LED Display'   => 'fa-tv',
                    'Spanduk/Banner'=> 'fa-flag',
                    'Running Text'  => 'fa-text-width',
                    'Videotron'     => 'fa-photo-video',
                ];
                $colors = ['#2557a7','#e8480c','#00a36e','#f4a100','#6c3fc5','#007cb9'];
                // fallback dummy jika db kosong
                if (empty($reklame)):
                    $reklame = [
                        ['id'=>1,'nama'=>'Billboard',     'deskripsi'=>'Papan iklan besar outdoor','is_active'=>1,'total_pemesanan'=>18],
                        ['id'=>2,'nama'=>'Neon Box',      'deskripsi'=>'Kotak lampu neon',          'is_active'=>1,'total_pemesanan'=>12],
                        ['id'=>3,'nama'=>'LED Display',   'deskripsi'=>'Layar LED digital',         'is_active'=>1,'total_pemesanan'=>9],
                        ['id'=>4,'nama'=>'Spanduk/Banner','deskripsi'=>'Spanduk kain atau vinyl',   'is_active'=>1,'total_pemesanan'=>7],
                        ['id'=>5,'nama'=>'Running Text',  'deskripsi'=>'Teks berjalan elektronik',  'is_active'=>0,'total_pemesanan'=>3],
                        ['id'=>6,'nama'=>'Videotron',     'deskripsi'=>'Layar video besar',         'is_active'=>1,'total_pemesanan'=>5],
                    ];
                endif;
                foreach ($reklame as $i => $r):
                    $col = $colors[$i % count($colors)];
                    $ico = $icons[$r['nama']] ?? 'fa-ad';
                ?>
                <tr>
                    <td>
                        <div style="width:36px;height:36px;border-radius:10px;background:<?= $col ?>20;display:flex;align-items:center;justify-content:center;color:<?= $col ?>;font-size:16px">
                            <i class="fas <?= $ico ?>"></i>
                        </div>
                    </td>
                    <td>
                        <div style="font-weight:700;font-size:14px"><?= $r['nama'] ?></div>
                    </td>
                    <td style="color:var(--text-muted);font-size:13px"><?= $r['deskripsi'] ?: '-' ?></td>
                    <td>
                        <span class="badge badge-pill" style="background:<?= $col ?>20;color:<?= $col ?>;font-size:12px;padding:5px 12px;font-weight:700">
                            <?= $r['total_pemesanan'] ?> pesanan
                        </span>
                    </td>
                    <td>
                        <?php if ($r['is_active']): ?>
                        <span class="badge-status badge-approved"><i class="fas fa-circle mr-1" style="font-size:8px"></i>Aktif</span>
                        <?php else: ?>
                        <span class="badge-status badge-done"><i class="fas fa-circle mr-1" style="font-size:8px"></i>Nonaktif</span>
                        <?php endif; ?>
                    </td>
                    <?php if ($is_admin): ?>
                    <td>
                        <a href="<?= base_url('reklame/edit/' . $r['id']) ?>" class="btn btn-sm btn-outline-warning mr-1" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="<?= base_url('reklame/toggle/' . $r['id']) ?>" class="btn btn-sm btn-outline-secondary mr-1"
                           title="<?= $r['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>">
                            <i class="fas <?= $r['is_active'] ? 'fa-toggle-on' : 'fa-toggle-off' ?>"></i>
                        </a>
                        <button onclick="hapusReklame(<?= $r['id'] ?>, '<?= addslashes($r['nama']) ?>')"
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

<?php $this->load->view('templates/footer'); ?>

<script>
function hapusReklame(id, nama) {
    Swal.fire({
        title: 'Hapus "' + nama + '"?',
        text: 'Jenis reklame yang masih digunakan tidak bisa dihapus.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e03c31',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then(r => {
        if (r.isConfirmed) window.location = '<?= base_url("reklame/hapus/") ?>' + id;
    });
}
</script>

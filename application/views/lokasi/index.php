<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar', ['active'=>'lokasi']); ?>
<?php $this->load->view('templates/topbar', ['title'=>'Master Lokasi Pemasangan','breadcrumb'=>[['label'=>'Lokasi','active'=>true]]]); ?>

<div class="card">
    <div class="card-header">
        <div class="card-icon"><i class="fas fa-map-marker-alt"></i></div>
        <span class="card-title">Daftar Lokasi</span>
        <div class="ml-auto d-flex" style="gap:8px">
            <a href="<?= base_url('peta') ?>" class="btn btn-outline-info btn-sm"><i class="fas fa-map mr-1"></i>Lihat Peta</a>
            <a href="<?= base_url('lokasi/add') ?>" class="btn btn-accent btn-sm"><i class="fas fa-plus mr-1"></i>Tambah</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover datatable mb-0">
                <thead>
                    <tr>
                        <th>#</th><th>Nama Lokasi</th><th>Kecamatan</th><th>Koordinat</th>
                        <th>Jenis Reklame</th><th>Kapasitas</th><th>Status</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $dummy = [
                    [1,'Jl. Sudirman No.45','Tanah Abang','-6.2088, 106.8178','Billboard',3,'active'],
                    [2,'Jl. Thamrin Pusat','Gambir','-6.1944, 106.8229','LED Display',1,'active'],
                    [3,'Pondok Indah Mall','Kebayoran Baru','-6.2635, 106.7813','Neon Box',5,'active'],
                    [4,'Jl. Gatot Subroto','Setiabudi','-6.2241, 106.8176','Billboard',2,'pending'],
                    [5,'Cempaka Mas','Kemayoran','-6.1712, 106.8612','Running Text',4,'active'],
                    [6,'Ancol Timur','Pademangan','-6.1218, 106.8351','Spanduk',8,'inactive'],
                    [7,'Jl. Rasuna Said','Setiabudi','-6.2160, 106.8293','Billboard',2,'pending'],
                    [8,'Kelapa Gading','Kelapa Gading','-6.1565, 106.9065','Videotron',1,'active'],
                ];
                $rows = !empty($lokasi_list) ? $lokasi_list : $dummy;
                $cls = ['active'=>'badge-approved','pending'=>'badge-pending','inactive'=>'badge-done'];
                $lbl = ['active'=>'Aktif','pending'=>'Pending','inactive'=>'Tidak Aktif'];
                foreach($rows as $i => $r):
                    if(is_array($r) && isset($r[0])):
                        [$no,$nm,$kec,$koord,$jenis,$kap,$status] = $r;
                        $id_row = $no;
                    else:
                        $no=$i+1; $nm=$r['nama_lokasi']; $kec=$r['kecamatan']; $koord=$r['latitude'].', '.$r['longitude'];
                        $jenis=$r['jenis_reklame']??'-'; $kap=$r['kapasitas']??1; $status=$r['status']??'active'; $id_row=$r['id'];
                    endif;
                ?>
                <tr>
                    <td><?= $no ?></td>
                    <td><strong><?= $nm ?></strong></td>
                    <td><?= $kec ?></td>
                    <td style="font-size:11px;font-family:monospace"><?= $koord ?></td>
                    <td><?= $jenis ?></td>
                    <td><?= $kap ?> unit</td>
                    <td><span class="badge-status <?= $cls[$status]??'badge-done' ?>"><?= $lbl[$status]??$status ?></span></td>
                    <td>
                        <a href="<?= base_url('lokasi/edit/'.$id_row) ?>" class="btn btn-sm btn-outline-warning mr-1"><i class="fas fa-edit"></i></a>
                        <a href="<?= base_url('peta') ?>" class="btn btn-sm btn-outline-info mr-1"><i class="fas fa-map-marker-alt"></i></a>
                        <button onclick="hapusLokasi(<?= $id_row ?>)" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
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
function hapusLokasi(id) {
    Swal.fire({title:'Hapus Lokasi?',text:'Data lokasi akan dihapus!',icon:'warning',showCancelButton:true,confirmButtonColor:'#e03c31',confirmButtonText:'Hapus!',cancelButtonText:'Batal'})
    .then(r => { if(r.isConfirmed) window.location='<?= base_url("lokasi/hapus/") ?>'+id; });
}
</script>

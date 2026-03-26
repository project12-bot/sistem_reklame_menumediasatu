<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar', ['active'=>'pemesanan-form']); ?>
<?php $this->load->view('templates/topbar', ['title'=>isset($edit) ? 'Edit Pesanan' : 'Pendaftaran Pemesanan Reklame', 'breadcrumb'=>[['label'=>'Pemesanan','url'=>base_url('pemesanan')],['label'=>isset($edit)?'Edit':'Tambah','active'=>true]]]); ?>

<!-- STEP TRACKER -->
<div class="card mb-4">
    <div class="card-body py-3">
        <div class="steps-tracker">
            <?php $steps = ['Data Pelanggan','Detail Reklame','Lokasi Pemasangan','Konfirmasi']; ?>
            <?php foreach($steps as $i => $s): ?>
            <div class="step-item flex-column text-center" style="flex:0 0 auto">
                <div class="step-circle <?= $i==0 ? 'active' : '' ?>" id="step-circle-<?= $i ?>"><?= $i+1 ?></div>
                <div class="step-label" style="width:90px"><?= $s ?></div>
            </div>
            <?php if($i < count($steps)-1): ?><div class="step-connector" id="step-conn-<?= $i ?>"></div><?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<form id="formPemesanan" action="<?= base_url(isset($edit) ? 'pemesanan/update/'.$edit['id'] : 'pemesanan/store') ?>" method="post">
    <?= form_open('', ['id'=>'', 'class'=>'']) ?>
    <?php $this->security->get_csrf_hash() ?>

<!-- STEP 1 -->
<div id="formStep0">
<div class="card mb-4">
    <div class="card-header">
        <div class="card-icon"><i class="fas fa-user"></i></div>
        <span class="card-title">Data Pelanggan</span>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama_pelanggan" class="form-control" placeholder="Masukkan nama lengkap" required value="<?= isset($edit) ? $edit['nama_pelanggan'] : '' ?>">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Nama Perusahaan</label>
                    <input type="text" name="perusahaan" class="form-control" placeholder="Opsional" value="<?= isset($edit) ? $edit['perusahaan'] : '' ?>">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>NIK / No. Identitas <span class="text-danger">*</span></label>
                    <input type="text" name="nik" class="form-control" placeholder="16 digit NIK" maxlength="16" required value="<?= isset($edit) ? $edit['nik'] : '' ?>">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>No. Telepon / HP <span class="text-danger">*</span></label>
                    <input type="text" name="telepon" class="form-control" placeholder="+62..." required value="<?= isset($edit) ? $edit['telepon'] : '' ?>">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" placeholder="email@domain.com" value="<?= isset($edit) ? $edit['email'] : '' ?>">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>NPWP</label>
                    <input type="text" name="npwp" class="form-control" placeholder="Opsional" value="<?= isset($edit) ? $edit['npwp'] : '' ?>">
                </div>
            </div>
            <div class="col-12">
                <div class="form-group">
                    <label>Alamat Pelanggan</label>
                    <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap"><?= isset($edit) ? $edit['alamat'] : '' ?></textarea>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-end">
            <button type="button" class="btn btn-primary-custom" onclick="nextStep(0)">Lanjut <i class="fas fa-arrow-right ml-1"></i></button>
        </div>
    </div>
</div>
</div>

<!-- STEP 2 -->
<div id="formStep1" style="display:none">
<div class="card mb-4">
    <div class="card-header">
        <div class="card-icon"><i class="fas fa-image"></i></div>
        <span class="card-title">Detail Reklame</span>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Jenis Reklame <span class="text-danger">*</span></label>
                    <select name="jenis_reklame_id" class="custom-select" required id="jenisSelect">
                        <option value="">-- Pilih Jenis --</option>
                        <?php if(!empty($jenis_reklame)): foreach($jenis_reklame as $j): ?>
                        <option value="<?= $j['id'] ?>" <?= (isset($edit) && $edit['jenis_reklame_id']==$j['id']) ? 'selected':'' ?>><?= $j['nama'] ?></option>
                        <?php endforeach; else: ?>
                        <option value="1">Billboard</option>
                        <option value="2">Neon Box</option>
                        <option value="3">LED Display</option>
                        <option value="4">Spanduk / Banner</option>
                        <option value="5">Running Text</option>
                        <option value="6">Videotron</option>
                        <?php endif; ?>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Nama / Judul Reklame <span class="text-danger">*</span></label>
                    <input type="text" name="nama_reklame" class="form-control" placeholder="Contoh: Promo Ramadan 2025" required value="<?= isset($edit) ? $edit['nama_reklame'] : '' ?>">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label>Lebar (m) <span class="text-danger">*</span></label>
                    <input type="number" name="lebar" class="form-control" step="0.1" min="0.1" required id="inputLebar" value="<?= isset($edit) ? $edit['lebar'] : '' ?>">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label>Tinggi (m) <span class="text-danger">*</span></label>
                    <input type="number" name="tinggi" class="form-control" step="0.1" min="0.1" required id="inputTinggi" value="<?= isset($edit) ? $edit['tinggi'] : '' ?>">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label>Luas (m²)</label>
                    <input type="text" name="luas" class="form-control bg-light" readonly id="inputLuas">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label>Jumlah Unit</label>
                    <input type="number" name="jumlah" class="form-control" min="1" value="<?= isset($edit) ? $edit['jumlah'] : 1 ?>">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Durasi Tayang <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="number" name="durasi" class="form-control" min="1" required value="<?= isset($edit) ? $edit['durasi'] : 1 ?>">
                        <div class="input-group-append">
                            <select name="satuan_durasi" class="custom-select">
                                <option value="bulan" <?= (isset($edit) && $edit['satuan_durasi']=='bulan') ? 'selected':'' ?>>Bulan</option>
                                <option value="hari" <?= (isset($edit) && $edit['satuan_durasi']=='hari') ? 'selected':'' ?>>Hari</option>
                                <option value="tahun" <?= (isset($edit) && $edit['satuan_durasi']=='tahun') ? 'selected':'' ?>>Tahun</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Tanggal Mulai Tayang <span class="text-danger">*</span></label>
                    <input type="date" name="tgl_mulai" class="form-control" required value="<?= isset($edit) ? $edit['tgl_mulai'] : date('Y-m-d', strtotime('+7 days')) ?>">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Material Reklame</label>
                    <select name="material" class="custom-select">
                        <option value="flexi">Flexi / Banner</option>
                        <option value="acrylic">Acrylic</option>
                        <option value="aluminium">Aluminium</option>
                        <option value="led">LED Panel</option>
                        <option value="digital">Digital Print</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Estimasi Tarif</label>
                    <input type="text" class="form-control bg-light" id="estimasiTarif" readonly placeholder="Pilih jenis & lokasi...">
                </div>
            </div>
            <div class="col-12">
                <div class="form-group">
                    <label>Keterangan / Catatan Desain</label>
                    <textarea name="keterangan" class="form-control" rows="3" placeholder="Deskripsi konten, catatan desain, dll."><?= isset($edit) ? $edit['keterangan'] : '' ?></textarea>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-between">
            <button type="button" class="btn btn-outline-secondary" onclick="prevStep(1)"><i class="fas fa-arrow-left mr-1"></i> Kembali</button>
            <button type="button" class="btn btn-primary-custom" onclick="nextStep(1)">Lanjut <i class="fas fa-arrow-right ml-1"></i></button>
        </div>
    </div>
</div>
</div>

<!-- STEP 3 -->
<div id="formStep2" style="display:none">
<div class="card mb-4">
    <div class="card-header">
        <div class="card-icon"><i class="fas fa-map-marker-alt"></i></div>
        <span class="card-title">Lokasi Pemasangan</span>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Pilih Lokasi Tersedia <span class="text-danger">*</span></label>
                    <select name="lokasi_id" class="custom-select" id="lokasiSelect" required>
                        <option value="">-- Pilih Lokasi --</option>
                        <?php if(!empty($lokasi_list)): foreach($lokasi_list as $l): ?>
                        <option value="<?= $l['id'] ?>" data-lat="<?= $l['latitude'] ?>" data-lng="<?= $l['longitude'] ?>"
                            data-info="<?= htmlspecialchars($l['keterangan'] ?? '') ?>"
                            <?= (isset($edit) && $edit['lokasi_id']==$l['id']) ? 'selected':'' ?>>
                            <?= $l['nama_lokasi'] ?> - <?= $l['kecamatan'] ?>
                        </option>
                        <?php endforeach; else: ?>
                        <option value="1" data-lat="-6.2088" data-lng="106.8178">Jl. Sudirman No.45 - Tanah Abang</option>
                        <option value="2" data-lat="-6.1944" data-lng="106.8229">Jl. Thamrin Pusat - Gambir</option>
                        <option value="3" data-lat="-6.2635" data-lng="106.7813">Pondok Indah Mall - Kebayoran Baru</option>
                        <option value="4" data-lat="-6.2241" data-lng="106.8176">Jl. Gatot Subroto - Setiabudi</option>
                        <option value="5" data-lat="-6.1712" data-lng="106.8612">Cempaka Mas - Kemayoran</option>
                        <?php endif; ?>
                    </select>
                </div>
                <div id="infoLokasi" class="alert alert-info py-2" style="display:none;font-size:12px"></div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Atau Titik Kustom (klik peta)</label>
                    <div class="row">
                        <div class="col-6">
                            <input type="text" name="custom_lat" id="inputLat" class="form-control" placeholder="Latitude" readonly>
                        </div>
                        <div class="col-6">
                            <input type="text" name="custom_lng" id="inputLng" class="form-control" placeholder="Longitude" readonly>
                        </div>
                    </div>
                    <small class="text-muted mt-1 d-block">Klik pada peta untuk menandai titik kustom</small>
                </div>
            </div>
        </div>

        <!-- MAP PEMASANGAN -->
        <div id="mapForm" style="height:380px;border-radius:12px;border:1px solid var(--border)"></div>

        <div class="row mt-3">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Alamat Pemasangan Lengkap</label>
                    <textarea name="alamat_pasang" class="form-control" rows="2" id="alamatPasang"><?= isset($edit) ? $edit['alamat_pasang'] : '' ?></textarea>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Keterangan Lokasi Tambahan</label>
                    <input type="text" name="ket_lokasi" class="form-control" placeholder="Contoh: Menghadap ke arah utara, lt. 2" value="<?= isset($edit) ? $edit['ket_lokasi'] : '' ?>">
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between mt-2">
            <button type="button" class="btn btn-outline-secondary" onclick="prevStep(2)"><i class="fas fa-arrow-left mr-1"></i> Kembali</button>
            <button type="button" class="btn btn-primary-custom" onclick="nextStep(2)">Lanjut <i class="fas fa-arrow-right ml-1"></i></button>
        </div>
    </div>
</div>
</div>

<!-- STEP 4: KONFIRMASI -->
<div id="formStep3" style="display:none">
<div class="card mb-4">
    <div class="card-header">
        <div class="card-icon"><i class="fas fa-check-circle"></i></div>
        <span class="card-title">Konfirmasi Pesanan</span>
    </div>
    <div class="card-body">
        <div class="alert alert-warning d-flex align-items-center mb-4" style="border-radius:10px">
            <i class="fas fa-info-circle mr-3 fa-lg"></i>
            <div>Mohon periksa kembali data pesanan sebelum mengirimkan. Pesanan yang sudah dikirim akan diproses oleh tim kami.</div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="p-3 rounded mb-3" style="background:var(--body-bg)">
                    <div class="font-weight-bold mb-2" style="font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px">Data Pelanggan</div>
                    <table class="table table-sm table-borderless mb-0" style="font-size:13px">
                        <tr><td style="width:120px;color:var(--text-muted)">Nama</td><td class="review-nama">-</td></tr>
                        <tr><td style="color:var(--text-muted)">Perusahaan</td><td class="review-perusahaan">-</td></tr>
                        <tr><td style="color:var(--text-muted)">Telepon</td><td class="review-telepon">-</td></tr>
                        <tr><td style="color:var(--text-muted)">Email</td><td class="review-email">-</td></tr>
                    </table>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 rounded mb-3" style="background:var(--body-bg)">
                    <div class="font-weight-bold mb-2" style="font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px">Detail Reklame</div>
                    <table class="table table-sm table-borderless mb-0" style="font-size:13px">
                        <tr><td style="width:120px;color:var(--text-muted)">Jenis</td><td class="review-jenis">-</td></tr>
                        <tr><td style="color:var(--text-muted)">Nama/Judul</td><td class="review-nama-reklame">-</td></tr>
                        <tr><td style="color:var(--text-muted)">Ukuran</td><td class="review-ukuran">-</td></tr>
                        <tr><td style="color:var(--text-muted)">Durasi</td><td class="review-durasi">-</td></tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="p-3 rounded mb-3" style="background:var(--accent-soft)">
            <div class="font-weight-bold mb-2" style="font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;color:var(--accent);text-transform:uppercase;letter-spacing:.5px">Lokasi Pemasangan</div>
            <div class="review-lokasi" style="font-size:13px">-</div>
        </div>
        <div class="form-group">
            <label><input type="checkbox" name="setuju" required> Saya menyetujui <a href="#" data-toggle="modal" data-target="#modalSyarat">syarat dan ketentuan</a> pemasangan reklame.</label>
        </div>
        <div class="d-flex justify-content-between">
            <button type="button" class="btn btn-outline-secondary" onclick="prevStep(3)"><i class="fas fa-arrow-left mr-1"></i> Kembali</button>
            <button type="submit" class="btn btn-accent"><i class="fas fa-paper-plane mr-1"></i> Kirim Pendaftaran</button>
        </div>
    </div>
</div>
</div>

</form>

<!-- Modal Syarat -->
<div class="modal fade" id="modalSyarat" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:12px">
            <div class="modal-header border-0"><h5 class="modal-title font-heading">Syarat & Ketentuan</h5><button type="button" class="close" data-dismiss="modal"><i class="fas fa-times"></i></button></div>
            <div class="modal-body" style="font-size:13px">
                <ol>
                    <li>Pemohon wajib melampirkan dokumen identitas yang valid.</li>
                    <li>Desain reklame harus sesuai dengan ketentuan tata kota yang berlaku.</li>
                    <li>Pembayaran dilakukan paling lambat 3 hari setelah persetujuan.</li>
                    <li>Pemasangan dilakukan oleh tim teknis PT Menu Media Satu.</li>
                    <li>Pemohon bertanggung jawab atas konten yang ditayangkan.</li>
                    <li>Perpanjangan diajukan minimal 14 hari sebelum berakhir.</li>
                </ol>
            </div>
            <div class="modal-footer border-0"><button class="btn btn-primary-custom" data-dismiss="modal">Tutup</button></div>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>

<script>
// Step navigation
let currentStep = 0;
function goToStep(n) {
    document.querySelectorAll('[id^="formStep"]').forEach((el,i) => el.style.display = i==n ? '' : 'none');
    document.querySelectorAll('.step-circle').forEach((c,i) => {
        c.classList.remove('active','done');
        if(i < n) c.classList.add('done');
        else if(i==n) c.classList.add('active');
    });
    document.querySelectorAll('.step-connector').forEach((c,i) => {
        c.classList.toggle('done', i < n);
    });
    currentStep = n;
    window.scrollTo({top:0, behavior:'smooth'});
    if(n==2) setTimeout(initMapForm, 200);
    if(n==3) fillReview();
}
function nextStep(n){ goToStep(n+1); }
function prevStep(n){ goToStep(n-1); }

// Auto calc luas
$('#inputLebar, #inputTinggi').on('input', function(){
    const l = parseFloat($('#inputLebar').val())||0;
    const t = parseFloat($('#inputTinggi').val())||0;
    $('#inputLuas').val((l*t).toFixed(2));
});

// Map form
let mapForm, markerSelected, markerCustom;
function initMapForm() {
    if(mapForm) return;
    mapForm = L.map('mapForm').setView([-6.2088, 106.8456], 11);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution:'© OpenStreetMap' }).addTo(mapForm);

    const predefMarkers = [];
    // Existing locations
    document.querySelectorAll('#lokasiSelect option[data-lat]').forEach(opt => {
        if(!opt.value) return;
        const lat = parseFloat(opt.dataset.lat);
        const lng = parseFloat(opt.dataset.lng);
        const m = L.marker([lat,lng]).addTo(mapForm)
            .bindPopup(`<strong style="font-size:13px">${opt.text}</strong>`);
        predefMarkers.push({id: opt.value, marker: m, lat, lng});
    });

    // Click on map to add custom marker
    mapForm.on('click', function(e){
        const {lat, lng} = e.latlng;
        document.getElementById('inputLat').value = lat.toFixed(6);
        document.getElementById('inputLng').value = lng.toFixed(6);
        if(markerCustom) mapForm.removeLayer(markerCustom);
        markerCustom = L.marker([lat, lng], {
            icon: L.divIcon({html:'<div style="background:#e8480c;width:18px;height:18px;border-radius:50%;border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,.4)"></div>', className:'', iconSize:[18,18], iconAnchor:[9,9]})
        }).addTo(mapForm).bindPopup('Titik Kustom').openPopup();
    });

    // Select change to pan map
    $('#lokasiSelect').on('change', function(){
        const opt = this.options[this.selectedIndex];
        const lat = parseFloat(opt.dataset.lat);
        const lng = parseFloat(opt.dataset.lng);
        if(lat && lng) {
            mapForm.setView([lat,lng], 15);
            predefMarkers.forEach(pm => { if(pm.id == this.value) pm.marker.openPopup(); });
            document.getElementById('infoLokasi').style.display = '';
            document.getElementById('infoLokasi').textContent = opt.dataset.info || 'Lokasi dipilih: ' + opt.text;
        } else {
            document.getElementById('infoLokasi').style.display = 'none';
        }
    });
}

// Fill review
function fillReview(){
    const get = n => document.querySelector(`[name="${n}"]`)?.value || '-';
    const getText = n => { const el = document.querySelector(`[name="${n}"]`); return el?.options?.[el.selectedIndex]?.text || el?.value || '-'; };
    document.querySelector('.review-nama').textContent = get('nama_pelanggan');
    document.querySelector('.review-perusahaan').textContent = get('perusahaan') || '-';
    document.querySelector('.review-telepon').textContent = get('telepon');
    document.querySelector('.review-email').textContent = get('email') || '-';
    document.querySelector('.review-jenis').textContent = getText('jenis_reklame_id');
    document.querySelector('.review-nama-reklame').textContent = get('nama_reklame');
    document.querySelector('.review-ukuran').textContent = `${get('lebar')} × ${get('tinggi')} m (${get('luas')} m²)`;
    document.querySelector('.review-durasi').textContent = `${get('durasi')} ${get('satuan_durasi')}`;
    document.querySelector('.review-lokasi').textContent = getText('lokasi_id') + (get('custom_lat') !== '-' ? ` / Kustom: ${get('custom_lat')}, ${get('custom_lng')}` : '');
}
</script>

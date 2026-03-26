<?php $this->load->view('templates/header'); ?>
<?php $this->load->view('templates/sidebar', ['active' => 'reklame', 'is_admin' => $is_admin]); ?>
<?php $this->load->view('templates/topbar', ['title' => $title, 'breadcrumb' => $breadcrumb]); ?>

<div class="row justify-content-center">
    <div class="col-xl-6 col-lg-8">
        <div class="card">
            <div class="card-header">
                <div class="card-icon"><i class="fas <?= isset($edit) ? 'fa-edit' : 'fa-plus-circle' ?>"></i></div>
                <span class="card-title"><?= $title ?></span>
            </div>
            <div class="card-body">
                <form method="post" action="<?= base_url(isset($edit) ? 'reklame/update/' . $edit['id'] : 'reklame/store') ?>">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

                    <div class="form-group">
                        <label>Nama Jenis Reklame <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control"
                               placeholder="Contoh: Billboard, Neon Box, LED Display..."
                               required value="<?= isset($edit) ? $edit['nama'] : '' ?>">
                        <small class="text-muted">Nama jenis akan tampil di form pemesanan</small>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"
                                  placeholder="Penjelasan singkat tentang jenis reklame ini..."><?= isset($edit) ? $edit['deskripsi'] : '' ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <div class="d-flex" style="gap:16px">
                            <div class="custom-control custom-radio">
                                <input type="radio" name="is_active" value="1" id="aktif"
                                       class="custom-control-input"
                                       <?= (!isset($edit) || $edit['is_active']) ? 'checked' : '' ?>>
                                <label class="custom-control-label" for="aktif">
                                    <span style="color:var(--success);font-weight:600">Aktif</span>
                                    <small class="d-block text-muted" style="font-weight:400">Tampil di form pemesanan</small>
                                </label>
                            </div>
                            <div class="custom-control custom-radio">
                                <input type="radio" name="is_active" value="0" id="nonaktif"
                                       class="custom-control-input"
                                       <?= (isset($edit) && !$edit['is_active']) ? 'checked' : '' ?>>
                                <label class="custom-control-label" for="nonaktif">
                                    <span style="color:var(--text-muted);font-weight:600">Nonaktif</span>
                                    <small class="d-block text-muted" style="font-weight:400">Disembunyikan</small>
                                </label>
                            </div>
                        </div>
                    </div>

                    <?php if (isset($edit)): ?>
                    <!-- Info penggunaan saat edit -->
                    <div class="alert alert-info py-2 mb-3" style="font-size:13px;border-radius:8px">
                        <i class="fas fa-info-circle mr-1"></i>
                        Jenis reklame ini sudah digunakan. Perubahan nama akan berlaku untuk data baru.
                    </div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-between mt-3">
                        <a href="<?= base_url('reklame') ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left mr-1"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="fas fa-save mr-1"></i><?= isset($edit) ? 'Perbarui' : 'Simpan' ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>

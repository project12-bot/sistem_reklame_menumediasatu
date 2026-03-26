<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="fas fa-ad"></i></div>
        <div class="brand-text">
            <div class="name">PT Menu Media Satu</div>
            <div class="tagline">Sistem Reklame</div>
        </div>
    </div>

    <nav class="sidebar-menu">
        <div class="menu-section">Utama</div>
        <div class="menu-item">
            <a href="<?= base_url('dashboard') ?>" class="<?= ($active=='dashboard')? 'active':'' ?>">
                <span class="menu-icon"><i class="fas fa-th-large"></i></span> Dashboard
            </a>
        </div>

        <div class="menu-section">Pendaftaran</div>
        <div class="menu-item">
            <a href="<?= base_url('pemesanan') ?>" class="<?= ($active=='pemesanan')? 'active':'' ?>">
                <span class="menu-icon"><i class="fas fa-file-alt"></i></span> Pemesanan Reklame
                <span class="badge badge-danger badge-pill" id="badge-pending">0</span>
            </a>
        </div>
        <div class="menu-item">
            <a href="<?= base_url('pemesanan/form') ?>" class="<?= ($active=='pemesanan-form')? 'active':'' ?>">
                <span class="menu-icon"><i class="fas fa-plus-circle"></i></span> Tambah Pesanan
            </a>
        </div>

        <div class="menu-section">Manajemen</div>
        <div class="menu-item">
            <a href="<?= base_url('reklame') ?>" class="<?= ($active=='reklame')? 'active':'' ?>">
                <span class="menu-icon"><i class="fas fa-image"></i></span> Master Reklame
            </a>
        </div>
        <div class="menu-item">
            <a href="<?= base_url('lokasi') ?>" class="<?= ($active=='lokasi')? 'active':'' ?>">
                <span class="menu-icon"><i class="fas fa-map-marker-alt"></i></span> Lokasi Pemasangan
            </a>
        </div>
        <div class="menu-item">
            <a href="<?= base_url('pelanggan') ?>" class="<?= ($active=='pelanggan')? 'active':'' ?>">
                <span class="menu-icon"><i class="fas fa-users"></i></span> Data Pelanggan
            </a>
        </div>

        <div class="menu-section">Lean Manufacturing</div>
        <div class="menu-item">
            <a href="<?= base_url('produksi') ?>" class="<?= ($active=='produksi')? 'active':'' ?>">
                <span class="menu-icon"><i class="fas fa-industry"></i></span> Alur Produksi
            </a>
        </div>
        <div class="menu-item">
            <a href="<?= base_url('antrian') ?>" class="<?= ($active=='antrian')? 'active':'' ?>">
                <span class="menu-icon"><i class="fas fa-stream"></i></span> Kanban Antrian
            </a>
        </div>
        <div class="menu-item">
            <a href="<?= base_url('waste') ?>" class="<?= ($active=='waste')? 'active':'' ?>">
                <span class="menu-icon"><i class="fas fa-recycle"></i></span> Analisis Waste
            </a>
        </div>

        <div class="menu-section">Laporan</div>
        <div class="menu-item">
            <a href="<?= base_url('laporan') ?>" class="<?= ($active=='laporan')? 'active':'' ?>">
                <span class="menu-icon"><i class="fas fa-chart-bar"></i></span> Laporan & Statistik
            </a>
        </div>
        <div class="menu-item">
            <a href="<?= base_url('peta') ?>" class="<?= ($active=='peta')? 'active':'' ?>">
                <span class="menu-icon"><i class="fas fa-map"></i></span> Peta Reklame
            </a>
        </div>

        <?php if(isset($is_admin) && $is_admin): ?>
        <div class="menu-section">Admin</div>
        <div class="menu-item">
            <a href="<?= base_url('pengguna') ?>" class="<?= ($active=='pengguna')? 'active':'' ?>">
                <span class="menu-icon"><i class="fas fa-user-cog"></i></span> Pengguna
            </a>
        </div>
        <div class="menu-item">
            <a href="<?= base_url('tarif') ?>" class="<?= ($active=='tarif')? 'active':'' ?>">
                <span class="menu-icon"><i class="fas fa-tags"></i></span> Tarif & Harga
            </a>
        </div>
        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
        <div class="user-card">
            <div class="avatar"><?= strtoupper(substr($_SESSION['nama'] ?? 'A', 0, 1)) ?></div>
            <div class="info">
                <div class="name"><?= $_SESSION['nama'] ?? 'Admin' ?></div>
                <div class="role"><?= ucfirst($_SESSION['role'] ?? 'admin') ?></div>
            </div>
            <a href="<?= base_url('auth/logout') ?>" class="logout" title="Keluar"><i class="fas fa-sign-out-alt"></i></a>
        </div>
    </div>
</aside>

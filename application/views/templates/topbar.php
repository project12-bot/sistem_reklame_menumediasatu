<!-- TOPBAR -->
<div class="topbar">
    <button class="btn-icon d-md-none mr-2" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>
    <div>
        <div class="page-title"><?= isset($title) ? $title : 'Dashboard' ?></div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Beranda</a></li>
                <?php if(isset($breadcrumb)): foreach($breadcrumb as $b): ?>
                <li class="breadcrumb-item <?= isset($b['active'])? 'active':'' ?>">
                    <?= isset($b['url']) ? '<a href="'.$b['url'].'">'.$b['label'].'</a>' : $b['label'] ?>
                </li>
                <?php endforeach; endif; ?>
            </ol>
        </nav>
    </div>
    <div class="topbar-actions ml-auto">
        <a href="<?= base_url('pemesanan/form') ?>" class="btn btn-accent btn-sm">
            <i class="fas fa-plus mr-1"></i> Pesanan Baru
        </a>
        <div class="btn-icon notif-badge" id="notifBtn">
            <i class="fas fa-bell"></i>
            <div class="dot" id="notifDot"></div>
        </div>
        <div class="btn-icon" id="fullscreenBtn">
            <i class="fas fa-expand-alt"></i>
        </div>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
<div class="content-wrapper">

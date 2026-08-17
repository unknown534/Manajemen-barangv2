<?php $current_section = $_GET['section'] ?? 'barang'; ?>
<style>
#sidebar {
    min-width: 220px;
    max-width: 220px;
    background: #fff;
    border-right: 1px solid #dee2e6;
}
#sidebar .nav-link {
    color: #495057;
    border-radius: 6px;
    padding: .5rem .75rem;
    display: block;
    text-decoration: none;
}
#sidebar .nav-link:hover, #sidebar .nav-link.active {
    background-color: #e8f0fe;
    color: #1a56db;
}
@media (max-width: 991.98px) {
    #sidebar {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 240px !important;
        min-width: unset !important;
        max-width: unset !important;
        height: 100vh !important;
        z-index: 1055 !important;
        transform: translateX(-100%) !important;
        transition: transform .3s ease !important;
        overflow-y: auto !important;
    }
    #sidebar.show-sidebar {
        transform: translateX(0) !important;
    }
}
</style>

<nav id="sidebar">
    <div class="p-3 border-bottom d-flex align-items-center justify-content-between">
        <span class="fw-semibold text-primary">Menu</span>
        <button class="btn btn-sm btn-light d-lg-none" id="closeSidebar">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
    <ul class="nav flex-column p-2">
        <li class="nav-item">
            <a class="nav-link <?= $current_section == 'barang' ? 'active' : '' ?>"
               href="?section=barang" data-section="barang">
                <i class="bi bi-box-seam me-2"></i>Barang
            </a>
        </li>
        <?php if ($is_admin): ?>
        <li class="nav-item">
            <a class="nav-link <?= $current_section == 'tambah' ? 'active' : '' ?>"
               href="?section=tambah" data-section="tambah">
                <i class="bi bi-plus me-2"></i>Tambah Barang
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $current_section == 'massal' ? 'active' : '' ?>"
               href="?section=massal" data-section="massal">
                <i class="bi bi-plus-square me-2"></i>Tambah Barang Massal
            </a>
        </li>
        <?php endif; ?>
        <li class="nav-item">
            <a class="nav-link <?= $current_section == 'orderan' ? 'active' : '' ?>"
               href="?section=orderan" data-section="orderan">
                <i class="bi bi-journals me-2"></i>Orderan
            </a>
        </li>
        <?php if ($is_admin): ?>
<li class="nav-item">
    <a class="nav-link <?= $current_section == 'urutan' ? 'active' : '' ?>"
       href="?section=urutan" data-section="urutan">
        <i class="bi bi-arrow-down-up me-2"></i>Urutan Kustom
    </a>
</li>
<?php endif; ?>
        <?php if ($is_admin): ?>
        <li class="nav-item">
            <a class="nav-link <?= $current_section == 'reset' ? 'active' : '' ?>"
               href="?section=reset" data-section="reset">
                <i class="bi bi-trash3 me-2"></i>Reset Jumlah
            </a>
        </li>
        <?php endif; ?>
        
        <li class="nav-item">
            <a class="nav-link" href="print.php" target="_blank">
                <i class="bi bi-printer me-2"></i>Cetak Data
            </a>
        </li>
       <?php if ($is_admin): ?> 
        
        <li class="nav-item">
            <a class="nav-link <?= $current_section == 'pengaturan' ? 'active' : '' ?>"
               href="?section=pengaturan" data-section="pengaturan">
                <i class="bi bi-gear me-2"></i>Pengaturan
            </a>
        </li>
        <?php endif; ?>
    </ul>
</nav>
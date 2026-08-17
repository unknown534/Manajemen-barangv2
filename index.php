<?php
require_once 'function.php';

$section  = $_GET['section'] ?? 'barang';
$allowed = ['barang', 'tambah', 'massal', 'orderan', 'reset', 'pengaturan', 'urutan'];
if (!in_array($section, $allowed)) $section = 'barang';
$admin_only = ['tambah', 'massal', 'reset', 'pengaturan', 'urutan'];
if (in_array($section, $admin_only) && !$system->isAdmin()) {
    header('Location: ' . BASE_URL . 'index.php?section=barang');
    exit;
}
$page             = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$kategori_data    = $system->getKategori($page);
$is_admin         = $system->isAdmin();
$current_username = $is_admin ? $_SESSION['username'] : '';
$total_pages      = $kategori_data['total_pages'];
$current_page     = $page;
$start_page       = max(1, $current_page - 2);
$end_page         = min($total_pages, $start_page + 4);
if ($end_page - $start_page < 4) {
    $start_page = max(1, $end_page - 4);
}

if (isset($_GET['ajax'])) {
    require "partials/section_{$section}.php";
    exit;
}

require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>

<div id="wrapper" style="display:flex; min-height:calc(100vh - 56px);">
    <?php require_once 'includes/sidebar.php'; ?>
    <div style="flex:1; min-width:0;">
        <main id="main-content" class="container-fluid p-3 pb-5">
            <?php require "partials/section_{$section}.php"; ?>
        </main>
    </div>
</div>

<div id="sidebarOverlay" class="d-none position-fixed top-0 start-0 w-100 h-100"
     style="background:rgba(0,0,0,.4); z-index:1045;"></div>

<?php require_once 'partials/modals.php'; ?>

<script>
const BASE_URL = '<?= BASE_URL ?>';
const sidebar  = document.getElementById('sidebar');
const overlay  = document.getElementById('sidebarOverlay');

document.getElementById('toggleSidebar').addEventListener('click', () => {
    sidebar.classList.toggle('show-sidebar');
    overlay.classList.toggle('d-none');
});
document.getElementById('closeSidebar')?.addEventListener('click', closeSidebar);
overlay.addEventListener('click', closeSidebar);

function closeSidebar() {
    sidebar.classList.remove('show-sidebar');
    overlay.classList.add('d-none');
}

// AJAX navigation
document.addEventListener('click', function(e) {
    const link = e.target.closest('#sidebar [data-section]');
    if (!link) return;
    e.preventDefault();

    const section = link.dataset.section;
    const url = '?section=' + section;

    fetch(url + '&ajax=1')
        .then(res => res.text())
        .then(html => {
            document.getElementById('main-content').innerHTML = html;
            history.pushState({ section }, '', url);
            
            hideModals();
            

        document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
        document.body.classList.remove('modal-open');
        document.body.style.removeProperty('overflow');
        document.body.style.removeProperty('padding-right');
            
            document.querySelectorAll('[data-section]').forEach(el => el.classList.remove('active'));
            link.classList.add('active');
            closeSidebar();
        });
});

window.addEventListener('popstate', function() {
    const section = new URLSearchParams(window.location.search).get('section') || 'barang';
    fetch('?section=' + section + '&ajax=1')
        .then(res => res.text())
        .then(html => {
            document.getElementById('main-content').innerHTML = html;
            document.querySelectorAll('[data-section]').forEach(el => {
                el.classList.toggle('active', el.dataset.section === section);
            });
        });
});
</script>

<?php require_once 'includes/footer.php'; ?>
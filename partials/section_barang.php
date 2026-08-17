<?php
$page          = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$sort          = $_GET['sort'] ?? 'urutan';
$kategori_data = $system->getKategori($page, 3, $sort);
$total_pages   = $kategori_data['total_pages'];
$current_page  = $page;
$start_page    = max(1, $current_page - 2);
$end_page      = min($total_pages, $start_page + 4);
if ($end_page - $start_page < 4) {
    $start_page = max(1, $end_page - 4);
}
?>
	   
<?php require 'search_form.php'; ?>
  <?php require 'pagination.php'; ?>
<div id="search-results"></div>
<div id="barang-table-wrapper">
    <?php require 'barang_table.php'; ?>
</div>
 <?php require 'pagination_bottom.php'; ?>
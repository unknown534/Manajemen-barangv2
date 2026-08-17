<?php
$orderan = $system->getOrderanAktif();
?>

<?php if (!$orderan): ?>
<div class="text-center py-5">
    <i class="bi bi-journals fs-1 text-muted"></i>
    <h5 class="mt-3 text-muted">Orderan kosong</h5>
    <?php if ($is_admin): ?>
<button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#modalBuatOrderan">
    <i class="bi bi-plus me-2"></i>Buat Orderan
</button>
<?php endif; ?>
</div>

<?php else: ?>
<?php
$page         = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$result       = $system->getBarangOrderan($orderan['batas_jumlah'], $page);
$items        = $result['items'];
$total_pages  = $result['total_pages'];
$current_page = $result['current_page'];
$grouped = [];
foreach ($items as $item) {
    $grouped[$item['nama_kategori']][] = $item;
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="mb-0">Orderan</h5>
        <small class="text-muted">Tanggal: <?= date('d M Y', strtotime($orderan['tanggal'])) ?> &mdash; Barang dengan jumlah &lt; <?= $orderan['batas_jumlah'] ?></small>
    </div>
    <?php if ($is_admin): ?>
<button class="btn btn-outline-danger btn-sm" onclick="hapusOrderan()">
    <i class="bi bi-trash3 me-1"></i>Hapus
</button>
<?php endif; ?>
</div>

<?php if (empty($grouped)): ?>
    <div class="alert alert-success">Semua barang jumlahnya mencukupi!</div>
<?php else: ?>

    <?php if ($total_pages > 1): ?>
    <nav><ul class="pagination justify-content-center flex-wrap">
        <li class="page-item <?= $current_page <= 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="?section=orderan&page=1">««</a>
        </li>
        <li class="page-item <?= $current_page <= 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="?section=orderan&page=<?= $current_page - 1 ?>">«</a>
        </li>
        <?php
        $start = max(1, $current_page - 2);
        $end   = min($total_pages, $start + 4);
        if ($end - $start < 4) $start = max(1, $end - 4);
        for ($i = $start; $i <= $end; $i++):
        ?>
        <li class="page-item <?= $i == $current_page ? 'active' : '' ?>">
            <a class="page-link" href="?section=orderan&page=<?= $i ?>"><?= $i ?></a>
        </li>
        <?php endfor; ?>
        <li class="page-item <?= $current_page >= $total_pages ? 'disabled' : '' ?>">
            <a class="page-link" href="?section=orderan&page=<?= $current_page + 1 ?>">»</a>
        </li>
        <li class="page-item <?= $current_page >= $total_pages ? 'disabled' : '' ?>">
            <a class="page-link" href="?section=orderan&page=<?= $total_pages ?>">»»</a>
        </li>
    </ul></nav>
    <?php endif; ?>

    <?php foreach ($grouped as $kategori => $barangs): ?>
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold"><?= htmlspecialchars($kategori) ?></h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width:50px" class="text-center">No</th>
                            <th>Nama Barang</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($barangs as $i => $b): ?>
                        <tr>
                            <td class="text-center"><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($b['namabarang']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <?php if ($total_pages > 1): ?>
    <nav><ul class="pagination justify-content-center flex-wrap">
        <li class="page-item <?= $current_page <= 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="?section=orderan&page=1">««</a>
        </li>
        <li class="page-item <?= $current_page <= 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="?section=orderan&page=<?= $current_page - 1 ?>">«</a>
        </li>
        <?php
        $start = max(1, $current_page - 2);
        $end   = min($total_pages, $start + 4);
        if ($end - $start < 4) $start = max(1, $end - 4);
        for ($i = $start; $i <= $end; $i++):
        ?>
        <li class="page-item <?= $i == $current_page ? 'active' : '' ?>">
            <a class="page-link" href="?section=orderan&page=<?= $i ?>"><?= $i ?></a>
        </li>
        <?php endfor; ?>
        <li class="page-item <?= $current_page >= $total_pages ? 'disabled' : '' ?>">
            <a class="page-link" href="?section=orderan&page=<?= $current_page + 1 ?>">»</a>
        </li>
        <li class="page-item <?= $current_page >= $total_pages ? 'disabled' : '' ?>">
            <a class="page-link" href="?section=orderan&page=<?= $total_pages ?>">»»</a>
        </li>
    </ul></nav>
    <?php endif; ?>

<?php endif; ?>
<?php endif; ?>

<!-- Modal Buat Orderan -->
<div class="modal fade" id="modalBuatOrderan" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-file-plus me-2"></i>Buat Orderan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <label class="form-label">Tampilkan barang dengan jumlah di bawah:</label>
                <div class="input-group">
                    <input type="number" id="inputBatasJumlah" class="form-control" min="1" value="5" placeholder="contoh: 5">
                    <span class="input-group-text">unit</span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="buatOrderan()">
                    <i class="bi bi-check2 me-1"></i>Generate
                </button>
            </div>
        </div>
    </div>
</div>
<?php $sort = $_GET['sort'] ?? 'urutan'; ?>

<div class="d-flex justify-content-center align-items-center position-relative mb-4">
    
    <?php if ($total_pages > 1): ?>
    <nav aria-label="Page navigation">
        <ul class="pagination mb-0">
            <li class="page-item <?= ($current_page <= 1) ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=1&sort=<?= $sort ?>" aria-label="First">&laquo;&laquo;</a>
            </li>
            <li class="page-item <?= ($current_page <= 1) ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=<?= $current_page - 1 ?>&sort=<?= $sort ?>" aria-label="Previous">&laquo;</a>
            </li>

            <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
                <li class="page-item <?= $i == $current_page ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>&sort=<?= $sort ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>

            <li class="page-item <?= ($current_page >= $total_pages) ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=<?= $current_page + 1 ?>&sort=<?= $sort ?>" aria-label="Next">&raquo;</a>
            </li>
            <li class="page-item <?= ($current_page >= $total_pages) ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=<?= $total_pages ?>&sort=<?= $sort ?>" aria-label="Last">&raquo;&raquo;</a>
            </li>
        </ul>
    </nav>
    <?php endif; ?>

    <div class="position-absolute end-0 d-flex align-items-center gap-2">
        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" title="Urutkan">
                <i class="bi bi-sort-down"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item <?= $sort=='urutan'?'active':'' ?>" href="?page=1&sort=urutan">Default</a></li>
                <li><a class="dropdown-item <?= $sort=='az'?'active':'' ?>" href="?page=1&sort=az">A-Z</a></li>
                <li><a class="dropdown-item <?= $sort=='za'?'active':'' ?>" href="?page=1&sort=za">Z-A</a></li>
                <li><a class="dropdown-item <?= $sort=='terbaru'?'active':'' ?>" href="?page=1&sort=terbaru">Terbaru</a></li>
                <li><a class="dropdown-item <?= $sort=='terlama'?'active':'' ?>" href="?page=1&sort=terlama">Terlama</a></li>
            </ul>
        </div>

        <?php if ($is_admin): ?>
        <button onclick="showLogs()" class="btn btn-outline-info rounded-circle" title="Lihat Riwayat Perubahan">
            <i class="bi bi-info-lg fw-bold"></i>
        </button>
        <?php endif; ?>
    </div>
</div>
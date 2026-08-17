<?php $sort = $_GET['sort'] ?? 'urutan'; ?>

<?php
$sort = $_GET['sort'] ?? 'urutan';
?>

<?php if ($total_pages > 1): ?>
<nav aria-label="Page navigation" class="mt-4">
    <ul class="pagination justify-content-center">
        <li class="page-item <?= ($current_page <= 1) ? 'disabled' : '' ?>">
            <a class="page-link" href="?page=1&sort=<?= $sort ?>">&laquo;&laquo;</a>
        </li>
        <li class="page-item <?= ($current_page <= 1) ? 'disabled' : '' ?>">
            <a class="page-link" href="?page=<?= $current_page - 1 ?>&sort=<?= $sort ?>">&laquo;</a>
        </li>

        <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
            <li class="page-item <?= $i == $current_page ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>&sort=<?= $sort ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>

        <li class="page-item <?= ($current_page >= $total_pages) ? 'disabled' : '' ?>">
            <a class="page-link" href="?page=<?= $current_page + 1 ?>&sort=<?= $sort ?>">&raquo;</a>
        </li>
        <li class="page-item <?= ($current_page >= $total_pages) ? 'disabled' : '' ?>">
            <a class="page-link" href="?page=<?= $total_pages ?>&sort=<?= $sort ?>">&raquo;&raquo;</a>
        </li>
    </ul>
</nav>
<?php endif; ?>
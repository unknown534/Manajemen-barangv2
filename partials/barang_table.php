<div id="search-results"></div>

<div id="main-content">
    <?php if (empty($kategori_data['kategori'])): ?>
        <div class="alert alert-info text-center py-5">
            <i class="bi bi-inbox fs-1 d-block mb-3"></i>
            <p class="mb-0">Tidak ada kategori yang ditemukan.</p>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($kategori_data['kategori'] as $kategori): ?>
                <div class="col-12 mb-4" id="kategori-<?= $kategori['id'] ?>">
                    <div class="card shadow-sm h-100">
                        <div class="card-header d-flex justify-content-between align-items-center bg-white py-3">
                            <h5 class="mb-0 fw-bold text-dark"><?= htmlspecialchars($kategori['nama']) ?></h5>
                            <?php if ($is_admin): ?>
                            <div class="position-relative">
                                <button class="btn btn-sm btn-outline-secondary text-dark rounded-circle btn-menu" onclick="toggleMenu(<?= $kategori['id'] ?>)">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                
                                <div class="dropdown-menu-custom" id="menu-<?= $kategori['id'] ?>">
                                    <button onclick="showAddItemModal(<?= $kategori['id'] ?>, '<?= htmlspecialchars($kategori['nama']) ?>')" class="text-success">
                                        <i class="bi bi-plus-circle me-2"></i>Tambah Isi
                                    </button>
                                    <button onclick="showEditKategori(<?= $kategori['id'] ?>)" class="text-warning">
                                        <i class="bi bi-pencil me-2"></i>Ubah Nama
                                    </button>
                                    <button onclick="deleteKategori(<?= $kategori['id'] ?>)" class="text-danger">
                                        <i class="bi bi-trash me-2"></i>Hapus Kategori
                                    </button>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="card-body p-0">
                            <div class="items-container" id="items-<?= $kategori['id'] ?>">
                                <?php 
                                $items = $system->getPerabotByKategori($kategori['id']);
                                if (empty($items)): ?>
                                    <div class="text-center py-4 text-muted small">
                                        <i class="bi bi-slash-circle mb-2 d-block"></i> Tidak ada barang
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover table-striped mb-0 align-middle">
                                            <thead class="table-light">
                                                <tr>
                                                    <th style="width: 50px;" class="text-center">No</th>
                                                    <th>Nama Barang</th>
                                                    <th style="width: 100px;">Jumlah</th>
                                                    <th style="width: 130px;">Harga</th>
                                                    <?php if ($is_admin): ?><th style="width: 150px;" class="text-end">Aksi</th><?php endif; ?>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($items as $index => $item): ?>
                                                    <tr id="item-<?= $item['id'] ?>">
                                                        <td class="text-center"><?= $index + 1 ?></td>
                                                        <td class="item-name fw-medium"><?= htmlspecialchars($item['namabarang']) ?></td>
                                                        <td class="item-quantity">
                                                            <span class="fw-bold fs-5"><?= htmlspecialchars($item['jumlah']) ?></span>
                                                        </td>
                                                        <td class="item-harga text-muted small">
                                                            <?= ($item['harga'] > 0) ? 'Rp ' . number_format($item['harga'], 0, ',', '.') : '<span class="text-muted fst-italic">-</span>' ?>
                                                        </td>
                                                        <?php if ($is_admin): ?>
                                                        <td class="item-actions text-end">
                                                            <button onclick="editItem(<?= $item['id'] ?>)" class="btn btn-sm btn-outline-warning me-1">
                                                                <i class="bi bi-pencil-square"></i>
                                                            </button>
                                                            <button onclick="deleteItem(<?= $item['id'] ?>)" class="btn btn-sm btn-outline-danger">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </td>
                                                        <?php endif; ?>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

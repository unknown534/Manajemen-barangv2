<?php if ($is_admin): ?>
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white">
        <h5 class="card-title mb-0 text-primary"><i class="bi bi-lightning-charge"></i> Tambah Barang Cepat</h5>
    </div>
    <div class="card-body">
        <div class="row g-2">
            <div class="col-md-3">
                <select id="quick-kategori" class="form-select">
                    <option value="">Pilih Kategori</option>
                    <?php 
                    $all_kategori = $system->getAllKategori();
                    foreach ($all_kategori as $kategori): ?>
                        <option value="<?= $kategori['id'] ?>"><?= htmlspecialchars($kategori['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" id="quick-namabarang" class="form-control" placeholder="Nama Barang">
            </div>
            <div class="col-md-2">
                <input type="number" id="quick-jumlah" class="form-control" placeholder="Jumlah">
            </div>
            <div class="col-md-2">
                <div class="input-group">
                    <span class="input-group-text px-2 text-muted small">Rp</span>
                    <input type="number" id="quick-harga" class="form-control" placeholder="Harga" min="0" step="1">
                </div>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button onclick="addQuickItem()" class="btn btn-primary flex-grow-1"><i class="bi bi-plus-lg"></i> Tambah</button>
                <button onclick="showAddKategori()" class="btn btn-outline-secondary" title="Tambah Kategori Baru"><i class="bi bi-folder-plus"></i></button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

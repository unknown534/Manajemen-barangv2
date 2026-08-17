<?php
$semua_kategori = $system->getKategoriByUrutan();
?>

<div class="card">
    <div class="card-header bg-white d-flex align-items-center justify-content-between">
        <h5 class="mb-0">Urutan Kustom Kategori</h5>
    </div>

    <div class="card-body pb-0">
        <div class="input-group input-group-lg shadow-sm mb-3">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" id="search-urutan" class="form-control border-start-0" placeholder="Cari kategori..." onkeyup="filterUrutan()">
        </div>
    </div>

    <div class="card-body p-0">
        <?php if (empty($semua_kategori)): ?>
            <p class="text-muted text-center py-4 mb-0">Belum ada kategori.</p>
        <?php else: ?>
            <ul class="list-group list-group-flush" id="urutanList">
                <?php foreach ($semua_kategori as $index => $kat): ?>
                    <li class="list-group-item d-flex align-items-center" data-id="<?= $kat['id'] ?>">
                        <span class="badge bg-light text-dark border me-3 urutan-badge" onclick="editPosisi(this)" style="cursor:pointer; min-width:28px;"><?= $index + 1 ?></span>
                        <span class="flex-grow-1"><?= htmlspecialchars($kat['nama']) ?></span>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-secondary" onclick="naikUrutan(this)" title="Naik">
                                <i class="bi bi-arrow-up"></i>
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="turunUrutan(this)" title="Turun">
                                <i class="bi bi-arrow-down"></i>
                            </button>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
    <?php if (!empty($semua_kategori)): ?>
 
 <div class="card-footer bg-white">
 	<!--
        <div class="btn-group w-100 mb-2">
        	<button type="button" class="btn btn-outline-secondary btn-sm" onclick="sortAbjadAZ()">A-Z</button>
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="sortAbjadZA()">Z-A</button>
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="sortTerbaru()">Terbaru</button>
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="sortTerlama()">Terlama</button>
        </div>
        -->
        <button type="button" class="btn btn-primary w-100" id="btnSimpanUrutan" onclick="simpanUrutanKategori()">
            Simpan Urutan
        </button>
        
    </div>
    <?php endif; ?>
</div>
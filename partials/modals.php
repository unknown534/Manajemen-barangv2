<div id="modal-overlay" onclick="hideModals()"></div>

<!-- Modal: Login -->
<div id="login-modal" class="custom-modal">
    <div class="custom-modal-dialog">
        <div class="custom-modal-content border-0 overflow-hidden">
            <div class="custom-modal-header bg-primary text-white">
                <h5 class="mb-0 fw-bold"><i class="bi bi-shield-lock-fill me-2"></i>Login Admin</h5>
                <button type="button" class="btn-close btn-close-white" onclick="hideModals()"></button>
            </div>
            <div class="custom-modal-body p-4">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 rounded-circle" style="width: 80px; height: 80px;">
                        <i class="bi bi-person-lock text-primary" style="font-size: 40px;"></i>
                    </div>
                    <p class="text-muted mt-2 small mb-0">Masukkan kredensial anda</p>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold text-dark">Username</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-person"></i></span>
                        <input type="text" id="login-username" class="form-control border-start-0 ps-0" placeholder="Masukan username..." autocomplete="off">
                    </div>
                </div>

                <div class="mb-2">
                    <label class="form-label fw-bold text-dark">Password</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-key"></i></span>
                        <input type="password" id="login-password" class="form-control border-start-0 ps-0" placeholder="Masukan password...">
                    </div>
                </div>
            </div>
            <div class="custom-modal-footer bg-light border-top-0 p-3">
                <div class="d-flex w-100 gap-2">
                    <button onclick="hideModals()" class="btn btn-outline-secondary flex-fill py-2">Batal</button>
                    <button onclick="login()" class="btn btn-primary flex-fill py-2 fw-bold shadow-sm">Login</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Kategori (Tambah / Edit) -->
<div id="kategori-modal" class="custom-modal">
    <div class="custom-modal-dialog">
        <div class="custom-modal-content">
            <div class="custom-modal-header bg-info text-white">
                <h5 class="mb-0" id="kategori-modal-title">Tambah Kategori</h5>
                <button type="button" class="btn-close" onclick="hideModals()"></button>
            </div>
            <div class="custom-modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" id="kategori-nama" class="form-control" placeholder="Nama Kategori">
                </div>
            </div>
            <div class="custom-modal-footer">
                <button onclick="hideModals()" class="btn btn-secondary">Batal</button>
                <button onclick="saveKategori()" class="btn btn-info text-white" id="kategori-save-btn">Simpan</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Tambah / Edit Barang -->
<div id="item-modal" class="custom-modal">
    <div class="custom-modal-dialog">
        <div class="custom-modal-content">
            <div class="custom-modal-header bg-success text-white">
                <h5 class="mb-0" id="item-modal-title">Tambah Barang Baru</h5>
                <button type="button" class="btn-close btn-close-white" onclick="hideModals()"></button>
            </div>
            <div class="custom-modal-body">
                <div class="mb-3">
                    <label for="item-namabarang" class="form-label">Nama Barang:</label>
                    <input type="text" id="item-namabarang" class="form-control" placeholder="Masukkan nama barang">
                </div>
                <div class="mb-3">
                    <label for="item-jumlah" class="form-label">Jumlah:</label>
                    <input type="number" id="item-jumlah" class="form-control" placeholder="Masukkan jumlah">
                </div>
                <div class="mb-3">
                    <label for="item-harga" class="form-label">Harga: <span class="text-muted fw-normal small">(opsional)</span></label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" id="item-harga" class="form-control" placeholder="0" min="0" step="1">
                    </div>
                </div>
            </div>
            <div class="custom-modal-footer">
                <button onclick="hideModals()" class="btn btn-secondary">Batal</button>
                <button onclick="saveNewItem()" class="btn btn-success" id="item-save-btn">Simpan</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Log Riwayat Perubahan -->
<div id="log-modal" class="custom-modal">
    <div class="custom-modal-dialog modal-lg">
        <div class="custom-modal-content">
            <div class="custom-modal-header bg-dark text-white">
                <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Riwayat Perubahan</h5>
                <button type="button" class="btn-close btn-close-white" onclick="hideModals()"></button>
            </div>
            <div class="custom-modal-body p-0">
                <div id="log-container" class="p-4" style="max-height: 500px; overflow-y: auto;">
                    <div class="text-center py-3">
                        <div class="spinner-border text-secondary" role="status"></div>
                    </div>
                </div>
            </div>
            <div class="custom-modal-footer">
                <button onclick="downloadLogs()" class="btn btn-sm btn-light" title="Download log">
                    <i class="bi bi-download"></i>
                </button>
                <button onclick="hideModals()" class="btn btn-secondary">Tutup</button>
            </div>
        </div>
    </div>
</div>

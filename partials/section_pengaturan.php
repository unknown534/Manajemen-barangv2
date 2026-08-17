<?php
$total_barang   = $system->getTotalBarang();
$total_kategori = $system->getTotalKategori();
?>

<h5 class="mb-4"><i class="bi bi-gear me-2"></i>Pengaturan</h5>

<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm h-100" style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#modalGantiPassword">
            <div class="card-body text-center py-4">
                <i class="bi bi-key fs-1 text-primary mb-3 d-block"></i>
                <h6 class="fw-bold">Ganti Password</h6>
                <small class="text-muted">Ubah password akun admin</small>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm h-100" style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#modalHapusLog">
            <div class="card-body text-center py-4">
                <i class="bi bi-trash3 fs-1 text-danger mb-3 d-block"></i>
                <h6 class="fw-bold">Hapus Log</h6>
                <small class="text-muted">Bersihkan semua riwayat perubahan</small>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm h-100" style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#modalTentang">
            <div class="card-body text-center py-4">
                <i class="bi bi-info-circle fs-1 text-info mb-3 d-block"></i>
                <h6 class="fw-bold">Tentang</h6>
                <small class="text-muted">Informasi aplikasi</small>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ganti Password -->
<div class="modal fade" id="modalGantiPassword" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-key me-2"></i>Ganti Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Password Lama</label>
                    <input type="password" id="old_password" class="form-control" placeholder="Password lama">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password Baru</label>
                    <input type="password" id="new_password" class="form-control" placeholder="Password baru">
                </div>
                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" id="confirm_password" class="form-control" placeholder="Ulangi password baru">
                </div>
                <div id="password-alert"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="gantiPassword()">
                    <i class="bi bi-check2 me-1"></i>Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Hapus Log -->
<div class="modal fade" id="modalHapusLog" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-trash3 me-2"></i>Hapus Log</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted">Semua riwayat perubahan akan dihapus permanen. Tindakan ini tidak bisa dibatalkan.</p>
                <div id="hapuslog-alert"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" onclick="hapusLog()">
                    <i class="bi bi-trash3 me-1"></i>Hapus Semua Log
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tentang -->
<div class="modal fade" id="modalTentang" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-info-circle me-2"></i>Tentang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-3">
                <i class="bi bi-box-seam fs-1 text-primary mb-3 d-block"></i>
                <h5 class="fw-bold">Manajemen Perabot</h5>
                <p class="text-muted mb-1">Sistem manajemen stok barang perabot</p>
                <small class="text-muted d-block mb-3">Versi 5.0.1</small>

                <div class="row text-center border-top pt-3 mt-2">
                    <div class="col-6">
                        <h4 class="fw-bold text-primary mb-0"><?= $total_barang ?></h4>
                        <small class="text-muted">Total Barang</small>
                    </div>
                    <div class="col-6">
                        <h4 class="fw-bold text-info mb-0"><?= $total_kategori ?></h4>
                        <small class="text-muted">Total Kategori</small>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
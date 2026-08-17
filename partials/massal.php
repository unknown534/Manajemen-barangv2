<?php
$summary = $_SESSION['import_summary'] ?? null;
unset($_SESSION['import_summary']);
?>

<div class="row justify-content-center">
  <div class="col-md-8">

    <h5 class="mb-4"><i class="bi bi-plus-square me-2"></i>Tambah Barang Massal</h5>

    <div class="card border-0 shadow-sm mb-4">
      <div class="card-body">
        <p class="text-muted small mb-3"><i class="bi bi-info-circle me-1"></i>Format: <code>NamaKategori:</code> lalu baris barang <code>NamaBarang | jumlah | harga</code></p>

        <form method="POST" enctype="multipart/form-data" action="proses_massal.php" id="importForm">

          <div class="mb-3">
            <textarea class="form-control font-monospace" name="data_text" id="dataTextarea" rows="10"
              placeholder="keranjang:&#10;keranjang yosino&#10;keranjang merah | 5&#10;keranjang besar | 10 | 15000"
              oninput="updateCounter(this)" onkeydown="handleTab(event)"></textarea>
            <div class="text-end mt-1">
              <small class="text-muted" id="charCounter">0 karakter</small>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label text-muted small">Atau unggah file .txt</label>
            <input type="file" name="filetxt" accept=".txt" class="form-control" id="fileInput" onchange="handleFileSelect(this)">
            <small class="text-muted" id="fileSelectedName"></small>
          </div>

          <button type="submit" class="btn btn-primary w-100" id="submitBtn" onclick="handleSubmit(this)">
            <i class="bi bi-send-fill me-2"></i>Konfirmasi Import
          </button>

        </form>
      </div>
    </div>

  </div>
</div>

<!-- Modal Hasil Import -->
<div class="modal fade" id="summaryModal" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-clipboard2-check me-2"></i>Hasil Import</h5>
      </div>
      <div class="modal-body">
        <?php if ($summary): ?>
          <div class="row text-center mb-3">
            <div class="col">
              <div class="text-success fw-bold fs-4"><?= $summary['success'] ?></div>
              <small class="text-muted">Berhasil</small>
            </div>
            <div class="col">
              <div class="text-danger fw-bold fs-4"><?= $summary['duplicate'] ?></div>
              <small class="text-muted">Duplikat</small>
            </div>
            <div class="col">
              <div class="text-warning fw-bold fs-4"><?= $summary['error'] ?></div>
              <small class="text-muted">Error</small>
            </div>
          </div>
          <div class="border rounded p-2 font-monospace small" style="max-height:300px; overflow-y:auto; background:#f8f9fa;">
            <?php foreach ($summary['logs'] as $log): ?>
              <div><?= htmlspecialchars($log) ?></div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
        <small class="text-muted ms-auto"><?= date('H:i, d M Y') ?></small>
      </div>
    </div>
  </div>
</div>

<?php if ($summary): ?>
<script>
window.addEventListener('DOMContentLoaded', function () {
    setTimeout(function () {
        new bootstrap.Modal(document.getElementById('summaryModal')).show();
    }, 250);
});
</script>
<?php endif; ?>

<script>
function updateCounter(el) {
    var len = el.value.length;
    document.getElementById('charCounter').textContent = len.toLocaleString('id') + ' karakter';
    el.style.height = 'auto';
    el.style.height = Math.min(el.scrollHeight, 400) + 'px';
}
function handleTab(e) {
    if (e.key !== 'Tab') return;
    e.preventDefault();
    var s = e.target.selectionStart;
    e.target.value = e.target.value.substring(0, s) + '    ' + e.target.value.substring(e.target.selectionEnd);
    e.target.selectionStart = e.target.selectionEnd = s + 4;
}
function handleFileSelect(input) {
    document.getElementById('fileSelectedName').textContent = input.files[0] ? '📄 ' + input.files[0].name : '';
}
function handleSubmit(btn) {
    setTimeout(function() { btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses…'; }, 50);
}
</script>
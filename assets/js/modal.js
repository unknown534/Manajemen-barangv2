// ==========================================
// MODAL FUNCTIONS
// ==========================================

function showLogin() {
    document.getElementById('login-modal').style.display = 'block';
    document.getElementById('modal-overlay').style.display = 'block';

    setTimeout(function() {
        const input = document.getElementById('login-username');
        if(input) {
            input.focus();
            setupEnterKey('login-username', function(){ document.getElementById('login-password').focus() });
            setupEnterKey('login-password', login);
        }
    }, 100);
}

function showAddKategori() {
    document.getElementById('kategori-modal-title').textContent = 'Tambah Kategori';
    document.getElementById('kategori-nama').value = '';
    document.getElementById('kategori-save-btn').setAttribute('onclick', 'saveKategori()');
    editingKategoriId = null;
    document.getElementById('kategori-modal').style.display = 'block';
    document.getElementById('modal-overlay').style.display = 'block';

    setTimeout(function() {
        const input = document.getElementById('kategori-nama');
        if(input) {
            input.focus();
            input.select();
            setupEnterKey('kategori-nama', saveKategori);
        }
    }, 100);
}

function showEditKategori(id) {
    fetch(BASE_URL + 'ajax_handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=get_kategori&id=${id}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            document.getElementById('kategori-modal-title').textContent = 'Edit Kategori';
            document.getElementById('kategori-nama').value = data.data.nama;
            document.getElementById('kategori-save-btn').setAttribute('onclick', `updateKategori(${id})`);
            editingKategoriId = id;
            document.getElementById('kategori-modal').style.display = 'block';
            document.getElementById('modal-overlay').style.display = 'block';

            setTimeout(function() {
                const input = document.getElementById('kategori-nama');
                if(input) {
                    input.focus();
                    input.select();
                    setupEnterKey('kategori-nama', () => updateKategori(id));
                }
            }, 100);
        } else {
            alert(data.message);
        }
    });
}

function showAddItemModal(kategoriId, kategoriNama) {
    currentKategoriId = kategoriId;
    document.getElementById('item-modal-title').textContent = `Tambah Barang - ${kategoriNama}`;
    document.getElementById('item-namabarang').value = '';
    document.getElementById('item-jumlah').value = '';
    document.getElementById('item-harga').value = '';
    document.getElementById('item-save-btn').setAttribute('onclick', 'saveNewItem()');
    document.getElementById('item-modal').style.display = 'block';
    document.getElementById('modal-overlay').style.display = 'block';

    setTimeout(function() {
        const namaInput = document.getElementById('item-namabarang');
        const jumlahInput = document.getElementById('item-jumlah');
        const hargaInput = document.getElementById('item-harga');

        if(namaInput) {
            namaInput.focus();
            namaInput.onkeypress = function(e) {
                if(e.key === "Enter") {
                    e.preventDefault();
                    if(jumlahInput) jumlahInput.focus();
                }
            };
        }

        if(jumlahInput) {
            jumlahInput.onkeypress = function(e) {
                if(e.key === "Enter") {
                    e.preventDefault();
                    if(hargaInput) hargaInput.focus();
                }
            };
        }

        if(hargaInput) {
            setupEnterKey('item-harga', saveNewItem);
        }
    }, 100);
}

function showLogs() {
    document.getElementById('log-modal').style.display = 'block';
    document.getElementById('modal-overlay').style.display = 'block';
    const container = document.getElementById('log-container');

    container.innerHTML = '<div class="text-center py-3"><div class="spinner-border text-secondary" role="status"></div></div>';

    fetch(BASE_URL + 'ajax_handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=get_logs'
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            if (data.data.length === 0) {
                container.innerHTML = '<p class="text-center text-muted">Belum ada riwayat perubahan.</p>';
                return;
            }

            let html = '';
            data.data.forEach(log => {
                let badgeClass = 'bg-secondary';
                if (log.aksi === 'INSERT') badgeClass = 'bg-success';
                if (log.aksi === 'UPDATE') badgeClass = 'bg-warning text-dark';
                if (log.aksi === 'DELETE') badgeClass = 'bg-danger';

                const usernameDisplay = log.username ? `<span class="badge bg-info text-dark me-2"><i class="bi bi-person-fill"></i> ${log.username}</span>` : '';

                html += `
                <div class="mb-4 pb-2 border-bottom">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <div>
                            ${usernameDisplay}
                            <small class="fw-bold text-primary">${log.formatted_time}</small>
                        </div>
                    </div>
                    <p class="mb-2 text-dark">${log.keterangan}</p>
                    <div class="text-muted small" style="font-family: monospace;">
                        <span class="badge ${badgeClass} me-2">${log.aksi}</span> | ${log.tabel} | ${log.kolom}
                    </div>
                </div>
                `;
            });
            container.innerHTML = html;
        } else {
            container.innerHTML = `<p class="text-danger text-center">${data.message}</p>`;
        }
    })
    .catch(err => {
        container.innerHTML = `<p class="text-danger text-center">Terjadi kesalahan koneksi.</p>`;
    });
}

function downloadLogs() {
    window.location.href = BASE_URL + 'ajax_handler.php?action=download_logs';
}

function hideModals() {
    document.getElementById('login-modal').style.display = 'none';
    document.getElementById('kategori-modal').style.display = 'none';
    document.getElementById('item-modal').style.display = 'none';
    document.getElementById('log-modal').style.display = 'none';
    document.getElementById('modal-overlay').style.display = 'none';
    currentKategoriId = null;

    // Bersihkan Bootstrap modal backdrop jika ada
    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
    document.body.classList.remove('modal-open');
    document.body.style.removeProperty('overflow');
    document.body.style.removeProperty('padding-right');
}

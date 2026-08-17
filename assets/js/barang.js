// ==========================================
// BARANG / ITEM FUNCTIONS
// Dependency: app.js (handleSuccessAction, currentKategoriId, editingItemId)
// ==========================================

function addQuickItem() {
    const id_kategori = document.getElementById('quick-kategori').value;
    const namabarang = document.getElementById('quick-namabarang').value.trim();
    const jumlah = document.getElementById('quick-jumlah').value.trim();
    const harga = document.getElementById('quick-harga').value.trim() || 0;
    if (!id_kategori || !namabarang || !jumlah) { alert('Kategori, nama barang, dan jumlah harus diisi'); return; }
    fetch('ajax_handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=add_item&id_kategori=${id_kategori}&namabarang=${encodeURIComponent(namabarang)}&jumlah=${encodeURIComponent(jumlah)}&harga=${encodeURIComponent(harga)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') handleSuccessAction();
        else alert(data.message);
    });
}

function saveNewItem() {
    const namabarang = document.getElementById('item-namabarang').value.trim();
    const jumlah = document.getElementById('item-jumlah').value.trim();
    const harga = document.getElementById('item-harga').value.trim() || 0;
    if (!namabarang || !jumlah) { alert('Nama barang dan jumlah harus diisi'); return; }
    if (!currentKategoriId) { alert('Kategori tidak valid'); return; }
    fetch('ajax_handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=add_item&id_kategori=${currentKategoriId}&namabarang=${encodeURIComponent(namabarang)}&jumlah=${encodeURIComponent(jumlah)}&harga=${encodeURIComponent(harga)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') handleSuccessAction();
        else alert(data.message);
    });
}

function refreshItemRow(itemId) {
    fetch('ajax_handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=get_item&id=${itemId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            const item = data.data;
            const row = document.getElementById(`item-${itemId}`);
            
            // Cek apakah user adalah admin
            const is_admin = document.body.innerText.includes('Logout');
            const noUrut = row.cells[0].innerText;
            
            const hargaFormatted = (item.harga && parseFloat(item.harga) > 0)
                ? 'Rp ' + parseInt(item.harga).toLocaleString('id-ID')
                : '<span class="text-muted fst-italic">-</span>';

            row.innerHTML = `
                <td class="text-center">${noUrut}</td>
                <td class="item-name fw-medium">${item.namabarang}</td>
                <td class="item-quantity">
                    <span class="fw-bold fs-5">${item.jumlah}</span>
                </td>
                <td class="item-harga text-muted small">${hargaFormatted}</td>
                ${is_admin ? `
                <td class="item-actions text-end">
                    <button onclick="editItem(${item.id})" class="btn btn-sm btn-outline-warning me-1">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    <button onclick="deleteItem(${item.id})" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
                ` : ''}
            `;
            editingItemId = null;
        }
    });
}

function editItem(itemId) {
    fetch('ajax_handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=get_item&id=${itemId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            const item = data.data;
            const row = document.getElementById(`item-${itemId}`);
            
            row.innerHTML = `
                <td class="text-center">${row.cells[0].innerText}</td>
                <td><input type="text" id="edit-name-${itemId}" value="${item.namabarang}" class="form-control form-control-sm"></td>
                <td><input type="number" id="edit-quantity-${itemId}" value="${item.jumlah}" class="form-control form-control-sm" style="width: 80px;"></td>
                <td>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text px-1 text-muted" style="font-size:11px;">Rp</span>
                        <input type="number" id="edit-harga-${itemId}" value="${item.harga || 0}" class="form-control form-control-sm" min="0" step="1" style="width: 90px;">
                    </div>
                </td>
                <td class="text-end">
                    <div class="btn-group btn-group-sm">
                        <button onclick="saveItem(${itemId})" class="btn btn-success" title="Simpan"><i class="bi bi-check-lg"></i></button>
                        <button onclick="cancelEdit(${itemId})" class="btn btn-secondary" title="Batal"><i class="bi bi-x-lg"></i></button>
                    </div>
                </td>
            `;
            editingItemId = itemId;

            setTimeout(function() {
                const qtyInput = document.getElementById(`edit-quantity-${itemId}`);
                const nameInput = document.getElementById(`edit-name-${itemId}`);
                const hargaInput = document.getElementById(`edit-harga-${itemId}`);

                if(nameInput) {
                    nameInput.onkeypress = function(e) {
                        if(e.key === "Enter") { e.preventDefault(); if(qtyInput) qtyInput.focus(); }
                    };
                }

                if(qtyInput) {
                    qtyInput.focus();
                    qtyInput.select();
                    qtyInput.onkeypress = function(e) {
                        if(e.key === "Enter") { e.preventDefault(); if(hargaInput) hargaInput.focus(); }
                    };
                }

                if(hargaInput) {
                    hargaInput.onkeypress = function(e) {
                        if(e.key === "Enter") { e.preventDefault(); saveItem(itemId); }
                    };
                }
            }, 10);

        } else {
            alert(data.message);
        }
    });
}

function cancelEdit(itemId) {
    refreshItemRow(itemId);
}

function saveItem(itemId) {
    const namabarang = document.getElementById(`edit-name-${itemId}`).value.trim();
    const jumlah = document.getElementById(`edit-quantity-${itemId}`).value.trim();
    const harga = document.getElementById(`edit-harga-${itemId}`).value.trim() || 0;
    if (!namabarang || !jumlah) { alert('Nama barang dan jumlah harus diisi'); return; }
    fetch('ajax_handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=edit_item&id=${itemId}&namabarang=${encodeURIComponent(namabarang)}&jumlah=${encodeURIComponent(jumlah)}&harga=${encodeURIComponent(harga)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') refreshItemRow(itemId);
        else alert(data.message);
    });
}

function deleteItem(itemId) {
    if (confirm('Yakin ingin menghapus barang ini?')) {
        fetch('ajax_handler.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=delete_item&id=${itemId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') handleSuccessAction();
            else alert(data.message);
        });
    }
}

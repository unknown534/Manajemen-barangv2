// ==========================================
// SEARCH FUNCTIONS
// ==========================================

let searchDebounceTimer = null;

function liveSearch(page = 1) {
    const keyword = document.getElementById('search-input').value.trim();
    const searchResults = document.getElementById('search-results');
    const barangTableWrapper = document.getElementById('barang-table-wrapper');

    if (keyword.length === 0) {
        hideLoading();
        if (searchResults) searchResults.innerHTML = '';
        if (barangTableWrapper) barangTableWrapper.style.display = '';
        return;
    }

    if (barangTableWrapper) barangTableWrapper.style.display = 'none';

    if (page === 1) {
        clearTimeout(searchDebounceTimer);
        searchDebounceTimer = setTimeout(() => _doSearch(keyword, page), 0);
    } else {
        _doSearch(keyword, page);
    }
}
function _doSearch(keyword, page) {
    const myToken = ++searchRequestToken;

    showLoading();

    fetch(BASE_URL + 'ajax_handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=search&keyword=${encodeURIComponent(keyword)}&page=${page}`
    })
    .then(response => response.json())
    .then(data => {
        if (myToken !== searchRequestToken) return;
        if (document.getElementById('search-input').value.trim() === '') return;
        if (data.status === 'success') {
            displaySearchResults(data.data, keyword);
        }
    })
    .finally(() => {
        if (myToken === searchRequestToken) hideLoading();
    });
}

function displaySearchResults(results, keyword) {
    const searchResults = document.getElementById('search-results');
    const is_admin = document.body.innerText.includes('Logout');

    if (results.items.length === 0 && results.empty_categories.length === 0) {
        searchResults.innerHTML = '<div class="alert alert-warning">Tidak ditemukan hasil untuk: <strong>' + keyword + '</strong></div>';
        return;
    }

    let html = '<div class="search-results-container">';
    html += `<h5 class="mb-4">Hasil Pencarian: "${keyword}" <small class="text-muted">(Halaman ${results.current_page} dari ${results.total_pages})</small></h5>`;

    const groupedResults = {};
    results.items.forEach(item => {
        if (!groupedResults[item.nama_kategori]) {
            groupedResults[item.nama_kategori] = [];
        }
        groupedResults[item.nama_kategori].push(item);
    });

    for (const [kategori, items] of Object.entries(groupedResults)) {
        const catId = items[0].id_kategori || 0;
        const menuId = `search-menu-cat-${catId}`;

        html += `<div class="card shadow-sm mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center bg-white py-3">
                        <h5 class="mb-0 fw-bold text-dark">${kategori}</h5>
                        ${is_admin ? `
                        <div class="position-relative">
                            <button class="btn btn-sm btn-light rounded-circle border btn-menu" onclick="toggleSearchMenuById('${menuId}')">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <div class="dropdown-menu-custom" id="${menuId}">
                                <button onclick="showAddItemModal(${catId}, '${kategori}')" class="text-success"><i class="bi bi-plus-circle me-2"></i>Tambah Isi</button>
                                <button onclick="showEditKategori(${catId})" class="text-warning"><i class="bi bi-pencil me-2"></i>Ubah Nama</button>
                                <button onclick="deleteKategori(${catId})" class="text-danger"><i class="bi bi-trash me-2"></i>Hapus Kategori</button>
                            </div>
                        </div>
                        ` : ''}
                    </div>
                    <div class="card-body p-0">
                    <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;" class="text-center">No</th>
                                <th>Nama Barang</th>
                                <th style="width: 100px;">Jumlah</th>
                                <th style="width: 130px;">Harga</th>
                                ${is_admin ? '<th style="width: 150px;" class="text-end">Aksi</th>' : ''}
                            </tr>
                        </thead>
                        <tbody>`;

        items.forEach((item, index) => {
            const number = index + 1;
            const hargaFormatted = (item.harga && parseFloat(item.harga) > 0)
                ? 'Rp ' + parseInt(item.harga).toLocaleString('id-ID')
                : '<span class="text-muted fst-italic">-</span>';
            html += `<tr id="item-${item.id}">
                        <td class="text-center">${number}</td>
                        <td class="item-name fw-medium">${item.namabarang}</td>
                        <td class="item-quantity">
                            <span class="fw-bold fs-5">${item.jumlah}</span>
                        </td>
                        <td class="item-harga text-muted small">${hargaFormatted}</td>
                        ${is_admin ? `
                        <td class="item-actions text-end">
                            <button onclick="editItem(${item.id})" class="btn btn-sm btn-outline-warning me-1"><i class="bi bi-pencil-square"></i></button>
                            <button onclick="deleteItem(${item.id})" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </td>
                        ` : ''}
                    </tr>`;
        });

        html += '</tbody></table></div></div></div>';
    }

    if (results.empty_categories.length > 0) {
        results.empty_categories.forEach(kategori => {
            const menuId = `search-menu-cat-${kategori.id}`;
            html += `<div class="card shadow-sm mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center bg-white py-3">
                            <h5 class="mb-0 fw-bold text-dark">${kategori.nama}</h5>
                            ${is_admin ? `
                            <div class="position-relative">
                                <button class="btn btn-sm btn-light rounded-circle border btn-menu" onclick="toggleSearchMenuById('${menuId}')">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <div class="dropdown-menu-custom" id="${menuId}">
                                    <button onclick="showAddItemModal(${kategori.id}, '${kategori.nama}')" class="text-success"><i class="bi bi-plus-circle me-2"></i>Tambah Isi</button>
                                    <button onclick="showEditKategori(${kategori.id})" class="text-warning"><i class="bi bi-pencil me-2"></i>Ubah Nama</button>
                                    <button onclick="deleteKategori(${kategori.id})" class="text-danger"><i class="bi bi-trash me-2"></i>Hapus Kategori</button>
                                </div>
                            </div>
                            ` : ''}
                        </div>
                        <div class="card-body"><p class="text-muted fst-italic mb-0">Kategori cocok, tapi barang kosong.</p></div>
                     </div>`;
        });
    }

    if (results.total_pages > 1) {
        html += renderAjaxPagination(results.current_page, results.total_pages);
    }

    html += '</div>';
    searchResults.innerHTML = html;
}

function renderAjaxPagination(currentPage, totalPages) {
    let html = '<nav aria-label="Search navigation"><ul class="pagination justify-content-center ajax-pagination">';

    html += `<li class="page-item ${currentPage <= 1 ? 'disabled' : ''}">
                <button class="page-link" onclick="liveSearch(${currentPage - 1})">&laquo;</button>
             </li>`;

    let startPage = Math.max(1, currentPage - 2);
    let endPage = Math.min(totalPages, startPage + 4);

    if (endPage - startPage < 4) {
        startPage = Math.max(1, endPage - 4);
    }

    for (let i = startPage; i <= endPage; i++) {
        html += `<li class="page-item ${i === currentPage ? 'active' : ''}">
                    <button class="page-link" onclick="liveSearch(${i})">${i}</button>
                 </li>`;
    }

    html += `<li class="page-item ${currentPage >= totalPages ? 'disabled' : ''}">
                <button class="page-link" onclick="liveSearch(${currentPage + 1})">&raquo;</button>
             </li>`;

    html += '</ul></nav>';
    return html;
}

function toggleSearchMenuById(elementId) {
    if (window.event) window.event.stopPropagation();

    const menu = document.getElementById(elementId);

    document.querySelectorAll('.dropdown-menu-custom').forEach(m => {
        if (m.id !== elementId) m.style.display = 'none';
    });

    if (menu.style.display === 'block') {
        menu.style.display = 'none';
    } else {
        menu.style.display = 'block';
    }
}

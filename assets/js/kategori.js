// ==========================================
// KATEGORI FUNCTIONS
// Dependency: app.js (handleSuccessAction)
// ==========================================

function saveKategori() {
    const nama = document.getElementById('kategori-nama').value.trim();
    if (!nama) { alert('Nama kategori harus diisi'); return; }
    fetch('ajax_handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=add_kategori&nama=${encodeURIComponent(nama)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') handleSuccessAction();
        else alert(data.message);
    });
}

function updateKategori(id) {
    const nama = document.getElementById('kategori-nama').value.trim();
    if (!nama) { alert('Nama kategori harus diisi'); return; }
    fetch('ajax_handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=edit_kategori&id=${id}&nama=${encodeURIComponent(nama)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') handleSuccessAction();
        else alert(data.message);
    });
}

function deleteKategori(id) {
    if (confirm('Hapus kategori ini beserta semua isinya?')) {
        fetch('ajax_handler.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=delete_kategori&id=${id}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') handleSuccessAction();
            else alert(data.message);
        });
    }
}

// ==========================================
// URUTAN KUSTOM KATEGORI
// ==========================================

function updateUrutanBadges() {
    document.querySelectorAll('#urutanList li').forEach((li, i) => {
        li.querySelector('.urutan-badge').textContent = i + 1;
    });
}



function editPosisi(badge) {
    if (badge.querySelector('input')) return; // sudah dalam mode edit

    const totalItem = document.querySelectorAll('#urutanList li').length;
    const posisiSekarang = badge.textContent.trim();

    const input = document.createElement('input');
    input.type = 'number';
    input.min = 1;
    input.max = totalItem;
    input.value = posisiSekarang;
    input.className = 'form-control form-control-sm text-center';
    input.style.width = '55px';

    badge.textContent = '';
    badge.appendChild(input);
    input.focus();
    input.select();

    function terapkan() {
        let tujuan = parseInt(input.value);
        if (isNaN(tujuan) || tujuan < 1) tujuan = 1;
        if (tujuan > totalItem) tujuan = totalItem;

        const list = document.getElementById('urutanList');
        const li = badge.closest('li');
        const items = Array.from(list.querySelectorAll('li'));
        const posisiAsal = items.indexOf(li) + 1;

        if (tujuan !== posisiAsal) {
            list.removeChild(li);
            const refIndex = tujuan - 1;
            const refItem = list.querySelectorAll('li')[refIndex];
            if (refItem) {
                list.insertBefore(li, refItem);
            } else {
                list.appendChild(li);
            }
        }
        updateUrutanBadges();
    }

    input.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            terapkan();
        }
    });

    input.addEventListener('blur', terapkan);
}
function filterUrutan() {
    const keyword = document.getElementById('search-urutan').value.trim().toLowerCase();
    document.querySelectorAll('#urutanList li').forEach(li => {
        const nama = li.querySelector('span.flex-grow-1').textContent.trim().toLowerCase();
        const cocok = nama.includes(keyword);
        li.classList.toggle('d-none', !cocok);
        li.classList.toggle('d-flex', cocok);
    });
}
function naikUrutan(btn) {
    const li = btn.closest('li');
    const prev = li.previousElementSibling;
    if (prev) li.parentNode.insertBefore(li, prev);
    updateUrutanBadges();
}

function turunUrutan(btn) {
    const li = btn.closest('li');
    const next = li.nextElementSibling;
    if (next) li.parentNode.insertBefore(next, li);
    updateUrutanBadges();
}

function simpanUrutanKategori() {
    const list = document.getElementById('urutanList');
    if (!list) return;

    const ids = Array.from(list.querySelectorAll('li')).map(li => li.dataset.id);
    const btn = document.getElementById('btnSimpanUrutan');
    const originalText = btn.textContent;

    btn.disabled = true;
    btn.textContent = 'Menyimpan...';

    const params = ids.map(id => `urutan[]=${id}`).join('&');

    fetch('ajax_handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=simpan_urutan_kategori&${params}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            btn.textContent = 'Tersimpan!';
            setTimeout(() => {
                btn.textContent = originalText;
                btn.disabled = false;
            }, 1500);
        } else {
            alert(data.message || 'Gagal menyimpan urutan');
            btn.textContent = originalText;
            btn.disabled = false;
        }
    })
    .catch(() => {
        alert('Terjadi kesalahan koneksi.');
        btn.textContent = originalText;
        btn.disabled = false;
    });
}
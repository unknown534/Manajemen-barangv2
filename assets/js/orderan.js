function buatOrderan() {
    const batas = document.getElementById('inputBatasJumlah').value;
    if (!batas || batas < 1) { alert('Isi batas jumlah dulu!'); return; }

    fetch(BASE_URL + 'ajax_handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=buat_orderan&batas_jumlah=${batas}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            const modalEl = document.getElementById('modalBuatOrderan');
            const modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) modal.hide();

            modalEl.addEventListener('hidden.bs.modal', function handler() {
                modalEl.removeEventListener('hidden.bs.modal', handler);
                fetch('?section=orderan&ajax=1')
                    .then(r => r.text())
                    .then(html => {
                        document.getElementById('main-content').innerHTML = html;
                        document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                        document.body.classList.remove('modal-open');
                        document.body.style.removeProperty('overflow');
                        document.body.style.removeProperty('padding-right');
                    });
            }, { once: true });
        }
    });
}

function hapusOrderan() {
    if (!confirm('Hapus orderan ini?')) return;
    fetch(BASE_URL + 'ajax_handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=hapus_orderan'
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            fetch('?section=orderan&ajax=1')
                .then(r => r.text())
                .then(html => {
                    document.getElementById('main-content').innerHTML = html;
                });
        }
    });
}
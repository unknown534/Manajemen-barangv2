function konfirmasiReset() {
    if (!confirm('Yakin mau reset semua jumlah barang ke 0?')) return;
    fetch(BASE_URL + 'proses_reset.php', { method: 'POST' })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert('Berhasil! Semua jumlah barang sudah direset.');
            } else {
                alert('Gagal: ' + data.message);
            }
        });
}
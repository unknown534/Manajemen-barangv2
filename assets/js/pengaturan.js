function gantiPassword() {
    const old_password     = document.getElementById('old_password').value;
    const new_password     = document.getElementById('new_password').value;
    const confirm_password = document.getElementById('confirm_password').value;
    const alertBox         = document.getElementById('password-alert');

    if (!old_password || !new_password || !confirm_password) {
        alertBox.innerHTML = '<div class="alert alert-warning">Semua field harus diisi.</div>';
        return;
    }
    if (new_password !== confirm_password) {
        alertBox.innerHTML = '<div class="alert alert-danger">Password baru tidak cocok.</div>';
        return;
    }
    if (new_password.length < 4) {
        alertBox.innerHTML = '<div class="alert alert-danger">Password minimal 4 karakter.</div>';
        return;
    }

    fetch(BASE_URL + 'ajax_handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=ganti_password&old_password=${encodeURIComponent(old_password)}&new_password=${encodeURIComponent(new_password)}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Password berhasil diganti!');
            bootstrap.Modal.getInstance(document.getElementById('modalGantiPassword'))?.hide();
            document.getElementById('old_password').value = '';
            document.getElementById('new_password').value = '';
            document.getElementById('confirm_password').value = '';
            alertBox.innerHTML = '';
        } else {
            alertBox.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
        }
    });
}

function hapusLog() {
    fetch(BASE_URL + 'ajax_handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=hapus_log'
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Semua log berhasil dihapus.');
            bootstrap.Modal.getInstance(document.getElementById('modalHapusLog'))?.hide();
            document.getElementById('hapuslog-alert').innerHTML = '';
        } else {
            const alertBox = document.getElementById('hapuslog-alert');
            alertBox.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
        }
    });
}

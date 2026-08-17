// ==========================================
// AUTH FUNCTIONS (UPDATED)
// Dependency: app.js (tidak ada dependency langsung)
// ==========================================

function login() {
    const username = document.getElementById('login-username').value.trim();
    const password = document.getElementById('login-password').value;
    
    if(!username || !password) {
        alert("Mohon isi username dan password");
        return;
    }

    fetch('ajax_handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=login&username=${encodeURIComponent(username)}&password=${encodeURIComponent(password)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') location.reload();
        else alert(data.message);
    });
}

function logout() {
    if (confirm('Yakin ingin logout?')) {
        fetch('ajax_handler.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'action=logout'
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') location.reload();
        });
    }
}

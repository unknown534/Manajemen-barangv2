// ==========================================
// GLOBAL STATE
// Variabel ini diakses oleh semua modul lain.
// Harus di-load PERTAMA sebelum file JS lainnya.
// ==========================================
let editingItemId = null;
let editingKategoriId = null;
let currentKategoriId = null;
let searchRequestToken = 0;

// ==========================================
// HELPER FUNCTIONS: ENTER KEY & SUCCESS
// ==========================================

function setupEnterKey(inputId, callback) {
    const input = document.getElementById(inputId);
    if (input) {
        input.onkeypress = function(event) {
            if (event.key === "Enter") {
                event.preventDefault();
                callback();
            }
        };
    }
}

function handleSuccessAction() {
    hideModals(); 
    const searchInput = document.getElementById('search-input');
    
    if (searchInput && searchInput.value.trim() !== "") {
        const activeBtn = document.querySelector('.ajax-pagination .active');
        const currentPage = activeBtn ? parseInt(activeBtn.innerText) : 1;
        liveSearch(currentPage); 
    } else {
        location.reload(); 
    }
}

// ==========================================
// LOADING FUNCTIONS
// ==========================================
function showLoading() {
    const overlay = document.getElementById('search-loading-overlay');
    if (overlay) overlay.style.display = 'flex';
}

function hideLoading() {
    const overlay = document.getElementById('search-loading-overlay');
    if (overlay) overlay.style.display = 'none';
}

// ==========================================
// DROPDOWN MENU (main content)
// ==========================================
function toggleMenu(kategoriId) {
    if (window.event) {
        window.event.stopPropagation();
    }

    const menu = document.getElementById(`menu-${kategoriId}`);
    
    document.querySelectorAll('.dropdown-menu-custom').forEach(otherMenu => {
        if (otherMenu.id !== `menu-${kategoriId}`) {
            otherMenu.style.display = 'none';
        }
    });

    if (menu.style.display === 'block') {
        menu.style.display = 'none';
    } else {
        menu.style.display = 'block';
    }
}

// ==========================================
// EVENT LISTENER: tutup dropdown saat klik luar
// ==========================================
document.addEventListener('click', function(event) {
    const isClickInsideMenu = event.target.closest('.dropdown-menu-custom');
    const isClickOnButton = event.target.closest('.btn-menu');

    if (!isClickInsideMenu && !isClickOnButton) {
        document.querySelectorAll('.dropdown-menu-custom').forEach(menu => {
            menu.style.display = 'none';
        });
    }
});

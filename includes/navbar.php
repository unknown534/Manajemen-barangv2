<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">

        <!-- Tombol toggle sidebar (mobile only) -->
        <button class="btn btn-outline-light btn-sm me-2 d-lg-none" id="toggleSidebar">
            <i class="bi bi-list"></i>
        </button>

        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-box-seam-fill"></i> Manajemen Perabot
        </a>

        <div class="d-flex align-items-center">
            <?php if ($is_admin): ?>
                <span class="badge bg-light text-primary me-2 px-3 py-2 rounded-pill">
                    <i class="bi bi-person-fill me-1"></i> <?= htmlspecialchars($current_username) ?>
                </span>
                <button onclick="logout()" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            <?php else: ?>
                <button onclick="showLogin()" class="btn btn-light btn-sm fw-bold text-primary">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </button>
            <?php endif; ?>
        </div>

    </div>
</nav>
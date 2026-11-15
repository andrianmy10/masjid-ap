<body>

    <!-- Tombol Toggle Sidebar (Hanya tampil di mobile) -->
    <button class="btn btn-primary" id="sidebarToggle">
        <i class="bi bi-list fs-5"></i>
    </button>
    
    <!-- Overlay untuk klik-tutup di mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Modal Kustom (Pengganti alert/confirm) -->
    <div id="customModal" class="custom-modal-backdrop">
        <div class="custom-modal-content" id="customModalContent">
            <!-- Konten modal akan dimasukkan di sini oleh JS -->
        </div>
    </div>

    <!-- Sidebar / Navigation -->
    <div class="sidebar">
        <!-- Ganti PHP dengan placeholder logo -->
        <img src="<?= base_url('assets/images/'. $identitas->logo_masjid); ?>" alt="Logo Masjid Asih Putera">
        <h4 class="text-white mb-4 border-bottom pb-3">
        </h4>
        
        <!-- Navigasi -->
        <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
            <a class="nav-link" href="<?= base_url("admin/dashboard"); ?>">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            <a class="nav-link" href="<?= base_url("admin/user"); ?>">
                <i class="bi bi-people-fill me-2"></i> Manage User
            </a>
            <a class="nav-link" href="<?= base_url("admin/artikel"); ?>">
                <i class="bi bi-journal-text me-2"></i> Manage Artikel
            </a>
            <a class="nav-link" href="<?= base_url("admin/program"); ?>">
                <i class="bi bi-calendar-check me-2"></i> Manage Program
            </a>
            <a class="nav-link" href="<?= base_url("admin/sponsor"); ?>">
                <i class="bi bi-cash-coin me-2"></i> Manage Mitra
            </a>
            <a class="nav-link active" href="<?= base_url("admin/kategori"); ?>">
                <i class="bi bi-tags me-2"></i> Manage Kategori
            </a>
            <a class="nav-link" href="<?= base_url("admin/identitas"); ?>">
                <i class="bi bi-globe-asia-australia me-2"></i> Manage Website
            </a>
        </div>
        
        <!-- BAGIAN USER & LOGOUT (di bawah) -->
        <div class="mt-auto">
            
            <div class="text-center text-white mb-1">
                <div id="sidebarTime" style="font-size: 2rem; font-weight: 800; font-family: monospace; letter-spacing: -1px; line-height: 1;">
                    00:00:00
                </div>
                <div class="ms-2 d-flex flex-column justify-content-end" style="height: 2rem;">
                    <span class="fw-bold opacity-75" style="font-size: 0.9rem; margin-bottom: 2px;">WIB</span>
                </div>
            </div>

            <hr class="border-white opacity-75 my-3">

            <div class="d-flex align-items-center mb-3">
                <div class="me-3">
                    <i class="bi bi-person-circle fs-1 text-white-50"></i> </div>
                <div>
                    <span class="d-block text-white fw-bold" id="sidebarUserName" style="font-size:15px;">
                        <?= $this->session->userdata('nama') ?>
                    </span>
                    <div class="d-flex align-items-center gap-2">
                        <span style="width:10px; height:10px; background-color:#28a745; border-radius:50%; display:inline-block;"></span>
                        <span class="text-white-50 small">Online</span>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <a href="javascript:void(0)" onclick="logoutUser()" class="btn btn-sm w-100 btn-outline-light">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </a>
            </div>
        </div>
    </div>
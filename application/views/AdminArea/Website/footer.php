<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

<script>
    // ============================================================
    // 1. DOM CONTENT LOADED (Logic Utama)
    // ============================================================
    document.addEventListener('DOMContentLoaded', function() {
        
        // --- A. Animasi GSAP ---
        if(document.querySelector(".page-header")){
            gsap.to(".page-header", {
                opacity: 1, y: 0, duration: 0.8, ease: "power2.out", stagger: 0.2
            });
        }

        if(document.querySelector(".gsap-card")){
            gsap.to(".gsap-card", {
                opacity: 1, y: 0, duration: 0.8, delay: 0.3, ease: "power2.out", stagger: 0.2
            });
        }

        // --- B. Sidebar Toggle ---
        $('#sidebarToggle').on('click', function(e){ e.stopPropagation(); $('body').toggleClass('sidebar-active'); });
        $('#sidebarOverlay').on('click', function(){ $('body').removeClass('sidebar-active'); });

        // --- C. VALIDASI UKURAN FILE (Max 10MB) --- [INI YANG TADI KURANG]
        $('input[type="file"]').on('change', function() {
            // Cek apakah ada file yang dipilih
            if (this.files && this.files[0]) {
                const file = this.files[0];
                const fileSize = file.size; // Ukuran dalam Bytes
                const maxSize = 10 * 1024 * 1024; // 10MB dalam Bytes
                
                // Cek Ukuran
                if (fileSize > maxSize) {
                    // Tampilkan Pesan Error
                    showCustomModal('File Terlalu Besar!', 'Maksimal ukuran file adalah <b>10MB</b>. <br>File kamu: ' + (fileSize / (1024*1024)).toFixed(2) + 'MB', false);
                    
                    // Reset Input File (Biar kosong lagi)
                    $(this).val(''); 
                }
            }
        });
    });

    // ============================================================
    // 2. FUNGSI GLOBAL (Helper)
    // ============================================================

    // --- A. Fungsi Modal Kustom ---
    function showCustomModal(title, message, isConfirmation) {
        const modalBackdrop = $('#customModal');
        const modalContent = $('#customModalContent');
        
        let buttons = isConfirmation 
            ? `<button class="btn btn-secondary btn-sm" id="modalCancel">Batal</button>
               <button class="btn btn-danger btn-sm" id="modalConfirm">Ya, Lanjutkan</button>`
            : `<button class="btn btn-primary btn-sm" id="modalOk">OK</button>`;

        modalContent.html(`
            <h5 class="fw-bold">${title}</h5>
            <p class="mt-2 mb-0">${message}</p>
            <div class="custom-modal-footer mt-3">${buttons}</div>
        `);

        modalBackdrop.addClass('active');

        // Animasi muncul modal
        if(typeof gsap !== 'undefined') {
            gsap.fromTo(modalContent, { y: -50, opacity: 0 }, { y: 0, opacity: 1, duration: 0.3, ease: "power2.out" });
        }

        // Event handler tutup modal
        modalContent.off('click', '#modalOk, #modalCancel').on('click', '#modalOk, #modalCancel', function() {
            modalBackdrop.removeClass('active');
        });
    }

    // --- B. Logout User ---
    function logoutUser() {
        showCustomModal('Konfirmasi Logout', 'Apakah Anda yakin ingin keluar?', true);
        
        $('#customModalContent').off('click', '#modalConfirm').on('click', '#modalConfirm', function() {
            $.get("<?= base_url('AdminArea/logout') ?>", function() { 
                window.location.href = "<?= base_url('AdminArea') ?>"; 
            });
        });
    }
    
    // --- C. Jam Sidebar ---
    function updateSidebarClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('id-ID', {
            hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
        });
        
        const timeEl = document.getElementById('sidebarTime');
        if(timeEl) timeEl.innerText = timeString.replace(/\./g, ':'); 
    }

    updateSidebarClock();
    setInterval(updateSidebarClock, 1000);

</script>
</body>
</html>
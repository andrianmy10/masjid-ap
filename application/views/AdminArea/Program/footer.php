<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

<script>
$(document).ready(function() {
    
    // ==========================================
    // 1. DATATABLES & MODAL
    // ==========================================
    var table = $('#programTable').DataTable({
        language: {
            search: "Cari:", 
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 data",
            paginate: { next: "›", previous: "‹" }
        }
    });

    var programModal = new bootstrap.Modal(document.getElementById('modalProgram'));

    // ==========================================
    // 2. TOMBOL TAMBAH PROGRAM
    // ==========================================
    $('#btnAddProgram').on('click', function() {
        $('#formProgram')[0].reset(); 
        $('#modalProgramLabel').text('Tambah Program');
        $('#prog_id').val(''); // Kosongkan ID
        programModal.show();
    });

    // ==========================================
    // 3. TOMBOL EDIT PROGRAM (Load Data)
    // ==========================================
    $('#programTable tbody').on('click', '.btnEdit', function() {
        $('#formProgram')[0].reset();
        $('#modalProgramLabel').text('Edit Program');

        var id = $(this).data('id');
        var url = "<?= base_url('AdminArea/getProgram/') ?>" + id;

        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json', 
            success: function(data) {
                if (data) {
                    // Isi form dengan data dari database
                    $('#prog_id').val(data.prog_id);
                    $('input[name="nama"]').val(data.nama); // Sesuaikan dengan input name="nama"
                    
                    // Isi textarea deskripsi (sesuaikan key json dari controller, misal: deskripsi atau deskripsi_program)
                    $('textarea[name="deskripsi_program"]').val(data.deskripsi || data.deskripsi_program); 
                    
                    programModal.show(); 
                } else {
                    showCustomModal('Error', 'Gagal mengambil data. (Data kosong)', false);
                }
            },
            error: function(xhr, status, error) {
                showCustomModal('Error', 'Gagal memuat data.', false);
            }
        });
    });

    // ==========================================
    // 4. SUBMIT FORM (SIMPAN / UPDATE)
    // ==========================================
    $('#formProgram').on('submit', function(e) {
        e.preventDefault(); 
        
        var formData = new FormData(this);
        var saveUrl = "<?= base_url('AdminArea/addEditPrograms') ?>"; // Pastikan nama method di controller benar

        $('#btnSimpanProgram').prop('disabled', true).text('Menyimpan...');

        $.ajax({
            url: saveUrl,
            type: 'POST',
            data: formData,
            dataType: 'json',
            contentType: false,
            processData: false, 
            
            success: function(res) {
                programModal.hide();
                if (res.status) {
                    showCustomModal('Sukses', res.message, false);
                    
                    // Reload halaman saat klik OK
                    $('#customModalContent').one('click', '#modalOk', function() {
                        location.reload();
                    });
                } else {
                    showCustomModal('Error', res.message || 'Gagal menyimpan data.', false);
                }
            },
            error: function() {
                showCustomModal('Error', 'Terjadi kesalahan sistem.', false);
            },
            complete: function() {
                $('#btnSimpanProgram').prop('disabled', false).text('Simpan');
            }
        });
    });

    // ==========================================
    // 5. TOMBOL DELETE
    // ==========================================
    $('#programTable tbody').on('click', '.btnDelete', function() {
        var id = $(this).data('id');
        // Ambil nama program dari kolom ke-2 tabel (index 1) untuk konfirmasi
        var namaProgram = $(this).closest('tr').find('td:eq(1)').text(); 

        showCustomModal('Konfirmasi Hapus', `Yakin ingin menghapus program: <strong>${namaProgram}</strong>?`, true);

        $('#customModalContent').one('click', '#modalConfirm', function() {
            $.post("<?= base_url('AdminArea/deleteProgram') ?>", { id: id }, function(res) {
                $('#customModal').removeClass('active');
                
                if (res.status) {
                    showCustomModal('Sukses', res.message, false);
                    $('#customModalContent').one('click', '#modalOk', function() {
                        location.reload();
                    });
                } else {
                    showCustomModal('Error', res.message || 'Gagal menghapus data.', false);
                }
            }, 'json').fail(function() {
                $('#customModal').removeClass('active');
                showCustomModal('Error', 'Gagal menghubungi server.', false);
            });
        });
    });

    // ==========================================
    // 6. ANIMASI & UI
    // ==========================================
    gsap.from(".page-header", { y: -30, opacity: 0, duration: 0.7, ease: "power2.out" });
    gsap.from(".card", { y: 30, opacity: 0, duration: 0.7, delay: 0.2, ease: "power2.out" });
    
    $('#modalProgram').on('shown.bs.modal', function () {
        gsap.fromTo(".modal-content", 
            { y: -50, opacity: 0 }, { y: 0, opacity: 1, duration: 0.4, ease: "power2.out" }
        );
    });

    $('#sidebarToggle').on('click', function(e) { e.stopPropagation(); $('body').addClass('sidebar-active'); });
    $('#sidebarOverlay').on('click', function() { $('body').removeClass('sidebar-active'); });
});

// ==========================================
// 7. FUNGSI GLOBAL (Helper)
// ==========================================
function showCustomModal(title, message, isConfirmation) {
    var modalBackdrop = $('#customModal');
    var modalContent = $('#customModalContent');
    
    var buttons = isConfirmation ? 
        `<button class="btn btn-secondary btn-sm" id="modalCancel">Batal</button>
         <button class="btn btn-danger btn-sm" id="modalConfirm">Ya, Lanjutkan</button>` : 
        `<button class="btn btn-primary btn-sm" id="modalOk">OK</button>`;

    modalContent.html(`<h5 class="fw-bold">${title}</h5><p class="mt-2 mb-0">${message}</p><div class="custom-modal-footer mt-3">${buttons}</div>`);
    modalBackdrop.addClass('active');

    // Reset Event Handler biar ga numpuk
    modalContent.off('click');
    modalContent.on('click', '#modalOk, #modalCancel', function() {
        modalBackdrop.removeClass('active');
    });
}

function logoutUser() {
    showCustomModal('Konfirmasi Logout', 'Apakah Anda yakin ingin keluar?', true);
    $('#customModalContent').off('click', '#modalConfirm').on('click', '#modalConfirm', function() {
        $.get("<?= base_url('AdminArea/logout') ?>", function() { window.location.href = "<?= base_url('login') ?>"; });
    });
}

function updateSidebarClock() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false });
    const timeEl = document.getElementById('sidebarTime');
    if(timeEl) timeEl.innerText = timeString.replace(/\./g, ':'); 
}
updateSidebarClock();
setInterval(updateSidebarClock, 1000);
</script>
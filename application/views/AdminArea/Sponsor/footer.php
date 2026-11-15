<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <script>
        $(document).ready(function() {
            
            // Inisialisasi DataTables
            var table = $('#sponsorTable').DataTable({
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    infoEmpty: "Menampilkan 0 data",
                    infoFiltered: "(difilter dari _MAX_ total data)",
                    paginate: {
                        next: "›",
                        previous: "‹"
                    }
                }
            });

            // Modal Sponsor
            var sponsorModal = new bootstrap.Modal(document.getElementById('modalSponsor'));

            // Tombol Tambah Sponsor
            $('#btnAddSponsor').on('click', function() {
                $('#formSponsor')[0].reset();
                $('#modalSponsorLabel').text('Tambah Mitra');
                $('#sponsor_id').val('');
                $('#old_logo').val('');
                sponsorModal.show();
            });

            // Tombol Edit Sponsor
            $('#sponsorTable tbody').on('click', '.btn-warning', function() {
                $('#formSponsor')[0].reset();
                $('#modalSponsorLabel').text('Edit Mitra');

                var id = $(this).data('id');
                var url = "<?= base_url('AdminArea/getSponsor/') ?>" + id;

                $.ajax({
                    url: url,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        if (data) {
                            $('#sponsor_id').val(data.sponsor_id);
                            $('input[name="nama"]').val(data.nama);
                            $('#old_logo').val(data.logo);
                            sponsorModal.show(); 
                        } else {
                            showCustomModal('Error', 'Gagal mengambil data. (Data kosong)', false);
                        }
                    },
                    error: function(xhr, status, error) {
                        showCustomModal('Error', 'Gagal memuat data. (Error: ' + error + ')', false);
                    }
                });
            });


            // Submit Form Sponsor
            $('#formSponsor').on('submit', function(e) {
                e.preventDefault();
                
                var formData = new FormData(this);
                var saveUrl = "<?= base_url('AdminArea/addEditSponsors') ?>";

                $('#btnSimpanSponsor').prop('disabled', true).text('Menyimpan...');

                $.ajax({
                    url: saveUrl,
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    contentType: false,
                    processData: false, 
                    
                    success: function(res) {
                        sponsorModal.hide();
                        
                        if (res.status) {
                            showCustomModal('Sukses', res.message, false);
                            $('#customModalContent').one('click', '#modalOk', function() {
                                location.reload();
                            });
                        } else {
                            showCustomModal('Error', res.message || 'Gagal menyimpan data.', false);
                        }
                    },
                    error: function() {
                        showCustomModal('Error', 'Gagal terhubung ke server. Coba lagi.', false);
                    },
                    complete: function() {
                        $('#btnSimpanSponsor').prop('disabled', false).text('Simpan');
                    }
                });
            });

            // Delete Sponsor Handler
            $('#sponsorTable tbody').on('click', '.btn-danger', function() {
                var id = $(this).data('id');
                var namaSponsor = $(this).closest('tr').find('td:eq(1)').text(); 

                showCustomModal('Konfirmasi Hapus', `Apakah Anda yakin ingin menghapus mitra: <strong>${namaSponsor}</strong>?`, true);

                $('#customModalContent').one('click', '#modalConfirm', function() {
                    $.post("<?= base_url('AdminArea/deleteSponsor') ?>", { id: id }, function(res) {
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
                        showCustomModal('Error', 'Terjadi error pada server.', false);
                    });
                });
            });

            // GSAP Animations (Biarkan apa adanya)
            gsap.from(".page-header", { y: -30, opacity: 0, duration: 0.7, ease: "power2.out" });
            gsap.from(".card", { y: 30, opacity: 0, duration: 0.7, delay: 0.2, ease: "power2.out" });
            
            $('#modalSponsor').on('shown.bs.modal', function () {
                gsap.fromTo(".modal-content", 
                    { y: -50, opacity: 0 },
                    { y: 0, opacity: 1, duration: 0.4, ease: "power2.out" }
                );
            });

            // Sidebar Responsive Toggle (Biarkan apa adanya)
            $('#sidebarToggle').on('click', function(e) {
                e.stopPropagation();
                $('body').addClass('sidebar-active');
            });
            $('#sidebarOverlay').on('click', function() {
                $('body').removeClass('sidebar-active');
            });
        });

        // --- Fungsi Modal Kustom & Logout (Biarkan apa adanya) ---
        
        function showCustomModal(title, message, isConfirmation) {
            var modalBackdrop = $('#customModal');
            var modalContent = $('#customModalContent');
            
            var buttons = '';
            if (isConfirmation) {
                buttons = `
                    <button class="btn btn-secondary btn-sm" id="modalCancel">Batal</button>
                    <button class="btn btn-danger btn-sm" id="modalConfirm">Ya, Lanjutkan</button>
                `;
            } else {
                buttons = `<button class="btn btn-primary btn-sm" id="modalOk">OK</button>`;
            }

            modalContent.html(`
                <h5 class="fw-bold">${title}</h5>
                <p class="mt-2 mb-0">${message}</p>
                <div class="custom-modal-footer mt-3">
                    ${buttons}
                </div>
            `);

            modalBackdrop.addClass('active');

            modalContent.off('click', '#modalOk');
            modalContent.off('click', '#modalCancel');
            modalContent.off('click', '#modalConfirm');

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
            
            // Format Jam dengan Detik (HH:MM:SS)
            const timeString = now.toLocaleTimeString('id-ID', {
                hour: '2-digit', 
                minute: '2-digit',
                second: '2-digit', // Pastikan ini ada biar detiknya muncul
                hour12: false
            });
            
            const timeEl = document.getElementById('sidebarTime');
            // Ganti titik jadi titik dua biar formatnya 14:55:30
            if(timeEl) timeEl.innerText = timeString.replace(/\./g, ':'); 
        }

        // Jalankan fungsi
        updateSidebarClock();
        setInterval(updateSidebarClock, 1000);
    </script>
</body>
</html>
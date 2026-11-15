
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <script>
        $(document).ready(function() {
            const table = $('#userTable').DataTable({
                ajax: '<?= base_url("AdminArea/getUsers") ?>', // URL untuk ambil data user
                columns: [
                    { data: 'no', orderable: false },
                    { data: 'nama' },
                    { data: 'username' },
                    { data: 'status', className: 'text-center' },
                    { data: 'aksi', orderable: false, className: 'text-center' }
                ],
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    infoEmpty: "Menampilkan 0 data",
                    infoFiltered: "(difilter dari _MAX_ total data)",
                    paginate: { next: "›", previous: "‹" }
                }
            });

            const userModal = new bootstrap.Modal(document.getElementById('modalUser'));

            // === Tombol Tambah User ===
            $('#btnAddUser').on('click', function() {
                $('#formUser')[0].reset();
                $('#modalUserLabel').text('Tambah User');
                $('#user_id').val('');
                userModal.show();
            });

            // === Tombol Edit User ===
            $('#userTable tbody').on('click', '.btn-warning', function() {
                let id = $(this).data('id');
                $.get('<?= base_url("AdminArea/getUser/") ?>' + id, function(data) {
                    $('#modalUserLabel').text('Edit User');
                    $('#user_id').val(data.usr_id);
                    $('input[name="nama"]').val(data.nama);
                    $('input[name="username"]').val(data.username);
                    $('input[name="password"]').val(''); // kosongkan password
                    $('select[name="status"]').val(data.aktif);
                    userModal.show();
                }, 'json').fail(function() {
                    showCustomModal('Error', 'Gagal mengambil data user.', false);
                });
            });

            // === Tombol Delete User ===
            $('#userTable tbody').on('click', '.btnDelete', function() {
                let userId = $(this).data('id');
                showCustomModal('Konfirmasi Hapus', 'Apakah Anda yakin ingin menghapus user ini?', true);

                // Listener tombol confirm
                $('#customModalContent').off('click', '#modalConfirm').on('click', '#modalConfirm', function() {
                    $.post("<?= base_url('AdminArea/deleteUser') ?>", { id: userId }, function(res) {
                        $('#customModal').removeClass('active'); // tutup modal
                        table.ajax.reload(); // reload tabel pakai AJAX
                        showCustomModal('Sukses', 'User berhasil dihapus.', false);
                    }).fail(function() {
                        showCustomModal('Error', 'Gagal menghapus user.', false);
                    });
                });
            });

            // === Submit Form Add/Edit User ===
            $('#formUser').on('submit', function(e) {
                e.preventDefault();
                const formData = $(this).serialize();
                $('#btnSimpan').prop('disabled', true).text('Menyimpan...');

                $.post("<?= base_url('AdminArea/addEditUsers') ?>", formData, function(res) {
                    userModal.hide();
                    table.ajax.reload(); // reload tabel pakai AJAX
                    showCustomModal('Sukses', 'Data user berhasil disimpan.', false);
                }).fail(function() {
                    showCustomModal('Error', 'Gagal menyimpan data.', false);
                }).always(function() {
                    $('#btnSimpan').prop('disabled', false).text('Simpan');
                });
            });

            // === Animasi GSAP ===
            gsap.from(".page-header", { y: -30, opacity: 0, duration: 0.7, ease: "power2.out" });
            gsap.from(".card", { y: 30, opacity: 0, duration: 0.7, delay: 0.2, ease: "power2.out" });
            $('#modalUser').on('shown.bs.modal', function() {
                gsap.fromTo(".modal-content", { y: -50, opacity: 0 }, { y: 0, opacity: 1, duration: 0.4, ease: "power2.out" });
            });

            // === Sidebar toggle ===
            $('#sidebarToggle').on('click', function(e){ e.stopPropagation(); $('body').toggleClass('sidebar-active'); });
            $('#sidebarOverlay').on('click', function(){ $('body').removeClass('sidebar-active'); });

        });

        // === Modal Kustom untuk Notifikasi/Confirm ===
        function showCustomModal(title, message, isConfirmation) {
            const modalBackdrop = $('#customModal');
            const modalContent = $('#customModalContent');
            let buttons = '';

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
                <div class="custom-modal-footer mt-3">${buttons}</div>
            `);

            modalBackdrop.addClass('active');

            // GSAP animasi muncul modal
            gsap.fromTo(modalContent, { y: -50, opacity: 0 }, { y: 0, opacity: 1, duration: 0.4, ease: "power2.out" });

            // Remove event listener sebelumnya
            modalContent.off('click', '#modalOk, #modalCancel, #modalConfirm');

            // Event tombol OK/Batal
            modalContent.on('click', '#modalOk, #modalCancel', function(){ modalBackdrop.removeClass('active'); });
        }

        // === Logout User ===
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

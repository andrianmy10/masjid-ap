<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {

    // ============================================================
    // 1. INISIALISASI DATATABLES
    // ============================================================
    const table = $('#artikelTable').DataTable({
        ajax: '<?= base_url("AdminArea/getArtikels") ?>',
        columns: [
            { data: 'no', orderable: false },
            { data: 'judul' },
            { data: 'deskripsi' },
            { data: 'foto', className: 'text-center' },
            { data: 'nama_program', className: 'text-center' },
            { data: 'count_view', className: 'text-center' },
            { data: 'ts', className: 'text-center' },
            { data: 'aksi', orderable: false, className: 'text-center' }
        ],
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            paginate: { next: "›", previous: "‹" }
        }
    });

    const artikelModal = new bootstrap.Modal(document.getElementById('modalArtikel'));
    const komentarModal = new bootstrap.Modal(document.getElementById('modalKomentar'));

    // ============================================================
    // 2. CKEDITOR & SELECT2
    // ============================================================
    let editorArtikel;
    ClassicEditor
        .create(document.querySelector('#deskripsi'))
        .then(editor => { editorArtikel = editor; })
        .catch(error => console.error(error));

    function initSelect2() {
        if (!$('#kategori').hasClass("select2-hidden-accessible")) {
            $('#kategori').select2({
                theme: 'bootstrap4', width: '100%', placeholder: 'Pilih kategori',
                tags: true, tokenSeparators: [','],
                ajax: {
                    url: '<?= base_url("AdminArea/getKategoris") ?>',
                    dataType: 'json', delay: 250,
                    data: function(params) { return { search: params.term }; },
                    processResults: function(data) {
                        return { results: $.map(data, function(item) { return { id: item.id, text: item.text }; }) };
                    },
                    cache: false
                }
            });
        }

        if (!$('#prog_id').hasClass("select2-hidden-accessible")) {
            $('#prog_id').select2({
                theme: 'bootstrap4',
                width: '100%',
                placeholder: 'Pilih Program',
                allowClear: true,
                dropdownParent: $('#modalArtikel')
            });
        }
    }
    initSelect2();

    function loadProgramOptions(selectedId = null) {
        $.get('<?= base_url("AdminArea/getProgramsList") ?>', function(data) {
            let options = '<option value="">-- Tidak Ada Program --</option>';
            data.forEach(function(prog) {
                let selected = (selectedId && prog.prog_id == selectedId) ? 'selected' : '';
                options += `<option value="${prog.prog_id}" ${selected}>${prog.nama}</option>`;
            });
            $('#prog_id').html(options).trigger('change');
        }, 'json');
    }
    
    loadProgramOptions();

    // ============================================================
    // LOGIC MULTIPLE UPLOAD NUMPUK (AKUMULASI GALERI)
    // ============================================================
    let galeriFiles = []; 

    $('#input_galeri').on('change', function(e) {
        let files = e.target.files;
        for (let i = 0; i < files.length; i++) {
            galeriFiles.push(files[i]); 
        }
        renderGaleriPreview();
        $(this).val(''); 
    });

    function renderGaleriPreview() {
        $('#preview_galeri').empty();
        galeriFiles.forEach((file, index) => {
            let badge = `
                <div class="badge bg-primary d-flex align-items-center gap-2 p-2 mb-1" style="font-size:0.85rem; border-radius:8px;">
                    <span class="text-truncate" style="max-width: 150px;" title="${file.name}">${file.name}</span>
                    <i class="bi bi-x-circle-fill text-white ms-1" style="cursor:pointer;" onclick="removeGaleriFile(${index})"></i>
                </div>
            `;
            $('#preview_galeri').append(badge);
        });
    }

    window.removeGaleriFile = function(index) {
        galeriFiles.splice(index, 1);
        renderGaleriPreview();
    }

    // ============================================================
    // 3. LOGIC ARTIKEL (TAMBAH / EDIT / HAPUS)
    // ============================================================
    
    $('#btnAddArtikel').on('click', function() {
        $('#formArtikel')[0].reset();
        $('#modalArtikelLabel').text('Tambah Artikel');
        $('#art_id').val('');
        editorArtikel.setData('');
        $('.deleted-media-input').remove();
        
        $('#kategori').val(null).trigger('change');
        $('#prog_id').val(null).trigger('change'); 
        
        $('#userfile').val('');
        galeriFiles = []; 
        renderGaleriPreview();

        // Sembunyikan preview lama saat nambah artikel baru
        $('#preview_header_lama').hide();
        $('#preview_galeri_lama').hide();

        artikelModal.show();
    });

    $('#artikelTable tbody').on('click', '.btnEdit', function() {
        let id = $(this).data('id');
        $.get('<?= base_url("AdminArea/getArtikel/") ?>' + id, function(data) {
            $('#modalArtikelLabel').text('Edit Artikel');
            $('#art_id').val(data.art_id);
            $('input[name="judul"]').val(data.judul);
            editorArtikel.setData(data.deskripsi);

            $('#userfile').val(''); 
            galeriFiles = []; 
            renderGaleriPreview();

            // PREVIEW GAMBAR HEADER LAMA
            if (data.foto) {
                $('#img_header_lama').attr('src', data.foto);
                $('#preview_header_lama').show();
            } else {
                $('#preview_header_lama').hide();
            }

            // PREVIEW GAMBAR GALERI KONTEN LAMA
            $('#container_galeri_lama').empty();
            $('.deleted-media-input').remove(); // Bersihkan sisa form hapus sebelumnya

            if (data.media && data.media.length > 0) {
                data.media.forEach(item => {
                    // Kita bungkus gambarnya biar ikon X bisa nempel di pojok
                    let imgHtml = `
                        <div class="position-relative d-inline-block old-media-item me-3 mb-2" id="old-media-${item.med_id}">
                            <img src="${item.url_media}" class="img-thumbnail" style="height: 80px; width: auto; border-radius: 6px; object-fit:cover;">
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" 
                                  style="cursor: pointer; font-size:12px;" onclick="removeOldMedia(${item.med_id})">
                                <i class="bi bi-x"></i>
                            </span>
                        </div>
                    `;
                    $('#container_galeri_lama').append(imgHtml);
                });
                $('#preview_galeri_lama').show();
            } else {
                $('#preview_galeri_lama').hide();
            }

            let selectedCatIds = JSON.parse(data.cat_id);
            $('#kategori').val(null).trigger('change');
            $.get('<?= base_url("AdminArea/getKategoris") ?>', function(allCategories){
                let newOptions = [];
                allCategories.forEach(cat => {
                    if(selectedCatIds.includes(cat.id)){
                        newOptions.push(new Option(cat.text, cat.id, true, true));
                    }
                });
                $('#kategori').append(newOptions).trigger('change');
            }, 'json');

            loadProgramOptions(data.prog_id);

            artikelModal.show();
        }, 'json');
    });

    $('#artikelTable tbody').on('click', '.btnDelete', function() {
        let artikelId = $(this).data('id');
        showCustomModal('Konfirmasi Hapus', 'Apakah Anda yakin ingin menghapus artikel ini?', true);
        $('#customModalContent').off('click', '#modalConfirm').on('click', '#modalConfirm', function() {
            $.post("<?= base_url('AdminArea/deleteArtikel') ?>", { id: artikelId }, function(res) {
                $('#customModal').removeClass('active');
                table.ajax.reload();
                showCustomModal('Sukses', 'Artikel berhasil dihapus.', false);
            });
        });
    });

    $('#formArtikel').on('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this); 
        
        let kategori = $('#kategori').val(); 
        formData.append('cat_id', JSON.stringify(kategori)); 
        
        let progId = $('#prog_id').val();
        formData.append('prog_id', progId);

        let deskripsiData = editorArtikel.getData();
        formData.set('deskripsi', deskripsiData);

        galeriFiles.forEach(file => {
            formData.append('foto_galeri[]', file);
        });

        $.ajax({
            url: '<?= base_url("AdminArea/addEditArtikel") ?>',
            method: 'POST',
            data: formData, 
            contentType: false, processData: false, dataType: 'json',
            beforeSend: function() { $('#btnSimpan').prop('disabled', true).text('Menyimpan...'); },
            success: function(res) {
                $('#btnSimpan').prop('disabled', false).text('Simpan');
                if(res.status){
                    $('#modalArtikel').modal('hide');
                    table.ajax.reload();
                    showCustomModal('Sukses', res.message, false);
                } else {
                    showCustomModal('Error', res.message, false);
                }
            },
            error: function() {
                $('#btnSimpan').prop('disabled', false).text('Simpan');
                showCustomModal('Error', 'Terjadi kesalahan sistem.', false);
            }
        });
    });

    // ============================================================
    // 4. LOGIC KOMENTAR (MANAGE COMMENT)
    // ============================================================
    $('#artikelTable tbody').on('click', '.btnKomentar', function() {
        let art_id = $(this).data('id');
        komentarModal.show(); 
        loadKomentar(art_id); 
    });

    function loadKomentar(art_id) {
        $('#listKomentarIsi').html('');
        $('#loadingKomentar').show();
        $('#emptyKomentar').hide();

        $.ajax({
            url: '<?= base_url("AdminArea/getCommentsByArtikel") ?>',
            type: 'POST',
            data: {art_id: art_id},
            dataType: 'json',
            success: function(response) {
                $('#loadingKomentar').hide();
                if (response.length === 0) {
                    $('#emptyKomentar').show();
                    return;
                }

                let html = '';
                $.each(response, function(i, item) {
                    html += `
                        <div class="list-group-item list-group-item-action py-3" id="com-item-${item.com_id}">
                            <div class="d-flex w-100 justify-content-between align-items-center mb-2">
                                <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-person-circle me-2"></i>${item.nama}</h6>
                                <small class="text-muted" style="font-size:0.8rem;">${item.ts}</small>
                            </div>
                            <p class="mb-2 text-dark" id="view-txt-${item.com_id}" style="font-size:0.95rem;">${item.komentar}</p>
                            <div class="edit-area mb-2" id="edit-area-${item.com_id}" style="display:none;">
                                <textarea class="form-control mb-2" id="input-edit-${item.com_id}" rows="3">${item.komentar}</textarea>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-sm btn-success btnSaveEdit" data-id="${item.com_id}"><i class="bi bi-check-lg"></i> Simpan</button>
                                    <button class="btn btn-sm btn-secondary btnCancelEdit" data-id="${item.com_id}">Batal</button>
                                </div>
                            </div>
                            <div class="btn-group btn-group-sm" id="btn-group-${item.com_id}">
                                <button class="btn btn-outline-warning btnEditCom" data-id="${item.com_id}"><i class="bi bi-pencil"></i> Edit</button>
                                <button class="btn btn-outline-danger btnDelCom" data-id="${item.com_id}"><i class="bi bi-trash"></i> Hapus</button>
                            </div>
                        </div>
                    `;
                });
                $('#listKomentarIsi').html(html);
            }
        });
    }

    $(document).on('click', '.btnDelCom', function() {
        let com_id = $(this).data('id');
        if(confirm('Yakin hapus komentar ini?')) { 
            $.ajax({
                url: '<?= base_url("AdminArea/deleteComment") ?>',
                type: 'POST',
                data: {com_id: com_id},
                success: function(res) {
                    $(`#com-item-${com_id}`).slideUp(300, function() { $(this).remove(); });
                }
            });
        }
    });

    $(document).on('click', '.btnEditCom', function() {
        let id = $(this).data('id');
        $(`#view-txt-${id}`).hide();
        $(`#btn-group-${id}`).hide();
        $(`#edit-area-${id}`).fadeIn();
    });

    $(document).on('click', '.btnCancelEdit', function() {
        let id = $(this).data('id');
        $(`#edit-area-${id}`).hide();
        $(`#view-txt-${id}`).fadeIn();
        $(`#btn-group-${id}`).fadeIn();
    });

    $(document).on('click', '.btnSaveEdit', function() {
        let id = $(this).data('id');
        let newVal = $(`#input-edit-${id}`).val();

        $.ajax({
            url: '<?= base_url("AdminArea/updateComment") ?>',
            type: 'POST',
            data: {com_id: id, komentar: newVal},
            success: function() {
                $(`#view-txt-${id}`).text(newVal);
                $(`#edit-area-${id}`).hide();
                $(`#view-txt-${id}`).fadeIn();
                $(`#btn-group-${id}`).fadeIn();
            }
        });
    });

    // ============================================================
    // 5. ANIMASI & UI UX LAINNYA
    // ============================================================
    gsap.from(".page-header", { y: -30, opacity: 0, duration: 0.7, ease: "power2.out" });
    gsap.from(".card", { y: 30, opacity: 0, duration: 0.7, delay: 0.2, ease: "power2.out" });
    
    $('#sidebarToggle').on('click', function(e){ e.stopPropagation(); $('body').toggleClass('sidebar-active'); });
    $('#sidebarOverlay').on('click', function(){ $('body').removeClass('sidebar-active'); });

});

// === Fungsi Helper ===
function showCustomModal(title, message, isConfirmation) {
    const modalBackdrop = $('#customModal');
    const modalContent = $('#customModalContent');
    let buttons = isConfirmation 
        ? `<button class="btn btn-secondary btn-sm" id="modalCancel">Batal</button><button class="btn btn-danger btn-sm" id="modalConfirm">Ya, Lanjutkan</button>`
        : `<button class="btn btn-primary btn-sm" id="modalOk">OK</button>`;

    modalContent.html(`<h5 class="fw-bold">${title}</h5><p class="mt-2 mb-0">${message}</p><div class="custom-modal-footer mt-3">${buttons}</div>`);
    modalBackdrop.addClass('active');
    gsap.fromTo(modalContent, { y: -50, opacity: 0 }, { y: 0, opacity: 1, duration: 0.4, ease: "power2.out" });

    modalContent.off('click').on('click', '#modalOk, #modalCancel', function(){ modalBackdrop.removeClass('active'); });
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

// Fungsi buat ngehapus foto lama dari UI dan ngasih tau Backend
window.removeOldMedia = function(med_id) {
    // 1. Hapus gambar dari tampilan UI
    $(`#old-media-${med_id}`).remove();
    
    // 2. Bikin input hidden di form biar ID gambarnya ikut ke-submit
    $('#formArtikel').append(`<input type="hidden" name="deleted_media[]" class="deleted-media-input" value="${med_id}">`);
    
    // 3. Kalau semua foto lama udah disilang (habis), sembunyikan kotak abunya
    if ($('.old-media-item').length === 0) {
        $('#preview_galeri_lama').hide();
    }
}
</script>
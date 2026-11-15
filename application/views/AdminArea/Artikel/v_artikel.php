

    <!-- Konten Utama -->
    <div class="content-wrapper">
        <div class="container-fluid">
            <!-- Header Halaman -->
            <div class="page-header d-flex flex-wrap justify-content-between align-items-center mb-4">
                <h2 class="page-title mb-2 mb-md-0">Manage Artikel</h2>
                <button class="btn btn-primary" id="btnAddArtikel">
                    <!-- Ganti ikon FontAwesome dengan Bootstrap Icons -->
                    <i class="bi bi-plus-lg me-1"></i> Tambah Artikel
                </button>
            </div>
            <?php if($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <!-- Card untuk Tabel -->
            <div class="card p-3 p-md-4">
              <div class="table-responsive">
                  <table id="artikelTable" class="table table-striped table-bordered" style="width:100%">
                      <thead>
                          <tr>
                              <th style="text-align:center;">No</th>
                              <th style="text-align:center;">Judul</th>
                              <th style="text-align:center;">Deskripsi</th>
                              <th style="text-align:center;">Link Foto</th>
                              <th style="text-align:center;">Program</th>
                              <th style="text-align:center;">Views</th>
                              <th style="text-align:center;">Dibuat</th>
                              <th style="text-align:center;">Aksi</th>
                          </tr>
                      </thead>
                  </table>
              </div>
          </div>
        </div>
    </div>

 <!-- Modal Tambah/Edit Artikel -->
<div class="modal fade" id="modalArtikel" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius:14px;">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Artikel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formArtikel" method="post">
                    <input type="hidden" name="art_id" id="art_id">

                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" class="form-control" name="judul" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" id="deskripsi" class="form-control"></textarea>
                    </div>
                    <!-- Bagian Foto Header -->
                    <div class="mb-3">
                        <label class="form-label">Upload Foto Header (Utama)</label>
                        
                        <!-- BARU: Preview Header Lama -->
                        <div id="preview_header_lama" class="mb-2 p-2 border rounded bg-light" style="display: none;">
                            <p class="mb-1 small text-muted fw-bold">Foto saat ini:</p>
                            <img src="" id="img_header_lama" class="img-thumbnail" style="max-height: 120px; border-radius: 8px;">
                        </div>

                        <input type="file" class="form-control" name="userfile" id="userfile"> 
                        <small class="form-text text-muted">Hanya .jpg, .jpeg, .png, .webp (Maks 5MB).</small>
                    </div>

                    <!-- Bagian Foto Konten -->
                    <div class="mb-3">
                        <label class="form-label">Upload Foto Konten (Galeri Carousel)</label>

                        <!-- BARU: Preview Galeri Lama -->
                        <div id="preview_galeri_lama" class="mb-2 p-2 border rounded bg-light" style="display: none;">
                            <p class="mb-1 small text-muted fw-bold">Galeri saat ini:</p>
                            <div id="container_galeri_lama" class="d-flex flex-wrap gap-2"></div>
                        </div>

                        <input type="file" class="form-control" id="input_galeri" multiple accept="image/*"> 
                        <small class="form-text text-muted">Pilih foto satu per satu. File akan ditambahkan ke daftar di bawah.</small>
                        
                        <!-- Preview untuk file BARU yang dipilih -->
                        <div id="preview_galeri" class="mt-2 d-flex flex-wrap gap-2"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori[]" id="kategori" class="form-control" multiple="multiple"></select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tautkan ke Program</label>
                        <select name="prog_id" id="prog_id" class="form-control">
                            <option value="">-- Tidak Ada Program --</option>
                        </select>
                        <small class="text-muted">Pilih program jika artikel ini adalah kegiatan dari program tersebut.</small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success w-100" form="formArtikel" id="btnSimpan">Simpan</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalKomentar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content" style="border-radius:14px;">
            <div class="modal-header bg-light">
                <h5 class="modal-title"><i class="bi bi-chat-dots-fill me-2"></i>Kelola Komentar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="loadingKomentar" class="text-center py-4" style="display:none;">
                    <div class="spinner-border text-primary" role="status"></div>
                </div>
                
                <div id="listKomentarContainer" style="max-height: 400px; overflow-y: auto; overflow-x: hidden;">
                    <div class="list-group" id="listKomentarIsi"></div>
                </div>
                
                <div id="emptyKomentar" class="text-center py-4 text-muted" style="display:none;">
                    <i class="bi bi-chat-square-x fs-1"></i>
                    <p>Belum ada komentar di artikel ini.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
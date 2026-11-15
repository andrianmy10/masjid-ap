

    <!-- Konten Utama -->
    <div class="content-wrapper">
        <div class="container-fluid">
            <!-- Header Halaman -->
            <div class="page-header d-flex flex-wrap justify-content-between align-items-center mb-4">
                <h2 class="page-title mb-2 mb-md-0">Manage Kategori</h2>
                <button class="btn btn-primary" id="btnAddKategori">
                    <!-- Ganti ikon FontAwesome dengan Bootstrap Icons -->
                    <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
                </button>
            </div>

            <!-- Card untuk Tabel -->
            <div class="card p-3 p-md-4">
              <div class="table-responsive">
                  <table id="kategoriTable" class="table table-striped table-bordered" style="width:100%">
                      <thead>
                          <tr>
                              <th style="text-align:center;">No</th>
                              <th style="text-align:center;">Nama</th>
                              <th style="text-align:center;">Waktu Dibuat</th>
                              <th style="text-align:center;">Aksi</th>
                          </tr>
                      </thead>
                  </table>
              </div>
          </div>
        </div>
    </div>

    <!-- Modal Tambah/Edit Kategori (dari Bootstrap) -->
    <div class="modal fade" id="modalKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:14px;">
            <div class="modal-header">
                <h5 class="modal-title" id="modalKategoriLabel">Tambah Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formKategori" method="post">
                    <input type="hidden" name="cat_id" id="cat_id">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control" name="nama" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success w-100" form="formKategori" id="btnSimpan">Simpan</button>
            </div>
        </div>
    </div>
</div>

    
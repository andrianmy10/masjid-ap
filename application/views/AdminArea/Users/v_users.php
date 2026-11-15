

    <!-- Konten Utama -->
    <div class="content-wrapper">
        <div class="container-fluid">
            <!-- Header Halaman -->
            <div class="page-header d-flex flex-wrap justify-content-between align-items-center mb-4">
                <h2 class="page-title mb-2 mb-md-0">Manage User</h2>
                <button class="btn btn-primary" id="btnAddUser">
                    <!-- Ganti ikon FontAwesome dengan Bootstrap Icons -->
                    <i class="bi bi-plus-lg me-1"></i> Tambah User
                </button>
            </div>

            <!-- Card untuk Tabel -->
            <div class="card p-3 p-md-4">
              <div class="table-responsive">
                  <table id="userTable" class="table table-striped table-bordered" style="width:100%">
                      <thead>
                          <tr>
                              <th style="text-align:center;">No</th>
                              <th style="text-align:center;">Nama</th>
                              <th style="text-align:center;">Username</th>
                              <th style="text-align:center;">Status</th>
                              <th style="text-align:center;">Aksi</th>
                          </tr>
                      </thead>
                  </table>
              </div>
          </div>
        </div>
    </div>

    <!-- Modal Tambah/Edit User (dari Bootstrap) -->
    <div class="modal fade" id="modalUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:14px;">
            <div class="modal-header">
                <h5 class="modal-title" id="modalUserLabel">Tambah User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formUser" method="post">
                    <input type="hidden" name="user_id" id="user_id">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="1">Aktif</option>
                            <option value="0">Non-Aktif</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success w-100" form="formUser" id="btnSimpan">Simpan</button>
            </div>
        </div>
    </div>
</div>

    
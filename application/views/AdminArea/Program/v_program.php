<div class="content-wrapper">
    <div class="container-fluid">
        <div class="page-header d-flex flex-wrap justify-content-between align-items-center mb-4">
            <h2 class="page-title mb-2 mb-md-0">Manage Program</h2>
            <button class="btn btn-primary" id="btnAddProgram">
                <i class="bi bi-plus-lg me-1"></i> 
                Tambah Program
            </button>
        </div>

        <div class="card p-3 p-md-4">
                <div class="table-responsive">
                    <table id="programTable" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th style="text-align:center;">No</th>
                                <th style="text-align:center;">Nama</th>
                                <th style="text-align:left;">Deskripsi</th>
                                <th style="text-align:center;">Dibuat</th>
                                <th style="text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                          <?php $no=1; foreach($programs as $u): ?>
                          <tr>
                              <td class="text-center"><?= $no++ ?></td>
                              <td><?= htmlspecialchars($u->nama) ?></td> 
                              <td><?= htmlspecialchars($u->deskripsi) ?></td>
                              <td class="text-center">
                                  <?= date('d-m-Y', strtotime($u->ts)) ?>
                              </td>
                              <td class="text-center">
                                  <button class="btn btn-sm btn-warning btnEdit" data-id="<?= $u->prog_id ?>">
                                      <i class="bi bi-pencil"></i>
                                  </button>
                                  <button class="btn btn-sm btn-danger btnDelete" data-id="<?= $u->prog_id ?>">
                                      <i class="bi bi-trash"></i>
                                  </button>
                              </td>
                          </tr>
                          <?php endforeach; ?>
                      </tbody>
                    </table>
                </div>
          </div>
    </div>
</div>

<div class="modal fade" id="modalProgram" tabindex="-1" aria-labelledby="modalProgramLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 14px;">
      <div class="modal-header">
        <h5 class="modal-title" id="modalProgramLabel">Tambah Program</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
      <form id="formProgram" enctype="multipart/form-data">
        <input type="hidden" name="prog_id" id="prog_id">
        <input type="hidden" name="old_icon" id="old_icon">

        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

        <div class="mb-3">
          <label class="form-label">Nama Program</label>
          <input type="text" class="form-control" name="nama" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Deskripsi Program</label>
            <textarea class="form-control" name="deskripsi_program" id="deskripsi_program" rows="4" required placeholder="Jelaskan detail program di sini..."></textarea>
        </div>

      </form>
    </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-success" form="formProgram" id="btnSimpanProgram">Simpan</button>
      </div>
    </div>
  </div>
</div>
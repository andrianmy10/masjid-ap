<div class="content-wrapper">
    <div class="container-fluid">
        <div class="page-header d-flex flex-wrap justify-content-between align-items-center mb-4">
            <h2 class="page-title mb-2 mb-md-0">Manage Mitra</h2>
            <button class="btn btn-primary" id="btnAddSponsor">
                <i class="bi bi-plus-lg me-1"></i> Tambah Mitra
            </button>
        </div>

        <div class="card p-3 p-md-4">
            <div class="table-responsive">
                <table id="sponsorTable" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th style="text-align:center;">No</th>
                            <th style="text-align:center;">Nama</th>
                            <th style="text-align:center;">Logo</th>
                            <th style="text-align:center;">Dibuat</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                      <?php $no=1; foreach($sponsors as $s): ?>
                      <tr>
                          <td class="text-center"><?= $no++ ?></td>
                          <td><?= htmlspecialchars($s->nama) ?></td>
                          <td class="text-center">
                              <?php if (!empty($s->logo)): ?>
                                  <img src="<?= base_url('uploads/logo/' . $s->logo) ?>" alt="logo" style="width: 80px; height: 40px; object-fit: contain;">
                              <?php else: ?>
                                  -
                              <?php endif; ?>
                          </td>
                          <td class="text-center">
                              <?= date('d-m-Y', strtotime($s->ts)) ?>
                          </td>
                          <td class="text-center">
                              <button class="btn btn-sm btn-warning btnEdit" data-id="<?= $s->sponsor_id ?>">
                                  <i class="bi bi-pencil"></i>
                              </button>
                              <button class="btn btn-sm btn-danger btnDelete" data-id="<?= $s->sponsor_id ?>">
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

<div class="modal fade" id="modalSponsor" tabindex="-1" aria-labelledby="modalSponsorLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 14px;">
      <div class="modal-header">
        <h5 class="modal-title" id="modalSponsorLabel">Tambah Mitra</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <form id="formSponsor" enctype="multipart/form-data">
          <input type="hidden" name="sponsor_id" id="sponsor_id">
          <input type="hidden" name="old_logo" id="old_logo">
          
          <div class="mb-3">
            <label class="form-label">Nama Mitra</label>
            <input type="text" class="form-control" name="nama" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Logo</label>
            <input type="file" class="form-control" name="logo" accept="image/png, image/jpeg, image/gif, image/svg+xml">
            <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah logo (saat edit).</small>
          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-success" form="formSponsor" id="btnSimpanSponsor">Simpan</button>
      </div>
    </div>
  </div>
</div>
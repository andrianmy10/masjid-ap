<div class="content-wrapper">
    <div class="container-fluid">
        
        <div class="d-flex justify-content-between align-items-center mb-4 page-header">
            <div>
                <h2 class="fw-bold text-dark m-0">Manage Website</h2>
                <p class="text-muted small m-0">Atur konten halaman depan website utama.</p>
            </div>
            <button type="button" onclick="$('#formWebsite').submit()" class="btn btn-primary fw-bold px-4">
                <i class="bi bi-save me-2"></i> Simpan Perubahan
            </button>
        </div>

        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success page-header"><?= $this->session->flashdata('success') ?></div>
        <?php endif; ?>
        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger page-header"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>

        <form id="formWebsite" action="<?= base_url('admin/website/customizeIdentitas') ?>" method="post" enctype="multipart/form-data">
            
            <div class="card shadow-sm border-0 mb-4 gsap-card">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="m-0 fw-bold text-dark"><i class="bi bi-window-desktop me-2"></i>Header & Hero Section</h6>
                </div>
                <div class="card-body">
                    <div class="row"> <div class="col-md-2 text-center border-end d-flex flex-column">
                            <label class="form-label fw-bold small text-muted">Logo Utama</label>
                            
                            <div class="img-preview-box mx-auto d-flex align-items-center justify-content-center mb-2" 
                                style="height: 100px; width: 100px; border-radius: 50%; background-color: #f8f9fa; border: 1px dashed #ccc;">
                                <img src="<?= base_url('assets/images/'.($website->logo_masjid ?? 'default.png')) ?>" 
                                    alt="Logo" style="max-height: 80px; max-width: 80px; object-fit: contain;">
                            </div>
                            
                            <input type="file" name="website_logo" class="form-control form-control-sm mt-auto">
                            <div class="form-text opacity-0" style="font-size: 10px;">Spacer</div> </div>

                        <div class="col-md-2 text-center border-end d-flex flex-column">
                            <label class="form-label fw-bold small text-muted">Icon Tab (Favicon)</label>
                            
                            <div class="img-preview-box mx-auto d-flex align-items-center justify-content-center bg-light mb-2" 
                                style="height: 100px; width: 100px; border-radius: 8px; border: 1px dashed #ccc;">
                                <img src="<?= base_url('assets/images/'.($website->website_icon ?? 'default.png')) ?>" 
                                    alt="Icon" style="max-height: 50px; max-width: 50px; object-fit: contain;">
                            </div>
                            
                            <input type="file" name="website_icon" class="form-control form-control-sm mt-auto">
                            <div class="form-text" style="font-size: 10px;">Format: .ico / .png</div>
                        </div>

                        <div class="col-md-5 px-4 d-flex flex-column justify-content-center">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Judul Besar (Hero Title)</label>
                                <input type="text" name="hero_title" class="form-control fw-bold" 
                                    value="<?= $website->nama_masjid ?>" placeholder="Contoh: MASJID ASIH PUTERA">
                            </div>
                            <div class="mb-0">
                                <label class="form-label fw-bold">Sub-Judul (Hero Subtitle)</label>
                                <textarea name="hero_subtitle" class="form-control" rows="2" placeholder="Deskripsi singkat di bawah judul"><?= $website->uraian_singkat ?></textarea>
                            </div>
                        </div>

                        <div class="col-md-3 text-center border-start d-flex flex-column">
                            <label class="form-label fw-bold small text-muted">Background Hero</label>
                            <div class="img-preview-box mb-2 d-flex align-items-center justify-content-center w-100" 
                                style="height: 100px; background-color: #f8f9fa; border: 1px dashed #ccc; overflow: hidden;">
                                <img src="<?= base_url('assets/images/'.($website->hero_img ?? 'default.jpg')) ?>" 
                                    alt="Hero BG" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <input type="file" name="hero_img" class="form-control form-control-sm mt-auto">
                            <div class="form-text opacity-0" style="font-size: 10px;">Spacer</div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="row">
                
                <div class="col-lg-6 mb-4">
                    <div class="card shadow-sm border-0 h-100 gsap-card">
                        <div class="card-header bg-white py-3 border-bottom border-primary border-3">
                            <h6 class="m-0 fw-bold text-primary"><i class="bi bi-building me-2"></i>Profil Masjid</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Tentang Masjid</label>
                                <textarea name="tentang_masjid" class="form-control" rows="6" required><?= $website->tentang_masjid ?></textarea>
                            </div>
                            <div class="mb-2">
                                <label class="form-label fw-bold">Foto Profil Masjid</label>
                                <div class="img-preview-box" style="height: 180px;">
                                    <img src="<?= base_url('assets/images/'.($website->foto_masjid ?? 'default.jpg')) ?>" alt="Foto Masjid">
                                </div>
                                <input type="file" name="foto_masjid" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="card shadow-sm border-0 h-100 gsap-card">
                        <div class="card-header bg-white py-3 border-bottom border-success border-3">
                            <h6 class="m-0 fw-bold text-success"><i class="bi bi-hand-thumbs-up me-2"></i>Mitra Utama / Program</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Mitra / Program</label>
                                <input type="text" name="nama_mitra" class="form-control" value="<?= $website->nama_mitra ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Tentang Mitra</label>
                                <textarea name="tentang_mitra" class="form-control" rows="4" required><?= $website->tentang_mitra ?></textarea>
                            </div>
                            <div class="mb-2">
                                <label class="form-label fw-bold">Foto Mitra</label>
                                <div class="img-preview-box" style="height: 140px;">
                                    <img src="<?= base_url('assets/images/'.($website->foto_mitra ?? 'default.jpg')) ?>" alt="Foto Mitra">
                                </div>
                                <input type="file" name="foto_mitra" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 mb-4 gsap-card">
                    <div class="card-header bg-white py-3 border-bottom border-dark border-3">
                        <h6 class="m-0 fw-bold text-dark"><i class="bi bi-info-circle me-2"></i>Footer, Kontak & Sosmed</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            
                            <div class="col-md-4 mb-3 border-end">
                                <label class="form-label fw-bold">Deskripsi Ringkas (Footer)</label>
                                <textarea name="footer_desc" class="form-control" rows="4" placeholder="Teks yang muncul di kiri bawah footer..."><?= $website->footer_desc ?></textarea>
                                <small class="text-muted">Disarankan max 150 karakter.</small>
                            </div>

                            <div class="col-md-4 mb-3 px-md-4 border-end">
                                <label class="form-label fw-bold text-primary">Kontak Kami</label>
                                
                                <div class="input-group mb-2">
                                    <span class="input-group-text"><i class="bi bi-globe"></i></span>
                                    <input type="text" name="website_yayasan" class="form-control" placeholder="Website Yayasan" value="<?= $website->url_web_utama ?>">
                                </div>
                                
                                <div class="input-group mb-2">
                                    <span class="input-group-text"><i class="bi bi-whatsapp"></i></span>
                                    <input type="text" name="no_telepon" class="form-control" placeholder="08xx-xxxx-xxxx" value="<?= $website->no_telp ?>">
                                </div>

                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                    <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat Lengkap"><?= $website->alamat ?></textarea>
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold text-danger">Sosial Media Kami</label>
                                
                                <label class="small text-muted mb-1">Link Facebook</label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text bg-primary text-white"><i class="bi bi-facebook"></i></span>
                                    <input type="text" name="link_facebook" class="form-control" placeholder="https://facebook.com/..." value="<?= $website->url_fb ?>">
                                </div>

                                <label class="small text-muted mb-1">Link Instagram</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background: #E1306C; color: white;"><i class="bi bi-instagram"></i></span>
                                    <input type="text" name="link_instagram" class="form-control" placeholder="https://instagram.com/..." value="<?= $website->url_ig ?>">
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div> <div class="d-block d-md-none mb-5">
                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold">Simpan Perubahan</button>
            </div>

        </form>
    </div>
</div>
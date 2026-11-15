<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $program->nama ?> - <?= $identitas->nama_masjid ?></title> <link rel="icon" type="image/x-icon" href="<?= base_url("assets/images/".$identitas->website_icon); ?>">
    <link rel="icon" type="image/x-icon" href="<?= base_url("assets/images/".$identitas->website_icon); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        /* --- COPY CSS DARI LANDING PAGE SEBELUMNYA --- */
        :root {
            --primary-color: #008695;
            --secondary-color: #44a9b4;
            --dark-color: #008695;
            --light-color: #F1F8E9;
            --text-dark: #333;
            --text-light: #fff;
            --success-bg: #e6ffed;
            --font-poppins: 'Poppins', sans-serif;
            --text-muted: #6c757d;
            --border-radius-md: 0.5rem;
        }

        body {
            font-family: var(--font-poppins);
            background-color: var(--light-color);
            color: var(--text-dark);
            padding-top: 85px; /* Space for fixed navbar */
        }

        /* --- Navbar Style (Sama) --- */
        .navbar { background-color: var(--primary-color); box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .navbar-brand img { height: 65px; }
        .nav-link { color: rgba(255, 255, 255, 0.8) !important; font-weight: 600; margin: 0 10px; transition: color 0.3s; position: relative; padding-bottom: 8px; }
        .nav-link::after { content: ''; position: absolute; bottom: 0; left: 50%; transform: translateX(-50%); width: 0; height: 2px; background-color: var(--text-light); transition: width 0.3s ease-in-out; }
        .nav-link:hover, .nav-link.active { color: var(--text-light) !important; }
        .nav-link.active::after, .nav-link:hover::after { width: 50%; }

        /* --- NEW HERO SECTION STYLE (KHUSUS PROGRAM) --- */
        .program-hero {
            /* Background dinamis nanti di-inject via PHP inline style */
            background-size: cover;
            background-position: center;
            position: relative;
            padding: 100px 0; /* Tinggi area hero */
            color: white;
            margin-bottom: 3rem;
        }
        /* Overlay gelap biar teks kebaca */
        .program-hero::before {
            content: "";
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(90deg, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.6) 60%, rgba(0,0,0,0.3) 100%);
        }
        .program-hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px; /* Batasi lebar teks biar ga bablas ke kanan */
        }
        .program-title {
            font-weight: 700;
            font-size: 3rem;
            margin-bottom: 1rem;
            text-transform: uppercase;
            line-height: 1.2;
        }
        .program-desc {
            font-size: 1.1rem;
            opacity: 0.9;
            line-height: 1.6;
        }

        /* --- Card Style (Sama seperti fix sebelumnya) --- */
        .article-card { border: none; border-radius: var(--border-radius-md); box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); transition: all 0.3s ease-in-out; height: 100%; display: flex; flex-direction: column; }
        .article-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12); }
        .article-img-fix { width: 100%; height: 200px; object-fit: cover; border-radius: var(--border-radius-md) var(--border-radius-md) 0 0; }
        .article-card .card-body { flex-grow: 1; display: flex; flex-direction: column; }
        .article-card .card-title a { text-decoration: none; color: var(--text-dark); font-weight: 600; transition: color 0.3s; }
        .article-card .card-title a:hover { color: var(--primary-color); }
        .article-card .card-meta { font-size: 0.85rem; color: var(--text-muted); }
        .article-card .excerpt { font-size: 0.95rem; flex-grow: 1; }
        .article-card .read-more { text-decoration: none; font-weight: 600; color: var(--secondary-color); margin-top: auto; }
        .article-card .read-more:hover { color: var(--primary-color); }

        /* --- Footer Style (Sama) --- */
        #footer { background-color: var(--dark-color); color: var(--text-light); padding: 60px 0; }
        #footer h5 { color: var(--text-light); margin-bottom: 20px; font-weight: 600; }
        #footer p, #footer a { color: rgba(255, 255, 255, 0.8); text-decoration: none; }
        .social-link { display: inline-flex; align-items: center; justify-content: center; width: 45px; height: 45px; background-color: rgba(255, 255, 255, 0.1); border-radius: 50%; color: #fff; font-size: 1.5rem; transition: all 0.3s ease; text-decoration: none; }
        .social-link:hover { background-color: #fff; color: var(--primary-color); transform: translateY(-3px); }

        /* Responsive Hero Text */
        @media (max-width: 768px) {
            .program-title { font-size: 2rem; }
            .program-hero { padding: 60px 0; }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url(); ?>">
                <img src="<?= base_url("assets/images/". $identitas->logo_masjid) ?>" alt="Logo Masjid">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url(); ?>"><i class="bi bi-house-fill"></i></a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('#about'); ?>">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link active" href="<?= base_url('#features'); ?>">Program</a></li> <li class="nav-item"><a class="nav-link" href="<?= base_url('#article'); ?>">Artikel</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('#footer'); ?>">Kontak Kami</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="program-hero">
        <div class="container">
            <div class="program-hero-content">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>" class="text-white text-decoration-none opacity-75">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('#features') ?>" class="text-white text-decoration-none opacity-75">Program</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page"><?= $program->nama ?></li>
                    </ol>
                </nav>

                <h1 class="program-title"><?= $program->nama ?></h1>
                
                <div class="program-desc">
                    <?= $program->deskripsi ?>
                </div>
            </div>
        </div>
    </header>

    <main>
        <section class="pb-5">
            <div class="container">
                
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
                    <h3 class="fw-bold text-dark m-0" style="color: var(--primary-color);">
                        <i class="bi bi-journal-text me-2"></i>Artikel Terkait
                    </h3>
                    <span class="text-muted small">
                        <?php if(!empty($artikel_by_program)): ?>
                            Menampilkan <?= count($artikel_by_program) ?> Artikel
                        <?php else: ?>
                            0 Artikel
                        <?php endif; ?>
                    </span>
                </div>

                <div class="row g-4">
                    
                    <?php if (!empty($artikel_by_program)) : ?>
                        
                        <?php foreach ($artikel_by_program as $a) : ?>
                            <div class="col-md-3 col-sm-6">
                                <div class="card article-card h-100 shadow-sm">
                                    
                                    <div class="img-wrapper">
                                        <img src="<?= $a->foto; ?>" 
                                             class="card-img-top article-img-fix" 
                                             alt="<?= $a->judul ?>">
                                    </div>
                                    
                                    <div class="card-body d-flex flex-column">
                                        <div class="card-meta mb-2">
                                            <span>
                                                <i class="bi bi-calendar3"></i> 
                                                <?= date('d M Y', strtotime($a->ts)) ?>
                                            </span>
                                        </div>

                                        <h5 class="card-title">
                                            <a href="<?= base_url('CompanyProfile/detailartikel/' . $a->art_id) ?>">
                                                <?= character_limiter($a->judul, 50) ?>
                                            </a>
                                        </h5>
                                        
                                        <p class="card-text excerpt text-secondary">
                                            <?= character_limiter(strip_tags($a->deskripsi), 90) ?>
                                        </p>
                                        
                                        <a href="<?= base_url('CompanyProfile/detailartikel/' . $a->art_id) ?>" class="read-more mt-auto">
                                            Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>

                    <?php else : ?>

                        <div class="col-12 text-center py-5">
                            <div class="alert alert-light border-0" role="alert">
                                <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                                <h5 class="text-muted">Belum ada artikel untuk program ini.</h5>
                                <p class="text-muted small">Silakan cek kembali nanti atau lihat program lainnya.</p>
                                <a href="<?= base_url() ?>" class="btn btn-outline-success mt-2">Kembali ke Beranda</a>
                            </div>
                        </div>

                    <?php endif; ?>

                </div>

                <div class="d-flex justify-content-center mt-5">
                    <?= $pagination_links; ?>
                </div>

            </div>
        </section>
    </main>

    <footer id="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <h5 class="text-white">Tentang <?= $identitas->nama_masjid; ?></h5>
                    <p><?= $identitas->footer_desc; ?></p>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <h5 class="text-white">Kontak Kami</h5>
                    <p><a href="#" target="_blank"><i class="bi bi-globe me-2"></i><?= $identitas->url_web_utama; ?></a></p>
                    <p><i class="bi bi-telephone-fill me-2"></i><?= $identitas->no_telp; ?></p>
                    <p><i class="bi bi-geo-alt-fill me-2"></i><?= $identitas->alamat; ?></p>
                </div>
                <div class="col-lg-4 col-md-12">
                    <h5 class="text-white mb-3">Sosial Media Kami</h5>
                    <div class="d-flex gap-3 align-items-center">
                        <?php if(!empty($identitas->url_fb)): ?>
                            <a href="<?= $identitas->url_fb; ?>" target="_blank" class="social-link" title="Facebook"><i class="bi bi-facebook"></i></a>
                        <?php endif; ?>
                        <?php if(!empty($identitas->url_ig)): ?>
                            <a href="<?= $identitas->url_ig; ?>" target="_blank" class="social-link" title="Instagram"><i class="bi bi-instagram"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <hr class="my-4" style="border-color: rgba(255,255,255,0.2);">
            <div class="text-center py-3 border-top border-secondary mt-4">
                <p class="mb-0 text-white">
                    &copy; <?= date('Y'); ?> <strong><?= $identitas->nama_masjid; ?></strong>. All Rights Reserved.
                </p>
                <small class="text-white-50">
                    Developed with <i class="bi bi-heart-fill text-danger" style="font-size: 10px;"></i> by 
                    <a href="https://www.linkedin.com/in/andrian-maulana-b62328193/" target="_blank" class="text-decoration-none text-white fw-bold">
                        AMY
                    </a>
                </small>
                
            </div>
            
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
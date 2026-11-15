<body>
    <!-- Splash Screen -->
    <div id="splash-screen">
        <div class="splash-content text-center">
             <h1 id="splash-logo-text" class="display-1"><?= $identitas->nama_masjid ?></h1>
             <p id="splash-subtitle" class="fs-4">ٱلسَّلَامُ عَلَيْكُمْ وَرَحْمَةُ ٱللَّٰهِ وَبَرَكَاتُهُ</p>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
           <a class="navbar-brand" href="#hero">
                <img src="<?= base_url('assets/images/' . $identitas->logo_masjid ); ?>" 
                    alt="MasjidLogo" 
                    onerror="this.onerror=null; this.src='https://placehold.co/150x40/FFFFFF/2E7D32?text=Masjid';">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#hero" title="Home"><i class="bi bi-house-fill fs-5"></i></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Program</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#articles">Artikel</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#footer">Kontak Kami</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <!-- Hero Section -->
        <section id="hero" style="background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), 
    url('<?= base_url('assets/images/' . $identitas->hero_img); ?>') no-repeat center center/cover;">
    
    <div class="container hero-container">
        
        <div class="hero-text">
            <h1 class="display-3"><?= strtoupper($identitas->nama_masjid); ?></h1>
            <p class="lead"><?= $identitas->uraian_singkat; ?></p>
        </div>

        <div class="highlight-card-container">
            
            <?php if (!empty($highlight) && is_object($highlight)) : ?>
                
                <div class="highlight-card">
                    <img src="<?= $highlight->foto ?>" alt="<?= $highlight->judul; ?>">
                    
                    <h5><?= $highlight->judul; ?></h5>
                    
                    <p><?= substr(strip_tags($highlight->deskripsi), 0, 100); ?>...</p>
                    
                    <a href="<?= base_url('CompanyProfile/detailartikel/' . $highlight->art_id) ?>">
                        Lihat Selengkapnya <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

            <?php else : ?>

                <div class="highlight-card text-center">
                    <img src="<?= base_url('assets/images/' . $identitas->logo_masjid); ?>" 
                         alt="Logo Masjid" 
                         style="width: 80px; height: 80px; object-fit: contain; margin: 20px auto;">
                    
                    <h5>Selamat Datang</h5>
                    <p>Terima kasih telah mengunjungi website resmi kami. Silakan jelajahi profil dan program kami.</p>
                    
                    <a href="#features">Lihat Program <i class="bi bi-arrow-down"></i></a>
                </div>

            <?php endif; ?>
            
        </div>
    </div>
</section>
        <!-- Sponsor Section -->
        <section id="sponsor" class="py-5">
            <div class="container text-center">
                <h2 class="section-title">Mitra Kerja</h2>
                <div class="row justify-content-center g-4">
                    <?php foreach ($sponsor as $i): ?>
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded" style="background:#c9e3e3;">
                                <img src="<?= base_url('uploads/logo/'.$i->logo); ?>"
                                    class="img-fluid d-block mx-auto"
                                    style="max-height:70px;" alt="">
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="section">
            <div class="container">
                <h2 class="section-title">Tentang Kami</h2>
                <div class="row align-items-center">
                    <div class="col-lg-6 about-img">
                        <img src="<?= base_url("assets/images/". $identitas->foto_masjid ); ?>" class="img-fluid" alt="Masjid">
                    </div>
                    <div class="col-lg-6 about-text">
                        <h3><?= $identitas->nama_masjid; ?></h3>
                        <p><?= $identitas->tentang_masjid; ?></p>
                    </div>
                </div>
                <br/>
                <br/>
                <div class="row align-items-center">
                    <div class="col-lg-6 about-text">
                        <h3><?= $identitas->nama_mitra; ?></h3>
                        <p><?= $identitas->tentang_mitra; ?></p>
                        <a href="<?= base_url('donasi'); ?>" class="btn-wafi-donasi">
                            <i class="bi bi-heart-fill"></i> Donasi Sekarang
                        </a>
                    </div>
                    <div class="col-lg-6 about-img">
                        <img src="<?= base_url("assets/images/". $identitas->foto_mitra); ?>" class="img-fluid" alt="Masjid Asih Putera">
                    </div>
                </div>
            </div>
        </section>

        <!-- Features/Programs Section -->
        <section id="features" class="section">
            <div class="container">
                <h2 class="section-title">Program Unggulan</h2>
                <div class="row g-4 justify-content-center">
                    <div class="col-lg-10">
                        <div class="program-box">
                            <h3>Masjid Asih Putera</h3>
                            <ul class="program-list" style="list-style-type: none; padding-left: 0;">
                                <?php foreach ($program as $p) : ?>
                                    <li class="mb-2"> <a href="<?= base_url('program/detail/' . $p->prog_id); ?>" class="text-decoration-none text-dark d-flex align-items-center icon-link-hover">
                                            
                                            <i class="bi bi-arrow-right-circle-fill me-2" style="color:#008695;"></i>
                                            
                                            <?= $p->nama; ?> </a>

                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Articles Section -->
        <section id="articles" class="section">
            <div class="container">
                <h2 class="section-title">Artikel</h2>
                <div class="swiper articles-slider">
                    <div class="swiper-wrapper">
                        <?php foreach ($latest_articles as $a): ?>
                            <div class="swiper-slide">
                                <div class="card article-card">

                                    <div class="article-img-containernya">
                                        <img src="<?= $a->foto ?>" style="
                                            width: 100%;
                                            height: 100%;
                                            object-fit: cover;
                                            display: block;
                                        ">
                                    </div>

                                    <div class="card-body">
                                        <div>
                                            <p class="card-date">
                                                <?= date('F d, Y', strtotime($a->ts)); ?>
                                            </p>

                                            <h5 class="card-title-body">
                                                <?= character_limiter(strip_tags($a->judul), 60); ?>
                                            </h5>

                                            <p class="card-text">
                                                <?= character_limiter(strip_tags($a->deskripsi), 120); ?>
                                            </p>
                                        </div>

                                        <a href="<?= base_url('CompanyProfile/detailartikel/' . $a->art_id) ?>" 
                                        class="read-more">
                                        Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                                        </a>
                                    </div>

                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
                 <div class="text-center mt-5">
                    <a href="<?= base_url("artikel/list")?>" class="btn-view-all">Lihat Semua Artikel <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </section>
    </main>
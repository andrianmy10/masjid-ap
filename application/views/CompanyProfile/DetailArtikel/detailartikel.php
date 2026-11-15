<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url(); ?>">
                <img src="<?= base_url("assets/images/". $identitas->logo_masjid) ?>"alt="Logo Masjid Asih Putera">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url(); ?>" title="Home"><i class="bi bi-house-fill fs-5"></i></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('#about'); ?>">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('#features'); ?>">Program</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="<?= base_url('#article'); ?>">Artikel</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('#footer'); ?>">Kontak Kami</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="article-header">
        <section class="section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <article class="article-content">
                            <?php 
                                $link_foto = $artikel->foto;
                                // DETEKSI VIDEO DRIVE
                                $is_video = (strpos($link_foto, '/preview') !== false);
                            ?>

                            <?php if ($is_video): ?>
                                <!-- VIDEO -->
                                <iframe 
                                    src="<?= $link_foto ?>" 
                                    class="img-fluid main-article-video"
                                    style="width: 100%; height: 420px; border: none; border-radius: 10px;"
                                    allow="autoplay; encrypted-media"
                                    allowfullscreen>
                                </iframe>

                            <?php else: ?>
                                <!-- GAMBAR -->
                                <img 
                                    src="<?= $link_foto ?>" 
                                    alt="<?= $artikel->judul ?>" 
                                    class="img-fluid main-article-image"
                                    style="border-radius: 10px;"
                                    onerror="this.onerror=null; this.src='https://placehold.co/1000x500/008695/FFFFFF?text=Gambar+Sedang+Diproses...'; setTimeout(() => { this.src='<?= $link_foto ?>?t=' + new Date().getTime(); }, 3000);"
                                >
                            <?php endif; ?>

                            <h1 class="article-title mt-3"><?= $artikel->judul ?></h1>

                            <div class="article-meta">
                                <span><?= date('d M Y', strtotime($artikel->ts)) ?></span> | 
                                <span><i class="bi bi-eye"></i> <?= $artikel->count_view ?> Dilihat</span>
                            </div>

                            <div class="article-body mt-3">
                                <?= $artikel->deskripsi ?>
                            </div>

                            <!-- BARU: Carousel Galeri Foto Konten -->
                            <?php if(!empty($foto_galeri)): ?>
                            <div class="mt-5 border-top pt-4">
                                <h5 class="fw-bold mb-3" style="color: var(--dark-color);"><i class="bi bi-images me-2"></i>Dokumentasi Kegiatan</h5>
                                <div class="swiper galeri-swiper">
                                    <div class="swiper-wrapper">
                                        <?php foreach($foto_galeri as $fg): ?>
                                            <!-- swiper-slide: Kotak gambar yang digeser. data-fancybox buat fitur Zoom -->
                                            <div class="swiper-slide">
                                                <a href="<?= $fg->url_media ?>" data-fancybox="galeri-artikel" data-caption="<?= $artikel->judul ?>">
                                                    <img src="<?= $fg->url_media ?>" alt="Dokumentasi" 
     onerror="this.onerror=null; this.src='https://placehold.co/300x200/008695/FFFFFF?text=Loading...'; setTimeout(() => { this.src='<?= $fg->url_media ?>?t=' + new Date().getTime(); }, 3000);">
                                                </a>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <!-- Titik navigasi -->
                                    <div class="swiper-pagination"></div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </article>

                        <section class="article-comments mt-5">
                            <h3 class="mb-4">Tinggalkan Komentar</h3>

                            <div class="comment-form mb-5 p-4 border rounded">
                                <form action="<?= base_url('CompanyProfile/submitKomentar') ?>" method="POST">
                                    <input type="hidden" name="art_id" value="<?= $artikel->art_id ?>">
                                    <div class="mb-3">
                                        <label for="commenterName" class="form-label">Nama Anda</label>
                                        <input type="text" class="form-control" id="commenterName" name="name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="commentText" class="form-label">Komentar</label>
                                        <textarea class="form-control" id="commentText" name="comment" rows="4" required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Kirim Komentar</button>
                                </form>
                            </div>

                            <div class="comment-list-container">
                                
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h4 class="mb-0" id="comment-count-display">
                                        <?= $jumlah_komentar ?> Komentar
                                    </h4>
                                </div>
                                
                                <div class="comment-list" id="comments-wrapper">
                                    
                                    <?php foreach ($komentar as $c): ?>
                                    <div class="comment-item d-flex mb-4 p-3 border-bottom">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white"
                                                style="width: 40px; height: 40px; font-weight: bold; font-size: 0.9em;">
                                                <?= strtoupper(substr($c->nama, 0, 2)) ?>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mt-0 mb-1">
                                                <?= $c->nama ?>
                                                <small class="text-muted ms-2" style="font-size: 0.8em;">
                                                    <?= date('d M Y, H:i', strtotime($c->ts)) ?> WIB
                                                </small>
                                            </h6>
                                            <p class="mb-0"><?= $c->komentar ?></p>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                    
                                </div>
                                
                                </div>
                                <br/>
                                <br/>
                        </section>
                        </div>

                    <div class="col-lg-4">
                        <aside class="sidebar">
                            <div class="sidebar-widget">
                                <h3 class="sidebar-title">Artikel Lainnya</h3>
                                <div class="latest-posts">
                                    <?php foreach ($most_viewed as $mv) : ?>
                                        <div class="latest-post-item">
                                            <img src="<?= $mv->foto ?>" alt="<?= $mv->judul ?>">
                                            <h6>
                                                <a href="<?= base_url('CompanyProfile/detailartikel/' . $mv->art_id) ?>">
                                                    <?= $mv->judul ?>
                                                </a>
                                            </h6>
                                        </div>
                                    <?php endforeach; ?>

                                </div>
                            </div>
                            <div class="sidebar-widget">
                                <h3 class="sidebar-title">Tags</h3>
                                <div class="tags-widget">
                                    <?php if (!empty($artikel->categories)): ?>
                                        <?php foreach ($artikel->categories as $cat): ?>
                                            <a href="#" class="tag">
                                                <?= htmlspecialchars($cat->nama) ?>
                                            </a>
                                        <?php endforeach; ?>
                                        <hr/>
                                        <a href="<?= base_url('CompanyProfile/detailprogram/'. $program->prog_id) ?>" class="tag"> Program : <?= $program->nama; ?>  </a>
                                    <?php else: ?>
                                        <span>Tidak ada tag</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </aside>
                    </div>
                </div>
            </div>
        </section>
    </main>
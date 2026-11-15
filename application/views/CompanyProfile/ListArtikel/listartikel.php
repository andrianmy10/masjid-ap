<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link rel="icon" type="image/x-icon" href="<?= base_url("assets/images/".$identitas->website_icon); ?>">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Swiper's CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <style>
        :root {
            --primary-color: #008695; /* Leaf Green / Dark Teal */
            --secondary-color: #44a9b4; /* Lighter Green / Akses */
            --dark-color: #008695; /* Darker Green */
            --light-color: #F1F8E9; /* Very Light Green/Off-white */
            --text-dark: #333;
            --text-light: #fff;
            --success-bg: #e6ffed; 
            --dark-bg: #343a40; 
            --font-poppins: 'Poppins', sans-serif;
            --text-muted: #6c757d; 
            --border-radius-md: 0.5rem; /* Rounded corner konsisten */
        }

        body {
            font-family: var(--font-poppins);
            background-color: var(--light-color);
            color: var(--text-dark);
            padding-top: 85px;
        }

        /* ----------------------------------------------------------- */
        /* --- NAVIGATION --- */
        /* ----------------------------------------------------------- */
        .navbar {
            background-color: var(--primary-color);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand img {
            height: 65px;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 600;
            margin: 0 10px;
            transition: color 0.3s;
            position: relative;
            padding-bottom: 8px;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background-color: var(--text-light);
            transition: width 0.3s ease-in-out;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--text-light) !important;
        }

        .nav-link.active::after,
        .nav-link:hover::after {
            width: 50%;
        }

        /* ----------------------------------------------------------- */
        /* --- CAROUSEL HERO SECTION --- */
        /* ----------------------------------------------------------- */
        .carousel-item {
            position: relative;
        }
        .carousel-item img {
            width: 100%;
            height: 450px;
            object-fit: cover;
            filter: brightness(0.65);
        }
        .carousel-caption-custom {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            /* Latar belakang gradien agar teks lebih jelas di kiri */
            background: linear-gradient(90deg, rgba(0, 0, 0, 0.7) 0%, rgba(0, 0, 0, 0.5) 50%, rgba(0, 0, 0, 0) 100%);
            display: flex;
            align-items: center;
            justify-content: flex-start;
            text-align: left;
            padding: 0 10%;
        }
        .caption-content {
            color: white;
            max-width: 650px;
            z-index: 10;
        }
        .caption-content .title {
            font-weight: 700;
            font-size: 2.5rem;
        }
        .caption-content .meta {
            font-size: 0.9rem;
            opacity: 0.8;
            margin-bottom: 20px;
        }
        /* Tombol Hero dengan Efek Hover */
        .hero-section .btn {
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            font-weight: 600;
        }
        .hero-section .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
            background-color: var(--primary-color) !important;
        }

        @media (max-width: 768px) {
            .carousel-item img {
                height: 350px;
            }
            .caption-content .title {
                font-size: 1.8rem;
            }
            .carousel-caption-custom {
                padding: 0 5%;
                /* Gradien lebih kuat di mobile */
                background: linear-gradient(90deg, rgba(0, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0.3) 100%);
            }
        }

        /* ----------------------------------------------------------- */
        /* --- JUDUL SECTION --- */
        /* ----------------------------------------------------------- */
        .section-title {
            font-weight: 700;
            color: var(--primary-color);
            position: relative;
            padding-bottom: 10px;
            margin-bottom: 1.5rem;
        }
        /* Garis bawah judul */
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 4px;
            background-color: var(--secondary-color);
            border-radius: 2px;
        }

        /* ----------------------------------------------------------- */
        /* --- KARTU ARTIKEL (BARU) --- */
        /* ----------------------------------------------------------- */
        .article-card {
            border: none;
            border-radius: var(--border-radius-md);
            /* Bayangan halus untuk efek 'terangkat' */
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease-in-out;
            height: 100%; 
            display: flex;
            flex-direction: column;
        }
        /* Efek hover: kartu sedikit terangkat */
        .article-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }
        .article-card .img-wrapper {
            overflow: hidden;
            border-radius: var(--border-radius-md) var(--border-radius-md) 0 0;
        }
        .article-card .card-img-top {
            transition: transform 0.4s ease;
        }
        /* Efek hover: gambar zoom */
        .article-card:hover .card-img-top {
            transform: scale(1.05);
        }
        .article-card .card-body {
            flex-grow: 1; /* Pastikan card-body mengisi sisa ruang */
            display: flex;
            flex-direction: column;
        }
        .article-card .card-title a {
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 600;
            transition: color 0.3s;
        }
        .article-card .card-title a:hover {
            color: var(--primary-color);
        }
        .article-card .card-meta {
            font-size: 0.85rem;
            color: var(--text-muted);
        }
        .article-card .excerpt {
            font-size: 0.95rem;
            flex-grow: 1; /* Mendorong .read-more ke bawah */
        }
        .article-card .read-more {
            text-decoration: none;
            font-weight: 600;
            color: var(--secondary-color);
            transition: color 0.3s;
            margin-top: auto; /* Menempel di bawah */
        }
        .article-card .read-more:hover {
            color: var(--primary-color);
        }
        .article-card .read-more i {
            transition: transform 0.3s;
        }
        /* Efek hover: panah bergerak */
        .article-card .read-more:hover i {
            transform: translateX(4px);
        }

        /* ----------------------------------------------------------- */
        /* --- SLIDER SWIPER (PENGGANTI CAROUSEL) --- */
        /* ----------------------------------------------------------- */
        /* (MENGGANTI .popular-articles-slider MENJADI .articles-slider-container AGAR BISA DIPAKAI ULANG) */
        .articles-slider-container {
            padding-bottom: 10px; /* Ruang untuk bayangan kartu */
            position: relative; /* Diperlukan untuk penempatan tombol navigasi */
        }
        /* Menjadikan slide memiliki tinggi yang sama */
        .articles-slider-container .swiper-slide {
            height: auto; /* (DIKEMBALIKAN) Ini penting agar slide membungkus card dgn benar */
            display: flex;
            align-items: stretch; /* Memaksa .article-card (child) untuk meregang */
        }
        /* Tombol navigasi Swiper */
        .articles-slider-container .swiper-button-next,
        .articles-slider-container .swiper-button-prev {
            color: var(--primary-color);
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 50%;
            width: 44px;
            height: 44px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.15);
            transition: all 0.3s;
        }
        .articles-slider-container .swiper-button-next:hover,
        .articles-slider-container .swiper-button-prev:hover {
            background-color: var(--primary-color);
            color: var(--text-light);
        }
        .articles-slider-container .swiper-button-next::after,
        .articles-slider-container .swiper-button-prev::after {
            font-size: 1.3rem; /* Ukuran ikon panah */
            font-weight: 900;
        }
        
        /* ----------------------------------------------------------- */
        /* --- FOOTER --- */
        /* ----------------------------------------------------------- */
        #footer {
            background-color: var(--dark-color);
            color: var(--text-light);
            padding: 60px 0;
        }
        #footer h5 {
            color: var(--text-light); /* Dibuat putih agar konsisten */
            margin-bottom: 20px;
            font-weight: 600;
        }
        #footer p, #footer a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
        }
        #footer a:hover {
            color: var(--text-light);
        }
        #footer .bi {
            vertical-align: middle;
        }
        /* Styling logo di footer */
        .footer-logo-links a {
            display: inline-block;
            background: #fff;
            padding: 10px;
            border-radius: var(--border-radius-md);
            margin: 5px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .footer-logo-links a:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .footer-logo {
            height: 50px;
        }
        .social-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            background-color: rgba(255, 255, 255, 0.1); /* Kotak transparan */
            border-radius: 50%; /* Jadi bulat */
            color: #fff;
            font-size: 1.5rem; /* Ukuran icon */
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .social-link:hover {
            background-color: #fff; /* Pas hover jadi putih */
            color: var(--primary-color); /* Iconnya jadi warna tema (misal tosca) */
            transform: translateY(-3px); /* Efek naik dikit */
        }
        </style>
</head>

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

    <!-- Header / Featured Articles Carousel -->
    <header class="hero-section">
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>

            <div class="carousel-inner">
                <?php 
                $no = 0;
                foreach ($artikel_slider as $row): 
                    $active = ($no == 0) ? 'active' : '';
                ?>
                <div class="carousel-item <?= $active ?>">
                    <img src="<?= $row->foto ?>" class="d-block w-100" alt="<?= $row->judul ?>">
                    <div class="carousel-caption-custom">
                        <div class="caption-content">
                            <p class="meta"><?= date('l, d F Y', strtotime($row->ts)) ?></p>
                            <h1 class="title"><?= strtoupper($row->judul) ?></h1>
                            <p><?= word_limiter(strip_tags($row->deskripsi), 40); ?></p>
                        </div>
                    </div>
                </div>
                <?php 
                    $no++;
                endforeach; 
                ?>
            </div>


            <!-- Carousel Controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </header>

    <main>
    <section style="background-color: var(--success-bg); padding-top: 3rem !important; padding-bottom: 1rem !important;">
        <div class="container">
            <h2 class="section-title gs-reveal-title text-start">Artikel Populer</h2>

            <div class="swiper popular-articles-slider articles-slider-container">
            <div class="swiper-wrapper pb-4">
                <?php if (!empty($artikel_populer)) : ?>
                <?php foreach ($artikel_populer as $a) : ?>
                    <div class="swiper-slide">
                    <div class="card article-card w-100" data-index="<?= $a->art_id ?>">
                        <div class="img-wrapper">
                        <img src="<?= $a->foto ?>" class="card-img-top" alt="<?= $a->judul ?>">
                        </div>
                        <div class="card-body">
                        <div class="card-meta mb-2">
                            <span><?= date('d M Y', strtotime($a->ts)) ?></span> | 
                            <span><i class="bi bi-eye"></i> <?= $a->count_view ?> Dilihat</span>
                        </div>
                        <h5 class="card-title"><a href="<?= base_url('CompanyProfile/detailartikel/' . $a->art_id) ?>"><?= $a->judul ?></a></h5>
                        <p class="card-text excerpt">
                            <?= character_limiter(strip_tags($a->deskripsi), 100) ?>
                        </p>
                        <a href="<?= base_url('CompanyProfile/detailartikel/' . $a->art_id) ?>" class="read-more mt-auto">
                            Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                        </a>
                        </div>
                    </div>
                    </div>
                <?php endforeach; ?>
                <?php else : ?>
                <div class="swiper-slide">
                    <p class="text-center">Belum ada artikel populer.</p>
                </div>
                <?php endif; ?>
            </div>

            <!-- Navigasi Swiper -->
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            </div>
        </div>
    </section>

    <section class="py-4" style="background-color: var(--light-color);">
        <div class="container">
            <h2 class="section-title text-start mb-4">Seluruh Artikel</h2>

            <div id="artikel-container" class="row g-4">
            <!-- Artikel akan dimuat lewat AJAX -->
            </div>

            <div class="d-flex justify-content-center mt-4 align-items-center gap-3">
            <button id="prevPage" class="btn btn-outline-primary btn-sm">‹ Sebelumnya</button>
            <span id="pageInfo" class="fw-bold"></span>
            <button id="nextPage" class="btn btn-outline-primary btn-sm">Berikutnya ›</button>
            </div>
        </div>
    </section>

    </main>
<footer id="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <h5 style="color:white;">Tentang <?= $identitas->nama_masjid; ?></h5>
                    <p><?= $identitas->footer_desc; ?></p>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <h5 style="color:white;">Kontak Kami</h5>
                    <p><a href="#" target="_blank"><i class="bi bi-globe me-2"></i><?= $identitas->url_web_utama; ?></a></p>
                    <p><i class="bi bi-telephone-fill me-2"></i><?= $identitas->no_telp; ?></p>
                    <p><i class="bi bi-geo-alt-fill me-2"></i><?= $identitas->alamat; ?></p>
                </div>
                <div class="col-lg-4 col-md-12">
                    <h5 class="text-white mb-3">Sosial Media Kami</h5>
                    
                    <div class="d-flex gap-3 align-items-center">
                        <?php if(!empty($identitas->url_fb)): ?>
                            <a href="<?= $identitas->url_fb; ?>" target="_blank" class="social-link" title="Facebook">
                                <i class="bi bi-facebook"></i>
                            </a>
                        <?php endif; ?>

                        <?php if(!empty($identitas->url_ig)): ?>
                            <a href="<?= $identitas->url_ig; ?>" target="_blank" class="social-link" title="Instagram">
                                <i class="bi bi-instagram"></i>
                            </a>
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
                    <a href="https://linkedin.com/in/andrian" target="_blank" class="text-decoration-none text-white fw-bold">
                        AMY
                    </a>
                </small>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Swiper's JS (Harus ada untuk Swiper) -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- GSAP for Animation & ScrollTrigger -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <script>
        gsap.registerPlugin(ScrollTrigger);

        document.addEventListener('DOMContentLoaded', () => {
            
            // --- Animasi Hero Carousel (Saat Item Berubah) ---
            const carouselElement = document.getElementById('heroCarousel');
            if (carouselElement) {
                const carousel = new bootstrap.Carousel(carouselElement);

                // Animasi untuk item pertama saat load
                const firstActiveItem = carouselElement.querySelector('.carousel-item.active .caption-content');
                 gsap.fromTo(firstActiveItem.children, 
                        { opacity: 0, y: 30 }, 
                        { opacity: 1, y: 0, duration: 0.8, stagger: 0.15, ease: "power3.out", delay: 0.5 }
                    );

                // Animasi untuk item selanjutnya
                carouselElement.addEventListener('slid.bs.carousel', function (event) {
                    const activeItem = event.relatedTarget.querySelector('.caption-content');
                    gsap.fromTo(activeItem.children, 
                        { opacity: 0, y: 30 }, 
                        { opacity: 1, y: 0, duration: 0.8, stagger: 0.15, ease: "power3.out" }
                    );
                });
            }

            // --- Fungsi Reveal untuk Judul (Re-usable Scroll Trigger) ---
            function setupTitleReveal(selector) {
                gsap.utils.toArray(selector).forEach(element => {
                    gsap.from(element, {
                        opacity: 0,
                        y: 20,
                        duration: 0.8,
                        ease: "power2.out",
                        scrollTrigger: {
                            trigger: element,
                            start: "top 85%",
                            toggleActions: "play none none none",
                        }
                    });
                });
            }

            // --- (BARU) Inisialisasi Swiper ---
            
            // (Opsi Swiper yang bisa dipakai ulang)
            const swiperOptions = {
                loop: false, // Jangan loop jika artikelnya terbatas
                slidesPerView: 1,
                spaceBetween: 24, // g-4 di Bootstrap = 1.5rem = 24px
                // Tombol Navigasi (akan otomatis mencari di dalam elemen slider)
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                // Responsive Breakpoints
                breakpoints: {
                    // >= 576px
                    576: {
                        slidesPerView: 2,
                    },
                    // >= 768px
                    768: {
                        slidesPerView: 3,
                    },
                    // >= 1200px
                    1200: {
                        slidesPerView: 4,
                    }
                }
            };

            // (Inisialisasi setiap slider dengan kelas uniknya)
            const popularSwiper = new Swiper('.popular-articles-slider', swiperOptions);
            const akademikSwiper = new Swiper('.akademik-articles-slider', swiperOptions);
            const islamiSwiper = new Swiper('.islami-articles-slider', swiperOptions);


            // --- (DIHAPUS) Animasi Grid Artikel (diganti Swiper) ---

            // --- (DIHAPUS) Animasi Grid Artikel Dunia (tidak terpakai) ---

            // Aplikasikan animasi pada semua judul dengan class .gs-reveal-title
            setupTitleReveal('.gs-reveal-title');
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
        let currentPage = 1;
        const perPage = 8;

        const loadArtikel = (page = 1) => {
            fetch(`<?= base_url('CompanyProfile/ajax_listartikel?page=') ?>${page}`)
            .then(res => res.json())
            .then(data => {
                document.querySelector("#artikel-container").innerHTML = data.html;

                const totalPages = Math.ceil(data.total / perPage);
                document.querySelector("#pageInfo").textContent = `Halaman ${page} dari ${totalPages}`;

                document.querySelector("#prevPage").disabled = (page === 1);
                document.querySelector("#nextPage").disabled = (page === totalPages);
            });
        };

        document.querySelector("#prevPage").addEventListener("click", () => {
            if (currentPage > 1) {
            currentPage--;
            loadArtikel(currentPage);
            }
        });

        document.querySelector("#nextPage").addEventListener("click", () => {
            currentPage++;
            loadArtikel(currentPage);
        });

        loadArtikel(currentPage);
        });
    </script>
    <script>
        const swiperPopuler = new Swiper('.popular-articles-slider', {
        slidesPerView: 1,
        spaceBetween: 16,
        loop: true,
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        breakpoints: {
            768: { slidesPerView: 2 },
            992: { slidesPerView: 3 },
            1200: { slidesPerView: 4 },
        },
        });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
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
    <!-- Swiper CSS (Buat Carousel Geser) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    
    <!-- Fancybox CSS (Buat Zoom Gambar) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    <!-- Custom Styles -->
    <style>
        :root {
    --primary-color: #008695; /* Leaf Green */
    --secondary-color: #44a9b4; /* Lighter Green */
    --dark-color: #008695; /* Darker Green */
    --light-color: #F1F8E9; /* Very Light Green/Off-white */
    --text-dark: #333;
    --text-light: #fff;
}

body {
    font-family: 'Poppins', sans-serif;
    background-color: var(--light-color);
    color: var(--text-dark);
}

/* --- Navbar --- */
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

/* --- Article Page --- */
.article-header {
        padding-top: 120px; /* Space for fixed navbar */
}

.article-content img.main-article-image {
    border-radius: 1.5rem;
    margin-bottom: 2rem;
}

.article-title {
    font-weight: 700;
    color: var(--dark-color);
    font-size: 2.5rem;
    margin-bottom: 1rem;
}

.article-meta {
    color: #6c757d;
    margin-bottom: 2rem;
    font-weight: 500;
}

.article-body p {
    line-height: 1.8;
    font-size: 1.1rem;
    margin-bottom: 1.5rem;
}

/* --- Sidebar --- */
.sidebar-widget {
    background-color: #fff;
    padding: 25px;
    border-radius: 15px;
    margin-bottom: 2rem;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.sidebar-title {
    font-weight: 600;
    color: var(--dark-color);
    margin-bottom: 1.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid var(--primary-color);
}

.latest-post-item {
    display: flex;
    align-items: center;
    margin-bottom: 1rem;
}

.latest-post-item img {
    width: 80px;
    height: 60px;
    object-fit: cover;
    border-radius: 10px;
    margin-right: 15px;
}

.latest-post-item h6 {
    font-weight: 600;
    font-size: 1rem;
    margin: 0;
}

.latest-post-item h6 a {
    text-decoration: none;
    color: var(--text-dark);
    transition: color 0.3s;
}

.latest-post-item h6 a:hover {
    color: var(--primary-color);
}

.tags-widget .tag {
    background-color: var(--light-color);
    color: var(--dark-color);
    padding: 8px 15px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 500;
    margin-right: 8px;
    margin-bottom: 8px;
    display: inline-block;
    transition: all 0.3s;
}

.tags-widget .tag:hover {
    background-color: var(--primary-color);
    color: var(--text-light);
}


/* --- Footer Section --- */
#footer {
    background-color: var(--dark-color);
    color: var(--text-light);
    padding: 60px 0;
}
#footer h5 {
    color: var(--secondary-color);
    margin-bottom: 20px;
}
#footer p, #footer a {
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
}
#footer a:hover {
    color: var(--text-light);
}
.footer-logo {
    height: 50px;
    margin: 5px;
}
/* CSS untuk Menyembunyikan Komentar yang Melebihi Batas 5 */
/* GAYA UNTUK MEMBUAT SCROLLBOX PADA KOMENTAR */
#comments-wrapper {
    /* Atur tinggi maksimum. Nilai 400px harus cukup untuk sekitar 5-6 komentar. */
    max-height: 500px; 
    
    /* Mengaktifkan scrollbar vertikal */
    overflow-y: auto;
    
    /* Tambahkan sedikit padding di kanan agar konten tidak menempel pada scrollbar */
    padding-right: 15px; 
    
}

/* Styling Ikon Mata di Meta Artikel */
.article-meta span i {
    margin-right: 4px;
    color: #6c757d; 
}

/* Styling Dropdown Sort By */
.sort-by-dropdown .form-select {
    font-size: 0.9rem;
    padding: 0.375rem 1.75rem 0.375rem 0.75rem;
    height: auto;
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

/* Styling buat Swiper Carousel Artikel */
.galeri-swiper {
    width: 100%;
    padding-bottom: 40px; /* Jarak buat titik-titik navigasi */
    margin-top: 2rem;
    margin-bottom: 2rem;
}
.galeri-swiper .swiper-slide {
    width: auto; /* Biar gedenya menyesuaikan gambar */
    max-width: 300px; /* Batas maksimal lebar kotak gambar */
    height: 200px;
    border-radius: 12px;
    overflow: hidden;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.galeri-swiper .swiper-slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}
.galeri-swiper .swiper-slide:hover img {
    transform: scale(1.05); /* Efek zoom tipis pas di-hover */
}
/* Warna titik navigasi swiper disesuaikan sama tema hijau */
.galeri-swiper .swiper-pagination-bullet-active {
    background-color: var(--primary-color);
}
    </style>
</head>
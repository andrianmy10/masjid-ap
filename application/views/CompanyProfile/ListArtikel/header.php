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
            /* Mempertahankan warna untuk section */
            --success-bg: #e6ffed; 
            --dark-bg: #343a40; 
            --font-poppins: 'Poppins', sans-serif;
            /* Warna baru untuk card meta */
            --text-muted: #6c757d; 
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
            background: rgba(0, 0, 0, 0.4);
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
        @media (max-width: 768px) {
            .carousel-item img {
                height: 350px;
            }
            .caption-content .title {
                font-size: 1.8rem;
            }
            .carousel-caption-custom {
                padding: 0 5%;
            }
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
        .social-icons a {
            font-size: 2rem;
            margin-right: 15px;
            transition: color 0.3s;
        }
        .footer-logo {
            height: 50px;
            margin: 5px;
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
        /* 1. Paksa ukuran gambar seragam */
        .article-img-fix {
            width: 100%;
            height: 200px; /* Atur tinggi gambar sesuai selera */
            object-fit: cover; /* KUNCI: Biar gambar ga gepeng meski dicrop */
            object-position: center;
        }
        
        /* 2. Paksa tinggi kartu sama rata di Swiper */
        .swiper-slide {
            height: auto !important; /* Biar slide ngikutin tinggi container */
            display: flex; /* Biar card di dalemnya bisa stretch */
        }
        
        /* 3. Flexbox buat Card Body */
        .article-card {
            height: 100%; /* Card menuhin container */
            display: flex;
            flex-direction: column;
            border: none; /* Opsional: biar lebih bersih */
            box-shadow: 0 4px 6px rgba(0,0,0,0.1); /* Opsional: bayangan tipis */
        }
        
        .article-card .card-body {
            display: flex;
            flex-direction: column;
            flex-grow: 1; /* Isi sisa ruang kosong */
        }
        
        /* 4. Judul dibatasin tingginya biar makin rapi (Opsional) */
        .article-card .card-title {
            min-height: 3rem; /* Kira-kira 2 baris judul */
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        </style>


    
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    
    <link rel="icon" type="image/x-icon" href="<?= base_url("assets/images/".$identitas->website_icon); ?>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    <!-- Custom CSS (Style dari file sebelumnya, ditambah style Kalender) -->
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #006d77;
            --primary-hover: #005b66;
            --sidebar-bg: #007b83;
            --color-user: #006d77;
            --color-artikel: #2a9d8f;
            --color-program: #e9c46a;
            --color-kunjungan: #26c6da;
        }

        body {
            background-color: #f5f8fa;
            font-family: 'Inter', sans-serif;
            transition: margin-left 0.3s ease-in-out;
        }

        .chart-card .card-body {
        position: relative;
        height: 320px; /* bisa lu ubah sesuai tinggi yang diinginkan */
        }

        #distribusiChart {
        width: 100%;
        height: 100% !important;
        }

        /* --- Sidebar --- */
        .sidebar {
            width: var(--sidebar-width);
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            background: var(--sidebar-bg);
            padding: 20px 15px;
            z-index: 1030;
            transition: transform 0.3s ease-in-out;
            display: flex;
            flex-direction: column;
        }

        .sidebar .sidebar-logo {
            width: 100%;
            max-width: 200px;
            height: auto;
            margin: 0 auto 20px auto;
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.7);
            border-radius: 8px;
            margin-bottom: 5px;
            font-weight: 500;
        }
        .sidebar .nav-link i {
            font-size: 1.1rem;
        }
        .sidebar .nav-link:hover {
            background-color: rgba(0, 0, 0, 0.1);
            color: #fff;
        }
        .sidebar .nav-link.active {
            background-color: #fff;
            color: var(--primary-color);
            font-weight: 600;
        }

        /* --- Content --- */
        .content-wrapper {
            margin-left: var(--sidebar-width);
            padding: 30px;
            min-height: 100vh;
            transition: margin-left 0.3s ease-in-out;
        }

        .page-title {
            font-weight: 700;
            color: #333;
        }

        /* --- Tombol Toggle Sidebar (Mobile) --- */
        #sidebarToggle {
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1031;
            display: none;
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        /* --- Overlay (Mobile) --- */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1029;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease-in-out, visibility 0.3s ease-in-out;
        }

        /* --- Responsive Behavior (Mobile) --- */
        @media (max-width: 991.98px) {
            #sidebarToggle {
                display: block;
            }
            .sidebar {
                transform: translateX(-100%);
            }
            .content-wrapper {
                margin-left: 0;
            }
            body.sidebar-active .sidebar {
                transform: translateX(0);
            }
            body.sidebar-active .sidebar-overlay {
                opacity: 1;
                visibility: visible;
            }
        }

        /* --- Komponen Kustom --- */
        .card {
            border-radius: 14px;
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            height: 100%; /* Agar card di row sama tinggi */
        }
        
        /* --- Stat Card --- */
        .stat-card {
            color: #fff;
            border-radius: 12px;
        }
        .stat-card .card-body {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .stat-card h1 {
            font-weight: 700;
            font-size: 3rem;
            margin: 0;
        }
        .stat-card p {
            margin: 0;
            font-size: 0.9rem;
            opacity: 0.9;
        }
        .stat-card .stat-icon i {
            font-size: 3.5rem;
            opacity: 0.3;
        }
        /* Warna spesifik untuk stat cards */
        .stat-card.bg-user { background-color: var(--color-user); }
        .stat-card.bg-artikel { background-color: var(--color-artikel); }
        .stat-card.bg-program { background-color: var(--color-program); }
        .stat-card.bg-kunjungan { background-color: var(--color-kunjungan); }
        

        /* --- Modal Kustom (Pengganti Alert) --- */
        .custom-modal-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            display: none;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .custom-modal-content {
            background: white;
            padding: 25px;
            border-radius: 14px;
            width: 90%;
            max-width: 450px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            transform: scale(0.9);
            transition: transform 0.3s ease;
        }
        .custom-modal-backdrop.active {
            display: flex;
            opacity: 1;
        }
        .custom-modal-backdrop.active .custom-modal-content {
            transform: scale(1);
        }
        .custom-modal-footer {
            margin-top: 20px;
            text-align: right;
        }

        /* Mengecilkan font kalender biar muat di widget dashboard */
        #calendar {
            font-size: 0.85rem; 
        }
        .fc-toolbar-title {
            font-size: 1.2rem !important;
            font-weight: bold;
        }
        .fc-day-today {
            background-color: rgba(0, 123, 255, 0.1) !important; /* Highlight hari ini */
        }
        .fc-button-primary {
            background-color: #0d6efd !important; /* Sesuaikan warna tema kamu */
            border-color: #0d6efd !important;
        }
        .sidebar-clock {
            background: rgba(0, 0, 0, 0.15); /* Efek gelap transparan */
            border: 1px solid rgba(255, 255, 255, 0.1); /* Border tipis */
            backdrop-filter: blur(5px); /* Opsional: Efek blur kalau browser support */
        }
    </style>
</head>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link rel="icon" type="image/x-icon" href="<?= base_url("assets/images/".$website->website_icon); ?>">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Font: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">

    <!-- Custom CSS (Semua style digabung di sini) -->
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #006d77;
            --primary-hover: #005b66;
            --sidebar-bg: #007b83;
        }

        body {
            background-color: #f5f8fa;
            font-family: 'Inter', sans-serif;
            /* Transisi untuk push content */
            transition: margin-left 0.3s ease-in-out;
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
            /* Desktop: Sisakan ruang untuk sidebar */
            margin-left: var(--sidebar-width);
            padding: 30px;
            min-height: 100vh;
            /* Transisi untuk responsif */
            transition: margin-left 0.3s ease-in-out;
        }

        .page-header {
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 15px;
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
            z-index: 1031; /* Di atas sidebar */
            display: none; /* Sembunyi di desktop */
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
            z-index: 1029; /* Di bawah sidebar, di atas content */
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
                /* Sembunyikan sidebar ke kiri */
                transform: translateX(-100%);
            }
            .content-wrapper {
                /* Konten jadi full-width */
                margin-left: 0;
            }

            /* State saat sidebar aktif di mobile */
            body.sidebar-active .sidebar {
                transform: translateX(0); /* Tampilkan sidebar */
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
        }
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            border-radius: 8px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
        }
        table.dataTable thead {
            background-color: var(--primary-color);
            color: white;
        }
        table.dataTable th {
            font-weight: 600 !important;
        }
        .dataTables_wrapper .dataTables_filter input {
            border-radius: 8px;
            border: 1px solid #ddd;
            padding: 8px 12px;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 50% !important;
        }
        .form-control, .form-select {
            border-radius: 8px;
        }

        /* --- Modal Kustom (Pengganti Alert) --- */
        .custom-modal-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            display: none; /* Diatur oleh JS */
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
        .sidebar-clock {
            background: rgba(0, 0, 0, 0.15); /* Efek gelap transparan */
            border: 1px solid rgba(255, 255, 255, 0.1); /* Border tipis */
            backdrop-filter: blur(5px); /* Opsional: Efek blur kalau browser support */
        }

        .img-preview-box {
            width: 100%;
            height: 120px;
            background-color: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-bottom: 10px;
            position: relative;
        }
        .img-preview-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }
        .img-preview-box:hover img { transform: scale(1.05); }

    </style>
</head>
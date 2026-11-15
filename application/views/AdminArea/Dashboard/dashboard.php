


    <!-- Konten Utama -->
    <div class="content-wrapper">
        <div class="container-fluid">
            
            <!-- Header Halaman -->
            <h2 class="page-title mb-4">Dashboard</h2>

            <!-- Row 1: Stat Cards -->
            <div class="row">
                <!-- Total User -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card stat-card bg-user">
                        <div class="card-body">
                            <div>
                                <p>Total User</p>
                                <h1><?= $total_users ?></h1> 
                                <p>User terdaftar di sistem.</p>
                            </div>
                            <div class="stat-icon">
                                <i class="bi bi-people-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Total Artikel -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card stat-card bg-artikel">
                        <div class="card-body">
                            <div>
                                <p>Total Artikel</p>
                                <h1><?= $total_articles ?></h1>
                                <p>Artikel yang sudah dipublikasi.</p>
                            </div>
                            <div class="stat-icon">
                                <i class="bi bi-journal-text"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Program Aktif -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card stat-card bg-program">
                        <div class="card-body">
                            <div>
                                <p>Program Aktif</p>
                                <h1><?= $total_programs ?></h1>
                                <p>Program mingguan/bulanan.</p>
                            </div>
                            <div class="stat-icon">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Kunjungan Hari Ini -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card stat-card bg-kunjungan">
                        <div class="card-body">
                            <div>
                                <p>Total Sponsor</p>
                                <h1><?= $total_sponsors ?></h1>
                                <p>Jumlah sponsor yang kerja sama.</p>
                            </div>
                            <div class="stat-icon">
                                <i class="bi bi-bar-chart-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 2: Chart & Kalender -->
            <div class="row">
                <!-- Pie Chart -->
                <div class="col-lg-7 mb-4">
                    <div class="card chart-card">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">5 Artikel Terpopuler</h5> 
                            <canvas id="distribusiChart"></canvas>
                        </div>
                    </div>
                </div>
                
                <!-- Kalender -->
                <div class="col-lg-5 mb-4">
                    <div class="card calendar-card">
                        <div class="card-body p-4">
                            <div id="calendar"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

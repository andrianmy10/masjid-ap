<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        
        // ============================================================
        // 1. KALENDER (Render Duluan)
        // ============================================================
        var calendarEl = document.getElementById('calendar');
        if(calendarEl) {
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'id',
                headerToolbar: {
                    left: 'prev,next', center: 'title', right: 'today'
                },
                buttonText: {
                    today: 'Hari Ini', month: 'Bulan', week: 'Minggu', day: 'Hari'
                },
                height: 'auto',
            });
            calendar.render();
        }

        // ============================================================
        // 2. CHART DENGAN EFEK "NAIK 1-1" (Stagger)
        // ============================================================
        const ctx = document.getElementById('distribusiChart');
        if (ctx) {
            // Safety Check Data
            const labels = <?= !empty($chart_labels) ? $chart_labels : '[]'; ?>;
            const dataViews = <?= !empty($chart_data) ? $chart_data : '[]'; ?>;

            new Chart(ctx.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Jumlah Pembaca',
                        data: dataViews,
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.7)', 'rgba(255, 99, 132, 0.7)', 
                            'rgba(255, 206, 86, 0.7)', 'rgba(75, 192, 192, 0.7)', 
                            'rgba(153, 102, 255, 0.7)'
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)', 'rgba(255, 99, 132, 1)', 
                            'rgba(255, 206, 86, 1)', 'rgba(75, 192, 192, 1)', 
                            'rgba(153, 102, 255, 1)'
                        ],
                        borderWidth: 1,
                        borderRadius: 5,
                        barPercentage: 0.6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { borderDash: [2, 4] } },
                        x: { grid: { display: false } }
                    },
                    // --- INI KUNCI ANIMASI NAIK 1-1 ---
                    animation: {
                        duration: 1500, // Durasi total
                        easing: 'easeOutBounce', // Efek memantul dikit biar keren
                        delay: (context) => {
                            let delay = 0;
                            // Jika tipe datanya 'data' (bar), kasih delay bertahap
                            if (context.type === 'data' && context.mode === 'default') {
                                delay = context.dataIndex * 300; // Delay 300ms per batang
                            }
                            return delay;
                        }
                    }
                }
            });
        }

        // ============================================================
        // 3. GSAP ANIMATION (Khusus Element HTML / Cards)
        // ============================================================
        // Kartu Stat Dashboard (Muncul satu-satu dari bawah)
        gsap.from(".stat-card", { 
            y: 50, 
            opacity: 0, 
            duration: 0.8, 
            ease: "back.out(1.7)", // Efek membal
            stagger: 0.15 // Jeda antar kartu
        });
        
        // Kartu Grafik & Kalender (Muncul belakangan)
        gsap.from(".chart-card", { 
            x: -50, opacity: 0, duration: 1, delay: 0.5, ease: "power3.out" 
        });
        gsap.from(".calendar-card", { 
            x: 50, opacity: 0, duration: 1, delay: 0.7, ease: "power3.out" 
        });

        // ============================================================
        // 4. SIDEBAR LOGIC
        // ============================================================
        $('#sidebarToggle').on('click', (e) => {
            e.stopPropagation(); $('body').addClass('sidebar-active');
        });
        $('#sidebarOverlay').on('click', () => $('body').removeClass('sidebar-active'));
    });

    // Global Functions (Modal & Logout)
    function showCustomModal(title, message, isConfirmation) {
        const modal = $('#customModal');
        const content = $('#customModalContent');
        const btns = isConfirmation ? 
            `<button class="btn btn-secondary btn-sm" id="modalCancel">Batal</button>
             <button class="btn btn-danger btn-sm" id="modalConfirm">Logout</button>` : 
            `<button class="btn btn-primary btn-sm" id="modalOk">OK</button>`;
        
        content.html(`<h5 class="fw-bold">${title}</h5><p class="mt-2">${message}</p><div class="mt-3 text-end">${btns}</div>`);
        modal.addClass('active');
        content.off('click').on('click', '#modalOk, #modalCancel', () => modal.removeClass('active'));
    }

    function logoutUser() {
        showCustomModal('Konfirmasi Logout', 'Apakah Anda yakin ingin keluar?', true);
        $('#customModalContent').off('click', '#modalConfirm').on('click', '#modalConfirm', function() {
            $.get("<?= base_url('AdminArea/logout') ?>", function() { window.location.href = "<?= base_url('login') ?>"; });
        });
    }

    function updateSidebarClock() {
        const now = new Date();
        
        // Format Jam dengan Detik (HH:MM:SS)
        const timeString = now.toLocaleTimeString('id-ID', {
            hour: '2-digit', 
            minute: '2-digit',
            second: '2-digit', // Pastikan ini ada biar detiknya muncul
            hour12: false
        });
        
        const timeEl = document.getElementById('sidebarTime');
        // Ganti titik jadi titik dua biar formatnya 14:55:30
        if(timeEl) timeEl.innerText = timeString.replace(/\./g, ':'); 
    }

    // Jalankan fungsi
    updateSidebarClock();
    setInterval(updateSidebarClock, 1000);
</script>
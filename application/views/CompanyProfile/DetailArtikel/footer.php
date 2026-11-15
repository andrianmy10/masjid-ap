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
                    © <?= date('Y'); ?> <strong><?= $identitas->nama_masjid; ?></strong>. All Rights Reserved.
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

    <!-- JS Bawaan Bootstrap & GSAP -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    
    <!-- BARU: JS Swiper Carousel & Fancybox Zoom -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>

    <script>
        // Aktifkan Fitur Zoom Fancybox untuk semua link yang punya data-fancybox="galeri-artikel"
        Fancybox.bind('[data-fancybox="galeri-artikel"]', {
            Toolbar: { display: { left: ["infobar"], right: ["zoomIn", "zoomOut", "close"] } }
        });

        document.addEventListener('DOMContentLoaded', () => {
            
            // Inisialisasi Swiper buat Carousel Galeri
            const swiper = new Swiper('.galeri-swiper', {
                slidesPerView: 'auto', // Lebar slide menyesuaikan ukuran gambar
                spaceBetween: 15,      // Jarak antar foto
                freeMode: true,        // Swipe bebas
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
            });

            // Kode GSAP (Animasi Bawaan Lu)
            const tl = gsap.timeline({defaults: {ease: 'power3.out'}});

            tl.from('.article-content > *', {
                opacity: 0,
                y: 40,
                duration: 1,
                stagger: 0.2
            })
            .from('.sidebar-widget', {
                opacity: 0,
                x: 40,
                duration: 1,
                stagger: 0.2
            }, "-=0.8");
            
            // LOGIKA SORTING (HANYA NOTIFIKASI) - Pakai optional chaining (?.) biar gak error kalo elemen gak ada
            document.getElementById('sort-comments')?.addEventListener('change', function(e) {
                const sortBy = e.target.value;
                alert(`Sorting berdasarkan: ${sortBy}. Implementasi nyata memerlukan pemuatan ulang komentar via backend.`);
            });
        });
    </script>

</body>
</html>
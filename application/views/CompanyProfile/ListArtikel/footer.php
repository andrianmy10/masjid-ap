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
            <div class="text-center">
                <p>&copy; 2025 <?= $identitas->nama_masjid; ?>. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- GSAP for Animation & ScrollTrigger -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <script>
        gsap.registerPlugin(ScrollTrigger);

        document.addEventListener('DOMContentLoaded', () => {
            
            // --- Animasi Hero Carousel (Saat Item Berubah) ---
            const carouselElement = document.getElementById('heroCarousel');
            if (carouselElement) {
                // Inisialisasi Carousel
                const carousel = new bootstrap.Carousel(carouselElement);

                carouselElement.addEventListener('slid.bs.carousel', function (event) {
                    const activeItem = event.relatedTarget.querySelector('.caption-content');
                    // Animasi GSAP untuk konten yang baru aktif
                    gsap.fromTo(activeItem.children, 
                        { opacity: 0, y: 30 }, 
                        { opacity: 1, y: 0, duration: 0.8, stagger: 0.15, ease: "power3.out" }
                    );
                });
            }

            // --- Fungsi Reveal untuk Judul (Re-usable Scroll Trigger) ---
            function setupTitleReveal(selector) {
                gsap.from(selector, {
                    opacity: 0,
                    y: 20,
                    duration: 0.8,
                    ease: "power2.out",
                    scrollTrigger: {
                        trigger: selector,
                        start: "top 85%",
                        toggleActions: "play none none none",
                    }
                });
            }

            // --- Animasi Grid Artikel (Berita Terbaru) ---
            gsap.from(".article-grid .gs-reveal-card", {
                opacity: 0,
                y: 50,
                scale: 0.95,
                duration: 0.8,
                stagger: 0.15,
                ease: "back.out(1.2)",
                scrollTrigger: {
                    trigger: ".article-grid",
                    start: "top 80%",
                    toggleActions: "play none none none",
                }
            });

            // --- Animasi Grid Artikel (Berita Dunia) ---
             gsap.from(".world-article-grid .gs-reveal-card-world", {
                opacity: 0,
                y: 50,
                duration: 0.8,
                stagger: 0.2,
                ease: "power2.out",
                scrollTrigger: {
                    trigger: ".world-article-grid",
                    start: "top 80%",
                    toggleActions: "play none none none",
                }
            });

            // Aplikasikan animasi pada judul
            setupTitleReveal('.gs-reveal-title');
        });
    </script>
</body>
</html>

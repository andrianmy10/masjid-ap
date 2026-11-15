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
                    <a href="https://www.linkedin.com/in/andrian-maulana-b62328193/" target="_blank" class="text-decoration-none text-white fw-bold">
                        AMY
                    </a>
                </small>
                
            </div>
        </div>
    </footer>


    <!-- Bootstrap & GSAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>


    <script>
        document.addEventListener('DOMContentLoaded', () => {

            gsap.registerPlugin(ScrollTrigger);

            // --- Splash Screen Animation ---
            const splashScreen = document.getElementById('splash-screen');
            if (splashScreen) {
                gsap.set("#splash-logo-text", { y: 60 });
                gsap.set("#splash-subtitle", { opacity: 0 });
                const splashTl = gsap.timeline({
                    onComplete: () => {
                        splashScreen.style.display = "none";
                        document.body.style.overflow = "auto";
                        // Start hero animation after splash
                        animateHero();
                    }
                });
                splashTl
                    .to("#splash-logo-text", { duration: 0.8, opacity: 1, y: 0, ease: "power3.out", delay: 0.1 })
                    .to("#splash-subtitle", { duration: 0.6, opacity: 1, ease: "power2.out" }, "-=0.8")
                    .to(splashScreen, { duration: 0.8, y: "-100%", ease: "power3.inOut", delay: 0.5 });
            } else {
                // If no splash screen, animate hero directly
                animateHero();
            }
            
            function animateHero() {
                 gsap.timeline()
                    .from(".hero-text > *", {
                        duration: 1, opacity: 0, y: 50, stagger: 0.3, ease: "power2.out"
                    })
                    .from(".highlight-card-container", {
                        duration: 1, opacity: 0, x: 50, ease: "power2.out"
                    }, "-=0.5");
            }
            
            window.onload = () => {
                 document.body.style.overflow = "hidden";
            }

            // --- Navbar Styling on Scroll ---
            const navbar = document.querySelector('.navbar');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });
            
            // --- Active Nav Link on Scroll ---
            const sections = document.querySelectorAll('main section');
            const navLi = document.querySelectorAll('.navbar-nav .nav-item .nav-link');
            window.addEventListener('scroll', ()=> {
                let current = 'hero'; // Default to hero
                sections.forEach( section => {
                    const sectionTop = section.offsetTop;
                    const sectionHeight = section.clientHeight;
                    if (pageYOffset >= (sectionTop - sectionHeight / 2)) {
                        current = section.getAttribute('id');
                    }
                })
                
                navLi.forEach( a => {
                    a.classList.remove('active');
                    const href = a.getAttribute('href');
                    if(href.substring(href.indexOf('#') + 1) === current){
                        a.classList.add('active');
                    }
                })
            });

            // --- GSAP Scroll Animations ---
            gsap.from(".about-img", {
                scrollTrigger: { trigger: "#about", start: "top 80%", toggleActions: "play none none reverse" },
                duration: 1, opacity: 0, x: -100, ease: "power2.out"
            });
            gsap.from(".about-text", {
                scrollTrigger: { trigger: "#about", start: "top 80%", toggleActions: "play none none reverse" },
                duration: 1, opacity: 0, x: 100, ease: "power2.out"
            });
            
             gsap.from("#footer .col-lg-4", {
                scrollTrigger: { trigger: "#footer", start: "top 90%", toggleActions: "play none none reverse" },
                duration: 1, opacity: 0, y: 50, stagger: 0.2, ease: "power2.out"
            });
            
            gsap.from(".program-box", {
                scrollTrigger: { trigger: "#features", start: "top 80%", toggleActions: "play none none reverse" },
                duration: 1,
                opacity: 0,
                y: 50,
                stagger: 0.2,
                ease: "power2.out"
            });

            gsap.from(".btn-view-all", {
                scrollTrigger: {
                    trigger: ".articles-slider",
                    start: "bottom 90%", 
                    toggleActions: "play none none reverse"
                },
                duration: 1,
                opacity: 0,
                y: 30,
                ease: "power2.out"
            });

            // --- Swiper Initializations ---
            const articlesSlider = new Swiper('.articles-slider', {
                loop: true,
                grabCursor: true,
                spaceBetween: 30,
                pagination: {
                    el: '#articles .swiper-pagination',
                    clickable: true,
                },
                breakpoints: {
                    576: { slidesPerView: 1 },
                    768: { slidesPerView: 2 },
                    992: { slidesPerView: 3 }
                }
            });
        });
    </script>
</body>
</html>


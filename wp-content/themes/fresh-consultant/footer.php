<footer id="footer-kontak" class="site-footer pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4 pb-4">
            <div class="col-lg-5">
                <div class="footer-logo mb-3">
                    <?php if (has_custom_logo()) : ?>
                        <?php the_custom_logo(); ?>
                    <?php else : ?>
                        <span class="text-white fw-bold fs-5">
                            FRESH <small class="fw-normal fst-italic">Consultant</small>
                        </span>
                    <?php endif; ?>
                </div>
                <p class="text-white-50 mb-3">
                    Lembaga pelatihan dan pengembangan kompetensi profesional untuk mendukung kesiapan kerja serta standar industri.
                </p>
                <div class="footer-social">
                    <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                    <a href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="text-white fw-semibold mb-3">Navigasi</h6>
                <?php
                wp_nav_menu([
                    'theme_location' => 'footer',
                    'container'      => false,
                    'menu_class'     => 'list-unstyled d-flex flex-column gap-2 mb-0',
                    'fallback_cb'    => false,
                ]);
                ?>
                <?php if (!has_nav_menu('footer')) : ?>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                        <li><a href="<?php echo esc_url(home_url('/')); ?>" class="text-white-50 text-decoration-none">Beranda</a></li>
                        <li><a href="<?php echo esc_url(home_url('/pelatihan/')); ?>" class="text-white-50 text-decoration-none">Katalog Pelatihan</a></li>
                        <li><a href="<?php echo esc_url(home_url('/pendaftaran-pelatihan/')); ?>" class="text-white-50 text-decoration-none">Pendaftaran</a></li>
                    </ul>
                <?php endif; ?>
            </div>

            <div class="col-lg-4 col-md-6">
                <h6 class="text-white fw-semibold mb-3">Kontak Kami</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 text-white-50 mb-0">
                    <li><i class="bi bi-geo-alt me-2"></i>Yogyakarta & Sekitarnya, Indonesia</li>
                    <li><i class="bi bi-envelope me-2"></i>info@freshconsultant.id</li>
                    <li><i class="bi bi-telephone me-2"></i>+62 812-0000-0000</li>
                </ul>
            </div>
        </div>

        <hr>

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center pt-2 text-white-50 small">
            <span>© <?php echo esc_html(date('Y')); ?> Fresh Consultant. All rights reserved.</span>
            <span>Custom WordPress Theme</span>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
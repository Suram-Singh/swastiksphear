        <!-- Footer Start -->
        <footer class="footer">
            <div class="footer-dark">

                <!-- Footer Main Widgets -->
                <div class="footer-main">
                    <div class="container">
                        <div class="row">
                            <!-- Col 1: About -->
                            <div class="col-lg-3 col-md-6 col-sm-6 mb-4 mb-lg-0">
                                <div class="footer-box">
                                    <div class="footer-logo mb-3">
                                        <img src="<?= base_url('assets/img/footer-logo.png') ?>" alt="Swastik Speech & Hearing Clinic" class="img-fluid" style="max-height: 50px;">
                                    </div>
                                    <p style="font-size: 0.9rem; line-height: 1.6; color: #475569;">
                                        We will help you hear the sounds that you have been missing for so long. Swastik speech and hearing clinic is a premier rehabilitation clinic in Jaipur, started in the year 2015.
                                    </p>
                                    <div class="social-links mt-4">
                                        <?php if (!empty($socials['facebook'])): ?>
                                            <a href="<?= esc($socials['facebook']) ?>" target="_blank" class="social-link"><i class="fa-brands fa-facebook-f"></i></a>
                                        <?php endif; ?>
                                        <?php if (!empty($socials['youtube'])): ?>
                                            <a href="<?= esc($socials['youtube']) ?>" target="_blank" class="social-link"><i class="fa-brands fa-youtube"></i></a>
                                        <?php endif; ?>
                                        <?php if (!empty($socials['linkedin'])): ?>
                                            <a href="<?= esc($socials['linkedin']) ?>" target="_blank" class="social-link"><i class="fa-brands fa-linkedin-in"></i></a>
                                        <?php endif; ?>
                                        <?php if (!empty($socials['twitter'])): ?>
                                            <a href="<?= esc($socials['twitter']) ?>" target="_blank" class="social-link"><i class="fa-brands fa-x-twitter"></i></a>
                                        <?php endif; ?>
                                        <?php if (!empty($socials['instagram'])): ?>
                                            <a href="<?= esc($socials['instagram']) ?>" target="_blank" class="social-link"><i class="fa-brands fa-instagram"></i></a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Col 2: Useful Links -->
                            <div class="col-lg-3 col-md-6 col-sm-6 mb-4 mb-lg-0">
                                <div class="footer-box">
                                    <h3 class="footer-title">Useful Links</h3>
                                    <div class="footer-links">
                                        <ul>
                                            <li><a href="<?= base_url() ?>">Home</a></li>
                                            <li><a href="<?= base_url('about-consultant') ?>">About Us</a></li>
                                            <li><a href="<?= base_url('services') ?>">All Services</a></li>
                                            <li><a href="<?= base_url('gallery') ?>">Gallery</a></li>
                                            <li><a href="<?= base_url('testimonials') ?>">Testimonials</a></li>
                                            <li><a href="<?= base_url('contact-us') ?>">Contact Us</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Col 3: Popular Services -->
                            <div class="col-lg-3 col-md-6 col-sm-6 mb-4 mb-lg-0">
                                <div class="footer-box">
                                    <h3 class="footer-title">Popular Services</h3>
                                    <div class="footer-links">
                                        <ul>
                                            <li><a href="<?= base_url('speech-introduction') ?>">Speech Therapy Intro</a></li>
                                            <li><a href="<?= base_url('speech-language-therapy') ?>">Speech & Language</a></li>
                                            <li><a href="<?= base_url('bera-oae-test') ?>">BERA & OAE Test</a></li>
                                            <li><a href="<?= base_url('hearing-aid-selection-and-fitting') ?>">Hearing Aid Fitting</a></li>
                                            <li><a href="<?= base_url('tinnitus-management') ?>">Tinnitus Management</a></li>
                                            <li><a href="<?= base_url('products') ?>">Hearing Aid Products</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Col 4: Get In Touch -->
                            <div class="col-lg-3 col-md-6 col-sm-6">
                                <div class="footer-box footer-box-1">
                                    <h3 class="footer-title">Get In Touch</h3>
                                    <ul class="footer-contact">
                                        <li>Email: <a href="mailto:<?= esc($contact['email']) ?>" style="color: #475569;"><?= esc($contact['email']) ?></a></li>
                                        <li>Hours: <?= esc($contact['opening_hours']) ?></li>
                                        <li>Phone: <a href="tel:<?= str_replace([' ', ','], '', explode(',', $contact['phone'])[0]) ?>" style="color: #475569;"><?= esc($contact['phone']) ?></a></li>
                                        <li>Location: <a href="<?= esc($contact['gmaps']) ?>" target="_blank" style="color: #475569;"><?= esc($contact['address']) ?></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Bottom (Copyrights) -->
            <div class="footer-bottom">
                <div class="container">
                    <div class="row align-items-lg-center">
                        <div class="col-lg-6 col-md-6 col-sm-6 text-center text-lg-start mb-2 mb-lg-0">
                            <p>&copy; <?= date('Y') ?> Swastik Speech &amp; Hearing Clinic. All rights reserved.</p>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 text-center text-lg-end">
                            <div class="copyright">
                                <p>Developed by <a href="https://suramsingh.com" target="_blank" style="color: #0f545c; text-decoration: underline; font-weight: 600;">Suram Singh</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- Footer End -->
    </div>

    <!-- Floating Quick-Contact Buttons -->
    <div class="floating-contact-buttons" style="position: fixed; bottom: 30px; right: 30px; z-index: 9999; display: flex; flex-direction: column; gap: 15px;">
        <a href="<?= esc($contact['whatsapp']) ?>" target="_blank" style="background: #25d366; color: white; width: 55px; height: 55px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 28px; box-shadow: 0 4px 10px rgba(0,0,0,0.3); transition: all 0.3s; text-decoration: none;" onmouseover="this.style.transform='scale(1.1)';" onmouseout="this.style.transform='scale(1)';">
            <i class="fa-brands fa-whatsapp"></i>
        </a>
        <a href="tel:<?= str_replace([' ', ','], '', explode(',', $contact['phone'])[0]) ?>" style="background: #0f545c; color: white; width: 55px; height: 55px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 22px; box-shadow: 0 4px 10px rgba(0,0,0,0.3); transition: all 0.3s; text-decoration: none;" onmouseover="this.style.transform='scale(1.1)';" onmouseout="this.style.transform='scale(1)';">
            <i class="fa fa-phone"></i>
        </a>
    </div>

    <!-- Jquery js -->
    <script src="<?= base_url('assets/js/jquery.min.js') ?>"></script>
    <!-- Bootstrap min js -->
    <script src="<?= base_url('assets/js/bootstrap.min.js') ?>"></script>
    <!-- magnific js -->
    <script src="<?= base_url('assets/js/jquery.magnific-popup.min.js') ?>"></script>
    <!-- aos js -->
    <script src="<?= base_url('assets/js/aos.js') ?>"></script>
    <!-- slick min js -->
    <script src="<?= base_url('assets/js/slick.min.js') ?>"></script>
    <!-- main js -->
    <script src="<?= base_url('assets/js/main.js') ?>"></script>
</body>

</html>

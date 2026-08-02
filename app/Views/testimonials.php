<?= view('includes/header') ?>

    <!--Page Header Start-->
    <section class="page-header">
        <div class="page-header-bg">
            <img src="<?= base_url('assets/img/page-header-bg.jpg') ?>" alt="Page Header Background">
        </div>
        <div class="container">
            <div class="page-header-inner">
                <h1 style="font-size: 2.2rem; font-weight: 800; line-height: 1.2; text-shadow: 0 2px 4px rgba(0,0,0,0.15);"><?= esc($page_title) ?></h1>
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="<?= base_url() ?>">Home</a></li>
                    <li><span>/</span></li>
                    <li><?= esc($page_title) ?></li>
                </ul>
            </div>
        </div>
    </section>
    <!--Page Header End-->

    <!-- Testimonials Grid Start -->
    <section class="testimonials-page py-5" style="background: #f8fafc;">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="section-label mb-2" style="display: inline-block; background: rgba(15, 84, 92, 0.08); color: #0f545c; font-size: 0.8rem; font-weight: 700; padding: 6px 16px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px;">
                        <span>Patient Feedback</span>
                    </div>
                    <h2 class="section-heading mb-3" style="font-size: 2.4rem; font-weight: 800; color: #0f545c;">Success Stories & <em>Reviews</em></h2>
                    <p style="color: #475569; font-size: 1.05rem; max-width: 600px; margin: 0 auto;">
                        Read real stories from individuals and families in Jaipur who regained their confidence through our speech and hearing rehabilitation services.
                    </p>
                </div>
            </div>

            <div class="row g-4">
                <?php foreach ($testimonials as $key => $testimonial): ?>
                    <div class="col-lg-4 col-md-6 col-sm-12" data-aos="fade-up" data-aos-delay="<?= 200 + ($key * 80) ?>">
                        <div class="testimonial-card bg-white p-4 shadow-sm" 
                             style="border-radius: 16px; border: 1px solid rgba(0,0,0,0.03); height: 100%; display: flex; flex-direction: column; justify-content: space-between; transition: all 0.3s; border-top: 4px solid #0f545c;"
                             onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 12px 30px rgba(15,84,92,0.1)';" 
                             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 25px rgba(0,0,0,0.04)';">
                            
                            <div>
                                <div class="review-star justify-content-between d-flex align-items-center mb-4">
                                    <span style="font-size: 2rem; color: rgba(15, 84, 92, 0.2); line-height: 1;">
                                        <i class="fa-solid fa-quote-left"></i>
                                    </span>
                                    <div class="rating d-flex" style="color: #ffb543;">
                                        <i class="fa-solid fa-star filled me-1"></i>
                                        <i class="fa-solid fa-star filled me-1"></i>
                                        <i class="fa-solid fa-star filled me-1"></i>
                                        <i class="fa-solid fa-star filled me-1"></i>
                                        <i class="fa-solid fa-star filled"></i>
                                    </div>
                                </div>
                                <div class="testimonial-content">
                                    <p style="font-style: italic; color: #475569; font-size: 0.95rem; line-height: 1.7; margin-bottom: 0;">
                                        "<?= esc($testimonial['text']) ?>"
                                    </p>
                                </div>
                            </div>

                            <div class="author-details mt-4 pt-3 d-flex align-items-center gap-3" style="border-top: 1px solid rgba(0,0,0,0.05);">
                                <?php
                                    // Generate a deterministic color background for the initials badge based on the patient name
                                    $colors = ['#0f545c', '#006578', '#007b8f', '#0f6f7b', '#1c5e66'];
                                    $colorIndex = abs(crc32($testimonial['name'])) % count($colors);
                                    $badgeBg = $colors[$colorIndex];
                                ?>
                                <div style="background: <?= $badgeBg ?>; width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #ffffff; font-size: 1.1rem; box-shadow: 0 3px 8px rgba(0,0,0,0.05);">
                                    <?= esc(substr($testimonial['name'], 0, 1)) ?>
                                </div>
                                <div>
                                    <h3 style="font-size: 1rem; font-weight: 700; margin: 0; color: #1e293b;"><?= esc($testimonial['name']) ?></h3>
                                    <span style="font-size: 0.8rem; color: #10b981; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
                                        <i class="fa-solid fa-circle-check"></i> Verified Patient
                                    </span>
                                </div>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <!-- Testimonials Grid End -->

    <!-- Review Call to Action Start -->
    <section class="review-cta py-5" style="background: linear-gradient(135deg, #0f545c 0%, #006578 100%); color: white;">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8 col-md-10 col-sm-12">
                    <div class="review-cta-content py-4">
                        <div class="google-badge mb-3 d-inline-flex align-items-center gap-2 px-3 py-2" style="background: rgba(255, 255, 255, 0.1); border-radius: 30px; border: 1px solid rgba(255, 255, 255, 0.15);">
                            <span style="color: #ffb543; font-size: 0.95rem; display: flex; gap: 2px;">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </span>
                            <span style="font-size: 0.9rem; font-weight: 700;">4.9 / 5.0 Rating on Google</span>
                        </div>
                        <h2 style="color: white; font-weight: 800; font-size: 2.2rem; margin-bottom: 15px;">Have You Visited Our Clinic?</h2>
                        <p style="color: rgba(255, 255, 255, 0.9); font-size: 1.1rem; max-width: 600px; margin: 0 auto 30px;">
                            Your feedback helps other families in Jaipur find the right support for speech therapy and hearing care. Share your experience with us.
                        </p>

                        <div class="d-flex flex-wrap justify-content-center gap-3">
                            <a href="https://goo.gl/maps/VL9VkGbE5YHoc8qe7" target="_blank" class="btn btn-light" style="color: #0f545c; font-weight: 700; padding: 12px 28px; border-radius: 8px; display: inline-flex; align-items: center; gap: 8px;">
                                <i class="fa-brands fa-google"></i> Write a Google Review
                            </a>
                            <a href="<?= base_url('contact-us') ?>" class="btn btn-outline-light" style="font-weight: 700; padding: 12px 28px; border-radius: 8px; border-color: rgba(255,255,255,0.4); color: white; display: inline-flex; align-items: center; gap: 8px;" onmouseover="this.style.background='rgba(255,255,255,0.1)'" onmouseout="this.style.background='transparent'">
                                <i class="fa-regular fa-calendar-check"></i> Book Appointment
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Review Call to Action End -->

<?= view('includes/footer') ?>

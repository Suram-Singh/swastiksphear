<?= view('includes/header') ?>

        <!-- Hero Start -->
        <section class="hero-area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6">
                        <div class="hero-text" data-aos="fade-up" data-aos-delay="300">
                            <div class="hero-sub-heading">
                                <span><em class="fa fa-star"></em> Trusted by 5000+ Happy Patients</span>
                            </div>
                            <h1 class="h1"><?= esc($about['consultant_name']) ?></h1>
                            <h2 class="h2">Best Speech Therapist &amp; Audiologist in Jaipur</h2>
                            <p>
                                Dr. Akash Kumar Verma provides advanced diagnosis, treatment, and support for children and adults experiencing difficulties with speech, language, communication, and hearing disorders.
                            </p>
                            <div class="group_btn">
                                <a href="https://mobileapps.setmore.com/mobile" target="_blank" class="btn btn-primary">
                                    Book Appointment
                                </a>
                                <a href="<?= base_url('about-consultant') ?>" class="btn btn-secondary">
                                    More About Me
                                </a>
                            </div>
                        </div>
                        <div class="stats counter-section">
                            <div class="row g-4">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-4" data-aos="fade-up" data-aos-delay="300">
                                    <div class="stat-box">
                                        <h2 class="counter" data-target="<?= esc($about['experience_years']) ?>" data-suffix="+">0</h2>
                                        <p>Years Experience</p>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-4" data-aos="fade-up" data-aos-delay="500">
                                    <div class="stat-box">
                                        <h2 class="counter" data-target="5000" data-format="k" data-suffix="+">0</h2>
                                        <p>Happy Patients</p>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-4" data-aos="fade-up" data-aos-delay="700">
                                    <div class="stat-box">
                                        <h2 class="counter" data-target="99" data-suffix="%">0</h2>
                                        <p>Satisfaction Rate</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6">
                        <div class="hero-img">
                            <img src="<?= base_url('assets/img/dr-akash-2.png') ?>" alt="Dr. Akash Kumar Verma" class="img-fluid">
                            <div class="hero-bar">
                                <div class="hero-info">
                                    <div class="hero-icon">
                                        <i class="fa-regular fa-calendar"></i>
                                    </div>
                                    <div class="text">
                                        <h2>Available Today</h2>
                                        <p>Book your consultation now</p>
                                    </div>
                                </div>
                                <a href="https://mobileapps.setmore.com/mobile" target="_blank" class="btn btn-primary">Book Now</a>
                            </div>
                        </div>
                        <div class="header-background"></div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Hero End -->

        <!-- About Section Start -->
        <section class="about-section" id="about">
            <div class="container">
                <div class="row align-items-lg-center">
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="about-image-wrap" data-aos="fade-right" data-aos-delay="300">
                            <div class="about-image" style="overflow: hidden; border-radius: 20px;">
                                <img src="<?= base_url('assets/img/dr-akash-1.png') ?>" alt="Dr. Akash Kumar Verma" class="img-fluid" style="width: 100%; object-fit: cover; aspect-ratio: 4/5;">
                            </div>
                            <div class="about-image-accent">
                                <img src="<?= base_url('assets/img/about-accent.webp') ?>" alt="Speech consultation" class="img-fluid">
                            </div>
                            <div class="about-experience-badge">
                                <span><?= esc($about['experience_years']) ?></span>
                                <span>Years of<br>Experience</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <div class="about-content" data-aos="fade-left" data-aos-delay="300">
                            <div class="section-label">
                                <span>About Us</span>
                            </div>
                            <h2 class="section-heading">
                                Dedicated to <em>Rebuilding</em><br>
                                Communication &amp; Hearing
                            </h2>
                            <p>
                                <?= $about['description'] ?>
                            </p>
                            <div class="highlight-box">
                                <p>
                                    <i class="fa-solid fa-quote-left"></i>
                                    We identify, evaluate, and provide treatment and support for children and adults with speech, language, and hearing disorders.
                                </p>
                            </div>
                            <div class="about-meta row">
                                <div class="col-md-12 col-sm-12 meta-item">
                                    <div class="meta-label">Consultant Name</div>
                                    <div class="meta-value"><?= esc($about['consultant_name']) ?></div>
                                </div>
                                <div class="col-md-12 col-sm-12 meta-item">
                                    <div class="meta-label">Specialty</div>
                                    <div class="meta-value">Speech-Language Pathology &amp; Audiology</div>
                                </div>
                                <div class="col-md-12 col-sm-12 meta-item">
                                    <div class="meta-label">Clinic Location</div>
                                    <div class="meta-value">Jaipur, Rajasthan</div>
                                </div>
                                <div class="col-md-12 col-sm-12 meta-item">
                                    <div class="meta-label">Availability</div>
                                    <div class="meta-value1">Mon – Sat (9:00 AM – 8:00 PM)</div>
                                </div>
                            </div>
                            <div class="about-specialties">
                                <?php foreach ($about['highlights'] as $highlight): ?>
                                    <a class="specialty-tag" href="javascript:;"><span><?= esc($highlight) ?></span></a>
                                <?php endforeach; ?>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <div class="group_btn">
                                    <a href="https://mobileapps.setmore.com/mobile" target="_blank" class="btn btn-primary">
                                        <i class="fa-regular fa-calendar-check"></i>
                                        Book Appointment
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- About Section End -->

        <!-- Service Section Start -->
        <section class="service-area">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center" data-aos="fade-up" data-aos-delay="300">
                        <div class="section-label">
                            <span>What We Offer</span>
                        </div>
                        <h2 class="section-heading">Speech &amp; Hearing <em>Services</em></h2>
                        <p>
                            Comprehensive hearing care, speech-language therapy, and occupational therapy programs customized for all age groups.
                        </p>
                    </div>
                </div>
                <div class="row services g-lg-4 g-3">
                    <?php foreach ($services as $key => $service): ?>
                        <div class="col-lg-4 col-md-6 col-sm-6" data-aos="fade-up" data-aos-delay="<?= 300 + ($key * 100) ?>">
                            <div class="service-card">
                                <div class="service-icon-wrap" style="background-color: rgba(15, 84, 92, 0.1); width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 20px; color: #0f545c;">
                                    <i class="service-icon <?= esc($service['icon']) ?>" style="font-size: 1.75rem;"></i>
                                </div>
                                <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 15px; color: #1e293b;"><?= esc($service['title']) ?></h2>
                                <p style="color: #64748b; font-size: 0.95rem; line-height: 1.6; margin-bottom: 20px;"><?= esc($service['description']) ?></p>
                                <a href="<?= base_url($service['slug']) ?>" class="service-link" style="color: #0f545c; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                                    Read More <i class="fa-solid fa-arrow-right" style="transition: transform 0.2s;"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <!-- Service Section End -->

        <!-- Testimonial Area Start -->
        <section class="testimonials-section">
            <div class="container">
                <div class="row justify-content-center text-center mb-5" data-aos="fade-up" data-aos-delay="200">
                    <div class="col-lg-8 col-md-10 col-sm-12">
                        <div class="section-label">
                            <span>Patient Voices</span>
                        </div>
                        <h2 class="section-heading">What Our Patients <em>Say</em></h2>
                        <p>
                            Real stories of recovery and satisfaction from our patients in Jaipur.
                        </p>
                    </div>
                </div>
                
                <div class="row">
                    <?php foreach ($testimonials as $key => $testimonial): ?>
                        <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="<?= 300 + ($key * 100) ?>">
                            <div class="testimonial-card" style="background: white; border-radius: 15px; padding: 30px; box-shadow: 0 5px 25px rgba(0,0,0,0.04); height: 100%; display: flex; flex-direction: column; justify-content: space-between; border-top: 4px solid #0f545c;">
                                <div>
                                    <div class="review-star justify-content-between d-flex mb-3">
                                        <span style="font-size: 2rem; color: rgba(15, 84, 92, 0.2); line-height: 1;"><i class="fa-solid fa-quote-left"></i></span>
                                        <div class="rating d-flex" style="color: #ffb543;">
                                            <i class="fa-solid fa-star filled me-1"></i>
                                            <i class="fa-solid fa-star filled me-1"></i>
                                            <i class="fa-solid fa-star filled me-1"></i>
                                            <i class="fa-solid fa-star filled me-1"></i>
                                            <i class="fa-solid fa-star filled"></i>
                                        </div>
                                    </div>
                                    <div class="testimonial-content">
                                        <p style="font-style: italic; color: #475569; font-size: 0.95rem; line-height: 1.6;">"<?= esc($testimonial['text']) ?>"</p>
                                    </div>
                                </div>
                                <div class="author-details mt-4 d-flex align-items-center gap-3">
                                    <div style="background: rgba(15, 84, 92, 0.1); width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #0f545c;">
                                        <?= substr($testimonial['name'], 0, 1) ?>
                                    </div>
                                    <div>
                                        <h3 style="font-size: 1rem; font-weight: 700; margin: 0; color: #1e293b;"><?= esc($testimonial['name']) ?></h3>
                                        <span style="font-size: 0.8rem; color: #64748b;">Verified Patient</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <!-- Testimonial Area End -->

<?= view('includes/footer') ?>

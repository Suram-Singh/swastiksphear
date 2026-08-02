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

    <!-- Service Section Start -->
    <section class="service-area py-5" style="background: #f8fafc;">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="section-label mb-2" style="display: inline-block; background: rgba(15, 84, 92, 0.08); color: #0f545c; font-size: 0.8rem; font-weight: 700; padding: 6px 16px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px;">
                        <span>What We Offer</span>
                    </div>
                    <h2 class="section-heading mb-3" style="font-size: 2.4rem; font-weight: 800; color: #0f545c;">Clinical <em>Specialties</em></h2>
                    <p style="color: #475569; font-size: 1.05rem; max-width: 600px; margin: 0 auto;">
                        Comprehensive hearing care, speech-language therapy, and occupational therapy programs customized for all age groups.
                    </p>
                </div>
            </div>
            
            <div class="row services g-lg-4 g-3">
                <?php foreach ($services as $key => $service): ?>
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4" data-aos="fade-up" data-aos-delay="<?= 200 + ($key * 100) ?>">
                        <div class="service-card bg-white p-4 shadow-sm" style="border-radius: 16px; border: 1px solid rgba(0,0,0,0.03); height: 100%; display: flex; flex-direction: column; justify-content: space-between; transition: all 0.3s; border-top: 4px solid #0f545c;" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 12px 30px rgba(15,84,92,0.1)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 25px rgba(0,0,0,0.04)';">
                            <div>
                                <div class="service-icon-wrap mb-4 d-inline-flex align-items-center justify-content-center" style="background: rgba(15, 84, 92, 0.08); width: 60px; height: 60px; border-radius: 50%; color: #0f545c; font-size: 24px;">
                                    <i class="service-icon <?= esc($service['icon']) ?>"></i>
                                </div>
                                <h3 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 12px;"><?= esc($service['title']) ?></h3>
                                <p style="font-size: 0.95rem; color: #475569; line-height: 1.6; margin-bottom: 20px;"><?= esc($service['description']) ?></p>
                            </div>
                            <div>
                                <a href="<?= base_url($service['slug']) ?>" class="service-link" style="color: #0f545c; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-size: 0.95rem;">
                                    Explore Care <i class="fa-solid fa-arrow-right" style="font-size: 0.8rem; transition: transform 0.2s;"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <!-- Service Section End -->

    <!-- Service Cta Start -->
    <section class="services-cta py-5" style="background: linear-gradient(135deg, #0f545c 0%, #006578 100%); color: white;">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8 col-md-10 col-sm-12">
                    <div class="services-cta-content py-4">
                        <div class="cta-title mb-4">
                            <h2 style="color: white; font-weight: 800; font-size: 2.2rem; margin-bottom: 12px;">Need Help Choosing a Service?</h2>
                            <p style="color: rgba(255, 255, 255, 0.9); font-size: 1.1rem; max-width: 600px; margin: 0 auto;">
                                Our audiology and speech therapy professionals are here to guide you. Contact us for a consultation.
                            </p>
                        </div>

                        <div class="d-flex flex-wrap justify-content-center gap-3">
                            <div class="group_btn d-flex flex-wrap gap-2 justify-content-center">
                                <a href="<?= base_url('contact-us') ?>" class="btn btn-light" style="color: #0f545c; font-weight: 700; padding: 12px 28px; border-radius: 8px;">
                                    <i class="fa-regular fa-calendar-check me-2"></i>Schedule Consultation
                                </a>
                                <a href="tel:<?= str_replace([' ', ','], '', explode(',', $contact['phone'])[0]) ?>" class="btn btn-outline-light" style="font-weight: 700; padding: 12px 28px; border-radius: 8px; border-color: rgba(255,255,255,0.4); color: white;" onmouseover="this.style.background='rgba(255,255,255,0.1)'" onmouseout="this.style.background='transparent'">
                                    <i class="fa-solid fa-phone me-2"></i><?= esc(explode(',', $contact['phone'])[0]) ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Service Cta End -->

<?= view('includes/footer') ?>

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

    <!--Page Content Start-->
    <section class="service-content py-5" style="background: #f8fafc;">
        <div class="container">
            <div class="row">
                <!-- Main Content Column -->
                <div class="col-lg-8 col-md-7 col-sm-12 mb-4 mb-lg-0">
                    <div class="content-main bg-white p-4 p-md-5 shadow-sm" style="border-radius: 16px; border: 1px solid rgba(0,0,0,0.03); min-height: 500px;">
                        
                        <!-- Page Intro -->
                        <div class="section-label mb-2" style="display: inline-block; background: rgba(15, 84, 92, 0.08); color: #0f545c; font-size: 0.8rem; font-weight: 700; padding: 6px 16px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px;">
                            <span>Clinic Core Values</span>
                        </div>
                        <h2 style="font-size: 2.2rem; font-weight: 800; color: #0f545c; margin-bottom: 20px;">Why Swastik Clinic?</h2>
                        
                        <p style="font-size: 1.05rem; line-height: 1.8; color: #475569; text-align: justify; margin-bottom: 25px;">
                            The swastika as a symbol of prosperity and good fortune is widely distributed throughout the ancient and modern world. The word is derived from the Sanskrit <em>svastika</em>, meaning “conducive to well-being.” True to our name, we are dedicated to fostering health and happiness by restoring your speech and hearing capabilities.
                        </p>

                        <!-- Feature Illustration -->
                        <div class="feature-illustration mb-5" style="border-radius: 12px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: 1px solid rgba(0,0,0,0.03);">
                            <img src="<?= base_url('assets/img/why-choose.jpg') ?>" alt="Why Choose Swastik Speech & Hearing Clinic" class="img-fluid w-100" style="height: auto; max-height: 350px; object-fit: cover; display: block;">
                        </div>

                        <!-- Core Pillars Grid -->
                        <h3 style="font-size: 1.4rem; font-weight: 700; color: #0f545c; border-bottom: 2px solid rgba(15, 84, 92, 0.08); padding-bottom: 8px; margin-bottom: 25px;">Our Core Strengths</h3>
                        
                        <div class="row g-4">
                            <!-- Strength 1 -->
                            <div class="col-md-6 col-sm-12">
                                <div class="strength-card p-4 h-100" style="background: rgba(15, 84, 92, 0.02); border: 1px solid rgba(15, 84, 92, 0.06); border-radius: 12px; transition: all 0.3s;" onmouseover="this.style.background='rgba(15, 84, 92, 0.04)'; this.style.transform='translateY(-3px)';" onmouseout="this.style.background='rgba(15, 84, 92, 0.02)'; this.style.transform='translateY(0)';" >
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <div style="background: #0f545c; width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.2rem; flex-shrink: 0;">
                                            <i class="fa-solid fa-microscope"></i>
                                        </div>
                                        <h4 style="font-size: 1.1rem; font-weight: 700; color: #1e293b; margin: 0;">Advanced Facility</h4>
                                    </div>
                                    <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin: 0; text-align: justify;">
                                        The clinic is well equipped with state-of-the-art diagnostic instruments which help in correct, precise, and highly reliable diagnosis of speech and hearing disorders.
                                    </p>
                                </div>
                            </div>

                            <!-- Strength 2 -->
                            <div class="col-md-6 col-sm-12">
                                <div class="strength-card p-4 h-100" style="background: rgba(15, 84, 92, 0.02); border: 1px solid rgba(15, 84, 92, 0.06); border-radius: 12px; transition: all 0.3s;" onmouseover="this.style.background='rgba(15, 84, 92, 0.04)'; this.style.transform='translateY(-3px)';" onmouseout="this.style.background='rgba(15, 84, 92, 0.02)'; this.style.transform='translateY(0)';" >
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <div style="background: #006578; width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.2rem; flex-shrink: 0;">
                                            <i class="fa-solid fa-house-medical"></i>
                                        </div>
                                        <h4 style="font-size: 1.1rem; font-weight: 700; color: #1e293b; margin: 0;">All Solutions Under One Roof</h4>
                                    </div>
                                    <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin: 0; text-align: justify;">
                                        We provide comprehensive diagnostic assessment, treatment, and ongoing therapy for all kinds of speech, language, voice, and hearing issues.
                                    </p>
                                </div>
                            </div>

                            <!-- Strength 3 -->
                            <div class="col-md-6 col-sm-12">
                                <div class="strength-card p-4 h-100" style="background: rgba(15, 84, 92, 0.02); border: 1px solid rgba(15, 84, 92, 0.06); border-radius: 12px; transition: all 0.3s;" onmouseover="this.style.background='rgba(15, 84, 92, 0.04)'; this.style.transform='translateY(-3px)';" onmouseout="this.style.background='rgba(15, 84, 92, 0.02)'; this.style.transform='translateY(0)';" >
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <div style="background: #007b8f; width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.2rem; flex-shrink: 0;">
                                            <i class="fa-solid fa-laptop-medical"></i>
                                        </div>
                                        <h4 style="font-size: 1.1rem; font-weight: 700; color: #1e293b; margin: 0;">Life-Changing Technology</h4>
                                    </div>
                                    <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin: 0; text-align: justify;">
                                        We offer the latest digital hearing aid technologies, featuring Bluetooth connectivity, rechargeability, and invisible form factors custom-fitted for all age groups.
                                    </p>
                                </div>
                            </div>

                            <!-- Strength 4 -->
                            <div class="col-md-6 col-sm-12">
                                <div class="strength-card p-4 h-100" style="background: rgba(15, 84, 92, 0.02); border: 1px solid rgba(15, 84, 92, 0.06); border-radius: 12px; transition: all 0.3s;" onmouseover="this.style.background='rgba(15, 84, 92, 0.04)'; this.style.transform='translateY(-3px)';" onmouseout="this.style.background='rgba(15, 84, 92, 0.02)'; this.style.transform='translateY(0)';" >
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <div style="background: #1c5e66; width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.2rem; flex-shrink: 0;">
                                            <i class="fa-solid fa-user-doctor"></i>
                                        </div>
                                        <h4 style="font-size: 1.1rem; font-weight: 700; color: #1e293b; margin: 0;">Qualified Specialists</h4>
                                    </div>
                                    <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin: 0; text-align: justify;">
                                        Our clinicians are licensed and postgraduates from well-known institutes. We employ evidence-based approaches to speech and audiology rehabilitation.
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Sidebar Column -->
                <div class="col-lg-4 col-md-5 col-sm-12">
                    <aside class="content-sidebar">
                        
                        <!-- Related Services Widget -->
                        <?php if (!empty($related['links'])): ?>
                            <div class="sidebar-card related-card shadow-sm p-4 bg-white mb-4" style="border-radius: 12px; border: 1px solid rgba(0,0,0,0.03);">
                                <h3 class="widget-title mb-3" style="font-size: 1.15rem; font-weight: 700; color: #0f545c; border-bottom: 2px solid rgba(15, 84, 92, 0.12); padding-bottom: 10px;">
                                    <?= esc($related['category']) ?>
                                </h3>
                                <div class="d-flex flex-column gap-2">
                                    <?php foreach ($related['links'] as $link): ?>
                                        <a href="<?= base_url($link['slug']) ?>" class="related-link d-flex align-items-center justify-content-between p-2 px-3" style="font-size: 0.9rem; font-weight: 600; border-radius: 8px; text-decoration: none; transition: all 0.25s; <?= ($link['slug'] === $active_slug) ? 'color: #ffffff; background: #0f545c; box-shadow: 0 4px 10px rgba(15, 84, 92, 0.15);' : 'color: #475569; background: rgba(15, 84, 92, 0.04);' ?>" onmouseover="if(this.style.background!=='rgb(15, 84, 92)'){this.style.background='rgba(15, 84, 92, 0.08)'; this.style.color='#0f545c';}" onmouseout="if(this.style.background!=='rgb(15, 84, 92)'){this.style.background='rgba(15, 84, 92, 0.04)'; this.style.color='#475569';}">
                                            <span><?= esc($link['title']) ?></span>
                                            <i class="fa-solid fa-angle-right" style="font-size: 0.8rem; opacity: 0.7;"></i>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Quick Consultation Banner Widget -->
                        <div class="service-card-1 shadow-sm p-4 text-center mb-4" style="border-radius: 12px; background: linear-gradient(135deg, #0f545c 0%, #006578 100%); color: white; border: none; box-shadow: 0 10px 30px rgba(15,84,92,0.15);">
                            <div class="service-icon-wrap mb-3 d-inline-flex align-items-center justify-content-center" style="background: rgba(255, 255, 255, 0.15); width: 60px; height: 60px; border-radius: 50%;">
                                <i class="service-icon fa-solid fa-heart-pulse text-white" style="font-size: 24px;"></i>
                            </div>
                            <h2 style="font-size: 1.25rem; font-weight: 700; color: white; margin-bottom: 12px;">Quick Consultation</h2>
                            <p style="font-size: 0.85rem; color: rgba(255, 255, 255, 0.85); line-height: 1.5; margin-bottom: 20px;">
                                Get a complete professional audit and consultation of Speech or Hearing issues with Dr. Akash Kumar Verma.
                            </p>
                            <a href="<?= base_url('contact-us') ?>" class="btn btn-light w-100" style="color: #0f545c; font-weight: 700; border-radius: 8px; transition: all 0.3s; padding: 10px 20px;">
                                Book Appointment <i class="fa-solid fa-arrow-right ms-1"></i>
                            </a>
                        </div>

                    </aside>
                </div>
            </div>
        </div>
    </section>
    <!--Page Content End-->

<?= view('includes/footer') ?>

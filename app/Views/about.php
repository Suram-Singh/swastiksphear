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

<?php if ($active_slug === 'about-consultant'): ?>
    <!-- Premium Doctor Profile Layout (Revamped for sticky single image, details card & clean margins) -->
    <section class="about-section about-us py-5" id="about" style="background: #ffffff; margin-top: 0 !important;">
        <div class="container">
            <div class="row align-items-start">
                <!-- Left: Doctor Portrait & Quick Details (Sticky Column) -->
                <div class="col-lg-4 col-md-5 col-sm-12 mb-4 mb-lg-0" style="position: -webkit-sticky; position: sticky; top: 120px; align-self: start; z-index: 10;">
                    <!-- Single Image -->
                    <div class="about-image-single mb-4" style="border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.06); border: 1px solid rgba(0,0,0,0.03);">
                        <img src="<?= base_url('assets/img/dr-akash-2.png') ?>" alt="Dr. Akash Kumar Verma" class="img-fluid" style="width: 100%; height: auto; display: block; object-fit: cover;">
                    </div>
                    
                    <!-- Quick Details Widget (Moved below image) -->
                    <div class="profile-details-card p-4" style="background: rgba(15, 84, 92, 0.02); border: 1px solid rgba(15, 84, 92, 0.08); border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                        <h4 style="font-size: 1.05rem; font-weight: 700; color: #0f545c; border-bottom: 2px solid rgba(15, 84, 92, 0.12); padding-bottom: 8px; margin-bottom: 15px;">Quick Details</h4>
                        <ul class="list-unstyled mb-0" style="font-size: 0.95rem; line-height: 1.6; color: #475569;">
                            <li class="mb-3">
                                <strong style="font-size: 0.75rem; text-transform: uppercase; color: #64748b; letter-spacing: 0.5px; display: block; margin-bottom: 2px;">Full Name</strong> 
                                <span style="color: #1e293b; font-weight: 600;">Dr. Akash Kumar Verma</span>
                            </li>
                            <li class="mb-3">
                                <strong style="font-size: 0.75rem; text-transform: uppercase; color: #64748b; letter-spacing: 0.5px; display: block; margin-bottom: 2px;">Specialty</strong> 
                                <span style="color: #1e293b; font-weight: 600;">Speech-Language Pathology & Audiology</span>
                            </li>
                            <li class="mb-3">
                                <strong style="font-size: 0.75rem; text-transform: uppercase; color: #64748b; letter-spacing: 0.5px; display: block; margin-bottom: 2px;">Experience</strong> 
                                <span style="color: #1e293b; font-weight: 600;">11+ Years of Clinical Practice</span>
                            </li>
                            <li class="mb-0">
                                <strong style="font-size: 0.75rem; text-transform: uppercase; color: #64748b; letter-spacing: 0.5px; display: block; margin-bottom: 2px;">Availability</strong> 
                                <span style="color: #1e293b; font-weight: 600;">Mon – Sat (9:00 AM – 8:00 PM)</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Right: Profile Details & Content -->
                <div class="col-lg-8 col-md-7 col-sm-12 ps-lg-4" data-aos="fade-left">
                    <div class="about-content">
                        <div class="section-label mb-2" style="display: inline-block; background: rgba(15, 84, 92, 0.08); color: #0f545c; font-size: 0.85rem; font-weight: 700; padding: 6px 16px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px;">
                            <span>About Consultant</span>
                        </div>
                        <h2 class="section-heading mb-3" style="font-size: 2.2rem; font-weight: 700; color: #0f545c; line-height: 1.2; margin-top: 5px;">
                            Dr. Akash Kumar Verma
                        </h2>
                        
                        <div class="page-body-content mb-4" style="text-align: justify; color: #475569; font-size: 1.05rem; line-height: 1.8;">
                            <?php 
                                // Strip images inside text column to prevent duplicates
                                $cleanBody = preg_replace('/<img[^>]+>/i', '', $content);
                                
                                // Strip duplicate H1/H4/H5 headings of doctor name & clinical role
                                $cleanBody = preg_replace('/<h1[^>]*>.*?Dr\.\s*Akash.*?<\/h1>/si', '', $cleanBody);
                                $cleanBody = preg_replace('/<h4[^>]*>.*?Akash\s*Kumar.*?<\/h4>/si', '', $cleanBody);
                                $cleanBody = preg_replace('/<h5[^>]*>.*?Director\s*\|.*?<\/h5>/si', '', $cleanBody);
                                
                                echo trim($cleanBody); 
                            ?>
                        </div>

                        <div class="d-flex flex-wrap gap-3 mt-4 pt-3" style="border-top: 1px solid rgba(0,0,0,0.06);">
                            <div class="group_btn d-flex flex-wrap gap-2">
                                <a href="<?= base_url('contact-us') ?>" class="btn btn-primary" style="background: #0f545c; border-color: #0f545c; padding: 12px 28px; font-weight: 700; border-radius: 8px;">
                                    <i class="fa-regular fa-calendar-check me-2"></i>Book Appointment
                                </a>
                                <a href="tel:<?= str_replace([' ', ','], '', explode(',', $contact['phone'])[0]) ?>" class="btn btn-secondary" style="background: rgba(15, 84, 92, 0.08); border-color: transparent; color: #0f545c; padding: 12px 28px; font-weight: 700; border-radius: 8px;" onmouseover="this.style.background='rgba(15, 84, 92, 0.15)'" onmouseout="this.style.background='rgba(15, 84, 92, 0.08)'">
                                    <i class="fa-solid fa-phone me-2"></i><?= esc(explode(',', $contact['phone'])[0]) ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php else: ?>
    <style>
        .page-body-content {
            font-size: 1.05rem;
            line-height: 1.8;
            color: #334155;
        }
        .page-body-content p {
            margin-bottom: 20px;
            text-align: justify;
        }
        .page-body-content img {
            max-width: 100%;
            height: auto;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(15, 84, 92, 0.08);
            margin: 20px 0;
            display: block;
        }
        /* Handle floated images in legacy content */
        .page-body-content img[style*="float: left"],
        .page-body-content img[style*="float:left"] {
            float: left !important;
            margin-right: 25px !important;
            margin-top: 5px !important;
            max-width: 300px !important;
        }
        .page-body-content img[style*="float: right"],
        .page-body-content img[style*="float:right"] {
            float: right !important;
            margin-left: 25px !important;
            margin-top: 5px !important;
            max-width: 300px !important;
        }
        @media (max-width: 767px) {
            .page-body-content img[style*="float"] {
                float: none !important;
                margin: 15px auto !important;
                max-width: 100% !important;
            }
        }
        .page-body-content h1, 
        .page-body-content h2, 
        .page-body-content h3 {
            color: #0f545c;
            font-weight: 700;
            margin-top: 30px;
            margin-bottom: 15px;
        }
        .page-body-content ul.content-list {
            margin-bottom: 25px;
            padding-left: 0;
        }
        .page-body-content ul.content-list li {
            position: relative;
            list-style: none;
            padding-left: 25px;
            margin-bottom: 10px;
        }
        .page-body-content ul.content-list li::before {
            content: "\f00c";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            position: absolute;
            left: 0;
            color: #0f545c;
        }
    </style>

    <!-- Service Hero Start -->
    <?php
        // Resolve a context-aware image for the hero banner
        $heroImage = 'assets/img/department.jpg'; // default theme image
        $categoryName = $related['category'] ?? 'Clinical Specialty';
        
        if ($categoryName === 'Speech Therapy') {
            $heroImage = 'assets/img/services/children.jpg';
        } elseif ($categoryName === 'Audiology') {
            $heroImage = 'assets/img/services/infant.jpg';
        } elseif ($categoryName === 'Hearing Aids & Tinnitus') {
            $heroImage = 'assets/img/services/adults.jpg';
        }
    ?>
    <section class="service-hero py-5" style="background: #ffffff; border-bottom: 1px solid rgba(15, 84, 92, 0.06);">
        <div class="container">
            <div class="service-hero-content">
                <div class="row align-items-lg-center">
                    <div class="col-lg-6 col-md-6 col-sm-12 mb-4 mb-md-0">
                        <div class="service-hero-text">
                            <div class="section-label mb-3" style="display: inline-block; background: rgba(15, 84, 92, 0.08); color: #0f545c; font-size: 0.8rem; font-weight: 700; padding: 6px 16px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px;">
                                <span><?= esc($categoryName) ?></span>
                            </div>
                            <h2 class="section-heading mb-3" style="font-size: 2.4rem; font-weight: 800; color: #0f545c; line-height: 1.2;"><?= esc($page_title) ?></h2>
                            <p style="font-size: 1.05rem; line-height: 1.6; color: #475569; margin-bottom: 25px;">
                                <?= esc($description) ?>
                            </p>

                            <div class="service-meta d-flex flex-wrap gap-4 mb-4" style="border-top: 1px solid rgba(0,0,0,0.06); border-bottom: 1px solid rgba(0,0,0,0.06); padding: 15px 0;">
                                <div class="service-item d-flex align-items-center gap-2" style="font-size: 0.95rem; font-weight: 600; color: #334155;">
                                    <i class="fa-regular fa-clock" style="color: #0f545c; font-size: 1.1rem;"></i>
                                    <span>30–45 minutes</span>
                                </div>
                                <div class="service-item d-flex align-items-center gap-2" style="font-size: 0.95rem; font-weight: 600; color: #334155;">
                                    <i class="fa-solid fa-user-doctor" style="color: #0f545c; font-size: 1.1rem;"></i>
                                    <span>Dr. Akash Kumar Verma</span>
                                </div>
                                <div class="service-item d-flex align-items-center gap-2" style="font-size: 0.95rem; font-weight: 600; color: #334155;">
                                    <i class="fa-solid fa-star" style="color: #ffb543; font-size: 1.1rem;"></i>
                                    <span>5.0 Rating</span>
                                </div>
                            </div>
                            
                            <div class="d-flex flex-wrap gap-2">
                                <div class="group_btn d-flex flex-wrap gap-2">
                                    <a href="<?= base_url('contact-us') ?>" class="btn btn-primary" style="background: #0f545c; border-color: #0f545c; padding: 12px 24px; font-weight: 700; border-radius: 8px;">
                                        <i class="fa-regular fa-calendar-check me-2"></i>Book Appointment
                                    </a>
                                    <a href="tel:<?= str_replace([' ', ','], '', explode(',', $contact['phone'])[0]) ?>" class="btn btn-secondary" style="background: rgba(15, 84, 92, 0.08); border-color: transparent; color: #0f545c; padding: 12px 24px; font-weight: 700; border-radius: 8px;" onmouseover="this.style.background='rgba(15, 84, 92, 0.15)'" onmouseout="this.style.background='rgba(15, 84, 92, 0.08)'">
                                        <i class="fa-solid fa-phone me-2"></i><?= esc(explode(',', $contact['phone'])[0]) ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12 text-center text-md-end">
                        <div class="service-hero-image" style="box-shadow: 0 15px 35px rgba(0,0,0,0.06); border-radius: 16px; overflow: hidden; display: inline-block;">
                            <img src="<?= base_url($heroImage) ?>" alt="<?= esc($page_title) ?>" class="img-fluid" style="max-height: 380px; width: 100%; object-fit: cover; aspect-ratio: 4/3;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--Service Hero End -->

    <!--Page Content Start-->
    <section class="service-content py-5" style="background: #f8fafc;">
        <div class="container">
            <div class="row">
                <!-- Main Content Column -->
                <div class="col-lg-8 col-md-7 col-sm-12 mb-4 mb-lg-0">
                    <div class="content-main bg-white p-4 p-md-5 shadow-sm" style="border-radius: 16px; border: 1px solid rgba(0,0,0,0.03); min-height: 500px; line-height: 1.8; color: #334155; font-size: 1.02rem;">
                        <div class="page-body-content">
                            <?= $content ?>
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
<?php endif; ?>

<?= view('includes/footer') ?>

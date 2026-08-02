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

    <!-- Contact Area Start -->
    <section class="contact-area py-5" id="contact" style="background: #f8fafc;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <div class="section-label mb-2" style="display: inline-block; background: rgba(15, 84, 92, 0.08); color: #0f545c; font-size: 0.8rem; font-weight: 700; padding: 6px 16px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px;">
                        <span>Get In Touch</span>
                    </div>
                    <h2 class="section-heading mb-3" style="font-size: 2.4rem; font-weight: 800; color: #0f545c;">Schedule Your <em>Consultation</em></h2>
                    <p style="color: #475569; font-size: 1.05rem; max-width: 600px; margin: 0 auto;">
                        Have questions about speech therapy, hearing tests, or hearing aids? Reach out to us, and our team will get back to you within one business day.
                    </p>
                </div>
            </div>
            
            <div class="row align-items-start">
                <!-- Contact Info Column -->
                <div class="col-lg-5 col-md-6 col-sm-12 mb-4 mb-lg-0">
                    <div class="contact-info bg-white p-4 p-md-5 shadow-sm" style="border-radius: 16px; border: 1px solid rgba(0,0,0,0.03);">
                        <h3 style="font-size: 1.4rem; font-weight: 700; color: #0f545c; margin-bottom: 12px;">Contact Information</h3>
                        <p style="color: #475569; font-size: 0.95rem; line-height: 1.6; margin-bottom: 30px;">
                            Feel free to reach out via phone, email, or by completing the appointment request form. We look forward to welcoming you to our clinic.
                        </p>
                        
                        <div class="contact-cards d-flex flex-column gap-3">
                            <!-- Card 1: Address -->
                            <div class="contact-card d-flex align-items-start gap-3 p-3" style="background: rgba(15, 84, 92, 0.03); border-radius: 12px; border-left: 4px solid #0f545c;">
                                <div class="contact-card-icon" style="color: #0f545c; font-size: 1.4rem; flex-shrink: 0; padding-top: 2px;">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                                <div class="contact-card-text">
                                    <strong style="display: block; color: #0f545c; font-size: 0.95rem; margin-bottom: 4px;">Clinic Address</strong>
                                    <a href="<?= esc($contact['gmaps']) ?>" target="_blank" style="color: #334155; font-size: 0.9rem; text-decoration: none; line-height: 1.4; display: block;">
                                        <?= esc($contact['address']) ?>
                                    </a>
                                </div>
                            </div>
                            
                            <!-- Card 2: Phone -->
                            <div class="contact-card d-flex align-items-start gap-3 p-3" style="background: rgba(15, 84, 92, 0.03); border-radius: 12px; border-left: 4px solid #0f545c;">
                                <div class="contact-card-icon" style="color: #0f545c; font-size: 1.3rem; flex-shrink: 0; padding-top: 2px;">
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                                <div class="contact-card-text">
                                    <strong style="display: block; color: #0f545c; font-size: 0.95rem; margin-bottom: 4px;">Phone Number</strong>
                                    <a href="tel:<?= str_replace([' ', ','], '', explode(',', $contact['phone'])[0]) ?>" style="color: #334155; font-size: 0.9rem; text-decoration: none; display: block;">
                                        <?= esc($contact['phone']) ?>
                                    </a>
                                </div>
                            </div>
                            
                            <!-- Card 3: Email -->
                            <div class="contact-card d-flex align-items-start gap-3 p-3" style="background: rgba(15, 84, 92, 0.03); border-radius: 12px; border-left: 4px solid #0f545c;">
                                <div class="contact-card-icon" style="color: #0f545c; font-size: 1.3rem; flex-shrink: 0; padding-top: 2px;">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                                <div class="contact-card-text">
                                    <strong style="display: block; color: #0f545c; font-size: 0.95rem; margin-bottom: 4px;">Email Address</strong>
                                    <a href="mailto:<?= esc($contact['email']) ?>" style="color: #334155; font-size: 0.9rem; text-decoration: none; display: block;">
                                        <?= esc($contact['email']) ?>
                                    </a>
                                </div>
                            </div>
                            
                            <!-- Card 4: Hours -->
                            <div class="contact-card d-flex align-items-start gap-3 p-3" style="background: rgba(15, 84, 92, 0.03); border-radius: 12px; border-left: 4px solid #0f545c;">
                                <div class="contact-card-icon" style="color: #0f545c; font-size: 1.3rem; flex-shrink: 0; padding-top: 2px;">
                                    <i class="fa-solid fa-clock"></i>
                                </div>
                                <div class="contact-card-text">
                                    <strong style="display: block; color: #0f545c; font-size: 0.95rem; margin-bottom: 4px;">Working Hours</strong>
                                    <span style="color: #334155; font-size: 0.9rem; display: block; line-height: 1.4;">
                                        <?= esc($contact['opening_hours']) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Form Column -->
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <div class="contact-form-wrap bg-white p-4 p-md-5 shadow-sm" style="border-radius: 16px; border: 1px solid rgba(0,0,0,0.03);">
                        <form id="contactForm" method="post" action="javascript:void(0);" onsubmit="alert('Thank you! Your request has been received. Our clinic team will contact you shortly.'); this.reset();">
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="form-group mb-3">
                                        <label class="form-label" for="firstName" style="font-weight: 600; color: #334155; font-size: 0.9rem; margin-bottom: 6px;">First Name</label>
                                        <input type="text" id="firstName" class="form-control" placeholder="John" required style="border-radius: 8px; border: 1px solid rgba(15,84,92,0.15); padding: 10px 14px; font-size: 0.95rem;">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="form-group mb-3">
                                        <label class="form-label" for="lastName" style="font-weight: 600; color: #334155; font-size: 0.9rem; margin-bottom: 6px;">Last Name</label>
                                        <input type="text" id="lastName" class="form-control" placeholder="Doe" required style="border-radius: 8px; border: 1px solid rgba(15,84,92,0.15); padding: 10px 14px; font-size: 0.95rem;">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="form-group mb-3">
                                        <label class="form-label" for="email" style="font-weight: 600; color: #334155; font-size: 0.9rem; margin-bottom: 6px;">Email Address</label>
                                        <input type="email" id="email" class="form-control" placeholder="john@email.com" required style="border-radius: 8px; border: 1px solid rgba(15,84,92,0.15); padding: 10px 14px; font-size: 0.95rem;">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="form-group mb-3">
                                        <label class="form-label" for="phone" style="font-weight: 600; color: #334155; font-size: 0.9rem; margin-bottom: 6px;">Phone Number</label>
                                        <input type="tel" id="phone" class="form-control" placeholder="+91 72328-03280" required style="border-radius: 8px; border: 1px solid rgba(15,84,92,0.15); padding: 10px 14px; font-size: 0.95rem;">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label" for="service" style="font-weight: 600; color: #334155; font-size: 0.9rem; margin-bottom: 6px;">Service Required</label>
                                <select id="service" class="form-control" style="border-radius: 8px; border: 1px solid rgba(15,84,92,0.15); padding: 10px 14px; font-size: 0.95rem; height: auto;">
                                    <option value="">Select a service…</option>
                                    <option>Speech Therapy Consultation</option>
                                    <option>Audiological / Hearing Evaluation</option>
                                    <option>BERA / OAE Diagnostic Test</option>
                                    <option>Hearing Aid Selection & Fitting</option>
                                    <option>Tinnitus Management</option>
                                    <option>Speech-Language Therapy Session</option>
                                    <option>Other</option>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label" for="preferredDate" style="font-weight: 600; color: #334155; font-size: 0.9rem; margin-bottom: 6px;">Preferred Appointment Date</label>
                                <input type="date" id="preferredDate" class="form-control" style="border-radius: 8px; border: 1px solid rgba(15,84,92,0.15); padding: 10px 14px; font-size: 0.95rem;">
                            </div>
                            <div class="form-group mb-4">
                                <label class="form-label" for="message" style="font-weight: 600; color: #334155; font-size: 0.9rem; margin-bottom: 6px;">Additional Information / Message</label>
                                <textarea id="message" class="form-control" rows="4" placeholder="Describe symptoms or request details…" style="border-radius: 8px; border: 1px solid rgba(15,84,92,0.15); padding: 10px 14px; font-size: 0.95rem;"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100" style="background: #0f545c; border-color: #0f545c; padding: 12px 20px; font-weight: 700; border-radius: 8px;">
                                <i class="fa-solid fa-paper-plane me-1"></i> Send Booking Request
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Contact Area End -->

    <!-- Map Area Start -->
    <div class="doctor-map-area py-5" style="background: #ffffff; border-top: 1px solid rgba(0,0,0,0.03);">
        <div class="container">
            <div class="doctor-map-box shadow-sm" style="border-radius: 16px; overflow: hidden; height: 450px; border: 1px solid rgba(0,0,0,0.03);">
                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d14239.12322376714!2d75.7949634!3d26.8469232!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x38b66d20d525f9b!2sSwastik%20Speech%20And%20Hearing%20Clinic!5e0!3m2!1shi!2sin!4v1596339050828!5m2!1shi!2sin" width="100%" height="100%" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
    <!-- Map Area End -->

<?= view('includes/footer') ?>

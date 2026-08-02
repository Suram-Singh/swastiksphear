<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class SiteData extends BaseConfig
{
    public static $siteName = 'Swastik Speech & Hearing Clinic';
    
    public static $contact = [
        'phone' => '+91 7232803280, 7232813281',
        'phone_link' => '+917232803280',
        'email' => 'wecare@swastiksphear.com',
        'address' => 'S1 A, Mata Colony, Near Durgapura Water Tank, Durgapura, Jaipur, Rajasthan',
        'whatsapp' => 'https://wa.me/917232803280/?text=',
        'gmaps' => 'https://goo.gl/maps/VL9VkGbE5YHoc8qe7',
        'opening_hours' => 'Mon – Sat: 9:00 AM – 8:00 PM',
    ];

    public static $socials = [
        'facebook' => 'https://www.facebook.com/SwastikSpeechandHearingClinic',
        'twitter' => 'https://twitter.com/SwastikSpeech',
        'instagram' => 'https://www.instagram.com/swastik_speech_hearing_clinic/',
        'linkedin' => 'https://www.linkedin.com/in/swastik-speech-and-hearing-clinic-041969204/',
        'youtube' => 'https://www.youtube.com/channel/UCzAxw6Y8m93zAH2q4uGvKvQ',
        'gmaps' => 'https://goo.gl/maps/VL9VkGbE5YHoc8qe7'
    ];
    
    public static $sliders = [
        [
            'image' => 'assets/img/01.jpg',
            'title' => 'Speech Therapy',
            'subtitle' => 'Professional Care & Treatment',
            'description' => 'Helping children and adults overcome communication barriers with customized therapy plans.',
            'link' => 'speech-introduction'
        ],
        [
            'image' => 'assets/img/02.jpg',
            'title' => 'Hearing & Audiology Solutions',
            'subtitle' => 'Meet Experienced Audiologists',
            'description' => 'Comprehensive hearing assessments and digital hearing aid fittings in Jaipur.',
            'link' => 'hearing-test-introduction'
        ],
        [
            'image' => 'assets/img/03.jpg',
            'title' => 'Newborn Hearing Screening',
            'subtitle' => 'Early Identification is Key',
            'description' => 'Advanced BERA & OAE tests to detect hearing issues in infants and toddlers.',
            'link' => 'newborn-hearing-screening'
        ]
    ];
    
    public static $about = [
        'title' => 'About Swastik Speech & Hearing Clinic',
        'subtitle' => 'Welcome to Swastik',
        'experience_years' => 11,
        'consultant_name' => 'Dr. Akash Kumar Verma',
        'description' => "We will help you hear the sounds that you have been missing for so long. We believe in relationships, not transactions. Swastik Speech and Hearing Clinic is a premier speech and hearing rehabilitation clinic functioning in Jaipur. Swastik Speech and Hearing Clinic was started in the year 2015.<br><br>At Swastik Speech and Hearing Clinic, we identify, evaluate and provide treatment and support for children and adults with speech, language & hearing disorders. We offer a comprehensive list of programs, services and supports that include auditory-verbal therapies, children's audiology services and cochlear implant programs, management of developmental disorders, early intervention services and aural rehabilitation programs.",
        'highlights' => [
            'Empathetic & Personalized Care',
            'State-of-the-Art Testing Facility',
            'Experienced & Friendly Professionals',
            'Advanced Hearing Aid Trial & Fitting'
        ]
    ];

    public static $testimonials = [
        [
            'name' => 'Shehnazneen Khan',
            'text' => 'Fantastic experience. I have consulted with Dr. Akash for my mother in law. The kind of consultation and treatment he offered is just commendable. My mother in law is very much comfortable now, happy with the everything service, consultation, quality of the product proposed and even the post treatment experience is very good. Quality of a good doctor is he is just a call away. Highly recommended.'
        ],
        [
            'name' => 'Sunil Sharma',
            'text' => 'Wonderful experience. A doctor who treats his patients like family. Dr. Akash is one of a gem and a perfectionist in his specialization. Suggested superb quality options and my mother is super happy now. Highly recommended.'
        ],
        [
            'name' => 'Fagun Naiyyer',
            'text' => 'Dr. Akash is best Speech therapist in Jaipur. Very Nice Handling Super Friendly, Smooth Consult, Familiar with the Patient. I am Super Satisfied.'
        ],
        [
            'name' => 'Jyoti Bhati',
            'text' => 'Perfect Clinic, very Efficient Doctor with good knowledge and empathetic with patients as well. Must visit for any advice and trial of hearing aids were excellent. Nice Behaviour of Doctor and one of the great clinic to get rid off from ear problem.'
        ],
        [
            'name' => 'Sushma Mehra',
            'text' => 'Hi it\'s my wonderful experience with Dr. Akash. He is very friendly and helpful in nature. He always understood basic root of issue and advise solution with easy approach what can be done. Clinic is clear and hygienic. Handling of different case he always have different methods. I will strongly recommend for visit any speech problem and ENT problem with child. Thanks Dr. Akash for your support.'
        ],
        [
            'name' => 'Indu Bala Nath',
            'text' => 'We came to the clinic with the purpose of New born hearing screening of my child (master yash). This clinic is well equipped for handling new born child and also clean and hygienic environment makes it more comfortable. The testing facility of OAE & BERA for my child went excellent and Doctor explained each report thoroughly.'
        ]
    ];

    public static $services = [
        [
            'slug' => 'preterm-neonates',
            'title' => 'Preterm And Term Neonates - 0 to 27 Days',
            'description' => 'Oto-Acoustic Emission Test (OAE), Brainstem Evoked Response Audiometry (BERA) Screening and Diagnostic.',
            'image' => 'assets/img/pic-1.jpg',
            'icon' => 'fa-solid fa-baby'
        ],
        [
            'slug' => 'infants-toddlers',
            'title' => 'Infants And Toddlers – 28 Days to 23 Months',
            'description' => 'Early detection of hearing issues. BERA and OAE diagnostic testing for infants under two years.',
            'image' => 'assets/img/pic-2.jpg',
            'icon' => 'fa-solid fa-child-reaching'
        ],
        [
            'slug' => 'children-care',
            'title' => 'Children – 2 Years to 11 Years',
            'description' => 'Speech and language therapy, auditory verbal training, sensory integration, and psychological assessment.',
            'image' => 'assets/img/pic-3.jpg',
            'icon' => 'fa-solid fa-children'
        ],
        [
            'slug' => 'adolescents-care',
            'title' => 'Adolescents - 12 Years to 17 Years',
            'description' => 'Treatment for articulation issues, fluency disorders, voice therapy, and hearing rehabilitation.',
            'image' => 'assets/img/pic-4.jpg',
            'icon' => 'fa-solid fa-person'
        ],
        [
            'slug' => 'adults-care',
            'title' => 'Adults - 18 Years to 59 Years',
            'description' => 'Hearing assessments, pure tone audiometry, speech audiometry, and customized digital hearing aids.',
            'image' => 'assets/img/pic-5.jpg',
            'icon' => 'fa-solid fa-users'
        ],
        [
            'slug' => 'geriatric-care',
            'title' => 'Geriatric / Senior Citizen – 60 and Above',
            'description' => 'Hearing loss assessments, aural rehabilitation, tinnitus management, and senior-friendly hearing aids.',
            'image' => 'assets/img/pic-6.jpg',
            'icon' => 'fa-solid fa-person-cane'
        ]
    ];

    public static $menu = [
        [
            'title' => 'Home',
            'slug' => '/'
        ],
        [
            'title' => 'About Us',
            'children' => [
                ['title' => 'About Consultant', 'slug' => 'about-consultant'],
                ['title' => 'Why Choose Us', 'slug' => 'why-choose-us'],
                ['title' => 'Vision & Mission', 'slug' => 'vision-and-mission'],
                ['title' => 'Testimonials', 'slug' => 'testimonials']
            ]
        ],
        [
            'title' => 'Speech Therapy',
            'children' => [
                ['title' => 'Introduction', 'slug' => 'speech-introduction'],
                ['title' => 'Speech & Language Therapy', 'slug' => 'speech-language-therapy'],
                ['title' => 'Delayed Speech & Language', 'slug' => 'delayed-speech-and-language-development'],
                ['title' => 'Articulation Disorder', 'slug' => 'articulation-disorder'],
                ['title' => 'Fluency Disorders (Stuttering)', 'slug' => 'fluency-disorders'],
                ['title' => 'Voice Disorders', 'slug' => 'voice-disorders'],
                ['title' => 'Neurological Speech & Language', 'slug' => 'neurological-speech-and-language-disorder'],
                ['title' => 'Swallowing Disorders/Dysphagia', 'slug' => 'swallowing-disorders-dysphagia'],
                ['title' => 'Online Speech Therapy', 'slug' => 'online-speech-therapy'],
                ['title' => 'Occupational Therapy', 'slug' => 'occupational-therapy'],
                ['title' => 'Sensory Integration', 'slug' => 'sensory-integration'],
                ['title' => 'Neuro-Developmental Therapy', 'slug' => 'neuro-developmental-therapy'],
                ['title' => 'ABA Therapy', 'slug' => 'aba-therapy'],
                ['title' => 'Feeding & Swallowing', 'slug' => 'feeding-swallowing-therapy'],
                ['title' => 'Special Education', 'slug' => 'special-education']
            ]
        ],
        [
            'title' => 'Audiology',
            'children' => [
                ['title' => 'Hearing Test Introduction', 'slug' => 'hearing-test-introduction'],
                ['title' => 'Ear & Hearing', 'slug' => 'ear-and-hearing'],
                ['title' => 'Types & Degree of Hearing Loss', 'slug' => 'types-of-hearing-loss'],
                ['title' => 'Pure Tone Audiometry', 'slug' => 'pure-tone-audiometry'],
                ['title' => 'Impedance Audiometry', 'slug' => 'impedance-audiometry'],
                ['title' => 'Sound Field Audiometry', 'slug' => 'sound-field-audiometry'],
                ['title' => 'Speech Audiometry', 'slug' => 'speech-audiometry'],
                ['title' => 'Eustachian Tube Function Test', 'slug' => 'eustachian-tube-function-test'],
                ['title' => 'OAE', 'slug' => 'oae'],
                ['title' => 'BERA', 'slug' => 'bera'],
                ['title' => 'BERA / OAE Test (Child)', 'slug' => 'bera-oae-test'],
                ['title' => 'Newborn Hearing Screening', 'slug' => 'newborn-hearing-screening'],
                ['title' => 'Aided Audiometry', 'slug' => 'aided-audiometry'],
                ['title' => 'Special Audiological Tests', 'slug' => 'special-audiological-tests'],
                ['title' => 'Speech Banana', 'slug' => 'speech-banana'],
                ['title' => 'Glycerol Test', 'slug' => 'glycerol-test']
            ]
        ],
        [
            'title' => 'Hearing Aids & Tinnitus',
            'children' => [
                ['title' => 'Need for Hearing Aids', 'slug' => 'need-for-hearing-aids'],
                ['title' => 'Types of Hearing Aids', 'slug' => 'type-of-hearing-aids'],
                ['title' => 'Hearing Aid Selection & Fitting', 'slug' => 'hearing-aid-selection-and-fitting'],
                ['title' => 'Hearing Aids for Special Needs', 'slug' => 'hearing-aids-for-special-needs'],
                ['title' => 'Hearing Aid Repair & Maintenance', 'slug' => 'hearing-aid-repair-and-maintenance'],
                ['title' => 'Tinnitus Introduction', 'slug' => 'tinnitus'],
                ['title' => 'Types of Tinnitus', 'slug' => 'types-of-tinnitus'],
                ['title' => 'Assessment of Tinnitus', 'slug' => 'assessment-of-tinnitus'],
                ['title' => 'Tinnitus Management', 'slug' => 'tinnitus-management']
            ]
        ],
        [
            'title' => 'Gallery',
            'slug' => 'gallery'
        ],
        [
            'title' => 'Contact Us',
            'slug' => 'contact-us'
        ]
    ];
    public static $pages = [
        'about-consultant' => [
            'title' => 'About Consultant - Swastik Speech & Hearing Clinic',
            'description' => 'Meet Dr. Akash Kumar Verma, experienced speech therapist and audiologist in Jaipur, offering world-class care.',
            'content' => '<h4>Akash Kumar Verma</h4>
                     <h5>Director | Swastik Speech and Hearing Clinic <br>
Sr. Audiologist &amp; Speech Therapist From Last Five Years<br>
Proprietor of Swastik Speech &amp; Hearing Clinic<br>
RCI Registration No – A34983<br>
ISHA Life Membership No – L17113118</h5>

					
<p>Akash Kumar Verma is RCI Registered Audiologist and Speech Language Pathologist. He is experienced in the field of speech &amp; hearing and service provider at various centres of Jaipur (Rajasthan). He has expertise in Hearing &amp; Speech Evaluation, Hearing Aid Fitting &amp; Speech Therapies for individuals of all ages (neonates 1 day to older adults).</p>

<p>He obtained his Bachelor’s (2013) and Master’s (2015) Degree in Audiology and Speech Language Pathology from Central Government College (AYJNIHH, affiliated from Maharashtra university of Health Sciences) under Ministry of Social Justice &amp; Empowerment from Mumbai. </p>

<p>He is Life Member of Indian Speech &amp; Hearing Association.</p>

<p>He is serving guest faculty &amp; internal as well as external examiners at various institutes running courses of speech &amp; hearing field.<br>
To upgrade knowledge related to currents updates, he attends various workshops, seminars, webinars, hands on training and conferences of speech &amp; Hearing 
He is associated with all major companies proving hearing aid in the market and also has a very vast experience of fitting all type and styles of hearing aid (Body Level, Behind the ear, In the Ear/Canal, Completely in the canal, Invisible in the canal, Receiver in the Canal, CROS, Open Fit Behind the ear).<br>
As social corporate responsibility, we conduct and operate free consultation camps to rural as well as under developed areas, so that nobody will remain untouched and untreated. Due to Pandemic (COVID 19) free online consultations are still going on regularly.<br>
He provides Home visits for Hearing evaluation, Hearing Aid Trial &amp; Fitting and Online Speech Consultations and Therapies in the COVID 19 Pandemic. </p>


<h4>Experience :</h4>
<ul class="content-list">
<li>Founder &amp; Director– Swastik Speech &amp; Hearing Clinic, Durgapura, Jaipur</li>
<li>Consultant Audiologist &amp; Speech Therapist –Siddham ENT Centre LLP (NABH Accredited)</li>
<li>Ex Visiting Consultant Audiologist &amp; Speech Therapist – Neo clinic, Mansarovar, Jaipur</li>
<li>Ex Visiting Consultant Speech Therapist –Jeevan Rekha Superspeciality  Hospital, Jagatpura,Jaipur</li>
<li>Ex Guest Faculty Audiology – Research Education and Audiological Development Society (READS), Jaipur </li>
<li>Ex Guest Faculty Audiology –  Panna Dhay Hearing Impaired Teachers Training Center, Tonk </li>
<li>Ex Consultant Audiologist &amp; Speech Therapist –Jaipur National University Institute for Medical Sciences and Research Centre, Jagatpura, Jaipur</li>
<li>Ex Visiting Consultant Audiologist &amp; Speech Therapist – Apex Hospital, Malviya Nagar, Jaipur (NABH Accredited)</li>
<li>He has completed his Internship in Hospitals of Mumbai (Sion Hospital, Wadia Hospital)</li>
</ul>




		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'why-choose-us' => [
            'title' => 'Why Choose Us - Swastik Speech & Hearing Clinic',
            'description' => 'Discover what makes Swastik the top-rated speech and hearing rehabilitation clinic in Jaipur.',
            'content' => '<div class="legacy-cleaned">
                            <img class="img-fluid" src="{base_url}assets/img/why-choose.jpg" alt="">
                    </div>
                
                    

                     
					
<h3 class="content-heading">Why swastik speech &amp; hearing clinic?</h3>
<p>The swastika as a symbol of prosperity and good fortune is widely distributed throughout the ancient and modern world. The word is derived from the sanskrit svastika, meaning “conducive to well-being."</p>

                       <p>The clinic is well equipped with best instruments which help in correct and reliable diagnosis of the disease.</p>
                       <p>We provide solutions for all kinds of speech and hearing problem under one roof.</p>
                       <p>We offer best and life changing technology to hearing impaired infants, children and adults.</p>
                       <p>Qualified professional, those are post graduate in the field from well known institution to rehabilitate people with speech and hearing disability.</p>



		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'vision-and-mission' => [
            'title' => 'Vision & Mission - Swastik Speech & Hearing Clinic',
            'description' => 'Our vision is to empower individuals through comprehensive, state-of-the-art speech and hearing rehabilitation.',
            'content' => '<div class="legacy-cleaned">
                            <img class="img-fluid" src="{base_url}assets/img/vision.jpg" alt="">
                        </div>
                
                    

                       
					
<h3 class="content-heading">Vision</h3>
                       <p>Our vision is to be the premier provider of speech and hearing services in every community that we serve.</p>
                       <p>Mitigation the suffering of disabled to create ray of happiness</p>






                <div class="legacy-cleaned">
                            <img class="img-fluid" src="{base_url}assets/img/mission.jpg" alt="">
                        </div>
                
                
                
                
<h3 class="content-heading">Mission</h3>

                       
                       <p>Our mission is to give people with communication and hearing disorders the same opportunity to socialize as those with 
                       normal auditory-visual abilities.</p>
                       <p>Help people rediscover the joy of hearing voices of their loved ones</p>
                       <p>Efffortless listening and hearing in all enviornment</p>
                       <p>Develop effective communication skills</p>
                       <p>Patient satisfaction</p>
                       <p>Offer best technology</p>
                       <p>Offer best reahabilitative services to infant, children and adults with speech, communication and hearing problems.</p>


<hr>
 				

                       					
			
		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'speech-language-therapy' => [
            'title' => 'Speech & Language Therapy - Swastik Speech & Hearing Clinic',
            'description' => 'Comprehensive speech and language therapy for children and adults experiencing communication difficulties.',
            'content' => 'Improves articulation, vocabulary, comprehension, social communication, and fluency.
                  Speech &amp; Language Therapy supports children who experience delays or difficulties in speaking, understanding language, or expressing themselves clearly. Our therapists use play-based and interactive methods to improve vocabulary, speech clarity, social communication, and comprehension. With early intervention, children develop stronger communication skills that enhance learning and boost self-esteem.
               
            
         
      
      
      
      
      
      
      <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
         <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
      
      
      
      
      
      
      
      <!--<script src="vendor/countTo/jquery.countTo.js"></script>
         <script src="vendor/form-validation/jquery.form.js"></script>
         <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
      
      <!-- Custom Scripts -->
      
      <!--<script src="color/color.js"></script>
         <script src="js/bmi-calculator.js"></script>-->
      
      <!--<script src="form/forms.js"></script>-->'
        ],
        'occupational-therapy' => [
            'title' => 'Occupational Therapy - Swastik Speech & Hearing Clinic',
            'description' => 'Helping children develop essential motor skills and perform daily functions independently.',
            'content' => 'Builds fine/gross motor, self-care, attention, and independence through play-based, goal-oriented activities.
                     <br><br>
                     Occupational Therapy helps children build the skills they need for daily activities such as dressing, feeding, writing, and play. By focusing on fine motor development, hand-eye coordination, sensory processing, and self-care routines, occupational therapy empowers children to become independent, confident, and successful in both school and home environments.'
        ],
        'sensory-integration' => [
            'title' => 'Sensory Integration - Swastik Speech & Hearing Clinic',
            'description' => 'Sensory integration therapy to help children properly process and respond to sensory inputs.',
            'content' => 'Helps children process sensory input (sound, touch, movement) to reduce sensitivities and improve focus.
            <br><br>
            Sensory Integration therapy supports children who struggle with processing touch, sound, movement, or other sensory inputs. Difficulties in this area may affect attention, behavior, or learning. Through fun, structured sensory activities, children learn to regulate their responses, improve focus, and participate more fully in everyday routines at school and home.'
        ],
        'neuro-developmental-therapy' => [
            'title' => 'Neuro-Developmental Therapy - Swastik Speech & Hearing Clinic',
            'description' => 'Specialized therapeutic interventions for children with neurological conditions.',
            'content' => 'Facilitates optimal movement patterns, posture, and functional skills through neuro-motor techniques.
            <br><br>
            Neuro-Developmental Therapy (NDT) is designed for children with developmental delays or neurological conditions affecting movement. Using guided play and structured exercises, our therapists encourage proper posture, balance, and coordination. This therapy supports children in reaching important developmental milestones and gaining independence in mobility and everyday tasks.'
        ],
        'aba-therapy' => [
            'title' => 'ABA Therapy - Swastik Speech & Hearing Clinic',
            'description' => 'Applied Behavior Analysis (ABA) therapy for children with autism and developmental disorders.',
            'content' => 'Evidence-based behavior support improving communication, learning, and daily living skills.
            <br><br>
            Applied Behavior Analysis (ABA) Therapy helps children, particularly those with autism or developmental challenges, learn essential skills through positive reinforcement and step-by-step teaching. ABA focuses on communication, social interaction, behavior management, and self-care. With individualized plans, children make steady progress, gaining confidence and independence in daily life.'
        ],
        'feeding-swallowing-therapy' => [
            'title' => 'Feeding & Swallowing Therapy - Swastik Speech & Hearing Clinic',
            'description' => 'Specialized care and treatment for pediatric and adult swallowing and feeding disorders.',
            'content' => 'Assists with oral-motor skills, textures, and safe swallowing for comfortable mealtimes.
            <br><br>
            Feeding &amp; Swallowing Therapy supports children who have difficulties chewing, swallowing, or transitioning to solid foods. Our therapists gently build oral motor strength and coordination while addressing picky eating, texture sensitivities, or aspiration risks. The goal is to make mealtimes safe, stress-free, and nourishing for both children and their families.'
        ],
        'bera-oae-test' => [
            'title' => 'BERA / OAE Test - Swastik Speech & Hearing Clinic',
            'description' => 'Early detection hearing tests for newborns and infants using BERA & OAE diagnostics.',
            'content' => '
        <div class="services-details-content">
            <h3 class="mb-4" style="color: #0f545c; font-weight: 800; font-size: 1.8rem; border-bottom: 2px solid rgba(15, 84, 92, 0.08); padding-bottom: 12px;">BERA / OAE Test</h3>
            
            <p class="lead mb-4" style="font-size: 1.15rem; color: #1e293b; font-weight: 500; line-height: 1.7;">
                Early detection hearing tests for newborns and infants using BERA &amp; OAE diagnostics.
            </p>

            
            <p><strong>Brainstem Evoked Response Audiometry (BERA)</strong> and <strong>Otoacoustic Emissions (OAE)</strong> are advanced, non-invasive electrophysiological tests used to evaluate the hearing pathway. These tests are particularly crucial for newborns, infants, and young children who cannot respond to traditional hearing tests.</p>
            <div class="row mt-4">
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Why are BERA & OAE Important?</h5>
                    <ul class="ps-3">
                        <li>Early detection of hearing loss in infants (first 6 months is critical).</li>
                        <li>Safe, objective, and pain-free evaluation.</li>
                        <li>Evaluates the auditory nerve pathway to the brainstem.</li>
                        <li>Assists in diagnosing auditory neuropathy.</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Our Testing Standards</h5>
                    <ul class="ps-3">
                        <li>Tested in a quiet, sound-treated clinical environment.</li>
                        <li>Conducted by Dr. Akash Kumar Verma, experienced audiologist.</li>
                        <li>Advanced diagnostic equipment with precise calibrations.</li>
                        <li>Detailed explanation of test graphs and recommendations.</li>
                    </ul>
                </div>
            </div>


        </div>'
        ],
        'hearing-aids' => [
            'title' => 'Hearing Aids - Swastik Speech & Hearing Clinic',
            'description' => 'Top brand digital hearing aids and personalized fittings in Jaipur.',
            'content' => 'Evaluation, fitting, and follow-up care for pediatric hearing devices.
            <br><br>
            For children with hearing loss, hearing aids provide essential support in developing language, communication, and learning. Our specialists ensure accurate testing, personalized fittings, and adjustments to make hearing aids comfortable and effective. With better hearing, children can participate fully in school, play, and social interactions.
            <br><br>'
        ],
        'cochlear-implants' => [
            'title' => 'Cochlear Implants - Swastik Speech & Hearing Clinic',
            'description' => 'Cochlear implant programs and dynamic visual auditory mapping solutions.',
            'content' => 'Candidacy guidance, mapping, and habilitation support for implant users.
            <br><br>
            Cochlear implants are advanced devices that help children with severe to profound hearing loss who do not benefit from hearing aids. With proper evaluation, surgical support, and post-implant training, children can develop listening and speaking skills, giving them a stronger foundation for learning and communication in their formative years.'
        ],
        'auditory-training' => [
            'title' => 'Auditory Training - Swastik Speech & Hearing Clinic',
            'description' => 'Post-fitting auditory-verbal training to help you maximize your hearing aids or cochlear implants.',
            'content' => 'Structured listening activities to improve sound detection, discrimination, and comprehension.
            <br><br>
            Auditory Training Aids are designed to help children with hearing loss improve their listening, comprehension, and speech recognition. Through engaging activities and structured listening exercises, children learn to process sounds more effectively. This training enhances the benefits of hearing aids or cochlear implants, making everyday communication easier.'
        ],
        'vision-therapy' => [
            'title' => 'Vision Therapy - Swastik Speech & Hearing Clinic',
            'description' => 'Therapy programs to improve visual skills, coordination, and information processing.',
            'content' => 'Exercises and strategies to strengthen visual tracking, coordination, and processing.
            <br><br>
            Vision Therapy helps children who struggle with eye coordination, tracking, or focusing—skills essential for reading and learning. Through guided eye exercises and visual-motor activities, children strengthen their visual processing abilities. This therapy is particularly helpful for children with lazy eye, eye strain, or difficulties in classroom tasks, boosting academic and daily performance.'
        ],
        'psychological-assessment' => [
            'title' => 'Psychological Assessment & Therapy - Swastik Speech & Hearing Clinic',
            'description' => 'Clinical psychological testing, counseling, and therapeutic support for developmental disorders.',
            'content' => 'Cognitive, behavioral, and socio-emotional assessments with personalized counseling plans.
            <br><br>
            Psychological Assessment &amp; Therapy helps identify learning difficulties, attention challenges, behavioral concerns, and emotional needs in children. Using standardized tools and child-friendly sessions, our psychologists provide insights and personalized support. Therapy focuses on building coping skills, emotional regulation, self-esteem, and resilience, helping children thrive both at home and in school.'
        ],
        'school-readiness-program' => [
            'title' => 'School Readiness Program - Swastik Speech & Hearing Clinic',
            'description' => 'Early intervention and school readiness preparation for children with special needs.',
            'content' => 'Pre-academic, social, and behavioral foundations for a confident school start.
            <br><br>
            The School Readiness Program is designed for preschool-aged children to develop the skills they need before entering formal schooling. Through structured play and interactive learning, children build early literacy, numeracy, social interaction, and self-care habits. The program ensures children feel confident, independent, and ready to succeed in a school setting.'
        ],
        'special-education' => [
            'title' => 'Special Education - Swastik Speech & Hearing Clinic',
            'description' => 'Individualized educational services tailored for children with special learning needs.',
            'content' => 'Individualized education plans (IEPs), remedial teaching, and inclusive learning support.
            <br><br>
            Special Education provides tailored learning support for children with developmental delays, learning disabilities, or special needs. With individualized education plans, modified teaching methods, and small-group support, we help each child learn at their own pace. The focus is on building confidence, academic skills, and independence, ensuring children reach their fullest potential.'
        ],
        'ear-and-hearing' => [
            'title' => 'Ear & Hearing - Swastik Speech & Hearing Clinic',
            'description' => 'Understanding ear anatomy, hearing wellness, and how to prevent hearing loss.',
            'content' => '<p><b>Hearing, or Auditory Perception,</b> is the ability to perceive sounds by detecting vibrations, changes in the pressure of the surrounding medium through time, through an organ such as the ear. The academic field concerned with hearing is auditory science.</p>
               
                <h4>How Do We Hear
                </h4><p>Human Ear is Divided into Three Parts-</p>




                <div class="legacy-cleaned">
                            <img class="img-fluid" src="{base_url}assets/img/services/m-ear1.jpg" alt="">
                        </div>
                    
                    
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="{base_url}assets/img/services/m-ear2.jpg" alt="">
                        </div>
                    
                    
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="{base_url}assets/img/services/m-ear3.jpg" alt="">
                        </div>
                    




 

                <p><b>Outer Ear-</b> It Comprises of Pinna (Auricle) and Ear Canal (External Auditory Canal)</p>
                <p><b>Role of Outer Ear in Hearing</b></p>
                <p>Sound Enters through Auricle and passes via the ‘S Shaped’ Ear canal and Hit the Tympanic Membrane and sets TM into Vibration</p>
                <!-- <a href="https://www.hear-the-world.com/en/knowledge/hearing/how-hearing-works" class="one-clink" target="_blank">How Do Hearing Aids Works</a> -->
                <p><b>Middle ear -</b> It comprises of Ear Drum (Tympanic Membrane), Ossicular Chain (Malleus, Incus and Stapes), Eustachian Tube (Connects Middle ear to Naspharynx).</p>
                <strong>Role of Middle Ear in Hearing</strong>
                <p>Vibrating Ear Drum transfers this Vibration to the Ossicular Chain which is connected to the Inner Ear (Cochlea)</p>
                <p><b>Inner Ear-</b> it comprises of Fluid Filled Cochlea (Responsible for changing Acoustic  Vibrations received from Outer and Middle ear to Electrical Energy) and Vesibular System (Responsible for Balance). This converted Electrical energy is taken to the Central Audiotory System in the Brain Via VIIIth Cranial Nerve i.e Vestibulo-Cochlear Nerve or called as Auditory Nerve</p>
                <strong>Role of Inner Ear in Hearing </strong>
                <p>Vibration from Ossiciular Chain transferred to the fluid filled Cochlea. Then this vibration is carried over to thousands of tiny HAIR CELLS  (Outer and Inner Hair Cells).</p>
                <p>The movement of the Cochlear Fluids vibrates these Tiny Hair Cells and this in turn releases the Neurotransmitter material and this is picked up by the Auditory Nerve and the Signal is Carried to the Brain via the Auditory Nerve, which turns it to the sound that we Recognize and Understand. </p>
                <h4>“SO ITS THE BRAIN WHICH HELPS IN UNDERSTANDING OF SPEECH SOUNDS NOT THE EAR”</h4>                       					
			
		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'types-of-hearing-loss' => [
            'title' => 'Types & Degree of Hearing Loss - Swastik Speech & Hearing Clinic',
            'description' => 'Learn about conductive, sensorineural, and mixed hearing loss, and their degrees.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services/types-of-hearing-loss.jpg" alt=""/>
                        </div>
                    </div>-->
                    


 

<p>Hearing loss can be defined as a partial or total inability to Hear Environmental or Speech Sounds.<br>
Hearing loss may be present at birth (Congenital) or Acquired at any time afterwards.<br>
Hearing loss may occur in one (Monoaural) or both (Bilateral) Ears.<br>
Hearing loss can be temporary or permanent. <br>
Hearing loss related to Age usually affects both ears and is due to cochlear hair cell loss.<br>
Deaf people usually have little to no residual hearing.</p>



	<h3 class="content-heading">Types of Hearing Loss</h3>
<p>Hearing loss can be categorised according to which part of the auditory system is damaged. There are 3 basic types of hearing loss.</p>

<p class="midpic"><img src="{base_url}assets/img/services/sensorineural-hearing.jpg"><strong>Sensorineural hearing</strong> loss occurs when there is damage to the inner ear (cochlea) or the nerve pathways from the inner ear to the brain.</p>

<p class="midpic"><img src="{base_url}assets/img/services/conductive-hearing-loss.jpg"><strong>Conductive hearing</strong> loss occurs when sound does not travel effectively through the outer ear canal to the eardrum and the ossicles of the middle ear.</p>


<p class="midpic"><img src="{base_url}assets/img/services/mixed-hearing-loss.jpg"><strong>Mixed hearing</strong> loss occurs when there is a problem in both the conductive pathway (outer and middle ear) and the inner ear (cochlea) or auditory nerve.</p>


 
<h3 class="content-heading">Classification of Hearing Loss</h3>
<h4>Degree of Hearing Loss</h4>

<p><img class="img-fluid" src="{base_url}assets/img/services/degree-hearing-loss.jpg" alt=""></p>


In children, hearing problems can affect the ability to learn spoken language, and in adults it can create difficulties with social interaction and at work                      					
			
		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'hearing-test-introduction' => [
            'title' => 'Hearing Test Introduction - Swastik Speech & Hearing Clinic',
            'description' => 'Introduction to our audiometric evaluations, testing environments, and standard test procedures.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                    </div>-->
                    


 		
<p>Hearing Loss can be Congenital (By Birth) or may be acquired later in ages. It can be gradual, progressive or may occur suddenly. To detect presence of Hearing Loss, one must go through the Audiological Tests for timely treatment and/or intervention.
Audiology Tests comprises of a series of tests used to detect presence of Hearing Loss in an individual and, if so, it also measures the Type, Degree as well as Configuration of Hearing Loss.</p>

<h4>Who all should take Hearing (Audiological) Test?</h4>
<p>Hearing tests can be done for peoples of all ages, even for those also who do not exhibit signs of hearing loss. Many people misses its presence because of its gradual presence in day to day life and people usually adapts to the subtle changes in their hearing ability over time. Person, who suspects signs of Hearing loss, must go for Hearing Test. Early the Diagnosis is made, successful treatment or intervention can be given.</p>


		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'pure-tone-audiometry' => [
            'title' => 'Pure Tone Audiometry - Swastik Speech & Hearing Clinic',
            'description' => 'Standard pure tone air and bone conduction testing to measure hearing sensitivity.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                </div>-->
                    


 		
<p>Audiometry is a Gold standard test for Detection &amp; Identification of Hearing Loss (Type and Degree of Hearing Loss). PTA is a clinical Procedure for measurement of Hearing Ability in the form of a Graph (known as Audiogram) with Standardized Symbols depicting Right ear and Left ear Thresholds across Different Frequencies representing our hearing ability from Low Pitch (Frequency) to High Pitch (Frequency) Sounds. It employs Pure Tones which are Specific and Single Frequency Tone. Due to which this test gained its name as Pure Tone Audiometry.<br>

Pure tone Audiometry is a subjective test and the test procedure must be conducted in a Sound proof or sound treated Room because test results can be affected due to Noise. PTA requires Two- Room Setup for test administration. One for the Tester and other sound Proof or sound treated room where patients sits and performs the test as instructed by an Qualified and Registered Audiologist.<br>
Pure Tone Audiometry required checking hearing ability, effect on hearing due to various pathologies, effect of medicines (ototoxic) that impacts hearing, monitor gradual or progressive hearing loss, impact of loud noises on workers working with Noisy machinery in day to day life, impact of degenerative changes on hearing, assessment of false hearing loss (Functional Hearing loss)</p>

<!-- <ul>
<li>To check hearing sensitivity / ability</li>
<li>To identify effect of various pathologies of Ear on Hearing Ability</li>
<li>To assess ototoxic effects of medicine</li>
<li>To assess effect of loud noises on hearing ( especially of Persons having Occupation employing Loud Noises as the part of their Job)</li>
<li>To monitor progressive hearing loss</li>
<li>To assess degenerative changes of hearing i.e. Presbycusis / Age Related Hearing Loss </li>
<li>To identify Malingering / Pseudohypacusis  of hearing loss</li>
</ul> -->

		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'impedance-audiometry' => [
            'title' => 'Impedance Audiometry - Swastik Speech & Hearing Clinic',
            'description' => 'Middle ear function tests including tympanometry and acoustic reflex evaluations.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                    </div>-->
                    


 	
<p>The primary purpose of impedance audiometry is to determine the status of the tympanic membrane and middle ear via tympanometry. The secondary purpose of this test is to evaluate acoustic reflex pathways, which include cranial nerves (CN) VII and VIII and the auditory brainstem.</p>	
<p>This is an objective test of Hearing. Term Impedance means the ‘opposition’.  This test measures Opposition offered by the middle ear system in the flow of acoustic / Sound energy.
This test help in assessing  Ear Drum Mobility with the negative and Positive Pressure variation, Ear canal Volume and Stapedial Reflexes.</p>

<h4>This test is completed in the Two Steps</h4>
<div class="expect-timeline my-4"><div class="expect-step"><div class="expect-dot">1</div><div class="expect-text"><h2>Tympanometry</h2><p>this tests the Ear drum mobility and shows results in the form of Graphical Representation called Tympanogram. This Tympanogram Tells about the Possible Cause of Middle Ear Pathology (Example- Early / Late Stages of Chronic Supporative Otitis Media, Perforation of Ear Drum, Otosclerosis Etc.)</p></div></div><div class="expect-step"><div class="expect-dot">2</div><div class="expect-text"><h2>Acoustic Reflexes</h2><p>This test assesses the Neural Pathway (Ipsilateral and Contralateral Pathways).</p></div></div></div>



<p>Impedance Audiometry helps in finding about the Movements of Ear Drum, Eustachian Tube Function, identifying about status of ossicular chain, presence of Fluid inside Middle ear, Facial Nerve integrity. </p>

<!-- <h4>Indications for Impedance Audiometry-</h4>
<ul>
<li>To identify Tympanic Membrane Movement (Normal, Stiff or Flaccid)</li>
<li>To identify patency of Eustachian Tube</li>
<li>To Identify Ossicular Chain Fixation, Continuity & Discontinuity</li>
<li>To identify Middle Ear Fluid</li>
<li>To identify Malingering of hearing loss</li>
<li>To assess facial nerve integrity</li>
</ul> -->



		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'sound-field-audiometry' => [
            'title' => 'Sound Field Audiometry - Swastik Speech & Hearing Clinic',
            'description' => 'Acoustic testing in a calibrated speaker environment, ideal for toddlers and children.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                    </div>-->
                    


 		
<p>This test is performed via loudspeaker placed at 45 degree angle &amp; at 1 meter distance; auditory stimulus (Warble Tone, Narrow band Noise and Speech Stimulus) are presented. This test is useful in assessment of hearing in young children, difficult to test population, to assess benefit of hearing devices, correlating the results of different audiometry tests.</p>


<!-- <h4>Indications-</h4>
<ul>
<li>Assessment of hearing in young children</li>
<li>Assessment of hearing in difficult to test population</li>
</ul>

<p>To assess benefits of hearing devices</p> -->



		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'speech-audiometry' => [
            'title' => 'Speech Audiometry - Swastik Speech & Hearing Clinic',
            'description' => 'Evaluations that test word recognition and speech threshold levels.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                    </div>-->
                    


 		
<p>Speech is used as the stimulus to get information about ability to hear and understand speech. In this a speech material comprising of Low and High Pitch sounds, Voiced and Unvoiced sounds are incorporated to get the best results about hearing of an individual. This test results can help in correlating results of Pure tone audiometry example- if loss is in high pitch sounds, the high pitch sounds while speech audiometry could not be heard or may be misinterpreted.</p>


<h4>Speech Tests</h4>
<p><b>SAT (Speech Awareness Threshold) / SDT (Speech Detection Threshold)</b><br>
This is the minimum level of speech a person can detect in decibel (dB)</p>

<p><b>SRT (Speech Reception Threshold)</b><br>
This test is done using Spondee Word list presentation and the level at which listener repeats Spondee word list minimum 50% of the time. </p>

<p><b>SDS (Speech Discrimination Score) / WRS (Word Recognition Score)</b><br>
This test is done using PB words and results are calculated in percentage</p>

<p><b>MCL (Most Comfortable Loudness Level)</b><br>
This is the level at which listener feels the sound comfortably loud without any discomfort </p>

<p><b>UCL (Uncomfortable Loudness Level)</b><br>
This is the level at which listener feels the sound uncomfortable because of its loudness.</p>



<!-- <h4>Indications</h4>
<ul>
<li>Normal hearing with difficulty in speech understanding</li>
<li>Hearing loss with difficulty in speech understanding</li>
<li>To assess auditory deprivation</li>
<li>To assess auditory tolerance</li>
<li>Prior hearing aid fitting (Prognostic tool)</li>
</ul> -->




		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'eustachian-tube-function-test' => [
            'title' => 'Eustachian Tube Function Test - Swastik Speech & Hearing Clinic',
            'description' => 'Assessment of eustachian tube pressure equalization function.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                    </div>-->
                    


 		
<p>Otoacoustic Emissions or OAEs are resulted because of the movement in the cochlear hair cells and are very soft in nature. A Normal or Healthy Middle Ear (Free from any anomalies) is must for recording of OAEs. Presence of OAE means a Healthy Cochlear Function.</p>

<p>In general we use Two Types of OAEs in the Clinical Settings</p>
<div class="expect-timeline my-4"><div class="expect-step"><div class="expect-dot">1</div><div class="expect-text"><h2>Transient Evoked Otoacoustic Emissions (TEOAE) are generated by the Outer Hair cells of Cochlea in a response to a brief or transient acoustic click sound. TEOAEs are most indicated in the Pediatric Population (New Born or Child).</h2></div></div><div class="expect-step"><div class="expect-dot">2</div><div class="expect-text"><h2>Distortion Product Otoacoustic Emissions (DPOAE) are the result of Distortion Product aroused because of two Pure tone Sound stimuli which are of two different frequencies interacted in the Cochlea at Outer Hair Cell Level.</h2></div></div></div>


<p>Hearing Loss is increasing now a day and can occur at any age and there is a need for the technologies which can increase the diagnosis at early age. OAE is very helpful in diagnosing Hearing loss at the very early age and is very important tool in New Born Hearing Screening, Screening Premature or Full term baby, in diagnosis of auditory neuropathy, Functional Hearing Loss, Noise Induced Hearing Loss, Tinnitus.</p>


<!-- <h4>Indications</h4>
<ul>
<li>Blocking or Heaviness Sensation in Ear</li>
<li>Fullness, Snapping or Popping sensation in Ear</li>
<li>Fluctuating Hearing Loss</li>
<li>Tinnitus</li>
</ul> -->


		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'oae' => [
            'title' => 'OAE (Otoacoustic Emissions) - Swastik Speech & Hearing Clinic',
            'description' => 'Measuring inner ear hair cell responses, widely used in newborn hearing screening.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                    </div>-->
                    


 		
<p>Otoacoustic Emissions or OAEs are resulted because of the movement in the cochlear hair cells and are very soft in nature. A Normal or Healthy Middle Ear (Free from any anomalies) is  must for recording of OAEs. Presence of OAE means a Healthy Cochlear Function.</p>

<p><strong>In general we use Two Types of OAEs in the Clinical Settings</strong><br>
1.	Transient Evoked Otoacoustic Emissions (TEOAE) are generated by the Outer Hair cells of Cochlea in a response to a brief or transient acoustic click sound. TEOAEs are most indicated in the Pediatric Population (New Born or Child).<br>
2.	Distortion Product Otoacoustic Emissions (DPOAE) are the result of Distortion Product aroused because of two Pure tone Sound stimuli which are of two different frequencies interacted in the Cochlea at Outer Hair Cell Level. </p>


<h4>Indications</h4>
<ul class="content-list">
<li>To screen newborn’s hearing </li>
<li>To screen Premature or Term Babies</li>
<li>To rule out Auditory Neuropathy Spectrum Disorder</li>
<li>To monitor Ototoxicity</li>
<li>To assess suspected Functional Hearing Loss</li>
<li>Tinnitus</li>
<li>Noise or Music Exposure</li>
</ul>


		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'bera' => [
            'title' => 'BERA (Brainstem Evoked Response Audiometry) - Swastik Speech & Hearing Clinic',
            'description' => 'Objective neuro-electrical assessment of the auditory pathway from ear to brain.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                    </div>-->
                    


 		
<p>Brainstem Evoked Response Audiometry or Auditory Brainstem Response Audiometry helps in identifying hearing ability of an individual who cannot perform the routine hearing assessment and performed under natural or induced sleep. This test is categorized under Electrophysiological Tests of Hearing and does not require active participation of an individual.
This test helps in identifying hearing ability of population who cannot perform routine test of hearing due to age, physical or mental problems, in differentiating cochlear and retrocochlear pathologies, assessing hearing in cases with Microtia, Anotia, Atresia, Ear Tags,or Stenosis of ear canal etc. Assessment of Auditory Neuropathy etc.</p>
<p>There are Three Types of BERA/ABR</p>
<div class="expect-timeline my-4"><div class="expect-step"><div class="expect-dot">1</div><div class="expect-text"><h2>Threshold Estimation BERA/ABR</h2><p>This tests hearing level of an individual.</p></div></div><div class="expect-step"><div class="expect-dot">2</div><div class="expect-text"><h2>High rate</h2><p>For differentiating cochlear VS retrocochlear pathology</p></div></div><div class="expect-step"><div class="expect-dot">3</div><div class="expect-text"><h2>Bone Conduction BERA/ABR</h2><p>This help in cases where normal BERA/ ABR via headphones cannot be done because of microtia, anotia, stenosis of ear canal.</p></div></div></div>







<!-- <h4>Indications</h4>
<ul>
<li>Estimating hearing levels of difficult-to-test patients</li>
<li>Evaluating patients with suspected Retrocochlear Pathology</li>
<li>Diagnosis of Auditory Neuropathy Spectrum Disorder</li>
<li>To Assess hearing in Congenital Malformations of Ear cases such as Microtia, Atresia, Stenosis of Ear Canal, Anotia, Ear Tags & Mondini deformity</li>
<li>To assess Functional Hearing Loss</li>
</ul> -->


		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'newborn-hearing-screening' => [
            'title' => 'Newborn Hearing Screening - Swastik Speech & Hearing Clinic',
            'description' => 'Early screening using non-invasive OAE & BERA technology for all infants.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                    </div>-->
                    


 		
<p>Out of every 1000 children born in India, there may be 5–6 such children who cannot hear properly. Because there are no visual indicators, most hearing-impaired children who are not screened at birth are not identified until between 1½ and 3 years of age, which is well beyond the critical period for healthy speech and language development. However, with the help of newborn hearing screening, a hearing-impaired child can be identified and treated early. In such a case, the child will most likely develop language, speech, and social skills comparable to his or her normal-hearing peers, and thus avoid a lifetime of hearing-loss related disabilities. Human nervous system has plasticity hence early intervention is needed.<br>

Every individual has a right to lead a healthy life. Communication disorder like hearing impairment has its onset very early in life. Only through systematic early detection programs will infants with hearing loss can be assured of a chance to develop their full potential to become fully active, contributing, and integrated members of society. For their sake and ours, we cannot afford to waste any more time. Regardless of the age of onset, all children with hearing loss require prompt identification and intervention by appropriate professionals.
Many protocols for hearing screening in newborns are used across globe. India is a developing country and we must take care of cost effectiveness. So the protocol which is very suitable for Indian scenario is OAE followed by BERA (Two Stage Protocol).</p>


<h4>Two Stage Protocol</h4>
<ul class="content-list">
<li><strong>OAE-</strong> After 24 Hours of Birth and Before Discharging from the Hospital<br>
	OAE Pass and New Born have No High Risk Factor<br>
No need for Futher Test and Parents are Adviced to monitor Speech, Language and Communication Milestones at home</li>

	<li>OAE if Refer or Fail<br>
Newborn rescreening at 1 months of age is required. <br>
If again Fails or Refer at 1 month s of age. Diagnostic Test at 3 months of age is required to be administered.</li>
</ul>




	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'aided-audiometry' => [
            'title' => 'Aided Audiometry - Swastik Speech & Hearing Clinic',
            'description' => 'Evaluating hearing performance in a sound field while wearing hearing aids.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                    </div>-->
                    


 		
<p>This test is done via loudspeaker and uses different type of auditory stimulus such as narrow/white band nose, warble tones and speech stimulus (Live or Recorded).the test is done in closed sound proof or sound treated room via loudspeaker placed at45 degrees and 1 meter distance. This test is useful in selection of hearing aid, benefit from hearing aid monaurally and binaurally, candidacy for cochlear implants and other implantable devices, benefit from cohlear implant or other implantable devices, need of programming or reprogramming, need for assistive listening devices, need for repair or change of receiver power in hearing aids.</p>


<!-- <h4>Rationale –</h4>
<ul>
<li>Selection of Hearing Aid or other implantable devices</li>
<li>Monitoring of Hearing Aid Performance</li>
<li>Monitoring of Cochlear Implants and other implantable devices performance</li>
<li>Justification of need for programming or Re-programming</li>
<li>Decision taking for Hearing Aid Change</li>
<li>Determine need of Hearing Device Repair</li>
</ul> -->


		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'special-audiological-tests' => [
            'title' => 'Special Audiological Tests - Swastik Speech & Hearing Clinic',
            'description' => 'Advanced diagnostics including SISI, TDT, and STAT to identify retrocochlear pathologies.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                    </div>-->
                    


 		

<p>To Differentiate Cochlear versus Reterocochlear Site of lesions, we need special audiological tests</p>

<h4>Tone Decay Test (TDT)</h4>
<p>Principle of TDT is based upon Auditory Adaptation Phenomenon and is diagnostic procedure for identifying Retrocochlear pathology.</p>

<p><b>Short Increment Sensitivity Index (SISI)</b></p>
<p>This test is based on Difference Limen of Intensity (DLI) which refers to ability of the ear to detect the smallest change in intensity (as small as 1 dB change) and is diagnostic procedure for identifying Cochlear Pathology.</p>


<!-- <p>In cases with symptoms of Vertigo, Benign paroxysmal positional vertigo (BPPV), Vomiting (Nausea), Tinnitus (Monoaural or Binaural) indicates the need for differentiation between Cochlear and Reterocochlear Site of lesion. For this we need Special Audiological Tests like  Tone Decay Test (TDT) and Short Increment Sensitivity Index (SISI)</p>

<h4>Tone Decay Test (TDT)</h4>
<p>It is based on auditory adaptation phenomenon. It is a powerful diagnostic procedure for identifying Retrocochlear Pathology.</p>

<h4>Short Increment Sensitivity Index (SISI)</h4>
<p>It is based on Difference Limen for Intensity (DLI). In this ears ability to detect very small changes in intensity is measured. Individuals with cochlear loss are able to detect small increments in intensity (as small as 1 dB). This is a powerful diagnostic test for identifying Cochlear Pathology.</p> -->


		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'speech-banana' => [
            'title' => 'Speech Banana - Swastik Speech & Hearing Clinic',
            'description' => 'An educational audiogram mapping highlighting speech frequencies and volumes.',
            'content' => '<p>All the conversation speech sounds fall in the banana like region of an audiogram called as Speech Banana. Speech Banana plays crucial role while testing Pure Tone Audiometry, Sound Field Audiometry or Aided Audiometry. More the Pure Tone Threshold, Sound Field thresholds or Aided Threshold fall out of the Speech Banana Range more will be the Speech Understanding Difficulty perceived by an Individual Being tested.</p>
 

		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'glycerol-test' => [
            'title' => 'Glycerol Test - Swastik Speech & Hearing Clinic',
            'description' => 'Diagnostic test used in assessing Meniere\'s disease and inner ear fluid balance.',
            'content' => '<p>Glycerol dehydrated inner ear and hence improves the cochlear function and hearing. This test is useful in diagnosis of Meniere’s Disease. This test can be done in cases with Fluctuating SNHL, Episodic Vertigo, Ear Heaviness and Tinnitus or Vertigo Cases. </p>

<div class="expect-timeline my-4"><div class="expect-step"><div class="expect-dot">1</div><div class="expect-text"><h2>Glycerol Test Positive</h2><p>This suggests of Endolymphatic hydrops contributing to hearing loss, vertigo and tinnitus. In these cases Diuretics are usually prescribed</p></div></div><div class="expect-step"><div class="expect-dot">2</div><div class="expect-text"><h2>Glycerol Test Negative</h2><p>Normal Audition or may be in cases with other cochlear deafness</p></div></div></div>




		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'speech-introduction' => [
            'title' => 'Speech Introduction - Swastik Speech & Hearing Clinic',
            'description' => 'Overview of speech therapy, speech production disorders, and treatment strategies.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                    </div>-->
                    



<h2 class="content-heading">Introduction</h2> 
<ul class="content-list">		
<li>Speech &amp; Language Pathologist (SLPs) provide speech &amp; language therapy to prevent, assesses, diagnose, and treat Speech, Language, Social-Communication, Cognitive-Communication and Swallowing Disorders in Children and Adults.</li>
<li>Speech is the sounds we produce / pronounce with the help of different articulators of mouth (example- lips, tongue, soft palate etc.). But, if the sounds are not understood by others due to Speech, Articulation, Voice or Fluency errors, it is indicative for the Speech, Articulation, Voice or Fluency Problems.</li>
<li>SLPs/ STs help in developing Normal Speech, Language, Articulation, Voice or Fluency.</li>
<li>Speech Therapy is an art and needs patience for results or outcomes in the child or adult.</li>
<li>As soon as the problem observed, there is an urgent need for the Speech Therapy and better will be the outcome. Late the Problem Diagnosed, Late will be the speech or language intervention, poorer will be the outcomes.</li>
<li>SLPs / STs must be registered under RCI.</li>
<li>Results are great if the session activities are carried over to at the home as well as with frequent and regular follow ups. </li>
</ul>

<p>At Swastik Speech &amp; Hearing Clinic, we works with Patients, Parents and families so that they have the best possible understanding of patient’s communication difficulties and active involvement of patient and their families increases chances of successful outcomes.<br>
We also collaborate with other Health care providers such as Paediatrician, Physicians, Occupational Therapist, Physiotherapist and Psychologist who are involved in the care of patients.<br>
We employ both Intensive and Evidence Based Speech Therapy Model which helps us in achieving best outcomes in the Patient.<br>
Our Therapist maintains National Certification through the Rehabilitation Council of India and licensure. The speech-language pathologist participates in on going continuing education opportunities to remain current in best diagnostic and treatment Practice.</p>


		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'delayed-speech-and-language-development' => [
            'title' => 'Delayed Speech & Language Development - Swastik Speech & Hearing Clinic',
            'description' => 'Treatment and support programs for children experiencing speech delays.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                    </div>-->
                    


 		
<p></p>


<ul class="content-list">
<li>Developmental Milestones are the milestones from which all children passes with certain ages and with similar or different rates.</li>
<li>If child is not able to develop speech &amp; language skills as per the milestones; he/ she should be evaluated by the Speech &amp; Language Pathologist or Speech Therapist.</li>
<li>Delayed Speech Indicates delay in production and Language delay indicates error with meaning.</li>
<li>Delayed Speech &amp; Language Development may be associated with problems like Hearing Loss, Mental Illness, Autism Spectrum Disorder, Attention Deficit Hyperactive Disorder, Cerebral Palsy etc.</li>
</ul>

<h4>Indicators for Delayed Speech &amp; Language Problems</h4>
<ul class="content-list">
<li>If the child doesn’t show indication of communication using Sounds or Gestures, especially when they need your help.</li>
<li>At the age of Two Years, not speaking minimum of 50 words, not following two or more words simple phrases, not uttering words spontaneously.</li>
<li>If the child is unable to understand one step simple commands by the age of Two Years.</li>
<li>If the child is unable to answer simple questions asked by the age of Two Years.</li>
<li>At age of Three Years, not able to form longer sentences, Longer Word Phrases or Longer Instructions.</li>
<li>At age of Four Years, not asking questions, struggling to learn new words.</li>
<li>Art age of Five Years, Missing important words in a sentence</li>
</ul>
 
<p>If any of these signs are detected in the speech language development of the child, consult Speech and Language Pathologist or Speech Therapist without any delays.</p>


		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'articulation-disorder' => [
            'title' => 'Articulation Disorder - Swastik Speech & Hearing Clinic',
            'description' => 'Helping individuals improve sound production and speak clearly.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                    </div>-->
                    


 		

<ul class="content-list">
<li>Articulation is the process refers to formation of correct speech sounds, syllables and words using articulators such as jaw, lips, tongue, teeth and palate at correct positions as required by the speech sound. </li>
<li>Inappropriate manner or placement of articulators will lead to unclear output of speech sound and sound will be unclear which affects speech intelligibility and may not be understood by the listener in one time.</li>
<li>Commonly seen Articulation errors are Substitution, Omission, Distortion and Addition.</li>
<li>There are many reasons working behind articulation problem in children such as weak muscles, less control over tongue, tongue tie, problems in respiratory system or any kind of speech immaturity. Articulation disorders can persist into adulthood or be acquired later in life due to Hearing Loss, Brain Injury, Dyslexia, Dysarthria, Intellectual Disability etc.</li>
<li>Articulation Problems can arise because of Anatomical, Physiological and Neurological Defects.</li>
<li>It is very important to identify Articulation Disorder at the right time; otherwise, your child would be victim of constant bullying, labelling, teasing, exclusion and frustration. These are the worst experiences that can make the child lack in self confidence.</li>
<li>Many treatments are available but Speech Therapy for Misarticulations is one of the most effective treatments for the Articulation related Issues.</li>
</ul>
 


		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'fluency-disorders' => [
            'title' => 'Fluency Disorders (Stuttering) - Swastik Speech & Hearing Clinic',
            'description' => 'Effective therapy for stuttering, stammering, and cluttering in children and adults.',
            'content' => '<ul class="content-list">
<li>Fluency Disorder (example- Stuttering / Stammering or cluttering) is a disruption to the functional flow of speech.</li>
<li>Fluency Disorder can be characterized by Frequent Repetitions of Speech sounds, syllables, words and phrases while speaking which comes under Primary Behaviours. Secondary Behaviour such as Blinking, Head Jerks, Hand or leg movements etc. are developed with advancement of Time. </li>
<li>Stuttering- Also Known as stammering, is characterized by repetitions, blocks, hesitation and prolongations. It occurs because there is interruption in the flow of speech. Person having this issue shows effortful, stressed, pressured, hurried or feeling self- concious while speaking. More problems will be in the group discussions or public presentations or on a telephonic conversation.</li>
<li>Cluttering- it is characterized by irregular speech rates, poor grammar, which makes speech unintelligible (slurred speech) for the listener and needs repetition. Such person speaks with very Fast Rate and Omits the word endings while speaking. Usually such persons are not aware for their problems.</li>
</ul> 




	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'voice-disorders' => [
            'title' => 'Voice Disorders - Swastik Speech & Hearing Clinic',
            'description' => 'Treatment for hoarseness, vocal nodules, puberphonia, and other vocal fold dysfunctions.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                    </div>-->
                    


 		
<ul class="content-list">
<li>Voice is the sound produced because of vibrations of True Vocal Cords &amp; Voice Disorder is defined by persistent voice changes that impact an individual’s ability to communicate effectively.</li>
<li>Vocal Disorders may affect one’s vocal loudness, Quality, and/or Pitch.</li>
<li>Voice Disorder can occur at any age from Child to Older Adults and can arise after illness or injury, ongoing or acute misuse of voice, or as a symptom of neurological conditions.</li>
<li>Frequent Voice Users are more likely to develop Voice Disorders.</li>
<li>Voice Therapy success depends on certain facts, such as Right Medical Diagnosis, Proper Voice Assessment, Skills of Therapist, and of course Compliance of the patient.</li>
</ul>



	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'neurological-speech-and-language-disorder' => [
            'title' => 'Neurological Speech & Language Disorder - Swastik Speech & Hearing Clinic',
            'description' => 'Rehabilitation for dysarthria, apraxia, and aphasia caused by stroke or neurological illness.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                    </div>-->
                    


 		


<ul class="content-list">
<li>This is caused because of damage to the nervous system. Type of Neurological speech &amp; language Disorder will be dependent on the area of nervous system impacted.</li>
<li>It is of two Types – Acquired Neurological speech &amp; language Disorder or Progressive Neurological speech &amp; language Disorder.</li>
<li>Acquired Neurological speech &amp; language Disorder occurs because of an insult / injury to the nervous system example- Aphasia, Dysarthria etc.</li>
<li>Progressive Neurological Speech &amp; Language Disorder are the result of gradual or progressive worsening of the nervous system with the progression of time such as Dementia, Parkinson’s Disease etc.</li>
</ul>


		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'swallowing-disorders-dysphagia' => [
            'title' => 'Swallowing Disorders/Dysphagia - Swastik Speech & Hearing Clinic',
            'description' => 'Therapy for dysphagia to improve chewing, oral transit, and safe swallowing.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                    </div>-->
                    


 

<ul class="content-list">
<li>Swallowing is smooth process of transition of Drinking / Eating Object from Mouth to Stomach. Any disruption in this smooth transition comes under Swallowing Therapy.</li>
<li>Swallowing is very complex process which requires coordination and precise movements of muscles responsible for Swallowing to happen.</li>
<li>Swallowing Disorder is commonly seen in Neurological Impaired Patients, Head and Neck Cancer patients.</li>
</ul>

		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'online-speech-therapy' => [
            'title' => 'Online Speech Therapy - Swastik Speech & Hearing Clinic',
            'description' => 'Convenient online speech therapy sessions with qualified therapists via video call.',
            'content' => '<div class="services-details-content">
    <h3 class="mb-4" style="color: #0f545c; font-weight: 800; font-size: 1.8rem; border-bottom: 2px solid rgba(15, 84, 92, 0.08); padding-bottom: 12px;">Online Speech Therapy</h3>
    
    <p class="lead mb-4" style="font-size: 1.15rem; color: #1e293b; font-weight: 500; line-height: 1.7;">
        Professional speech-language therapy from the comfort of your home. Tele-practice (Online Therapy) allows patients of all ages to receive high-quality rehabilitation and guidance without traveling to our clinic.
    </p>

    <p>Tele-speech therapy (also known as tele-practice or virtual therapy) is the delivery of speech-language pathology services using high-quality video conferencing. Under the guidance of <strong>Dr. Akash Kumar Verma</strong>, our online sessions are highly structured, interactive, and clinically proven to be as effective as in-person visits.</p>

    <div class="row mt-4">
        <div class="col-md-6 mb-3">
            <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Who Can Benefit from Online Therapy?</h5>
            <ul class="ps-3">
                <li><strong>Children with speech delays:</strong> Interactive games and engaging virtual activities.</li>
                <li><strong>Individuals with articulation issues:</strong> Clear video guidance for mouth placement.</li>
                <li><strong>Stuttering / Stammering management:</strong> Real-world fluency practice in comfortable home environments.</li>
                <li><strong>Adults with voice or post-stroke language disorders:</strong> Structured, stress-free virtual rehab.</li>
            </ul>
        </div>
        <div class="col-md-6 mb-3">
            <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Why Choose Online Speech Therapy?</h5>
            <ul class="ps-3">
                <li><strong>Convenient & Safe:</strong> Eliminate travel time and enjoy sessions from home.</li>
                <li><strong>Flexible Scheduling:</strong> Easier booking slots to fit busy school or work schedules.</li>
                <li><strong>Parental Involvement:</strong> Parents can observe and participate in therapy, learning techniques to practice daily.</li>
                <li><strong>Global Outreach:</strong> Accessible to patients living anywhere in India or abroad.</li>
            </ul>
        </div>
    </div>

    <h4 class="mt-4 mb-3" style="color: #0f545c; font-weight: 700;">How It Works</h4>
    <p>Getting started with online therapy is quick and simple. Here is our step-by-step process:</p>
    <div class="expect-timeline my-4">
        <div class="expect-step d-flex gap-3 mb-3">
            <div class="expect-dot d-flex align-items-center justify-content-center" style="background: #0f545c; color: white; width: 30px; height: 30px; border-radius: 50%; font-weight: 700; flex-shrink: 0;">1</div>
            <div class="expect-text">
                <h5 style="margin-bottom: 2px; font-weight: 700; color: #1e293b;">Initial Online Assessment</h5>
                <p class="mb-0" style="font-size: 0.95rem; color: #475569;">A 30-minute virtual consultation to understand the communication difficulties and define goals.</p>
            </div>
        </div>
        <div class="expect-step d-flex gap-3 mb-3">
            <div class="expect-dot d-flex align-items-center justify-content-center" style="background: #0f545c; color: white; width: 30px; height: 30px; border-radius: 50%; font-weight: 700; flex-shrink: 0;">2</div>
            <div class="expect-text">
                <h5 style="margin-bottom: 2px; font-weight: 700; color: #1e293b;">Customized Lesson Plan</h5>
                <p class="mb-0" style="font-size: 0.95rem; color: #475569;">We design special worksheets, interactive games, and software materials tailored to the patient.</p>
            </div>
        </div>
        <div class="expect-step d-flex gap-3 mb-3">
            <div class="expect-dot d-flex align-items-center justify-content-center" style="background: #0f545c; color: white; width: 30px; height: 30px; border-radius: 50%; font-weight: 700; flex-shrink: 0;">3</div>
            <div class="expect-text">
                <h5 style="margin-bottom: 2px; font-weight: 700; color: #1e293b;">Regular Video Sessions</h5>
                <p class="mb-0" style="font-size: 0.95rem; color: #475569;">1-on-1 calls via Zoom, Google Meet, or Skype, combined with homework assignments for continuous practice.</p>
            </div>
        </div>
    </div>


</div>'
        ],
        'hearing-aid-selection-and-fitting' => [
            'title' => 'Hearing Aid Selection & Fitting - Swastik Speech & Hearing Clinic',
            'description' => 'Audiology-guided evaluation to find and program the best hearing aid for your lifestyle.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                    </div>-->
                    


 		
<p>There are lots of things to be kept in mind before Selection &amp; Fitting of Appropriate Hearing Aid Technologies or Amplification Device for the patient.</p>


<ul class="content-list">
<li>Detailed Case History</li>
<li>Need of the Patient Based on the Hearing Test Results</li>
<li>Selection of Appropriate Style &amp; Technology of Hearing Aid Based on Life Style of the Patient</li>
<li>Hearing Aid trial will be done in quiet, loud and louder situations and results are validated with the hearing aid test under Sound Field Audiometry Testing </li>
<li>Economical suitable.</li>
<li>Proper demonstration of care &amp; maintenance of hearing aid along with warranty card.</li>
<li>Proper GST Billing as per Government Rules &amp; Regulations.</li>
</ul>


		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'type-of-hearing-aids' => [
            'title' => 'Types of Hearing Aids - Swastik Speech & Hearing Clinic',
            'description' => 'Explore IIC, CIC, ITC, BTE, and receiver-in-canal (RIC) digital hearing aid options.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                </div>-->
                    


 	

<h4>What is Hearing Aid or Amplification device?</h4>
<p>A hearing aid or amplification device is a small and non-invasive electronic device that you wear in or behind your ears. It amplifies sounds so that a person with hearing loss can listen, communicate, and participate effectively in daily routine activities. A hearing aid or amplification device can help people hear more in both quiet and noisy situations. </p>

<h4>Parts of Hearing Aid </h4>
<p>A hearing aid has three basic parts: a microphone, amplifier, and receiver (speaker). The hearing aid receives sound through a microphone, which converts the sound waves to electrical signals and sends them to an amplifier. The amplifier increases the power/strength of the signals and then sends them to the ear through a receiver (speaker).</p>

<h4>Why Hearing aids are important?</h4>
<p>Hearing aid helps in improving hearing and speech comprehension of the person suffering from hearing loss / impairment caused due to damage of the small sensory hair cells (outer hair cell and inner hair cells) in the inner ear and the loss due to this damage is known as “Sensorineural Hearing Loss”.<br>
Hearing aid amplifies the sound vibration entering in the ear with the help of Amplifier circuit to the extent needed as per the loss of the person suffering from hearing loss. Surviving hair cells converts these amplified vibrations into the neural signal that are passed to the brain with the help of Auditory Nerve.</p>

<p>Greater the damage to the sensory hair cells; greater will be the amount of hearing loss. If the inner ear is too damaged, even amplified vibrations will not be converted into neural signals. In this situation, a hearing aid would be ineffective and need of other listening devices along with the hearing aid are indicated.</p>






<h4>Based on technology hearing aids are</h4>
<h5>Analog</h5>
<p>These are basic type of hearing aids whose main job is to amplify the sound received from the environment. These hearing aids have poor Signal to Noise Ratio as compared to the Digital hearing aids because these hearing aids amplify unwanted background noise along with the speech signals. Thus, making the sound less clear and also this type of hearing aid makes buzzing sensation in the ear as the output of the hearing aid can’t be controlled. Now days, analog hearing aid with programmable microchips are also available which are little more advanced as compared to the traditional analog hearing aids.   </p>

<h5>Digital</h5>
<p>These hearing aids coverts sound received from the environment into digital signals, filter, amplify and deliver sound signals to the hearing impaired person ears. These hearing aids have microchips which help this hearing aid to perform its task and the process is called as Digital Signal Processing. These hearing aids are available with range of features as per the price of the hearing aid. These hearing aids have built in intelligence that allows them to choose the needed sound to be amplified and filtering out the unwanted noise. Hence improving the signal to noise ratio and allows user to enjoy the clearer sound signals. These hearing aids are now enabled with Artificial Intelligence, connection to android, I-phone, Televisions and other assistive listening devices which opened the new doors of enjoying distortion and unwanted signal free sound signals.</p>


<p><b>Based on where hearing aids are worn, hearing aids are</b></p>
<ul class="content-list">
<li>Body level Hearing Aids</li>
<li>Behind the Ear (BTE)</li>
<li>Receiver in the Canal (RIC)</li>
<li>In the Ear (ITE)</li>
<li>In the Canal (ITC)</li>
<li>Completely in the Canal (CIC)</li>
<li>Invisible in the Canal (IIC)</li>
</ul>






		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'need-for-hearing-aids' => [
            'title' => 'Need for Hearing Aids - Swastik Speech & Hearing Clinic',
            'description' => 'Understanding how modern hearing aids improve cognitive health and social connection.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                </div>-->
                    


 	

<p>Whether the individual needs hearing aid or not, can only be decided after case history and hearing tests. This will help ASLP to collect important information about an individual’s hearing such as what is the status of his hearing (type, degree and configuration of hearing loss) and ASLP will also get information about the sound individual is missing because of hearing impairment. <br>
If the hearing loss is because of the damage to the sensory hair cells and is permanent, ASLP will advise you for use of hearing aid and will also help you select and fit the appropriate style &amp; type hearing aid suitable as per the need of an individual.</p>



		
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'hearing-aids-for-special-needs' => [
            'title' => 'Hearing Aids for Special Needs - Swastik Speech & Hearing Clinic',
            'description' => 'Custom systems for individuals with profound hearing loss and sensory challenges.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                </div>-->
                    


 	

<h4>Contralateral Routing of Signals (CROS)</h4>
<p>As, the name suggests this type of hearing aid are used for the persons having Profound Hearing Loss in one ear and normal or near normal hearing in the other ear. These hearing aids picks signal from the deaf ear and transfers the signal to the other ear and requires two hearing aids which are connected to each other with wire or can be connected wirelessly. These are now available in both behind the ear as well as in custom made styles.</p>


	
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'hearing-aid-repair-and-maintenance' => [
            'title' => 'Hearing Aid Repair and Maintenance - Swastik Speech & Hearing Clinic',
            'description' => 'Routine servicing, receiver replacement, programming updates, and quality parts.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                </div>-->
                    


 	

<h4>Contralateral Routing of Signals (CROS)</h4>
<p>Hearing aids are electronic devices which need time to time inspection and services. To maintain long life of hearing aid, hearing aid needs service &amp; repair At Swastik Speech &amp; Hearing Clinic, we provide world class best services to resolve all your issues. We are associated with all major brands and hearing aid dispensing companies to provide all type of services to our esteemed patients.</p>


	
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'tinnitus' => [
            'title' => 'Tinnitus - Swastik Speech & Hearing Clinic',
            'description' => 'Understanding tinnitus, that constant ringing, buzzing, or clicking sound in your ears.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                </div>-->
                    


 	

<p>Tinnitus is the conscious perception of sound in the absence of an external source.  It has been described as ringing, buzzing, humming, roaring, waterfall, and sizzling. It is an emotionally charged and sometimes scary, that is often misunderstood and downplayed. This condition can often cause trouble hearing, working or even sleeping. Each person’s tinnitus is unique and will affect each individual differently as its intensity (mild to severe) and pitch (low to high) vary from individual to individual. As per recent studies, over 50 million Indians (1 in 5 people) are affected by some degree of tinnitus.<br>
Interesting fact is tinnitus is not a disease in itself, but a common symptom of something occurring within the hearing system. Since it’s the symptom of a problem, first of all, you should identify what has caused this symptom. You should go through a thorough Audiological and Medical investigation to find out the reasons.</p>


<h4>Causes of Tinnitus</h4>
<p>Tinnitus can be related to the certain conditions that can happen at a level of hearing system and most common cause of Tinnitus is Inner hair cells damage as this leads to inappropriate perception of sound at the level of brain. Some conditions that cause Tinnitus include Cerumen (Wax) blocking external auditory canal, Ear infection, Tumors of Middle Ear or Auditory Nerve, Otosclerosis (fixation of ossicles inside the Middle Ear), Ototoxic medications (known to damage sensory hair cells in inner ear), Noise-induced hearing loss (related to occupation), high blood pressure, diabetes, emotional breakdown, depression, anxiety, stress etc.<br>
In some cases exact medical cause cannot be found and sometimes treating the underlying cause cannot relieve from Tinnitus.</p>



	
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'types-of-tinnitus' => [
            'title' => 'Types of Tinnitus - Swastik Speech & Hearing Clinic',
            'description' => 'Objective versus subjective tinnitus, and underlying causative factors.',
            'content' => '
        <div class="services-details-content">
            <h3 class="mb-4" style="color: #0f545c; font-weight: 800; font-size: 1.8rem; border-bottom: 2px solid rgba(15, 84, 92, 0.08); padding-bottom: 12px;">Types of Tinnitus</h3>
            
            <p class="lead mb-4" style="font-size: 1.15rem; color: #1e293b; font-weight: 500; line-height: 1.7;">
                Objective versus subjective tinnitus, and underlying causative factors.
            </p>

            
            <p>Tinnitus is the perception of sound (ringing, buzzing, or hissing) in the ears when no external sound is present. While not a disease itself, it is a symptom of an underlying condition in the auditory system. At Swastik, we offer systematic counseling and sound therapy to help manage and alleviate tinnitus distress.</p>
            <div class="row mt-4">
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Tinnitus Management Programs</h5>
                    <ul class="ps-3">
                        <li><strong>Tinnitus Retraining Therapy (TRT):</strong> Combines sound therapy with directive counseling.</li>
                        <li><strong>Sound Maskers:</strong> Use of white noise or customized sounds to mask the ringing.</li>
                        <li><strong>Hearing Aids with Tinnitus Support:</strong> Combining amplification with sound generation.</li>
                        <li><strong>Stress Management:</strong> Guidance on counseling and relaxation techniques.</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Common Triggers & Causes</h5>
                    <ul class="ps-3">
                        <li>Prolonged exposure to loud noise.</li>
                        <li>Age-related hearing loss (presbycusis).</li>
                        <li>Earwax blockage or middle ear issues.</li>
                        <li>Stress, anxiety, or circulatory issues.</li>
                    </ul>
                </div>
            </div>


        </div>'
        ],
        'assessment-of-tinnitus' => [
            'title' => 'Assessment of Tinnitus - Swastik Speech & Hearing Clinic',
            'description' => 'Advanced evaluations including pitch matching, loudness balance, and masking curves.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                </div>-->
                    


 	

<h4>Pitch Matching</h4>
<p>This is the first step in the assessment process; in this patient has to match the tinnitus pitch to the external pitch generated through the Audiometer by an ASLP to quantify the tinnitus in terms of Possible frequency in Hertz (pitch)</p>

<h4>Intensity Matching</h4>
<p>This is the second step in the assessment process; in this patient has to match the tinnitus intensity to the external intensity generated through the Audiometer by an ASLP to quantify the tinnitus in terms of intensity measured in dBHL</p>

<h4>Residual Inhibition Test</h4>
<p>This will help in finding whether the Tinnitus masker would be helpful in the patient perceiving Tinnitus or not. Also, this helps in determining the outcomes of Tinnitus Retraining Therapy.</p>



	
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'tinnitus-management' => [
            'title' => 'Tinnitus Management - Swastik Speech & Hearing Clinic',
            'description' => 'Tinnitus Retraining Therapy (TRT), sound maskers, and counseling.',
            'content' => '
        <div class="services-details-content">
            <h3 class="mb-4" style="color: #0f545c; font-weight: 800; font-size: 1.8rem; border-bottom: 2px solid rgba(15, 84, 92, 0.08); padding-bottom: 12px;">Tinnitus Management</h3>
            
            <p class="lead mb-4" style="font-size: 1.15rem; color: #1e293b; font-weight: 500; line-height: 1.7;">
                Tinnitus Retraining Therapy (TRT), sound maskers, and counseling.
            </p>

            
            <p>Tinnitus is the perception of sound (ringing, buzzing, or hissing) in the ears when no external sound is present. While not a disease itself, it is a symptom of an underlying condition in the auditory system. At Swastik, we offer systematic counseling and sound therapy to help manage and alleviate tinnitus distress.</p>
            <div class="row mt-4">
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Tinnitus Management Programs</h5>
                    <ul class="ps-3">
                        <li><strong>Tinnitus Retraining Therapy (TRT):</strong> Combines sound therapy with directive counseling.</li>
                        <li><strong>Sound Maskers:</strong> Use of white noise or customized sounds to mask the ringing.</li>
                        <li><strong>Hearing Aids with Tinnitus Support:</strong> Combining amplification with sound generation.</li>
                        <li><strong>Stress Management:</strong> Guidance on counseling and relaxation techniques.</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Common Triggers & Causes</h5>
                    <ul class="ps-3">
                        <li>Prolonged exposure to loud noise.</li>
                        <li>Age-related hearing loss (presbycusis).</li>
                        <li>Earwax blockage or middle ear issues.</li>
                        <li>Stress, anxiety, or circulatory issues.</li>
                    </ul>
                </div>
            </div>


        </div>'
        ],
        'services' => [
            'title' => 'All Speech & Hearing Services - Swastik Speech & Hearing Clinic',
            'description' => 'Browse our complete list of speech, language, audiological, and occupational therapies.',
            'content' => '
        <div class="services-details-content">
            <h3 class="mb-4" style="color: #0f545c; font-weight: 800; font-size: 1.8rem; border-bottom: 2px solid rgba(15, 84, 92, 0.08); padding-bottom: 12px;">All Speech & Hearing Services</h3>
            
            <p class="lead mb-4" style="font-size: 1.15rem; color: #1e293b; font-weight: 500; line-height: 1.7;">
                Browse our complete list of speech, language, audiological, and occupational therapies.
            </p>

            
            <p>Swastik Speech & Hearing Clinic is committed to providing outstanding medical-grade care in audiology and speech-language pathology. Equipped with state-of-the-art diagnostic tools, we provide personalized counseling and therapeutic treatments for individuals of all ages.</p>
            <div class="row mt-4">
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Our Core Values</h5>
                    <ul class="ps-3">
                        <li><strong>Excellence:</strong> Delivering internationally certified therapeutic processes.</li>
                        <li><strong>Empathy:</strong> Treating our patients with respect and personalized care.</li>
                        <li><strong>Integrity:</strong> Offering transparent diagnostics and trial options.</li>
                        <li><strong>Support:</strong> Lifetime support for hearing aid tuning and guidance.</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Our Clinical Facilities</h5>
                    <ul class="ps-3">
                        <li>Sound-treated audiometry cabins.</li>
                        <li>Dedicated speech therapy rooms for kids and adults.</li>
                        <li>Computerized hearing aid programming analyzers.</li>
                        <li>Hygienic, child-friendly, and accessible clinic setup.</li>
                    </ul>
                </div>
            </div>


        </div>'
        ],
        'best-audiologist-in-jaipur' => [
            'title' => 'Best Audiologist in Jaipur - Swastik Speech & Hearing Clinic',
            'description' => 'Consult with Dr. Akash Kumar Verma, the premier audiologist in Jaipur, for hearing care.',
            'content' => '
        <div class="services-details-content">
            <h3 class="mb-4" style="color: #0f545c; font-weight: 800; font-size: 1.8rem; border-bottom: 2px solid rgba(15, 84, 92, 0.08); padding-bottom: 12px;">Best Audiologist in Jaipur</h3>
            
            <p class="lead mb-4" style="font-size: 1.15rem; color: #1e293b; font-weight: 500; line-height: 1.7;">
                Consult with Dr. Akash Kumar Verma, the premier audiologist in Jaipur, for hearing care.
            </p>

            
            <p>Swastik Speech & Hearing Clinic is committed to providing outstanding medical-grade care in audiology and speech-language pathology. Equipped with state-of-the-art diagnostic tools, we provide personalized counseling and therapeutic treatments for individuals of all ages.</p>
            <div class="row mt-4">
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Our Core Values</h5>
                    <ul class="ps-3">
                        <li><strong>Excellence:</strong> Delivering internationally certified therapeutic processes.</li>
                        <li><strong>Empathy:</strong> Treating our patients with respect and personalized care.</li>
                        <li><strong>Integrity:</strong> Offering transparent diagnostics and trial options.</li>
                        <li><strong>Support:</strong> Lifetime support for hearing aid tuning and guidance.</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Our Clinical Facilities</h5>
                    <ul class="ps-3">
                        <li>Sound-treated audiometry cabins.</li>
                        <li>Dedicated speech therapy rooms for kids and adults.</li>
                        <li>Computerized hearing aid programming analyzers.</li>
                        <li>Hygienic, child-friendly, and accessible clinic setup.</li>
                    </ul>
                </div>
            </div>


        </div>'
        ],
        'best-speech-therapist-in-jaipur' => [
            'title' => 'Best Speech Therapist in Jaipur - Swastik Speech & Hearing Clinic',
            'description' => 'Dr. Akash Kumar Verma is recognized as the best speech and language therapist in Jaipur.',
            'content' => '
        <div class="services-details-content">
            <h3 class="mb-4" style="color: #0f545c; font-weight: 800; font-size: 1.8rem; border-bottom: 2px solid rgba(15, 84, 92, 0.08); padding-bottom: 12px;">Best Speech Therapist in Jaipur</h3>
            
            <p class="lead mb-4" style="font-size: 1.15rem; color: #1e293b; font-weight: 500; line-height: 1.7;">
                Dr. Akash Kumar Verma is recognized as the best speech and language therapist in Jaipur.
            </p>

            
            <p>Speech and language disorders can impact communication, social interaction, and learning. Our customized speech therapy programs cater to developmental delays, articulation issues, fluency disorders (like stuttering), voice conditions, and neurological communication issues.</p>
            <div class="row mt-4">
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Areas of Intervention</h5>
                    <ul class="ps-3">
                        <li><strong>Delayed Speech & Language:</strong> Supporting milestones for toddlers.</li>
                        <li><strong>Articulation Therapy:</strong> Correcting mispronounced speech sounds.</li>
                        <li><strong>Fluency Management:</strong> Techniques to manage stuttering/stammering.</li>
                        <li><strong>Voice Therapy:</strong> Treatment for hoarseness or vocal nodules.</li>
                        <li><strong>Autism & ADHD Communication:</strong> Highly structured behavioral therapies.</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Our Approach</h5>
                    <ul class="ps-3">
                        <li>1-on-1 therapeutic interaction with customized goals.</li>
                        <li>Empathetic, play-based therapy for pediatric patients.</li>
                        <li>Regular assessment and parental involvement guidelines.</li>
                        <li>Digital sessions available via Online Speech Therapy.</li>
                    </ul>
                </div>
            </div>


        </div>'
        ],
        'best-hearing-aid-seller-in-jaipur' => [
            'title' => 'Best Hearing Aid Seller in Jaipur - Swastik Speech & Hearing Clinic',
            'description' => 'We offer the best deals and trial options for world-class digital hearing aids.',
            'content' => '
        <div class="services-details-content">
            <h3 class="mb-4" style="color: #0f545c; font-weight: 800; font-size: 1.8rem; border-bottom: 2px solid rgba(15, 84, 92, 0.08); padding-bottom: 12px;">Best Hearing Aid Seller in Jaipur</h3>
            
            <p class="lead mb-4" style="font-size: 1.15rem; color: #1e293b; font-weight: 500; line-height: 1.7;">
                We offer the best deals and trial options for world-class digital hearing aids.
            </p>

            
            <p>Digital hearing aids have evolved into smart communication devices. We offer a full range of advanced digital hearing aids (behind-the-ear, receiver-in-canal, and completely-in-canal) from leading global manufacturers. Our services cover professional trial, custom fitting, batteries, repairs, and annual maintenance.</p>
            <div class="row mt-4">
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Hearing Aid Options & Tech</h5>
                    <ul class="ps-3">
                        <li><strong>Rechargeable Devices:</strong> No hassle with small batteries.</li>
                        <li><strong>Bluetooth Connectivity:</strong> Direct stream to phones & TVs.</li>
                        <li><strong>Invisible-in-Canal (IIC):</strong> Ultra-discreet and cosmetics-friendly.</li>
                        <li><strong>AI Noise Reduction:</strong> Crystal-clear sound in crowded spaces.</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Why Buy from Swastik?</h5>
                    <ul class="ps-3">
                        <li>Free trial and computerized fitting adjustments.</li>
                        <li>Genuine manufacturer warranty and original accessories.</li>
                        <li>Zinc-air batteries (sizes 10, 13, 312, 675) always in stock.</li>
                        <li>In-house quick repairs and shell customization.</li>
                    </ul>
                </div>
            </div>


        </div>'
        ],
        'hearing-aid-batteries-in-jaipur' => [
            'title' => 'Hearing Aid Batteries in Jaipur - Swastik Speech & Hearing Clinic',
            'description' => 'Zinc-air hearing aid batteries (size 10, 13, 312, 675) available at the best price.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                </div>-->
                    


 	

<h4>Hearing aid batteries in jaipur</h4>
<p>Hearing Aid Center in Jaipur Swastik Speech &amp; Hearing Clinic is that the best hearing aid center in Jaipur that have an expertise of thirteen years. it had been based with the aim to enhance the standard of lifetime of those who area unit unable to listen to either because of any style of hearing disorder. we tend to concentrate on you and your communication wants. we tend to area unit dedicated for customized Speech &amp; Hearing services, in spite of age.

Our veteran audiologists and hearing consultant’s area unit ready to perform correct diagnosing and treatment for any reasonably hearing disorder and speech issues. Every year many previous hearing aids area unit replaced with previous ones in hearing aid center in Jaipur with our material possession theme to urge higher discount on new purchases.</p>


	
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'hearing-aid-repair-in-jaipur' => [
            'title' => 'Hearing Aid Repair in Jaipur - Swastik Speech & Hearing Clinic',
            'description' => 'Professional diagnostics and repairs for all brands of hearing aids.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                </div>-->
                    


 	

<h4>Hearing aid repair in jaipur</h4>
<p>Hearing aids are incredibly tiny pieces of technology. Despite their small size, they contain a lot of high-level equipment and perform advanced functions. In the event you suspect your hearing aids need repairing, there are a few common steps to follow before contacting a hearing healthcare professional.</p>
<h2 class="content-heading">Keep your hearing aid clean</h2>
<p>Because hearing aids are such compact devices, it can be easy for earwax and other debris to become trapped in tiny holes and spaces. To avoid excessive build-up from clogging microphone and sound ports, it’s important to clean the device off each day with a clean and dry tissue or cloth.</p>
<h2 class="content-heading">Keep your ears clean</h2>
<p>If you suspect the amount of wax is out of the normal range or your hearing devices are becoming clogged on a consistent basis, reach out to your hearing healthcare professional for additional tips or options.
</p>

	
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'bera-test-in-jaipur' => [
            'title' => 'BERA Test in Jaipur - Swastik Speech & Hearing Clinic',
            'description' => 'Accurate Brainstem Evoked Response Audiometry testing for pediatric and adult hearing.',
            'content' => '
        <div class="services-details-content">
            <h3 class="mb-4" style="color: #0f545c; font-weight: 800; font-size: 1.8rem; border-bottom: 2px solid rgba(15, 84, 92, 0.08); padding-bottom: 12px;">BERA Test in Jaipur</h3>
            
            <p class="lead mb-4" style="font-size: 1.15rem; color: #1e293b; font-weight: 500; line-height: 1.7;">
                Accurate Brainstem Evoked Response Audiometry testing for pediatric and adult hearing.
            </p>

            
            <p><strong>Brainstem Evoked Response Audiometry (BERA)</strong> and <strong>Otoacoustic Emissions (OAE)</strong> are advanced, non-invasive electrophysiological tests used to evaluate the hearing pathway. These tests are particularly crucial for newborns, infants, and young children who cannot respond to traditional hearing tests.</p>
            <div class="row mt-4">
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Why are BERA & OAE Important?</h5>
                    <ul class="ps-3">
                        <li>Early detection of hearing loss in infants (first 6 months is critical).</li>
                        <li>Safe, objective, and pain-free evaluation.</li>
                        <li>Evaluates the auditory nerve pathway to the brainstem.</li>
                        <li>Assists in diagnosing auditory neuropathy.</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Our Testing Standards</h5>
                    <ul class="ps-3">
                        <li>Tested in a quiet, sound-treated clinical environment.</li>
                        <li>Conducted by Dr. Akash Kumar Verma, experienced audiologist.</li>
                        <li>Advanced diagnostic equipment with precise calibrations.</li>
                        <li>Detailed explanation of test graphs and recommendations.</li>
                    </ul>
                </div>
            </div>


        </div>'
        ],
        'oae-test-in-jaipur' => [
            'title' => 'OAE Test in Jaipur - Swastik Speech & Hearing Clinic',
            'description' => 'Otoacoustic Emissions screening for quick, non-invasive newborn hearing tests.',
            'content' => '
        <div class="services-details-content">
            <h3 class="mb-4" style="color: #0f545c; font-weight: 800; font-size: 1.8rem; border-bottom: 2px solid rgba(15, 84, 92, 0.08); padding-bottom: 12px;">OAE Test in Jaipur</h3>
            
            <p class="lead mb-4" style="font-size: 1.15rem; color: #1e293b; font-weight: 500; line-height: 1.7;">
                Otoacoustic Emissions screening for quick, non-invasive newborn hearing tests.
            </p>

            
            <p><strong>Brainstem Evoked Response Audiometry (BERA)</strong> and <strong>Otoacoustic Emissions (OAE)</strong> are advanced, non-invasive electrophysiological tests used to evaluate the hearing pathway. These tests are particularly crucial for newborns, infants, and young children who cannot respond to traditional hearing tests.</p>
            <div class="row mt-4">
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Why are BERA & OAE Important?</h5>
                    <ul class="ps-3">
                        <li>Early detection of hearing loss in infants (first 6 months is critical).</li>
                        <li>Safe, objective, and pain-free evaluation.</li>
                        <li>Evaluates the auditory nerve pathway to the brainstem.</li>
                        <li>Assists in diagnosing auditory neuropathy.</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Our Testing Standards</h5>
                    <ul class="ps-3">
                        <li>Tested in a quiet, sound-treated clinical environment.</li>
                        <li>Conducted by Dr. Akash Kumar Verma, experienced audiologist.</li>
                        <li>Advanced diagnostic equipment with precise calibrations.</li>
                        <li>Detailed explanation of test graphs and recommendations.</li>
                    </ul>
                </div>
            </div>


        </div>'
        ],
        'hearing-test-in-jaipur' => [
            'title' => 'Hearing Test in Jaipur - Swastik Speech & Hearing Clinic',
            'description' => 'Get a comprehensive diagnostic hearing test done in a sound-treated booth in Jaipur.',
            'content' => '<!--<div class="legacy-cleaned">
                <div class="legacy-cleaned">
                            <img class="img-fluid" src="images/services-01.jpg" alt=""/>
                        </div>
                </div>-->
                    


 	

<h4>  Hearing test in jaipur</h4>
<p>Verbal and other audible forms of communication are vital components of social 
interactions in daily life, but many people are unable to communicate effectively due to 
hearing losses. Nobody knows an exact number of hard-of-hearing people in the world, 
but Professor Adrian Davis of the British MRC Institute of Hearing Research estimates 
that the total number of people suffering from hearing loss of more than twenty-five 
decibels (mild hearing loss) will exceed seven hundred million by the year 2015</p>


	
	
	
	

    
    
	

    






    
    
    
    <!--<script src="vendor/bootstrap-datetimepicker/moment.js"></script>
    <script src="vendor/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>-->
    
    
    
    
    
    
    
    <!--<script src="vendor/countTo/jquery.countTo.js"></script>
    <script src="vendor/form-validation/jquery.form.js"></script>
    <script src="vendor/form-validation/jquery.validate.min.js"></script>-->
    
    <!-- Custom Scripts -->
    
    <!--<script src="color/color.js"></script>
    <script src="js/bmi-calculator.js"></script>-->
    
    <!--<script src="form/forms.js"></script>-->'
        ],
        'digital-hearing-aid' => [
            'title' => 'Digital Hearing Aid in Jaipur - Swastik Speech & Hearing Clinic',
            'description' => 'Bluetooth-enabled, rechargeable, invisible-in-canal digital hearing aids in Jaipur.',
            'content' => '
        <div class="services-details-content">
            <h3 class="mb-4" style="color: #0f545c; font-weight: 800; font-size: 1.8rem; border-bottom: 2px solid rgba(15, 84, 92, 0.08); padding-bottom: 12px;">Digital Hearing Aid in Jaipur</h3>
            
            <p class="lead mb-4" style="font-size: 1.15rem; color: #1e293b; font-weight: 500; line-height: 1.7;">
                Bluetooth-enabled, rechargeable, invisible-in-canal digital hearing aids in Jaipur.
            </p>

            
            <p>Digital hearing aids have evolved into smart communication devices. We offer a full range of advanced digital hearing aids (behind-the-ear, receiver-in-canal, and completely-in-canal) from leading global manufacturers. Our services cover professional trial, custom fitting, batteries, repairs, and annual maintenance.</p>
            <div class="row mt-4">
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Hearing Aid Options & Tech</h5>
                    <ul class="ps-3">
                        <li><strong>Rechargeable Devices:</strong> No hassle with small batteries.</li>
                        <li><strong>Bluetooth Connectivity:</strong> Direct stream to phones & TVs.</li>
                        <li><strong>Invisible-in-Canal (IIC):</strong> Ultra-discreet and cosmetics-friendly.</li>
                        <li><strong>AI Noise Reduction:</strong> Crystal-clear sound in crowded spaces.</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Why Buy from Swastik?</h5>
                    <ul class="ps-3">
                        <li>Free trial and computerized fitting adjustments.</li>
                        <li>Genuine manufacturer warranty and original accessories.</li>
                        <li>Zinc-air batteries (sizes 10, 13, 312, 675) always in stock.</li>
                        <li>In-house quick repairs and shell customization.</li>
                    </ul>
                </div>
            </div>


        </div>'
        ],
        'autism-speech-therapy' => [
            'title' => 'Autism Speech Therapy in Jaipur - Swastik Speech & Hearing Clinic',
            'description' => 'Highly effective specialized speech and language therapy programs for autistic children.',
            'content' => '
        <div class="services-details-content">
            <h3 class="mb-4" style="color: #0f545c; font-weight: 800; font-size: 1.8rem; border-bottom: 2px solid rgba(15, 84, 92, 0.08); padding-bottom: 12px;">Autism Speech Therapy in Jaipur</h3>
            
            <p class="lead mb-4" style="font-size: 1.15rem; color: #1e293b; font-weight: 500; line-height: 1.7;">
                Highly effective specialized speech and language therapy programs for autistic children.
            </p>

            
            <p>Speech and language disorders can impact communication, social interaction, and learning. Our customized speech therapy programs cater to developmental delays, articulation issues, fluency disorders (like stuttering), voice conditions, and neurological communication issues.</p>
            <div class="row mt-4">
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Areas of Intervention</h5>
                    <ul class="ps-3">
                        <li><strong>Delayed Speech & Language:</strong> Supporting milestones for toddlers.</li>
                        <li><strong>Articulation Therapy:</strong> Correcting mispronounced speech sounds.</li>
                        <li><strong>Fluency Management:</strong> Techniques to manage stuttering/stammering.</li>
                        <li><strong>Voice Therapy:</strong> Treatment for hoarseness or vocal nodules.</li>
                        <li><strong>Autism & ADHD Communication:</strong> Highly structured behavioral therapies.</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Our Approach</h5>
                    <ul class="ps-3">
                        <li>1-on-1 therapeutic interaction with customized goals.</li>
                        <li>Empathetic, play-based therapy for pediatric patients.</li>
                        <li>Regular assessment and parental involvement guidelines.</li>
                        <li>Digital sessions available via Online Speech Therapy.</li>
                    </ul>
                </div>
            </div>


        </div>'
        ],
        'products' => [
            'title' => 'Products & Hearing Aids - Swastik Speech & Hearing Clinic',
            'description' => 'Browse our latest range of digital hearing aids, batteries, ear protection, and accessories.',
            'content' => '
        <div class="services-details-content">
            <h3 class="mb-4" style="color: #0f545c; font-weight: 800; font-size: 1.8rem; border-bottom: 2px solid rgba(15, 84, 92, 0.08); padding-bottom: 12px;">Products & Hearing Aids</h3>
            
            <p class="lead mb-4" style="font-size: 1.15rem; color: #1e293b; font-weight: 500; line-height: 1.7;">
                Browse our latest range of digital hearing aids, batteries, ear protection, and accessories.
            </p>

            
            <p>Digital hearing aids have evolved into smart communication devices. We offer a full range of advanced digital hearing aids (behind-the-ear, receiver-in-canal, and completely-in-canal) from leading global manufacturers. Our services cover professional trial, custom fitting, batteries, repairs, and annual maintenance.</p>
            <div class="row mt-4">
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Hearing Aid Options & Tech</h5>
                    <ul class="ps-3">
                        <li><strong>Rechargeable Devices:</strong> No hassle with small batteries.</li>
                        <li><strong>Bluetooth Connectivity:</strong> Direct stream to phones & TVs.</li>
                        <li><strong>Invisible-in-Canal (IIC):</strong> Ultra-discreet and cosmetics-friendly.</li>
                        <li><strong>AI Noise Reduction:</strong> Crystal-clear sound in crowded spaces.</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Why Buy from Swastik?</h5>
                    <ul class="ps-3">
                        <li>Free trial and computerized fitting adjustments.</li>
                        <li>Genuine manufacturer warranty and original accessories.</li>
                        <li>Zinc-air batteries (sizes 10, 13, 312, 675) always in stock.</li>
                        <li>In-house quick repairs and shell customization.</li>
                    </ul>
                </div>
            </div>


        </div>'
        ],
        'testimonials' => [
            'title' => 'Testimonials - Swastik Speech & Hearing Clinic',
            'description' => 'Read reviews and testimonials from our happy patients in Jaipur who regained their speech and hearing.',
            'content' => '
        <div class="services-details-content">
            <h3 class="mb-4" style="color: #0f545c; font-weight: 800; font-size: 1.8rem; border-bottom: 2px solid rgba(15, 84, 92, 0.08); padding-bottom: 12px;">Testimonials</h3>
            
            <p class="lead mb-4" style="font-size: 1.15rem; color: #1e293b; font-weight: 500; line-height: 1.7;">
                Read reviews and testimonials from our happy patients in Jaipur who regained their speech and hearing.
            </p>

            
            <p>Swastik Speech & Hearing Clinic is committed to providing outstanding medical-grade care in audiology and speech-language pathology. Equipped with state-of-the-art diagnostic tools, we provide personalized counseling and therapeutic treatments for individuals of all ages.</p>
            <div class="row mt-4">
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Our Core Values</h5>
                    <ul class="ps-3">
                        <li><strong>Excellence:</strong> Delivering internationally certified therapeutic processes.</li>
                        <li><strong>Empathy:</strong> Treating our patients with respect and personalized care.</li>
                        <li><strong>Integrity:</strong> Offering transparent diagnostics and trial options.</li>
                        <li><strong>Support:</strong> Lifetime support for hearing aid tuning and guidance.</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Our Clinical Facilities</h5>
                    <ul class="ps-3">
                        <li>Sound-treated audiometry cabins.</li>
                        <li>Dedicated speech therapy rooms for kids and adults.</li>
                        <li>Computerized hearing aid programming analyzers.</li>
                        <li>Hygienic, child-friendly, and accessible clinic setup.</li>
                    </ul>
                </div>
            </div>


        </div>'
        ],
        'gallery' => [
            'title' => 'Gallery - Swastik Speech & Hearing Clinic',
            'description' => 'View photos of our state-of-the-art clinic, advanced equipment, and clinical sessions.',
            'content' => '
        <div class="services-details-content">
            <h3 class="mb-4" style="color: #0f545c; font-weight: 800; font-size: 1.8rem; border-bottom: 2px solid rgba(15, 84, 92, 0.08); padding-bottom: 12px;">Gallery</h3>
            
            <p class="lead mb-4" style="font-size: 1.15rem; color: #1e293b; font-weight: 500; line-height: 1.7;">
                View photos of our state-of-the-art clinic, advanced equipment, and clinical sessions.
            </p>

            
            <p>Swastik Speech & Hearing Clinic is committed to providing outstanding medical-grade care in audiology and speech-language pathology. Equipped with state-of-the-art diagnostic tools, we provide personalized counseling and therapeutic treatments for individuals of all ages.</p>
            <div class="row mt-4">
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Our Core Values</h5>
                    <ul class="ps-3">
                        <li><strong>Excellence:</strong> Delivering internationally certified therapeutic processes.</li>
                        <li><strong>Empathy:</strong> Treating our patients with respect and personalized care.</li>
                        <li><strong>Integrity:</strong> Offering transparent diagnostics and trial options.</li>
                        <li><strong>Support:</strong> Lifetime support for hearing aid tuning and guidance.</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5 class="text-teal" style="color: #0f545c; font-weight: 700;">Our Clinical Facilities</h5>
                    <ul class="ps-3">
                        <li>Sound-treated audiometry cabins.</li>
                        <li>Dedicated speech therapy rooms for kids and adults.</li>
                        <li>Computerized hearing aid programming analyzers.</li>
                        <li>Hygienic, child-friendly, and accessible clinic setup.</li>
                    </ul>
                </div>
            </div>


        </div>'
        ],
        'contact-us' => [
            'title' => 'Contact Us - Swastik Speech & Hearing Clinic',
            'description' => 'Get in touch with Swastik Speech & Hearing Clinic in Jaipur. Book an appointment or call +91 7232803280.',
            'content' => '<div class="pr-0 pr-lg-8">
                            


                            
                                
                                   
                                    <ul class="content-list">
                                        <li>
                                            <i class="icon-placeholder2"></i> S1 A, Mata Colony, Near Durgapura Water Tank, Durgapura, Jaipur, Rajasthan
                                        </li>
                                    </ul>
                                
                                
                                    
                                    <ul class="content-list">
                                        <li>
                                            <i class="icon-telephone"></i>Phone: <span class="theme-color">
                                                <span class="text-nowrap">+91 7232803280, 7232813281</span>
                                            </span>

                                        </li>
                                        <li><i class="icon-black-envelope"></i><a href="mailto:wecare@swastiksphear.com" style="color: #0f545c; font-weight: 600; text-decoration: underline;">wecare@swastiksphear.com</a></li>
                                    </ul>
                                

                            
                            <div class="mt-2 mt-md-5"></div>
                            <h5>Stay Connected</h5>
                            <div class="content-social mt-15">
                                <a href="https://www.facebook.com/SwastikSpeechandHearingClinic" target="blank" class="hovicon" style="color: #0f545c; font-weight: 600; text-decoration: underline;"><i class="icon-facebook-logo"></i></a>
                                <a href="https://twitter.com/SwastikSpeech" target="blank" class="hovicon" style="color: #0f545c; font-weight: 600; text-decoration: underline;"><i class="icon-twitter-logo"></i></a>
                                <a href="https://www.linkedin.com/in/swastik-speech-and-hearing-clinic-041969204/" target="blank" class="hovicon" style="color: #0f545c; font-weight: 600; text-decoration: underline;"><i class="fab fa-linkedin-in"></i></a>
                                <a href="https://www.instagram.com/swastik_speech_hearing_clinic/" target="blank" class="hovicon" style="color: #0f545c; font-weight: 600; text-decoration: underline;"><i class="icon-instagram"></i></a>
                            </div>
                        </div>
                    


                    

<h4>Book An Appointment</h4>

<form method="post" action="contact.php" name="addform" id="addform" enctype="multipart/form-data" onsubmit="return validate();">
    
                                    <div class="col-sm-6">
                                        <div class="contact-form-name"> <label for="name">Full Name <span class="required">*</span></label> <input type="text" aria-required="true" size="30" value="" name="name" id="name" class="form-control text-center err required"> </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="contact-form-email"> <label for="email">Email address<span class="required">*</span></label> <input type="email" aria-required="true" size="30" value="" name="email" id="email" class="form-control text-center err required"> </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="contact-form-phone"> <label for="phone">Phone<span class="required">*</span></label> <input type="text" aria-required="true" size="30" value="" name="phone" id="phone" class="form-control text-center err required"> </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="contact-form-subject"> <label for="city">City<span class="required">*</span></label> <input type="text" aria-required="true" size="30" value="" name="city" id="city" class="form-control text-center err required"> </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="contact-form-message"> <label for="message">Message</label> <textarea aria-required="true" rows="4" cols="45" name="message" id="message" class="form-control text-center err required"></textarea> </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="contact-form-submit">
                                       <button type="submit" name="Send" id="contact" class="btn btn-dark btn-theme-colored btn-flat theme_button color2 inverse min_width_button send">Send Message</button>
                                   </div>
                                    </div>
                                
                                </form> 



<!--<form method="post" action="contact.php" name="addform" id="addform" enctype="multipart/form-data" onSubmit="return validate();">
                        <form class="contact-form" id="contactForm" method="post" novalidate>
                            <div class="successform">
                                <p>Your message was sent successfully!</p>
                            </div>
                            <div class="errorform">
                                <p>Something went wrong, try refreshing and submitting the form again.</p>
                            </div>
                            <div>
                                <input type="text" class="form-control" name="name" placeholder="Your name*">
                            </div>
                            <div class="mt-15">
                                <input type="text" class="form-control" name="email" placeholder="Email*">
                            </div>
                            <div class="mt-15">
                                <input type="text" class="form-control" name="phone" placeholder="Your Phone">
                            </div>
                            <div class="mt-15">
                                <textarea class="form-control" name="message" placeholder="Message"></textarea>
                            </div>
                            <div class="mt-3">
                                <button type="submit" class="btn btn-hover-fill"><i class="legacy-cleaned"></i><span>Send message</span><i class="legacy-cleaned"></i></button>
                            </div>
                        </form>-->
                    
                
            
        

        
        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d14239.12322376714!2d75.7949634!3d26.8469232!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x38b66d20d525f9b!2sSwastik%20Speech%20And%20Hearing%20Clinic!5e0!3m2!1shi!2sin!4v1596339050828!5m2!1shi!2sin" width="100%" height="450" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>'
        ]
    ];
}

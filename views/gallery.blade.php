<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title> كودجيت  </title>
    <!-- favicons Icons -->
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/resources/logo-1.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/resources/logo-1.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/resources/logo-1.png" />
    <link rel="manifest" href="assets/images/favicons/site.webmanifest" />
    <meta name="description" content="demo" />

    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">


    <link href="https://fonts.googleapis.com/css2?family=Marcellus&display=swap" rel="stylesheet">
<style>
@media(max-width: 991px){
   .main-menu__list {
      display:none !important;
   }
   .mobile-nav__toggler {
      display:block !important;
   }
}
@media(min-width: 992px){
   .mobile-nav__toggler {
      display:none !important;
   }
}

        .gallery-section {
            background: linear-gradient(135deg, #0B192C 0%, #1e293b 50%, #0B192C 100%);
            padding: 60px 0;
            position: relative;
            min-height: 100vh;
        }

        .ai-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
        }

        .ai-header {
            text-align: center;
            margin-bottom: 40px;
            animation: glowPulse 2s ease-in-out infinite;
        }

        .ai-title {
            font-size: 36px;
            font-weight: 700;
            color: #fbbf24;
            margin-bottom: 8px;
            text-shadow: 0 0 20px rgba(251, 191, 36, 0.5);
        }

        .ai-subtitle {
            color: #64748b;
            font-size: 14px;
            opacity: 0.8;
        }

        .ai-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            position: relative;
        }

        .ai-photo {
            aspect-ratio: 1;
            border-radius: 12px;
            overflow: hidden;
            cursor: pointer;
            position: relative;
            background: #1e293b;
            border: 1px solid rgba(251, 191, 36, 0.2);
            transition: all 0.3s ease;
            opacity: 0;
            transform: scale(0.8);
            animation: aiReveal 0.6s ease forwards;
        }

        .ai-photo:hover {
            border-color: #fbbf24;
            transform: scale(1.05);
            box-shadow: 
                0 10px 30px rgba(0, 0, 0, 0.6),
                0 0 40px rgba(251, 191, 36, 0.3);
            z-index: 10;
        }

        .ai-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.7) contrast(1.1);
            transition: all 0.3s ease;
        }

        .ai-photo:hover img {
            filter: brightness(1) contrast(1.2);
            transform: scale(1.1);
        }

        .ai-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(11, 25, 44, 0.9));
            padding: 10px;
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }

        .ai-photo:hover .ai-overlay {
            transform: translateY(0);
        }

        .ai-tag {
            background: rgba(251, 191, 36, 0.9);
            color: #0B192C;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: 600;
            display: inline-block;
        }

        /* AI Loading Animation */
        .ai-loader {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 1000;
            display: none;
        }

        .ai-spinner {
            width: 60px;
            height: 60px;
            border: 3px solid rgba(251, 191, 36, 0.3);
            border-top: 3px solid #fbbf24;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        /* AI Modal */
        .ai-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.95);
            z-index: 2000;
            animation: fadeIn 0.3s ease;
        }

        .ai-modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            max-width: 90vw;
            max-height: 90vh;
            animation: zoomIn 0.4s ease;
        }

        .ai-modal img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(251, 191, 36, 0.3);
        }

        .ai-close {
            position: absolute;
            top: -40px;
            right: 0;
            color: #fbbf24;
            font-size: 30px;
            cursor: pointer;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(251, 191, 36, 0.1);
            transition: all 0.3s ease;
        }

        .ai-close:hover {
            background: rgba(251, 191, 36, 0.2);
            transform: scale(1.1);
        }

        /* AI Navigation */
        .ai-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(251, 191, 36, 0.9);
            color: #0B192C;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 20px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .ai-nav:hover {
            background: #fbbf24;
            transform: translateY(-50%) scale(1.1);
        }

        .ai-prev {
            left: -70px;
        }

        .ai-next {
            right: -70px;
        }

        /* AI Grid Animation Delays */
        .ai-photo:nth-child(1) { animation-delay: 0.1s; }
        .ai-photo:nth-child(2) { animation-delay: 0.2s; }
        .ai-photo:nth-child(3) { animation-delay: 0.3s; }
        .ai-photo:nth-child(4) { animation-delay: 0.4s; }
        .ai-photo:nth-child(5) { animation-delay: 0.5s; }
        .ai-photo:nth-child(6) { animation-delay: 0.6s; }
        .ai-photo:nth-child(7) { animation-delay: 0.7s; }
        .ai-photo:nth-child(8) { animation-delay: 0.8s; }
        .ai-photo:nth-child(9) { animation-delay: 0.9s; }
        .ai-photo:nth-child(10) { animation-delay: 1.0s; }
        .ai-photo:nth-child(11) { animation-delay: 1.1s; }
        .ai-photo:nth-child(12) { animation-delay: 1.2s; }
        .ai-photo:nth-child(n+13) { animation-delay: 1.3s; }

        /* Glowing grid effect */
        .ai-photo::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #fbbf24, transparent, #fbbf24);
            border-radius: 12px;
            opacity: 0;
            z-index: -1;
            transition: opacity 0.3s ease;
        }

        .ai-photo:hover::before {
            opacity: 0.5;
        }

        /* Animations */
        @keyframes glowPulse {
            0%, 100% { text-shadow: 0 0 20px rgba(251, 191, 36, 0.5); }
            50% { text-shadow: 0 0 30px rgba(251, 191, 36, 0.8), 0 0 40px rgba(251, 191, 36, 0.3); }
        }

        @keyframes aiReveal {
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes zoomIn {
            from { 
                opacity: 0;
                transform: translate(-50%, -50%) scale(0.5);
            }
            to { 
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .ai-gallery {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
                gap: 10px;
            }

            .ai-title {
                font-size: 28px;
            }

            .ai-nav {
                width: 40px;
                height: 40px;
                font-size: 16px;
            }

            .ai-prev {
                left: -50px;
            }

            .ai-next {
                right: -50px;
            }
        }

        @media (max-width: 480px) {
            .ai-gallery {
                grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            }

            .ai-nav {
                display: none;
            }
        }

        /* AI Scan Effect */
        .ai-scan {
            position: relative;
            overflow: hidden;
        }

        .ai-scan::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(251, 191, 36, 0.4), transparent);
            animation: scan 2s ease-in-out infinite;
        }

        @keyframes scan {
            0% { left: -100%; }
            100% { left: 100%; }
        }
</style>


    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/animate.min.css" />
    <link rel="stylesheet" href="assets/css/custom-animate.css" />
    <link rel="stylesheet" href="assets/css/swiper.min.css" />
    <link rel="stylesheet" href="assets/css/font-awesome-all.css" />
    <link rel="stylesheet" href="assets/css/jarallax.css" />
    <link rel="stylesheet" href="assets/css/jquery.magnific-popup.css" />
    <link rel="stylesheet" href="assets/css/odometer.min.css" />
    <link rel="stylesheet" href="assets/css/flaticon.css">
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css" />
    <link rel="stylesheet" href="assets/css/owl.theme.default.min.css" />
    <link rel="stylesheet" href="assets/css/nice-select.css" />
    <link rel="stylesheet" href="assets/css/jquery-ui.css" />
    <link rel="stylesheet" href="assets/css/aos.css" />
    <link rel="stylesheet" href="assets/css/twentytwenty.css" />
 <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); opacity: 0.7; }
            50% { transform: translateY(-20px); opacity: 1; }
        }
        
        /* Modern Footer */
        .modern-footer {
  background: linear-gradient(135deg, #0B192C 0%, #0B192C 70%, #fbbf24 100%);

            padding: 25px 0 15px;
            position: relative;
            overflow: hidden;
        }

        .modern-footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.1);
            z-index: 1;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
            z-index: 2;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 40px;
            margin-bottom: 20px;
            align-items: center;
        }

        .logo-section {
            text-align: right;
            padding-right: 20px;
        }

        .logo-section h2 {
            color: #ffffff;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            background: linear-gradient(45deg, #ffffff, #fbbf24);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .logo-section p {
            color: #e5e7eb;
            font-size: 14px;
            margin: 0;
        }

        .contact-section {
            text-align: left;
            padding-left: 20px;
        }

        .footer-section {
            text-align: left;
        }

        .footer-section h3 {
            color: #ffffff;
            font-size: 18px;
            margin-bottom: 12px;
            font-weight: 600;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
        }

        .footer-section p, .footer-section a {
            color: #e5e7eb;
            font-size: 14px;
            line-height: 1.6;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-section a:hover {
            color: #fbbf24;
            text-shadow: 0 0 8px rgba(251, 191, 36, 0.5);
        }

        .contact-item {
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;
        }

        .contact-icon {
            width: 18px;
            height: 18px;
            background: #fbbf24;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            color: #0f172a;
            font-weight: bold;
            flex-shrink: 0;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            padding-top: 15px;
            text-align: center;
        }

        .copyright {
            color: #d1d5db;
            font-size: 13px;
        }

        .copyright a {
            color: #fbbf24;
            text-decoration: none;
            font-weight: 600;
        }

        .copyright a:hover {
            text-shadow: 0 0 8px rgba(251, 191, 36, 0.7);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 25px;
            }

            .logo-section, .contact-section {
                text-align: center;
                padding: 0;
            }

            .footer-section {
                text-align: center;
            }

            .contact-item {
                justify-content: center;
            }

            .modern-footer {
                padding: 20px 0 12px;
            }
        }

        /* Decorative elements */
        .modern-footer::after {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 100px;
            height: 100px;
            background: linear-gradient(45deg, #fbbf24, transparent);
            border-radius: 50%;
            opacity: 0.3;
            z-index: 1;
        }
    </style>

    <link rel="stylesheet" href="assets/css/module-css/banner.css" />
    <link rel="stylesheet" href="assets/css/module-css/slider.css" />
    <link rel="stylesheet" href="assets/css/module-css/footer.css" />
    <link rel="stylesheet" href="assets/css/module-css/services.css" />
    <link rel="stylesheet" href="assets/css/module-css/sliding-text.css" />
    <link rel="stylesheet" href="assets/css/module-css/about.css" />
    <link rel="stylesheet" href="assets/css/module-css/counter.css" />
    <link rel="stylesheet" href="assets/css/module-css/portfolio.css" />
    <link rel="stylesheet" href="assets/css/module-css/process.css" />
    <link rel="stylesheet" href="assets/css/module-css/contact.css" />
    <link rel="stylesheet" href="assets/css/module-css/testimonial.css" />
    <link rel="stylesheet" href="assets/css/module-css/brand.css" />
    <link rel="stylesheet" href="assets/css/module-css/newsletter.css" />
    <link rel="stylesheet" href="assets/css/module-css/team.css" />
    <link rel="stylesheet" href="assets/css/module-css/pricing.css" />
    <link rel="stylesheet" href="assets/css/module-css/event.css" />
    <link rel="stylesheet" href="assets/css/module-css/blog.css" />
    <link rel="stylesheet" href="assets/css/module-css/why-choose.css" />

    <!-- template styles -->
    <link rel="stylesheet" href="assets/css/style.css" />
    <link rel="stylesheet" href="assets/css/responsive.css" />
</head>

<body class="custom-cursor">

    <div class="custom-cursor__cursor"></div>
    <div class="custom-cursor__cursor-two"></div>

    <!--Start Preloader
    <div class="loader js-preloader">
        <div></div>
        <div></div>
        <div></div>
    </div>
 End Preloader-->
    <div class="page-wrapper">
        <header class="main-header-two">
            <div class="main-menu-two__top">
                <div class="main-menu-two__top-inner">
                    <p class="main-menu-two__top-text">المملكة العربية السعودية  - الخبر – برج الهندي  مكتب رقم 1</p>
                    <ul class="list-unstyled main-menu-two__contact-list">
                        <li>
                            <div class="icon">
                                <i class="icon-pin"></i>
                            </div>
                            <div class="text">
                                <p>المملكة العربية السعودية  - الخبر – برج الهندي  مكتب رقم 1</p>
                            </div>
                        </li>
                     
                        <li>
                            <div class="icon">
                                <i class="icon-phone-call"></i>
                            </div>
                            <div class="text">
                                <p><a href="tel:00966502379610">00966502379610</a></p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <nav class="main-menu main-menu-two">
                <div class="main-menu-two__wrapper">
                    <div class="main-menu-two__wrapper-inner">
                        <div class="main-menu-two__left">
                            <div class="main-menu-two__logo">
                                <a href="{{route('home')}}"><img src="assets/images/resources/logo-1.png" alt=""></a>
                            </div>
                        </div>
                        <div class="main-menu-two__main-menu-box">
                            <a href="#" class="mobile-nav__toggler"><i class="fa fa-bars"></i></a>
          <ul class="main-menu__list" 
    style="list-style:none; margin:0; padding:0; display:flex; gap:20px !important; 
           flex-wrap:wrap !important;">

    <li style="display:inline-block !important;">
        <a href="{{route('home')}}" 
           style="text-decoration:none !important; padding:10px 15px !important; display:inline-block !important;">الرئيسية</a>
    </li>

    <li style="display:inline-block !important;">
        <a href="{{route('about')}}" 
           style="text-decoration:none !important; padding:10px 15px !important; display:inline-block !important;">اعمالنا ومشاريعنا</a>
    </li>

  

  
</ul>


                        </div>
                        <div class="main-menu-two__right">
                            <div class="main-menu-two__search-box">
                                
                            </div>
                           
                            <div class="main-menu-two__nav-sidebar-icon">
                              
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </header>

        <div class="stricky-header stricked-menu main-menu main-menu-two">
            <div class="sticky-header__content"></div><!-- /.sticky-header__content -->
        </div><!-- /.stricky-header -->
<br>
<br>
<br>
<br>
<br>
<br>
 <section class="gallery-section">
        <div class="ai-container">
            <div class="ai-header">
                <h2 class="ai-title">مكتبة الصور</h2>
            </div>

            <div class="ai-gallery">
                <div class="ai-photo ai-scan">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=300&h=300&fit=crop" alt="">
                </div>

                <div class="ai-photo">
                    <img src="https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=300&h=300&fit=crop" alt="">
                </div>

                <div class="ai-photo">
                    <img src="https://images.unsplash.com/photo-1558655146-d09347e92766?w=300&h=300&fit=crop" alt="">
                </div>

                <div class="ai-photo">
                    <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=300&h=300&fit=crop" alt="">
                </div>

                <div class="ai-photo ai-scan">
                    <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?w=300&h=300&fit=crop" alt="">
                </div>

                <div class="ai-photo">
                    <img src="https://images.unsplash.com/photo-1559136555-9303baea8ebd?w=300&h=300&fit=crop" alt="">
                </div>

                <div class="ai-photo">
                    <img src="https://images.unsplash.com/photo-1561070791-2526d30994b5?w=300&h=300&fit=crop" alt="">
                </div>

                <div class="ai-photo ai-scan">
                    <img src="https://images.unsplash.com/photo-1488590528505-98d2b5aba04b?w=300&h=300&fit=crop" alt="">
                </div>

                <div class="ai-photo">
                    <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=300&h=300&fit=crop" alt="">
                </div>

                <div class="ai-photo">
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=300&h=300&fit=crop" alt="">
                </div>

                <div class="ai-photo ai-scan">
                    <img src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=300&h=300&fit=crop" alt="">
                </div>

                <div class="ai-photo">
                    <img src="https://images.unsplash.com/photo-1563013544-824ae1b704d3?w=300&h=300&fit=crop" alt="">
                </div>

                <div class="ai-photo">
                    <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=300&h=300&fit=crop" alt="">
                </div>

                <div class="ai-photo ai-scan">
                    <img src="https://images.unsplash.com/photo-1581291518857-4e27b48ff24e?w=300&h=300&fit=crop" alt="">
                </div>

                <div class="ai-photo">
                    <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=300&h=300&fit=crop" alt="">
                </div>

                <div class="ai-photo">
                    <img src="https://images.unsplash.com/photo-1556740758-90de374c12ad?w=300&h=300&fit=crop" alt="">
                </div>
            </div>
        </div>

        <!-- AI Loading -->
        <div class="ai-loader">
            <div class="ai-spinner"></div>
        </div>

        <!-- AI Modal -->
        <div id="ai-modal" class="ai-modal">
            <div class="ai-modal-content">
                <span class="ai-close">&times;</span>
                <button class="ai-nav ai-prev">‹</button>
                <button class="ai-nav ai-next">›</button>
                <img id="ai-modal-img" src="" alt="">
            </div>
        </div>
    </section>



    <footer class="modern-footer">
        <div class="footer-container">
            <div class="footer-content">
                <div class="logo-section">
<img src="assets/images/resources/logo-1.png" alt="">
                    <p>نحو مستقبل رقمي أفضل</p>
                </div>

                <div class="contact-section">
                    <div class="footer-section">

                        <div class="contact-item">
                            <div class="contact-icon">📍</div>
                            <div>

                                <p>المملكة العربية السعودية - الخبر – برج الهندي مكتب رقم 1</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">📞</div>
                            <div>

                                <a href="tel:00966502379610">00966502379610</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="copyright">
                    <p>© جميع الحقوق محفوظة 2025 - <a >كودجيت</a></p>
                </div>
            </div>
        </div>
    </footer>
        <!--Site Footer Two End-->




    </div><!-- /.page-wrapper -->


    <div class="mobile-nav__wrapper">
        <div class="mobile-nav__overlay mobile-nav__toggler"></div>
        <!-- /.mobile-nav__overlay -->
        <div class="mobile-nav__content">
            <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>

            <div class="logo-box">
                <a href="{{route('home')}}" aria-label="logo image"><img src="assets/images/resources/logo-2.png" width="150"
                        alt="" /></a>
            </div>
            <!-- /.logo-box -->
            <div class="mobile-nav__container"></div>
            <!-- /.mobile-nav__container -->
<div class="mobile-nav__container">
    <ul style="list-style:none; margin:0; padding:0;">
        <li>
            <a href="{{route('home')}}" style="text-decoration:none; display:block; padding:12px 0; border-bottom:1px solid #eee;">الرئيسية</a>
        </li>
        <li>
            <a href="{{route('about')}}" style="text-decoration:none; display:block; padding:12px 0; border-bottom:1px solid #eee;">اعمالنا ومشاريعنا</a>
        </li>
        <li>
            <a href="{{route('gallery')}}" style="text-decoration:none; display:block; padding:12px 0; border-bottom:1px solid #eee;">مكتبه الصور</a>
        </li>
      
    </ul>
</div>

            <ul class="mobile-nav__contact list-unstyled">
              
                <li>
                    <i class="fas fa-phone"></i>
                    <a href="tel:00966502379610">00966502379610</a>
                </li>
            </ul><!-- /.mobile-nav__contact -->
            <div class="mobile-nav__top">
            
            </div><!-- /.mobile-nav__top -->



        </div>
        <!-- /.mobile-nav__content -->
    </div>
    <!-- /.mobile-nav__wrapper -->

 
    <!-- End Search Popup -->

    <a href="#" data-target="html" class="scroll-to-target scroll-to-top">
        <span class="scroll-to-top__wrapper"><span class="scroll-to-top__inner"></span></span>
        <span class="scroll-to-top__text">العودة</span>
    </a>


    <script src="assets/js/jquery-3.6.0.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/jarallax.min.js"></script>
    <script src="assets/js/jquery.ajaxchimp.min.js"></script>
    <script src="assets/js/jquery.appear.min.js"></script>
    <script src="assets/js/swiper.min.js"></script>
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <script src="assets/js/jquery.validate.min.js"></script>
    <script src="assets/js/odometer.min.js"></script>
    <script src="assets/js/wNumb.min.js"></script>
    <script src="assets/js/wow.js"></script>
    <script src="assets/js/isotope.js"></script>
    <script src="assets/js/owl.carousel.min.js"></script>
    <script src="assets/js/jquery-ui.js"></script>
    <script src="assets/js/jquery.nice-select.min.js"></script>
    <script src="assets/js/twentytwenty.js"></script>
    <script src="assets/js/jquery.event.move.js"></script>
    <script src="assets/js/marquee.min.js"></script>
    <script src="assets/js/jquery.circleType.js"></script>
    <script src="assets/js/jquery.fittext.js"></script>
    <script src="assets/js/jquery.lettering.min.js"></script>
    <script src="assets/js/typed-2.0.11.js"></script>
    <script src="assets/js/jquery-sidebar-content.js"></script>
    <script src="assets/js/aos.js"></script>
    <script src="assets/js/countdown.min.js"></script>




    <script src="assets/js/gsap/gsap.js"></script>
    <script src="assets/js/gsap/ScrollTrigger.js"></script>
    <script src="assets/js/gsap/SplitText.js"></script>




    <!-- template js -->
    <script src="assets/js/script.js"></script>
      <script>
        const photos = document.querySelectorAll('.ai-photo');
        const modal = document.getElementById('ai-modal');
        const modalImg = document.getElementById('ai-modal-img');
        const closeBtn = document.querySelector('.ai-close');
        const prevBtn = document.querySelector('.ai-prev');
        const nextBtn = document.querySelector('.ai-next');
        const loader = document.querySelector('.ai-loader');
        
        let currentIndex = 0;
        const photoSrcs = Array.from(photos).map(photo => photo.querySelector('img').src);

        // Open modal
        photos.forEach((photo, index) => {
            photo.addEventListener('click', () => {
                currentIndex = index;
                openModal(photoSrcs[index]);
            });
        });

        function openModal(src) {
            loader.style.display = 'block';
            modal.style.display = 'block';
            
            setTimeout(() => {
                modalImg.src = src;
                loader.style.display = 'none';
            }, 500);
        }

        // Close modal
        closeBtn.addEventListener('click', closeModal);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        function closeModal() {
            modal.style.display = 'none';
            modalImg.src = '';
        }

        // Navigation
        prevBtn.addEventListener('click', () => {
            currentIndex = (currentIndex - 1 + photoSrcs.length) % photoSrcs.length;
            modalImg.src = photoSrcs[currentIndex];
        });

        nextBtn.addEventListener('click', () => {
            currentIndex = (currentIndex + 1) % photoSrcs.length;
            modalImg.src = photoSrcs[currentIndex];
        });

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (modal.style.display === 'block') {
                if (e.key === 'Escape') closeModal();
                if (e.key === 'ArrowLeft') nextBtn.click();
                if (e.key === 'ArrowRight') prevBtn.click();
            }
        });

        // AI Auto-scan effect rotation
        setInterval(() => {
            const scanElements = document.querySelectorAll('.ai-scan');
            scanElements.forEach(el => el.classList.remove('ai-scan'));
            
            const randomPhotos = Array.from(photos)
                .sort(() => 0.5 - Math.random())
                .slice(0, 3);
            
            randomPhotos.forEach(photo => photo.classList.add('ai-scan'));
        }, 3000);

        // Smooth loading animation
        window.addEventListener('load', () => {
            photos.forEach((photo, index) => {
                setTimeout(() => {
                    photo.style.animationDelay = `${index * 0.1}s`;
                }, index * 50);
            });
        });
    </script>
</body>

</html>
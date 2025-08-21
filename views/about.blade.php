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
  .works-section {
            background: linear-gradient(135deg, #0B192C 0%, #1e293b 50%, #0B192C 100%);
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .works-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 30%, rgba(251, 191, 36, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(251, 191, 36, 0.08) 0%, transparent 50%);
            pointer-events: none;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
            z-index: 2;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
            animation: fadeInUp 1s ease-out;
        }

        .section-title {
            font-size: 48px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 16px;
            background: linear-gradient(45deg, #ffffff, #fbbf24, #ffffff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            animation: titleGlow 3s ease-in-out infinite;
        }

        .section-subtitle {
            font-size: 18px;
            color: #e5e7eb;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.8;
            opacity: 0;
            animation: fadeInUp 1s ease-out 0.3s forwards;
        }

        .filter-tabs {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-bottom: 50px;
            flex-wrap: wrap;
            opacity: 0;
            animation: fadeInUp 1s ease-out 0.6s forwards;
        }

        .filter-btn {
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(251, 191, 36, 0.3);
            color: #e5e7eb;
            padding: 12px 24px;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
            position: relative;
            overflow: hidden;
        }

        .filter-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(251, 191, 36, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .filter-btn:hover::before {
            left: 100%;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: #fbbf24;
            color: #0B192C;
            border-color: #fbbf24;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(251, 191, 36, 0.3);
        }

        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            opacity: 0;
            animation: fadeInUp 1s ease-out 0.9s forwards;
        }

        .project-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(251, 191, 36, 0.2);
            transition: all 0.4s ease;
            position: relative;
            backdrop-filter: blur(10px);
            animation: slideInUp 0.6s ease-out;
            cursor: pointer;
        }

        .project-card:hover {
            transform: translateY(-10px) rotateY(5deg);
            border-color: #fbbf24;
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.3),
                0 0 30px rgba(251, 191, 36, 0.2);
        }

        .project-image {
            position: relative;
            height: 250px;
            overflow: hidden;
        }

        .project-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .project-card:hover .project-image img {
            transform: scale(1.1);
        }

        .project-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(11, 25, 44, 0.8) 0%, rgba(251, 191, 36, 0.2) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .project-card:hover .project-overlay {
            opacity: 1;
        }

        .view-btn {
            background: #fbbf24;
            color: #0B192C;
            padding: 12px 24px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transform: translateY(20px);
            opacity: 0;
            transition: all 0.3s ease 0.1s;
        }

        .project-card:hover .view-btn {
            transform: translateY(0);
            opacity: 1;
        }

        .project-content {
            padding: 25px;
        }

        .project-category {
            display: inline-block;
            background: rgba(251, 191, 36, 0.2);
            color: #fbbf24;
            padding: 6px 16px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .project-title {
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 10px;
            line-height: 1.4;
        }

        .project-description {
            color: #cbd5e1;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .project-tech {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .tech-tag {
            background: rgba(255, 255, 255, 0.1);
            color: #e5e7eb;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 500;
        }

        /* Project Popup Styles */
        .project-popup {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            backdrop-filter: blur(5px);
        }

        .project-popup.show {
            opacity: 1;
            visibility: visible;
        }

        .popup-content {
            background: linear-gradient(135deg, #0B192C 0%, #1e293b 100%);
            border-radius: 20px;
            padding: 40px;
            max-width: 800px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            border: 2px solid #fbbf24;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
            transform: scale(0.7) translateY(50px);
            transition: transform 0.3s ease;
        }

        .project-popup.show .popup-content {
            transform: scale(1) translateY(0);
        }

        .popup-close {
            position: absolute;
            top: 15px;
            right: 15px;
            width: 40px;
            height: 40px;
            border: none;
            background: #fbbf24;
            color: #0B192C;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
            transition: all 0.3s ease;
            z-index: 1;
        }

        .popup-close:hover {
            background: #ffffff;
            transform: rotate(90deg);
            box-shadow: 0 5px 15px rgba(251, 191, 36, 0.3);
        }

        .popup-header {
            margin-bottom: 30px;
            text-align: center;
        }

        .popup-title {
            font-size: 32px;
            color: #ffffff;
            margin-bottom: 10px;
            background: linear-gradient(45deg, #ffffff, #fbbf24);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .popup-category {
            background: rgba(251, 191, 36, 0.2);
            color: #fbbf24;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
        }

        .popup-body {
            margin-bottom: 30px;
        }

        .popup-description {
            color: #e5e7eb;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .popup-tech {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .popup-tech .tech-tag {
            background: rgba(251, 191, 36, 0.1);
            color: #fbbf24;
            padding: 8px 16px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid rgba(251, 191, 36, 0.3);
        }

        .popup-links {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .popup-link {
            background: linear-gradient(45deg, #fbbf24, #f59e0b);
            color: #0B192C;
            padding: 12px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .popup-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(251, 191, 36, 0.4);
            background: linear-gradient(45deg, #ffffff, #fbbf24);
        }

        .popup-link i {
            font-size: 16px;
        }

        /* Floating animation for decorative elements */
        .floating-element {
            position: absolute;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }

        .floating-element:nth-child(1) { top: 10%; left: 10%; animation-delay: 0s; }
        .floating-element:nth-child(2) { top: 20%; right: 15%; animation-delay: 2s; }
        .floating-element:nth-child(3) { bottom: 15%; left: 20%; animation-delay: 4s; }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes titleGlow {
            0%, 100% { 
                text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            }
            50% { 
                text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3), 0 0 20px rgba(251, 191, 36, 0.3);
            }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-20px) rotate(120deg); }
            66% { transform: translateY(10px) rotate(240deg); }
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .works-section {
                padding: 50px 0;
            }

            .section-title {
                font-size: 32px;
            }

            .section-subtitle {
                font-size: 16px;
            }

            .projects-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .project-card {
                margin: 0 10px;
            }

            .filter-tabs {
                gap: 8px;
            }

            .filter-btn {
                padding: 10px 16px;
                font-size: 14px;
            }

            .project-card:hover {
                transform: translateY(-5px);
            }

            .popup-content {
                padding: 25px;
                width: 95%;
            }

            .popup-title {
                font-size: 24px;
            }

            .popup-links {
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            .section-title {
                font-size: 28px;
            }

            .projects-grid {
                grid-template-columns: 1fr;
            }

            .project-image {
                height: 200px;
            }

            .popup-content {
                padding: 20px;
            }
        }

        /* Additional styles for modern look */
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
        <a href="{{route('gallery')}}" 
           style="text-decoration:none !important; padding:10px 15px !important; display:inline-block !important;">مكتبه الصور</a>         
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
            <div class="sticky-header__content"></div>
        </div>

<br><br><br><br><br><br>

<section class="works-section">
        <!-- Floating decorative elements -->
        <div class="floating-element" style="width: 60px; height: 60px; background: linear-gradient(45deg, #fbbf24, transparent); border-radius: 50%;"></div>
        <div class="floating-element" style="width: 40px; height: 40px; background: linear-gradient(45deg, transparent, #fbbf24); border-radius: 50%;"></div>
        <div class="floating-element" style="width: 80px; height: 80px; background: linear-gradient(45deg, #fbbf24, transparent); border-radius: 50%;"></div>

        <div class="container">
            <div class="section-header">
                <h2 class="section-title">أعمالنا ومشروعاتنا</h2>
                <p class="section-subtitle">نقدم أفضل الحلول والعروض المتاحة لتصميم المواقع</p>
            </div>

            <div class="filter-tabs">
                <button class="filter-btn active">مواقع الشركات</button>
                <button class="filter-btn">متاجر إلكترونية</button>
                <button class="filter-btn">مواقع سياحية</button>
                <button class="filter-btn">مواقع تعليمية</button>
                <button class="filter-btn">تطبيقات الهاتف</button>
            </div>

            <div class="projects-grid">
                <div class="project-card" data-project="price-cairo">
                    <div class="project-image">
                        <img src="rr.png" alt="موقع شركة  ">
                        <div class="project-overlay">
                            <span class="view-btn">عرض المشروع</span>
                        </div>
                    </div>
                    <div class="project-content">
                        <span class="project-category">مواقع الشركات</span>
                        <h3 class="project-title">موقع شركة التعاون</h3>
                        <p class="project-description">موقع شركة متخصص في عرض الخدمات والمنتجات بتصميم احترافي وواجهة مستخدم متطورة</p>
                        <div class="project-tech">
                            <span class="tech-tag">HTML5</span>
                            <span class="tech-tag">CSS3</span>
                            <span class="tech-tag">JavaScript</span>
                            <span class="tech-tag">PHP</span>
                        </div>
                    </div>
                </div>

                <div class="project-card" data-project="adcb-bank">
                    <div class="project-image">
                        <img src="rr.png" alt="موقع بنك أبو ظبي التجاري">
                        <div class="project-overlay">
                            <span class="view-btn">عرض المشروع</span>
                        </div>
                    </div>
                    <div class="project-content">
                        <span class="project-category">مواقع بنكية</span>
                        <h3 class="project-title">موقع شركة التعاون</h3>
                        <p class="project-description">منصة بنكية آمنة وموثوقة مع أحدث تقنيات الأمان والحماية للمعاملات المالية</p>
                        <div class="project-tech">
                            <span class="tech-tag">React</span>
                            <span class="tech-tag">Node.js</span>
                            <span class="tech-tag">MongoDB</span>
                            <span class="tech-tag">SSL</span>
                        </div>
                    </div>
                </div>

                <div class="project-card" data-project="egypt-foods">
                    <div class="project-image">
                        <img src="https://images.unsplash.com/photo-1556740758-90de374c12ad?w=400&h=250&fit=crop" alt="Egypt Foods">
                        <div class="project-overlay">
                            <span class="view-btn">عرض المشروع</span>
                        </div>
                    </div>
                    <div class="project-content">
                        <span class="project-category">متاجر إلكترونية</span>
                        <h3 class="project-title">Eyla Foods</h3>
                        <p class="project-description">متجر إلكتروني لبيع المنتجات الغذائية  بواجهة تفاعلية ونظام دفع آمن</p>
                        <div class="project-tech">
                            <span class="tech-tag">WooCommerce</span>
                            <span class="tech-tag">WordPress</span>
                            <span class="tech-tag">PayPal</span>
                            <span class="tech-tag">MySQL</span>
                        </div>
                    </div>
                </div>

                <div class="project-card" data-project="smart-learning">
                    <div class="project-image">
                        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=400&h=250&fit=crop" alt="منصة تعليمية">
                        <div class="project-overlay">
                            <span class="view-btn">عرض المشروع</span>
                        </div>
                    </div>
                    <div class="project-content">
                        <span class="project-category">مواقع تعليمية</span>
                        <h3 class="project-title">منصة التعلم الذكي</h3>
                        <p class="project-description">منصة تعليمية تفاعلية تدعم الفصول الافتراضية والاختبارات الإلكترونية</p>
                        <div class="project-tech">
                            <span class="tech-tag">Vue.js</span>
                            <span class="tech-tag">Laravel</span>
                            <span class="tech-tag">WebRTC</span>
                            <span class="tech-tag">Redis</span>
                        </div>
                    </div>
                </div>

                <div class="project-card" data-project="home-services">
                    <div class="project-image">
                        <img src="https://images.unsplash.com/photo-1559136555-9303baea8ebd?w=400&h=250&fit=crop" alt="تطبيق جوال">
                        <div class="project-overlay">
                            <span class="view-btn">عرض المشروع</span>
                        </div>
                    </div>
                    <div class="project-content">
                        <span class="project-category">تطبيقات الهاتف</span>
                        <h3 class="project-title">تطبيق الخدمات المنزلية</h3>
                        <p class="project-description">تطبيق ذكي لطلب الخدمات المنزلية مع نظام تتبع فوري وتقييم مقدمي الخدمة</p>
                        <div class="project-tech">
                            <span class="tech-tag">React Native</span>
                            <span class="tech-tag">Firebase</span>
                            <span class="tech-tag">Google Maps</span>
                            <span class="tech-tag">Push Notifications</span>
                        </div>
                    </div>
                </div>

                <div class="project-card" data-project="management-system">
                    <div class="project-image">
                        <img src="https://images.unsplash.com/photo-1488590528505-98d2b5aba04b?w=400&h=250&fit=crop" alt="نظام إدارة">
                        <div class="project-overlay">
                            <span class="view-btn">عرض المشروع</span>
                        </div>
                    </div>
                    <div class="project-content">
                        <span class="project-category">أنظمة إدارية</span>
                        <h3 class="project-title">نظام إدارة المؤسسات</h3>
                        <p class="project-description">نظام شامل لإدارة الموارد البشرية والمالية مع تقارير تحليلية متقدمة</p>
                        <div class="project-tech">
                            <span class="tech-tag">Angular</span>
                            <span class="tech-tag">.NET Core</span>
                            <span class="tech-tag">SQL Server</span>
                            <span class="tech-tag">Azure</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Project Popup Modal -->
    <div class="project-popup" id="projectPopup">
        <div class="popup-content">
            <button class="popup-close" onclick="closePopup()">×</button>
            
            <div class="popup-header">
                <h2 class="popup-title" id="popupTitle">عنوان المشروع</h2>
                <span class="popup-category" id="popupCategory">فئة المشروع</span>
            </div>

            <div class="popup-body">
                <p class="popup-description" id="popupDescription">وصف تفصيلي للمشروع</p>
                
                <div class="popup-tech" id="popupTech">
                    <!-- Tech tags will be inserted here -->
                </div>

                <div class="popup-links">
                    <a href="#" class="popup-link" id="websiteLink">
                        <i class="fas fa-globe"></i>
                        زيارة الموقع
                    </a>
                    <a href="#" class="popup-link" id="portfolioLink">
                        <i  class="fas fa-globe"></i>
                        زيارة الموقع 2
                    </a>
                </div>
            </div>
        </div>
    </div>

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
                    <p>© جميع الحقوق محفوظة 2025 - <a>كودجيت</a></p>
                </div>
            </div>
        </div>
    </footer>

    </div>

    <div class="mobile-nav__wrapper">
        <div class="mobile-nav__overlay mobile-nav__toggler"></div>
        <div class="mobile-nav__content">
            <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>

            <div class="logo-box">
                <a href="{{route('home')}}" aria-label="logo image"><img src="assets/images/resources/logo-2.png" width="150"
                        alt="" /></a>
            </div>
            
            <div class="mobile-nav__container">
                <ul style="list-style:none; margin:0; padding:0;">
                    <li>
                        <a href="{{route('home')}}" style="text-decoration:none; display:block; padding:12px 0; border-bottom:1px solid #eee;">الرئيسية</a>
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
            </ul>

            <div class="mobile-nav__top"></div>
        </div>
    </div>

  

    <a href="#" data-target="html" class="scroll-to-target scroll-to-top">
        <span class="scroll-to-top__wrapper"><span class="scroll-to-top__inner"></span></span>
        <span class="scroll-to-top__text"> العودة</span>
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
    <script src="assets/js/script.js"></script>
    
    <script>
        // Project data
        const projectData = {
            'price-cairo': {
                title: 'موقع شركة التعاون',
                category: 'مواقع الشركات',
                description: 'موقع شركة متخصص في عرض الخدمات والمنتجات بتصميم احترافي وواجهة مستخدم متطورة. يتضمن الموقع نظام إدارة محتوى متقدم ولوحة تحكم شاملة لإدارة المنتجات والعملاء.',
                tech: ['HTML5', 'CSS3', 'JavaScript', 'PHP', 'MySQL'],
                websiteLink: 'https://taawon.com/ar',
                portfolioLink: 'https://taawon.com/ar'
            },
            'adcb-bank': {
                title: 'موقع شركة التعاون',
                category: 'مواقع بنكية',
                description: 'منصة بنكية آمنة وموثوقة مع أحدث تقنيات الأمان والحماية للمعاملات المالية. تتضمن خدمات التحويلات البنكية، إدارة الحسابات، والخدمات المصرفية الرقمية المتطورة.',
                tech: ['React', 'Node.js', 'MongoDB', 'SSL', 'JWT', 'Blockchain'],
                websiteLink: 'https://taawon.com/ar',
                portfolioLink: 'https://taawon.com/ar'
            },
            'egypt-foods': {
                title: 'Egypt Foods',
                category: 'متاجر إلكترونية',
                description: 'متجر إلكتروني لبيع المنتجات الغذائية المصرية بواجهة تفاعلية ونظام دفع آمن. يدعم المتجر عدة طرق دفع، إدارة المخزون، وتتبع الطلبات في الوقت الفعلي.',
                tech: ['WooCommerce', 'WordPress', 'PayPal', 'MySQL', 'Stripe'],
                websiteLink: 'https://example-egypt-foods.com',
                portfolioLink: 'https://portfolio.example.com/egypt-foods'
            },
            'smart-learning': {
                title: 'منصة التعلم الذكي',
                category: 'مواقع تعليمية',
                description: 'منصة تعليمية تفاعلية تدعم الفصول الافتراضية والاختبارات الإلكترونية. توفر أدوات تعلم متقدمة مثل الفيديو التفاعلي، المحاكاة، وتتبع تقدم الطلاب.',
                tech: ['Vue.js', 'Laravel', 'WebRTC', 'Redis', 'Socket.io'],
                websiteLink: 'https://example-smart-learning.com',
                portfolioLink: 'https://portfolio.example.com/smart-learning'
            },
            'home-services': {
                title: 'تطبيق الخدمات المنزلية',
                category: 'تطبيقات الهاتف',
                description: 'تطبيق ذكي لطلب الخدمات المنزلية مع نظام تتبع فوري وتقييم مقدمي الخدمة. يتضمن خدمات التنظيف، الصيانة، التوصيل، والخدمات المتخصصة الأخرى.',
                tech: ['React Native', 'Firebase', 'Google Maps', 'Push Notifications'],
                websiteLink: 'https://play.google.com/store/apps/home-services',
                portfolioLink: 'https://portfolio.example.com/home-services'
            },
            'management-system': {
                title: 'نظام إدارة المؤسسات',
                category: 'أنظمة إدارية',
                description: 'نظام شامل لإدارة الموارد البشرية والمالية مع تقارير تحليلية متقدمة. يوفر أدوات لإدارة الموظفين، كشوف الرواتب، المحاسبة، والتقارير المالية التفصيلية.',
                tech: ['Angular', '.NET Core', 'SQL Server', 'Azure', 'Power BI'],
                websiteLink: 'https://example-management.com',
                portfolioLink: 'https://portfolio.example.com/management-system'
            }
        };

        // Filter functionality
        const filterBtns = document.querySelectorAll('.filter-btn');
        const projectCards = document.querySelectorAll('.project-card');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Remove active class from all buttons
                filterBtns.forEach(b => b.classList.remove('active'));
                // Add active class to clicked button
                btn.classList.add('active');

                // Add filter animation effect
                projectCards.forEach((card, index) => {
                    card.style.animation = 'none';
                    setTimeout(() => {
                        card.style.animation = `slideInUp 0.6s ease-out ${index * 0.1}s forwards`;
                    }, 100);
                });
            });
        });

        // Project card click functionality
        projectCards.forEach(card => {
            card.addEventListener('click', () => {
                const projectId = card.getAttribute('data-project');
                openPopup(projectId);
            });
        });

        // Open popup function
        function openPopup(projectId) {
            const project = projectData[projectId];
            if (!project) return;

            // Populate popup content
            document.getElementById('popupTitle').textContent = project.title;
            document.getElementById('popupCategory').textContent = project.category;
            document.getElementById('popupDescription').textContent = project.description;
            document.getElementById('websiteLink').href = project.websiteLink;
            document.getElementById('portfolioLink').href = project.portfolioLink;

            // Populate tech tags
            const techContainer = document.getElementById('popupTech');
            techContainer.innerHTML = '';
            project.tech.forEach(tech => {
                const techTag = document.createElement('span');
                techTag.className = 'tech-tag';
                techTag.textContent = tech;
                techContainer.appendChild(techTag);
            });

            // Show popup
            document.getElementById('projectPopup').classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        // Close popup function
        function closePopup() {
            document.getElementById('projectPopup').classList.remove('show');
            document.body.style.overflow = 'auto';
        }

        // Close popup when clicking outside
        document.getElementById('projectPopup').addEventListener('click', (e) => {
            if (e.target.id === 'projectPopup') {
                closePopup();
            }
        });

        // Close popup with Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closePopup();
            }
        });

        // Add scroll animation
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationDelay = '0s';
                    entry.target.style.animationPlayState = 'running';
                }
            });
        }, observerOptions);

        projectCards.forEach(card => {
            observer.observe(card);
        });

        // Add mouse parallax effect
        document.addEventListener('mousemove', (e) => {
            const floatingElements = document.querySelectorAll('.floating-element');
            const x = e.clientX / window.innerWidth;
            const y = e.clientY / window.innerHeight;

            floatingElements.forEach((element, index) => {
                const speed = (index + 1) * 0.5;
                const xMove = (x - 0.5) * speed * 50;
                const yMove = (y - 0.5) * speed * 50;
                
                element.style.transform = `translate(${xMove}px, ${yMove}px)`;
            });
        });
    </script>
</body>

</html>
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

    <!--Start Preloader-->
    <div class="loader js-preloader">
        <div></div>
        <div></div>
        <div></div>
    </div>
  <!--End Preloader-->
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
        <a href="{{route('gallery')}}"
           style="text-decoration:none !important; padding:10px 15px !important; display:inline-block !important;">اعمالنا ومشاريعنا</a>
    </li>

    <li style="display:inline-block !important;">
        <a href="{{route('about')}}" 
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
            <div class="sticky-header__content"></div><!-- /.sticky-header__content -->
        </div><!-- /.stricky-header -->



        <!--Main Slider Two Start-->
        <section class="main-slider-two">
            <div class="swiper-container thm-swiper__slider" data-swiper-options='{"slidesPerView": 1, "loop": true,
                "effect": "fade",
                "pagination": {
                "el": "#main-slider-pagination",
                "type": "bullets",
                "clickable": true
                },
                "navigation": {
                "nextEl": "#main-slider__swiper-button-next",
                "prevEl": "#main-slider__swiper-button-prev"
                },
                "autoplay": {
                    "delay": 8000
                } 
            }'>
                <div class="swiper-wrapper">

                    <div class="swiper-slide">
                                    <video autoplay muted loop playsinline class="main-slider-two__bg" style="width:100% !important; height:100% !important; object-fit:cover !important; position:absolute !important; top:0; left:0; z-index:-1;">
    <source src="vid.mp4" type="video/mp4">
</video>
                       
                        <div class="container">
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="main-slider-two__content">
                                        <div class="main-slider-two__sub-title-box">
                                            <div class="main-slider-two__sub-title-icon">
                                                <img src="assets/images/icon/main-slider-sub-title-icon.png" alt="">
                                            </div>
                                            <p class="main-slider-two__sub-title">لأن السوق السعودي يتجه بقوة نحو التحول الرقمي
                                            </p>
                                        </div>
                                        <h2 class="main-slider-two__title">
                                            <span> نقدم حلول الذكاء الاصطناعي<br>  لمساعدتك على المنافسة
                                        </h2>
                                        <p class="main-slider-two__text">أنظمة الدردشة الذكية Chatbots لخدمة العملاء على مدار الساعة <br>
تحليلات الأعمال الذكية لاستخراج رؤى دقيقة من بياناتك ودعم قراراتك <br>
أتمتة العمليات لتقليل التكاليف وتسريع الإنتاجية <br>
التوصيات الذكية لزيادة المبيعات عبر اقتراح منتجات وخدمات مناسبة لعملائك <br>
معالجة اللغة العربية بالذكاء الاصطناعي لفهم وتحليل محتوى عملائك ورسائلهم بدقة <br>
التسويق الذكي باستخدام خوارزميات AI لتحسين الإعلانات واستهداف الشرائح الأكثر ربحية <br></p>
                                        <div class="main-slider-two__btns-box">
                                          
                                            <div class="main-slider-two__btn-box-2">
                                                <a href="{{route('about')}}" class="thm-btn">المزيد<span
                                                        class="icon-right-arrow"></span></a>
                                            </div>
                                        </div>
                                        <div class="main-slider-two__shield-check-icon">
                                            <img src="assets/images/icon/main-slider-shield-check-icon.png" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                       <video autoplay muted loop playsinline class="main-slider-two__bg" style="width:100% !important; height:100% !important; object-fit:cover !important; position:absolute !important; top:0; left:0; z-index:-1;">
    <source src="1.mp4" type="video/mp4">
</video>


                        <div class="container">
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="main-slider-two__content">
                                        <div class="main-slider-two__sub-title-box">
                                            <div class="main-slider-two__sub-title-icon">
                                                <img src="assets/images/icon/main-slider-sub-title-icon.png" alt="">
                                            </div>
                                            <p class="main-slider-two__sub-title">سرعة • ذكاء • أمان
                                            </p>
                                        </div>
                                        <h2 class="main-slider-two__title">
                                         استمرارية أعمالك تبدأ بأمن بياناتك  <br><span>ضد الهجمات الإلكترونية</span>
                                        </h2>
                                        <p class="main-slider-two__text">نوفر لك حلول أمن سيبراني متقدمة تحمي بياناتك من الاختراق وتضمن استمرارية أعمالك بلا مخاطر. فريقنا يعمل على بناء درع رقمي ذكي يواكب أحدث التهديدات لحماية شركتك اليوم وفي المستقبل.</p>
                                        <div class="main-slider-two__btns-box">
                                        
                                            <div class="main-slider-two__btn-box-2">
                                                <a href="{{route('about')}}" class="thm-btn">المزيد<span
                                                        class="icon-right-arrow"></span></a>
                                            </div>
                                        </div>
                                        <div class="main-slider-two__shield-check-icon">
                                            <img src="assets/images/icon/main-slider-shield-check-icon.png" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                                    <video autoplay muted loop playsinline class="main-slider-two__bg" style="width:100% !important; height:100% !important; object-fit:cover !important; position:absolute !important; top:0; left:0; z-index:-1;">
    <source src="v5.mp4" type="video/mp4">
</video>
                     
                        <div class="container">
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="main-slider-two__content">
                                        <div class="main-slider-two__sub-title-box">
                                            <div class="main-slider-two__sub-title-icon">
                                                <img src="assets/images/icon/main-slider-sub-title-icon.png" alt="">
                                            </div>
                                            <p class="main-slider-two__sub-title">إنترنت الأشياء
                                            </p>
                                        </div>
                                        <h2 class="main-slider-two__title">
                                            <span>مستقبل الإدارة الذكية<br> تحكم كامل عبر الأجهزة والمستشعرات
                                        </h2>
                                        <p class="main-slider-two__text">نساعدك على ربط الأجهزة والمستشعرات في المصانع والمستودعات والشركات لتبسيط إدارة العمليات وزيادة الكفاءة. حلولنا لإنترنت الأشياء تمنحك رؤية فورية وتحكما أذكى في كل تفاصيل أعمالك</p>
                                        <div class="main-slider-two__btns-box">
                                        
                                            <div class="main-slider-two__btn-box-2">
                                                <a href="{{route('about')}}" class="thm-btn">المزيد<span
                                                        class="icon-right-arrow"></span></a>
                                            </div>
                                        </div>
                                        <div class="main-slider-two__shield-check-icon">
                                            <img src="assets/images/icon/main-slider-shield-check-icon.png" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                                                   <video autoplay muted loop playsinline class="main-slider-two__bg" style="width:100% !important; height:100% !important; object-fit:cover !important; position:absolute !important; top:0; left:0; z-index:-1;">
    <source src="vid2.mp4" type="video/mp4">
</video>
                      
                        <div class="container">
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="main-slider-two__content">
                                        <div class="main-slider-two__sub-title-box">
                                            <div class="main-slider-two__sub-title-icon">
                                                <img src="assets/images/icon/main-slider-sub-title-icon.png" alt="">
                                            </div>
                                            <p class="main-slider-two__sub-title">تطبيقات ذكية تصنع الفرق
                                            </p>
                                        </div>
                                        <h2 class="main-slider-two__title">حلول تقنية <span></span> <br>
                                            <span>برؤية مستقبلية</span> <br> 
                                        </h2>
                                        <p class="main-slider-two__text">نطوّر لك حلول تقنية مبتكرة وتطبيقات متقدمة تساعدك على رفع الكفاءة وتحسين تجربة عملائك. فريقنا يجمع بين الخبرة والإبداع لتقديم خدمات رقمية ترتقي بأعمالك إلى مستوى جديد</p>
                                        <div class="main-slider-two__btns-box">
                                         
                                            <div class="main-slider-two__btn-box-2">
                                                <a href="{{route('about')}}" class="thm-btn">المزيد<span
                                                        class="icon-right-arrow"></span></a>
                                            </div>
                                        </div>
                                        <div class="main-slider-two__shield-check-icon">
                                            <img src="assets/images/icon/main-slider-shield-check-icon.png" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>


                <!-- If we need navigation buttons -->
                <div class="main-slider-two__nav">
                    <div class="swiper-button-prev" id="main-slider__swiper-button-next">
                        <i class="icon-right-up"></i>
                    </div>
                    <div class="swiper-button-next" id="main-slider__swiper-button-prev">
                        <i class="icon-right-up"></i>
                    </div>
                </div>

            </div>
        </section>
        <!--Main Slider Two End-->
      <!-- Services Section Start -->
<section class="services-overview" style="padding: 100px 0; background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); position: relative; overflow: hidden;">
    <!-- Background Shapes -->
    <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: rgba(255, 193, 7, 0.1); border-radius: 50%; z-index: 1;"></div>
    <div style="position: absolute; bottom: -100px; left: -100px; width: 300px; height: 300px; background: rgba(0, 123, 255, 0.05); border-radius: 50%; z-index: 1;"></div>
    
    <div class="container" style="position: relative; z-index: 2;">
        <!-- Section Title -->
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center" style="margin-bottom: 60px;">
                    <div style="display: inline-flex; align-items: center; margin-bottom: 20px;">
                        <div style="width: 50px; height: 2px; background: linear-gradient(90deg, #007bff, #ffc107); margin-left: 15px;"></div>
                        <span style="color: #ffc107; font-size: 16px; font-weight: 600; text-transform: uppercase; letter-spacing: 2px;">خدماتنا المتميزة</span>
                        <div style="width: 50px; height: 2px; background: linear-gradient(90deg, #ffc107, #007bff); margin-right: 15px;"></div>
                    </div>
                    <h2 style="color: #ffffff; font-size: 42px; font-weight: 700; line-height: 1.2; margin-bottom: 20px;">خدماتنا في <span style="color: #ffc107;">كودجيت</span></h2>
                    <p style="color: #b8c5d1; font-size: 18px; max-width: 600px; margin: 0 auto;">حلول تقنية مبتكرة تساعد الشركات على النمو الرقمي ومواكبة السوق السعودي بخدمات عصرية</p>
                </div>
            </div>
        </div>

        <!-- Services Grid -->
        <div class="row" style="margin-top: 50px;">
            <!-- Service Item 1 -->
            <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
                <div style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 15px; padding: 30px; height: 100%; transition: all 0.3s ease; position: relative; overflow: hidden;" 
                     onmouseover="this.style.transform='translateY(-10px)'; this.style.background='rgba(0, 123, 255, 0.1)'; this.style.borderColor='#007bff';"
                     onmouseout="this.style.transform='translateY(0)'; this.style.background='rgba(255, 255, 255, 0.05)'; this.style.borderColor='rgba(255, 255, 255, 0.1)';">
                    <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: rgba(255, 193, 7, 0.1); border-radius: 50%;"></div>
                    <div style="color: #ffc107; font-size: 48px; margin-bottom: 20px; position: relative; z-index: 2;">🌐</div>
                    <h4 style="color: #ffffff; font-size: 22px; font-weight: 600; margin-bottom: 15px;">تصميم المواقع الإلكترونية</h4>
                    <p style="color: #b8c5d1; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">مواقع احترافية متجاوبة تعكس هوية عملك وتزيد من ثقة عملائك</p>
                    <div style="width: 50px; height: 3px; background: linear-gradient(90deg, #007bff, #ffc107); border-radius: 2px;"></div>
                </div>
            </div>

            <!-- Service Item 2 -->
            <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
                <div style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 15px; padding: 30px; height: 100%; transition: all 0.3s ease; position: relative; overflow: hidden;" 
                     onmouseover="this.style.transform='translateY(-10px)'; this.style.background='rgba(0, 123, 255, 0.1)'; this.style.borderColor='#007bff';"
                     onmouseout="this.style.transform='translateY(0)'; this.style.background='rgba(255, 255, 255, 0.05)'; this.style.borderColor='rgba(255, 255, 255, 0.1)';">
                    <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: rgba(255, 193, 7, 0.1); border-radius: 50%;"></div>
                    <div style="color: #ffc107; font-size: 48px; margin-bottom: 20px; position: relative; z-index: 2;">🛒</div>
                    <h4 style="color: #ffffff; font-size: 22px; font-weight: 600; margin-bottom: 15px;">تصميم المتاجر الإلكترونية</h4>
                    <p style="color: #b8c5d1; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">حلول متكاملة للبيع أونلاين مع أنظمة دفع وشحن موثوقة</p>
                    <div style="width: 50px; height: 3px; background: linear-gradient(90deg, #007bff, #ffc107); border-radius: 2px;"></div>
                </div>
            </div>

            <!-- Service Item 3 -->
            <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
                <div style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 15px; padding: 30px; height: 100%; transition: all 0.3s ease; position: relative; overflow: hidden;" 
                     onmouseover="this.style.transform='translateY(-10px)'; this.style.background='rgba(0, 123, 255, 0.1)'; this.style.borderColor='#007bff';"
                     onmouseout="this.style.transform='translateY(0)'; this.style.background='rgba(255, 255, 255, 0.05)'; this.style.borderColor='rgba(255, 255, 255, 0.1)';">
                    <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: rgba(255, 193, 7, 0.1); border-radius: 50%;"></div>
                    <div style="color: #ffc107; font-size: 48px; margin-bottom: 20px; position: relative; z-index: 2;">📱</div>
                    <h4 style="color: #ffffff; font-size: 22px; font-weight: 600; margin-bottom: 15px;">برمجة تطبيقات الجوال</h4>
                    <p style="color: #b8c5d1; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">تطبيقات iOS وAndroid لتسهيل وصول عملائك إلى خدماتك</p>
                    <div style="width: 50px; height: 3px; background: linear-gradient(90deg, #007bff, #ffc107); border-radius: 2px;"></div>
                </div>
            </div>

            <!-- Service Item 4 -->
            <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
                <div style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 15px; padding: 30px; height: 100%; transition: all 0.3s ease; position: relative; overflow: hidden;" 
                     onmouseover="this.style.transform='translateY(-10px)'; this.style.background='rgba(0, 123, 255, 0.1)'; this.style.borderColor='#007bff';"
                     onmouseout="this.style.transform='translateY(0)'; this.style.background='rgba(255, 255, 255, 0.05)'; this.style.borderColor='rgba(255, 255, 255, 0.1)';">
                    <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: rgba(255, 193, 7, 0.1); border-radius: 50%;"></div>
                    <div style="color: #ffc107; font-size: 48px; margin-bottom: 20px; position: relative; z-index: 2;">📊</div>
                    <h4 style="color: #ffffff; font-size: 22px; font-weight: 600; margin-bottom: 15px;">التسويق الإلكتروني</h4>
                    <p style="color: #b8c5d1; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">استراتيجيات إعلانية عبر المنصات الرقمية لزيادة المبيعات والوصول للجمهور المستهدف</p>
                    <div style="width: 50px; height: 3px; background: linear-gradient(90deg, #007bff, #ffc107); border-radius: 2px;"></div>
                </div>
            </div>

            <!-- Service Item 5 -->
            <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
                <div style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 15px; padding: 30px; height: 100%; transition: all 0.3s ease; position: relative; overflow: hidden;" 
                     onmouseover="this.style.transform='translateY(-10px)'; this.style.background='rgba(0, 123, 255, 0.1)'; this.style.borderColor='#007bff';"
                     onmouseout="this.style.transform='translateY(0)'; this.style.background='rgba(255, 255, 255, 0.05)'; this.style.borderColor='rgba(255, 255, 255, 0.1)';">
                    <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: rgba(255, 193, 7, 0.1); border-radius: 50%;"></div>
                    <div style="color: #ffc107; font-size: 48px; margin-bottom: 20px; position: relative; z-index: 2;">🔍</div>
                    <h4 style="color: #ffffff; font-size: 22px; font-weight: 600; margin-bottom: 15px;">تحسين محركات البحث (سيو)</h4>
                    <p style="color: #b8c5d1; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">رفع ترتيب موقعك في نتائج البحث وزيادة الظهور للعملاء</p>
                    <div style="width: 50px; height: 3px; background: linear-gradient(90deg, #007bff, #ffc107); border-radius: 2px;"></div>
                </div>
            </div>

            <!-- Service Item 6 -->
            <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
                <div style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 15px; padding: 30px; height: 100%; transition: all 0.3s ease; position: relative; overflow: hidden;" 
                     onmouseover="this.style.transform='translateY(-10px)'; this.style.background='rgba(0, 123, 255, 0.1)'; this.style.borderColor='#007bff';"
                     onmouseout="this.style.transform='translateY(0)'; this.style.background='rgba(255, 255, 255, 0.05)'; this.style.borderColor='rgba(255, 255, 255, 0.1)';">
                    <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: rgba(255, 193, 7, 0.1); border-radius: 50%;"></div>
                    <div style="color: #ffc107; font-size: 48px; margin-bottom: 20px; position: relative; z-index: 2;">☁️</div>
                    <h4 style="color: #ffffff; font-size: 22px; font-weight: 600; margin-bottom: 15px;">الحوسبة السحابية</h4>
                    <p style="color: #b8c5d1; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">حلول استضافة سحابية مرنة لتقليل التكاليف وزيادة سرعة التوسع</p>
                    <div style="width: 50px; height: 3px; background: linear-gradient(90deg, #007bff, #ffc107); border-radius: 2px;"></div>
                </div>
            </div>

            <!-- Service Item 7 -->
            <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
                <div style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 15px; padding: 30px; height: 100%; transition: all 0.3s ease; position: relative; overflow: hidden;" 
                     onmouseover="this.style.transform='translateY(-10px)'; this.style.background='rgba(0, 123, 255, 0.1)'; this.style.borderColor='#007bff';"
                     onmouseout="this.style.transform='translateY(0)'; this.style.background='rgba(255, 255, 255, 0.05)'; this.style.borderColor='rgba(255, 255, 255, 0.1)';">
                    <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: rgba(255, 193, 7, 0.1); border-radius: 50%;"></div>
                    <div style="color: #ffc107; font-size: 48px; margin-bottom: 20px; position: relative; z-index: 2;">📈</div>
                    <h4 style="color: #ffffff; font-size: 22px; font-weight: 600; margin-bottom: 15px;">تحليل البيانات الضخمة</h4>
                    <p style="color: #b8c5d1; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">استخراج تقارير ورؤى استراتيجية تساعد في اتخاذ قرارات دقيقة</p>
                    <div style="width: 50px; height: 3px; background: linear-gradient(90deg, #007bff, #ffc107); border-radius: 2px;"></div>
                </div>
            </div>

            <!-- Service Item 8 -->
            <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
                <div style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 15px; padding: 30px; height: 100%; transition: all 0.3s ease; position: relative; overflow: hidden;" 
                     onmouseover="this.style.transform='translateY(-10px)'; this.style.background='rgba(0, 123, 255, 0.1)'; this.style.borderColor='#007bff';"
                     onmouseout="this.style.transform='translateY(0)'; this.style.background='rgba(255, 255, 255, 0.05)'; this.style.borderColor='rgba(255, 255, 255, 0.1)';">
                    <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: rgba(255, 193, 7, 0.1); border-radius: 50%;"></div>
                    <div style="color: #ffc107; font-size: 48px; margin-bottom: 20px; position: relative; z-index: 2;">🤖</div>
                    <h4 style="color: #ffffff; font-size: 22px; font-weight: 600; margin-bottom: 15px;">أنظمة الحضور والانصراف الذكية</h4>
                    <p style="color: #b8c5d1; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">باستخدام البصمة أو التعرف على الوجه لرفع الكفاءة الإدارية</p>
                    <div style="width: 50px; height: 3px; background: linear-gradient(90deg, #007bff, #ffc107); border-radius: 2px;"></div>
                </div>
            </div>

            <!-- Service Item 9 -->
            <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
                <div style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 15px; padding: 30px; height: 100%; transition: all 0.3s ease; position: relative; overflow: hidden;" 
                     onmouseover="this.style.transform='translateY(-10px)'; this.style.background='rgba(0, 123, 255, 0.1)'; this.style.borderColor='#007bff';"
                     onmouseout="this.style.transform='translateY(0)'; this.style.background='rgba(255, 255, 255, 0.05)'; this.style.borderColor='rgba(255, 255, 255, 0.1)';">
                    <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: rgba(255, 193, 7, 0.1); border-radius: 50%;"></div>
                    <div style="color: #ffc107; font-size: 48px; margin-bottom: 20px; position: relative; z-index: 2;">🛍️</div>
                    <h4 style="color: #ffffff; font-size: 22px; font-weight: 600; margin-bottom: 15px;">التجارة الإلكترونية الذكية</h4>
                    <p style="color: #b8c5d1; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">حلول متقدمة للمتاجر تتكامل مع الذكاء الاصطناعي واللوجستيات المحلية</p>
                    <div style="width: 50px; height: 3px; background: linear-gradient(90deg, #007bff, #ffc107); border-radius: 2px;"></div>
                </div>
            </div>
        </div>

        <!-- CTA Button -->
        <div class="row mt-5">
            <div class="col-12 text-center">
                <div style="margin-top: 40px;">
                    <a href="{{route('about')}}" style="display: inline-flex; align-items: center; background: linear-gradient(135deg, #007bff, #ffc107); color: #ffffff; padding: 15px 35px; border-radius: 50px; text-decoration: none; font-size: 18px; font-weight: 600; transition: all 0.3s ease; box-shadow: 0 10px 30px rgba(0, 123, 255, 0.3);"
                       onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 15px 40px rgba(0, 123, 255, 0.4)';"
                       onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0, 123, 255, 0.3)';">
                        استكشف جميع خدماتنا
                        <span style="margin-right: 10px; font-size: 16px;">→</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Floating Elements Animation -->
    <div style="position: absolute; top: 20%; left: 10%; width: 6px; height: 6px; background: #ffc107; border-radius: 50%; animation: float 6s ease-in-out infinite;"></div>
    <div style="position: absolute; bottom: 30%; right: 15%; width: 8px; height: 8px; background: #007bff; border-radius: 50%; animation: float 4s ease-in-out infinite reverse;"></div>
    <div style="position: absolute; top: 60%; right: 8%; width: 4px; height: 4px; background: #ffc107; border-radius: 50%; animation: float 5s ease-in-out infinite;"></div>
    
   
</section>
<!-- Services Section End -->
   


        <!-- Process Two Start -->
      <!-- Process Two Start -->
<section class="process-two">
    <div class="process-two__bg" style="background-image: url(image1.jpg);">
    </div>
    <div class="process-two__bg-shape float-bob-y"
        style="background-image: url(assets/images/shapes/process-two-bg-shape.png);">
    </div>
    <div class="container">
        <div class="section-title text-center sec-title-animation animation-style1">
            <div class="section-title__tagline-box">
                <div class="section-title__tagline-shape-1"></div>
                <span class="section-title__tagline" style="color:#FFD700 !important;">خطوات العمل</span>
                <div class="section-title__tagline-shape-2" style="filter: hue-rotate(45deg) brightness(1.2) saturate(1.5);"></div>
            </div>
          
        </div>
        <ul class="row list-unstyled">
            <!--Process Two Single Start-->
            <li class="col-xl-4 col-lg-4">
                <div class="process-two__single">
                    <div class="process-two__count"></div>
                    <h3 class="process-two__title"  style="color:#FFD700 !important;">البحث والاكتشاف</h3>
                    <p class="process-two__text">نبدأ بفهم احتياجاتك وأهدافك ورؤيتك،<br> من خلال جلسات عصف ذهني
                        وتخطيط استراتيجي.</p>
                </div>
            </li>
            <!--Process Two Single End-->
            <!--Process Two Single Start-->
            <li class="col-xl-4 col-lg-4">
                <div class="process-two__single">
                    <div class="process-two__shape-1 float-bob-x">
                        <img src="assets/images/shapes/process-two-shape-1.png" alt="" style="filter: hue-rotate(45deg) brightness(1.2) saturate(1.5);">
                    </div>
                    <div class="process-two__shape-2 float-bob-x">
                        <img src="assets/images/shapes/process-two-shape-2.png" alt="" style="filter: hue-rotate(45deg) brightness(1.2) saturate(1.5);">
                    </div>
                    <div class="process-two__count" style="color:#FFD700 !important;"></div>
                    <h3 class="process-two__title" style="color:#FFD700 !important;">التصميم والتطوير</h3>
                    <p class="process-two__text">بعد وضع الاستراتيجية، ننتقل إلى تصميم<br> وتطوير رؤيتك. فريقنا
                        يعمل بتعاون<br> وثيق لتحويل أفكارك إلى واقع.</p>
                </div>
            </li>
            <!--Process Two Single End-->
            <!--Process Two Single Start-->
            <li class="col-xl-4 col-lg-4">
                <div class="process-two__single">
                    <div class="process-two__count"></div>
                    <h3 class="process-two__title" style="color:#FFD700 !important;" >الاختبار والإطلاق</h3>
                    <p class="process-two__text">قبل الإطلاق، نقوم باختبارات دقيقة<br> لضمان الأداء المثالي. وبعد
                        مراجعات<br> الجودة الشاملة، نطلق مشروعك.</p>
                </div>
            <li>
                <!--Process Two Single End-->
        </ul>
    </div>
</section>
<!-- Process Two End -->

        <!-- Process Two End -->


        <!-- Newsletter Two End -->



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

    <!-- Search Popup -->
  
    <!-- End Search Popup -->

    <a href="#" data-target="html" class="scroll-to-target scroll-to-top">
        <span class="scroll-to-top__wrapper"><span class="scroll-to-top__inner"></span></span>
        <span class="scroll-to-top__text"> العودة </span>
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
</body>

</html>
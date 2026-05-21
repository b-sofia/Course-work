<!DOCTYPE html>
<html lang="ru">
<head>
    <title>{{ $title }} - {{ $app->description_app }}</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no">
    <meta name="description" content="{{ $app->description_app }}">
    <link rel="icon" type="image/x-icon" href="@if(Storage::disk('public')->exists('logo-aplikasi')) {{ asset('storage/' . $app->logo) }} @else {{ asset('assets/img/logo-aplikasi/logo.png') }} @endif">
    
    <!-- Fonts -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playwrite+GB+J+Guides:ital@0;1&family=Smooch+Sans:wght@100..900&family=Zen+Dots&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('homepage/css/open-iconic-bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('homepage/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('homepage/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('homepage/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('homepage/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('homepage/css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('homepage/css/style.css') }}">
    
    <style>
        @media screen and (min-width:1000px) {
            .height-300 {
                height: 270px;
            }
        }
        @media screen and (min-width:768px) and (max-width:1000px) {
            .height-300 {
                height: 400px;
            }
        }
        
        /* Google Sans для всего сайта */
        body, h1, h2, h3, h4, h5, h6, p, a:not(.navbar-brand), span, li, .nav-link, .btn, .date, .services-1 h3, .ftco-heading-2 {
            font-family: 'Google Sans', sans-serif !important;
        }
        

        .navbar-brand, 
        .navbar-brand span,
        a.navbar-brand,
        .navbar-brand:link,
        .navbar-brand:visited,
        .navbar-brand:hover,
        .navbar-brand:active {
            font-family: 'Zen Dots', sans-serif !important;
            letter-spacing: 1px !important;
            text-transform: none !important;
        }
        
        .circular .path {
            stroke: #2ddb0b !important;
        }

        .heading-section h3.big-2,
        .heading-section h4 {
        font-size: 4rem !important;
        font-weight: 700 !important;
        }

                /* Пропорциональное уменьшение серого фонового текста */
        .heading-section h1.big-2 {
            font-size: 5rem !important; /* Базовый размер для больших экранов */
            line-height: 1.2;
        }

        /* На планшетах и экранах средней ширины */
        @media screen and (max-width: 992px) {
            .heading-section h1.big-2 {
                font-size: 4.5rem !important;
            }
            .heading-section h4 {
                font-size: 3rem !important;
            }
        }

        /* На мобильных устройствах (до 768px) */
        @media screen and (max-width: 768px) {
            .heading-section h1.big-2 {
                font-size: 3.2rem !important; /* Серый текст аккуратно уменьшается */
                top: 0; /* Центрируем относительно белого текста при необходимости */
            }
            .heading-section h4 {
                font-size: 2.2rem !important; /* Белый текст */
            }
        }

        /* На совсем маленьких экранах смартфонов */
        @media screen and (max-width: 480px) {
            .heading-section h1.big-2 {
                font-size: 2.4rem !important;
            }
            .heading-section h4 {
                font-size: 1.8rem !important;
            }
        }
    </style>
</head>

<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">

    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar ftco-navbar-light site-navbar-target" id="ftco-navbar">
        <div class="container">
            <a class="navbar-brand" href="/">
                <img src="@if(Storage::disk('public')->exists('logo-aplikasi')) {{ asset('storage/' . $app->logo) }} @else {{ asset('assets/img/logo-aplikasi/logo.png') }} @endif" class="h-auto" style="width: 28px;" alt="Logo-{{ $app->name_app }}">&nbsp;{{ $app->name_app }}
            </a>
            <button class="navbar-toggler js-fh5co-nav-toggle fh5co-nav-toggle" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="oi oi-menu"></span> Меню
            </button>
            <div class="collapse navbar-collapse" id="ftco-nav">
                <ul class="navbar-nav nav ml-auto">
                    <li class="nav-item"><a href="#home-section" class="nav-link"><span><i class="bx bx-home" style="font-size:16px"></i>&nbsp;Главная</span></a></li>
                    <li class="nav-item"><a href="#menu-aplikasi" class="nav-link"><span><i class="bx bxs-grid-alt" style="font-size:16px"></i>&nbsp;Функционал</span></a></li>
                    <li class="nav-item"><a href="#layanan" class="nav-link"><span><i class="bx bx-wrench" style="font-size:16px"></i>&nbsp;Преимущества</span></a></li>
                    @if(Auth::check()) 
                        @if(auth()->user()->is_admin)
                            <li class="nav-item"><a href="/admin/dashboard" class="nav-link"><span><i class="bx bx-desktop" style="font-size:16px"></i>&nbsp;Панель</span></a></li>
                        @else
                            <li class="nav-item"><a href="/materi" class="nav-link"><span><i class="bx bx-book-content" style="font-size:16px"></i>&nbsp;Материалы</span></a></li>
                        @endif 
                    @else
                        <li class="nav-item"><a href="/login" class="nav-link"><span><i class="bx bx-log-in-circle" style="font-size:16px"></i>&nbsp;Вход</span></a></li>
                        <li class="nav-item"><a href="/register" class="nav-link"><span><i class="bx bx-user" style="font-size:16px"></i>&nbsp;Регистрация</span></a></li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <section id="home-section" class="hero">
        <div class="home-slider owl-carousel">
            <div class="slider-item">
                <div class="overlay"></div>
                <div class="container">
                    <div class="row d-md-flex no-gutters slider-text align-items-end justify-content-end" data-scrollax-parent="true">
                        <div class="one-third js-fullheight d-none d-lg-block order-md-last img" style="background-image:url(homepage/images/slider.jpg)">
                            <div class="overlay"></div>
                        </div>
                        <div class="one-forth d-flex align-items-center ftco-animate" data-scrollax=" properties: { translateY: '70%' }">
                            <div class="text">
                                <h1 class="mb-4 mt-3">Учитесь <span>легко и быстро</span> с нами</h1>
                                <p><a href="/register" class="btn btn-primary py-3 px-4" style="color:#000!important">Присоединиться</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section ftco-no-pt ftco-no-pb ftco-counter img" id="section-counter">
        <div class="container">
            <div class="row d-md-flex align-items-center">
                <div class="col-md d-flex justify-content-center counter-wrap ftco-animate">
                    <div class="block-18">
                        <div class="text">
                            <strong class="number" data-number="{{ $users }}">0</strong>
                            <span>Всего пользователей</span>
                        </div>
                    </div>
                </div>
                <div class="col-md d-flex justify-content-center counter-wrap ftco-animate">
                    <div class="block-18">
                        <div class="text">
                            <strong class="number" data-number="{{ $quizzes }}">{{ $quizzes }}</strong>
                            <span>Всего викторин</span>
                        </div>
                    </div>
                </div>
                <div class="col-md d-flex justify-content-center counter-wrap ftco-animate">
                    <div class="block-18">
                        <div class="text">
                            <strong class="number" data-number="{{ $threads }}">{{ $threads }}</strong>
                            <span>Тем на форуме</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section ftco-no-pb" id="menu-aplikasi">
        <div class="container">
            <div class="row justify-content-center pb-5">
                <div class="col-md-10 heading-section text-center ftco-animate">
                    <h1 class="big big-2">Функционал сайта</h1>
                    <h4 class="mb-4">Функционал сайта</h4>
                    <p>Доступно 5 основных функций для пользователей:</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="resume-wrap ftco-animate height-300">
                        <span class="date">Материалы</span>
                        <p class="mt-4">Вы сможете изучать материалы и тренироваться на реальных кейсах. Также в этом разделе вы найдете ссылки на дополнительные ресурсы: книги и видеоуроки.</p>
                    </div>
                    <div class="resume-wrap ftco-animate height-300">
                        <span class="date">Викторины</span>
                        <p class="mt-4">В разделе "Викторины" вы увидете вопросы для закрепления материала. Викторины можно проходить неоднократно.</p>
                    </div>
                    <div class="resume-wrap ftco-animate height-300">
                        <span class="date">Настройки</span>
                        <p class="mt-4">В настройках вы сможете просматривать и изменять свои данные: имя, адрес, фото профиля, а также менять пароль.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="resume-wrap ftco-animate height-300">
                        <span class="date">Форум</span>
                        <p class="mt-4">Форум предназначен для обсуждения материалов. Вы можете задавать вопросы и получать ответы от других участников.</p>
                    </div>
                    <div class="resume-wrap ftco-animate height-300">
                        <span class="date">Результаты</span>
                        <p class="mt-4">После прохождения викторины вы сможете сразу увидеть свои результаты. Также доступна история прохождения.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section" id="layanan" style="padding:0">
        <div class="container">
            <div class="row justify-content-center py-5 mt-5">
                <div class="col-md-12 heading-section text-center ftco-animate">
                    <h1 class="big big-2">Наши преимущества</h1>
                    <h4 class="mb-4">Наши преимущества</h4>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 text-center d-flex ftco-animate">
                    <a class="services-1">
                        <span class="icon"><i class="bx bx-book-content"></i></span>
                        <div class="desc">
                            <h3 class="mb-5">Доступ к материалам</h3>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 text-center d-flex ftco-animate">
                    <a class="services-1">
                        <span class="icon"><i class="bx bx-joystick"></i></span>
                        <div class="desc">
                            <h3 class="mb-5">Викторины и оценка</h3>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 text-center d-flex ftco-animate">
                    <a class="services-1">
                        <span class="icon"><i class="bx bx-message-dots"></i></span>
                        <div class="desc">
                            <h3 class="mb-5">комьюнити единомышленников</h3>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 text-center d-flex ftco-animate">
                    <a class="services-1">
                        <span class="icon"><i class="bx bx-play-circle"></i></span>
                        <div class="desc">
                            <h3 class="mb-5">Реальная практика</h3>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 text-center d-flex ftco-animate">
                    <a class="services-1">
                        <span class="icon"><i class="bx bx-support"></i></span>
                        <div class="desc">
                            <h3 class="mb-5">Поддержка 24/7</h3>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 text-center d-flex ftco-animate">
                    <a class="services-1">
                        <span class="icon"><i class="bx bx-infinite"></i></span>
                        <div class="desc">
                            <h3 class="mb-5">Бессрочный доступ</h3>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <footer class="ftco-footer ftco-section" style="padding:0;margin-top:6em">
        <div class="container">
            <div class="row">
                <div class="col-md">
                    <div class="ftco-footer-widget mb-4">
                        <h2 class="ftco-heading-2">О нас</h2>
                        <p>{{ $app->description_app }}</p>
                        <ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-5">
                            <li class="ftco-animate"><a href="https://vk.com" target="_blank"><span class="bx bxl-vk"></span></a></li>
                            <li class="ftco-animate"><a href="https://t.me" target="_blank"><span class="bx bxl-telegram"></span></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md">
                    <div class="ftco-footer-widget mb-4 ml-md-4">
                        <h2 class="ftco-heading-2">Ссылки</h2>
                        <ul class="list-unstyled">
                            <li><a href="/"><span class="bx bx-right-arrow-alt mr-2"></span>Главная</a></li>
                            <li><a href="#menu-aplikasi"><span class="bx bx-right-arrow-alt mr-2"></span>Меню приложения</a></li>
                            @if(Auth::check()) 
                                @if(auth()->user()->is_admin)
                                    <li><a href="/admin/dashboard"><span class="bx bx-right-arrow-alt mr-2"></span>Панель управления</a></li>
                                    <li><a href="/admin/laporan"><span class="bx bx-right-arrow-alt mr-2"></span>Отчёты</a></li>
                                @else
                                    <li><a href="/materi"><span class="bx bx-right-arrow-alt mr-2"></span>Материалы</a></li>
                                    <li><a href="/quiz"><span class="bx bx-right-arrow-alt mr-2"></span>Викторины</a></li>
                                @endif 
                            @endif
                        </ul>
                    </div>
                </div>
              
                <div class="col-md">
                    <div class="ftco-footer-widget mb-4">
                        <h2 class="ftco-heading-2">Есть вопросы?</h2>
                        <div class="block-23 mb-3">
                            <ul>
                                <li><span class="bx bx-map mr-2"></span><span class="text">Москва, ул. Морская, д. 123</span></li>
                                <li><a href="javascript:void()"><span class="bx bx-phone mr-2"></span><span class="text">+7 (678) 987-45-45</span></a></li>
                                <li><a href="javascript:void()"><span class="bx bx-envelope mr-2"></span><span class="text">skorohodova@gmail.com</span></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <div id="ftco-loader" class="show fullscreen">
        <svg class="circular" width="48px" height="48px">
            <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/>
            <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#2ddb0b"/>
        </svg>
    </div>

    <script src="{{ asset('homepage/js/jquery.min.js') }}"></script>
    <script src="{{ asset('homepage/js/jquery-migrate-3.0.1.min.js') }}"></script>
    <script src="{{ asset('homepage/js/popper.min.js') }}"></script>
    <script src="{{ asset('homepage/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('homepage/js/jquery.easing.1.3.js') }}"></script>
    <script src="{{ asset('homepage/js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('homepage/js/jquery.stellar.min.js') }}"></script>
    <script src="{{ asset('homepage/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('homepage/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('homepage/js/aos.js') }}"></script>
    <script src="{{ asset('homepage/js/jquery.animateNumber.min.js') }}"></script>
    <script src="{{ asset('homepage/js/scrollax.min.js') }}"></script>
    <script src="{{ asset('homepage/js/main.js') }}"></script>
</body>
</html>
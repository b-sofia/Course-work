<!DOCTYPE html>
<html lang="ru" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
  <title>{{ $app[0]->name_app }} - {{ $title }}</title>
  <meta name="description" content="{{ $app[0]->description_app }}" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="icon" type="image/x-icon" href="@if(Storage::disk('public')->exists('logo-aplikasi')) {{ asset('storage/' . $app[0]->logo) }} @else {{ asset('assets/img/logo-aplikasi/logo.png') }} @endif" />
  
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Lobster&display=swap" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playwrite+GB+J+Guides:ital@0;1&family=Smooch+Sans:wght@100..900&family=Zen+Dots&display=swap" rel="stylesheet">
  <!-- CSS -->
  <link rel="stylesheet" href="{{ asset('assets/vendors/assets/vendor/fonts/boxicons.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendors/assets/vendor/css/core.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendors/assets/vendor/css/theme.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendors/assets/css/demos.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendors/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendors/assets/vendor/css/pages/page-misc.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/toast.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/libs/sweetalert2/sweetalert.css') }}">
  

  <style>
    
    /* Кислотно-зелёный цвет текста вместо фиолетового */
    .text-primary {
      color: #2ddb0b !important;
    }
    
    .btn-primary {
      background-color: #66FF47 !important;
      border-color: #66FF47 !important;
      color: #000000 !important;
    }
    
    .btn-primary:hover {
      background-color: #55cc3a !important;
      border-color: #55cc3a !important;
    }
    
    /* Google Sans для всего сайта */
    body, h1, h2, h3, h4, h5, h6, p, button, a, span, div {
      font-family: 'Google Sans', sans-serif;
    }
    
    h1, h2, h3, h4, h5, h6, .fw-bold, .fw-semibold {
      font-weight: 700 !important;
    }
        /* Все ссылки при наведении — зелёные */
    a, 
    a:link, 
    a:visited {
        transition: color 0.2s ease;
    }

    a:hover, 
    a:active {
        color: #2ddb0b !important;
        text-decoration: none;
    }

    /* Кнопки при наведении */
    .btn-primary:hover,
    .btn-outline-primary:hover,
    .btn-label-primary:hover {
        background-color: #55cc3a !important;
        border-color: #55cc3a !important;
        color: #000000 !important;
    }
    /* Цвет логотипа */
    .app-brand-text {
        color: #2ddb0b !important;
    }
  </style>
  
  @yield('css')
  
  <script src="{{ asset('assets/vendors/assets/vendor/js/helpers.js') }}"></script>
  <script src="{{ asset('assets/vendors/assets/vendor/libs/jquery/jquery.js') }}"></script>
  <script src="{{ asset('assets/vendors/libs/sweetalert2/sweetalert.js') }}"></script>
  <script src="{{ asset('assets/vendors/assets/js/config.js') }}"></script>
</head>

@yield('style')

<body>
  <div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
      
      <!-- Боковая панель -->
      <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
        <div class="app-brand demo">
          <a href="/" class="app-brand-link">
              <span class="app-brand-logo demo">
                <img src="@if(Storage::disk('public')->exists('logo-aplikasi')) {{ asset('storage/' . $app[0]->logo) }} @else {{ asset('assets/img/logo-aplikasi/logo.png') }} @endif" class="h-auto" style="width: 28px;" alt="Logo-{{ $app[0]->name_app }}">
              </span>
              <span class="app-brand-text demo menu-text fw-bolder ms-2" style="font-family: 'Zen Dots', sans-serif; letter-spacing:1px; font-size: 1.6rem;"> {{ $app[0]->name_app }}</span>
            </a>
          <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
          </a>
        </div>
        <div class="menu-inner-shadow"></div>
        <ul class="menu-inner py-1">
          @include('partials.sidebar.index')
        </ul>
      </aside>

      <div class="layout-page">
        
        <!-- Верхняя панель навигации -->
        <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
          <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
            <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
              <i class="bx bx-menu bx-sm"></i>
            </a>
          </div>

          <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
            <div class="navbar-nav">
              <div class="nav-item d-flex d-none d-lg-block" style="margin-top: 1rem;">
                @php
                $currentTime = now();
                $hour = $currentTime->hour;
                if ($hour >= 5 && $hour < 11) { 
                  $greeting = 'Доброе утро'; 
                } elseif ($hour >= 11 && $hour < 16) { 
                  $greeting = 'Добрый день'; 
                } elseif ($hour >= 16 && $hour < 19) { 
                  $greeting = 'Добрый вечер'; 
                } else { 
                  $greeting = 'Доброй ночи'; 
                } 
                @endphp
                <h5>{{ $greeting }},&nbsp;<strong>{{ auth()->user()->name }}@if(auth()->user()->is_admin)&nbsp;<i class='bx bxs-badge-check' style="font-size: 1rem; margin-bottom:2px; color: #2ddb0b;" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="auto" title="Администратор"></i>@endif</strong></h5>
              </div>
            </div>
            
            <ul class="navbar-nav flex-row ms-auto">
              <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="nav-link dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                  <div class="avatar avatar-online">
                    <img src="@if(Storage::disk('public')->exists(auth()->user()->image)) {{ asset('storage/'. auth()->user()->image) }} @else {{ asset('assets/img/'. auth()->user()->image) }} @endif" alt="Фото профиля" class="w-px-40 h-auto rounded-circle" />
                  </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li>
                    <button class="dropdown-item">
                      <div class="d-flex">
                        <div class="flex-shrink-0 me-3">
                          <div class="avatar avatar-online">
                            <img src="@if(Storage::disk('public')->exists(auth()->user()->image)) {{ asset('storage/'. auth()->user()->image) }} @else {{ asset('assets/img/'. auth()->user()->image) }} @endif" alt="Фото профиля" class="w-px-40 h-auto rounded-circle" />
                          </div>
                        </div>
                        <div class="flex-grow-1">
                          <span class="fw-semibold d-block">{{ auth()->user()->name }}@if(auth()->user()->is_admin)&nbsp;<i class='bx bxs-badge-check fs-6' style="color: #2ddb0b;" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="auto" title="Администратор"></i>@endif</span>
                          <small class="text-muted">@if(auth()->user()->is_admin){{'Администратор'}}@else{{'Участник'}}@endif</small>
                        </div>
                      </div>
                    </button>
                  </li>
                  <li>
                    <div class="dropdown-divider"></div>
                  </li>
                  <li>
                    <button type="button" class="dropdown-item" onclick="window.location.href='@if(auth()->user()->is_admin) /admin/pengaturan @else /pengaturan @endif'">
                      <i class="bx bx-cog me-2"></i>
                      <span class="align-middle">Настройки</span>
                    </button>
                  </li>
                  <li>
                    <form action="/logout" method="post">
                      @csrf
                      <button type="submit" class="dropdown-item">
                        <i class="bx bx-power-off me-2"></i>
                        <span class="align-middle">Выход</span>
                      </button>
                    </form>
                  </li>
                </ul>
              </li>
            </ul>
          </div>
        </nav>

        <!-- Основной контент -->
        <div class="content-wrapper">
          <div class="container-xxl flex-grow-1 container-p-y">
            @yield('container')
          </div>

          <!-- Подвал -->
          <footer class="content-footer footer bg-footer-theme">
            <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
              <div class="mb-2 mb-md-0">
                Copyright&nbsp;<script>document.write(new Date().getFullYear());</script>&nbsp;
                <a href="/" target="_blank" class="footer-link" style="color: #2ddb0b;">{{ $app[0]->name_app }}.</a>&nbsp;Все права защищены.
              </div>
            </div>
          </footer>

          <div class="content-backdrop fade"></div>
        </div>
      </div>
    </div>
    <div class="layout-overlay layout-menu-toggle"></div>
  </div>

  <!-- Скрипты -->
  <script src="{{ asset('assets/js/script.js') }}"></script>
  <script src="{{ asset('assets/vendors/assets/vendor/libs/popper/popper.js') }}"></script>
  <script src="{{ asset('assets/vendors/assets/vendor/js/bootstrap.js') }}"></script>
  <script src="{{ asset('assets/vendors/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
  <script src="{{ asset('assets/vendors/assets/vendor/js/menu.js') }}"></script>
  <script src="{{ asset('assets/vendors/assets/js/main.js') }}"></script>
  <script src="{{ asset('assets/vendors/assets/js/dashboards-analytics.js') }}"></script>
  <script src="{{ asset('assets/vendors/js/buttons.js') }}"></script>
  
  @yield('script')
</body>

</html>
<!DOCTYPE html>
<html lang="ru" class="light-style customizer-hide" dir="ltr" data-theme="theme-default">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
  <title>{{ $app[0]->name_app }} - {{ $title }}</title>
  <meta name="description" content="{{ $app[0]->description_app }}" />
  <link rel="icon" type="image/x-icon" href="@if(Storage::disk('public')->exists('logo-aplikasi')) {{ asset('storage/' . $app[0]->logo) }} @else {{ asset('assets/img/logo-aplikasi/logo.png') }} @endif" />
  
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Lobster&display=swap" rel="stylesheet">
  
  <style>
    .required-label::after {
      content: " *";
      color: red;
    }

    ::-webkit-scrollbar {
      width: 5px;
    }

    ::-webkit-scrollbar-track {
      background: #f1f1f1;
    }

    ::-webkit-scrollbar-thumb {
      background: #2ddb0b !important;
      border-radius: 6px;
    }
    
    /* Google Sans для всего сайта */
    body, button, input, label, p, h1, h2, h3, h4, h5, h6, a, span {
      font-family: 'Google Sans', sans-serif;
    }
    
    h4, .fw-bolder {
      font-weight: 700 !important;
    }
    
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
  </style>
  
  <link rel="stylesheet" href="{{ asset('assets/vendors/assets/vendor/fonts/boxicons.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendors/assets/vendor/css/core.css') }}" class="template-customizer-core-css" />
  <link rel="stylesheet" href="{{ asset('assets/vendors/assets/vendor/css/theme.css') }}" class="template-customizer-theme-css" />
  <link rel="stylesheet" href="{{ asset('assets/vendors/assets/css/demo.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendors/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendors/assets/vendor/css/pages/page-auth.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendors/libs/sweetalert2/sweetalert.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/toast.css') }}">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playwrite+GB+J+Guides:ital@0;1&family=Smooch+Sans:wght@100..900&family=Zen+Dots&display=swap" rel="stylesheet">
  
  <script src="{{ asset('assets/vendors/assets/vendor/js/helpers.js') }}"></script>
  <script src="{{ asset('assets/vendors/libs/sweetalert2/sweetalert.js') }}"></script>
  <script src="{{ asset('assets/vendors/assets/js/config.js') }}"></script>
</head>

<body>
  <div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
      <div class="authentication-inner">
        <div class="card">
          <div class="card-body">
            
            <!-- Логотип и название приложения -->
            <div class="app-brand justify-content-center">
              <a class="app-brand-link" href="/" style="font-family:'Zen Dots', sans-serif; letter-spacing:1px; text-transform:none; font-size: 1.2rem; color: #2ddb0b;" onmouseover="this.style.color='#66FF47'" onmouseout="this.style.color='#2ddb0b'">
              <span class="app-brand-logo demo">
                <img src="@if(Storage::disk('public')->exists('logo-aplikasi')) {{ asset('storage/' . $app[0]->logo) }} @else {{ asset('assets/img/logo-aplikasi/logo.png') }} @endif" class="h-auto" style="width: 28px;" alt="Logo-{{ $app[0]->name_app }}">
              </span>
              <span class="app-brand-text demo menu-text fw-bolder ms-2" style="font-family: 'Zen Dots', sans-serif; letter-spacing:0.5px; font-size: 1.6rem;">{{ $app[0]->name_app }}</span>
            </a>
            </div>
            
            <h4 class="mb-2">Добро пожаловать!</h4>
            <p class="mb-3">Зарегистрируйтесь и начните обучение.</p>
            
            <!-- Форма регистрации -->
            <form id="formAuthentication" class="mb-3" action="/register" method="POST">
              @csrf
              
              <div class="mb-2">
                <label for="namaLengkap" class="form-label required-label">Полное имя</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="namaLengkap" name="name" value="{{ old('name') }}" placeholder="Введите ваше полное имя" autocomplete="off" required />
                @error('name')
                <div class="invalid-feedback">
                  {{ $message }}
                </div>
                @enderror
              </div>
              
              <div class="mb-2">
                <label for="username" class="form-label label-username required-label">Имя пользователя</label>
                <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" placeholder="Введите имя пользователя" value="{{ old('username') }}" autocomplete="off" required />
                @error('username')
                <div class="invalid-feedback">
                  {{ $message }}
                </div>
                @else
                <div class="form-text descUsername">Имя пользователя не менее 5 символов (допускаются только буквы и цифры).</div>
                @enderror
              </div>
              
              <div class="mb-2">
                <label for="email" class="form-label label-email required-label">Email</label>
                <input type="text" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="Введите ваш email" value="{{ old('email') }}" autocomplete="off" required>
                @error('email')
                <div class="invalid-feedback">
                  {{ $message }}
                </div>
                @enderror
              </div>
              
              <div class="mb-2">
                <label for="gender" class="form-label required-label">Пол</label>
                <select class="form-select @error('gender') is-invalid @enderror" name="gender" id="gender" style="cursor: pointer;">
                  <option value="" disabled selected>Выберите пол</option>
                  <option value="Laki-Laki">Мужской</option>
                  <option value="Perempuan">Женский</option>
                </select>
                @error('gender')
                <div class="invalid-feedback" style="margin-bottom: -3px;">
                  {{ $message }}
                </div>
                @enderror
              </div>
              
              <div class="mb-2 form-password-toggle">
                <label class="form-label required-label" for="password">Пароль</label>
                <div class="input-group input-group-merge">
                  <input type="password" id="password" class="form-control @error('password') is-invalid @enderror" name="password" required placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password" autocomplete="off" />
                  <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                </div>
                @error('password')
                <div class="form-text" style="color: #ff3e1d;">
                  {{ $message }}
                </div>
                @else
                <div class="form-text"><i class='bx bx-error' style="font-size: 100%;"></i>&nbsp;Пароль должен содержать минимум 8 символов, включая заглавные и строчные буквы (A-Z, a-z), цифры (1-9) и специальные символы (@, #, %, и т.д.)</div>
                @enderror
              </div>
              
              <div class="mb-3 form-password-toggle">
                <label class="form-label required-label" for="password2">Повторите пароль</label>
                <div class="input-group input-group-merge">
                  <input type="password" id="password2" class="form-control" name="password_confirmation" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password" autocomplete="off" required />
                  <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                </div>
              </div>
              
              <div class="mb-4">
                <div class="form-check">
                  <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" id="terms-conditions" name="terms">
                  <label class="form-check-label" for="terms-conditions">
                    Я даю согласие на обработку персональных данных
                  </label>
                </div>
              </div>
              
              <div class="mb-3 divBtn" style="cursor: not-allowed;">
                <button class="btn btn-primary d-grid w-100 tombolDaftar disabled" type="submit">Зарегистрироваться</button>
              </div>
            </form>
            
            <!-- Ссылка на вход -->
            <p class="text-center">
              <span>Уже есть учётная запись?</span>
              <a href="/login" style="color: #2ddb0b; transition: color 0.2s ease;" onmouseover="this.style.color='#66FF47'" onmouseout="this.style.color='#2ddb0b'">
                <span>Войти</span>
              </a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('assets/vendors/assets/vendor/libs/jquery/jquery.js') }}"></script>
  <script src="{{ asset('assets/vendors/assets/vendor/libs/popper/popper.js') }}"></script>
  <script src="{{ asset('assets/vendors/assets/vendor/js/bootstrap.js') }}"></script>
  <script src="{{ asset('assets/vendors/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
  <script src="{{ asset('assets/vendors/assets/vendor/js/menu.js') }}"></script>
  <script src="{{ asset('assets/vendors/assets/js/main.js') }}"></script>
  <script src="{{ asset('assets/js/register.js') }}"></script>
  <script src="{{ asset('assets/vendors/js/buttons.js') }}"></script>
</body>

</html>
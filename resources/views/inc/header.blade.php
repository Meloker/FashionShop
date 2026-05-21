<?php use Illuminate\Support\Facades\Auth; ?>
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Fashion Shop – Одежда с доставкой</title>
    <meta name="description" content="Интернет-магазин модной одежды">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('img/favicon.png') }}">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Локальные CSS -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bundle.css') }}">
    <link rel="stylesheet" href="{{ asset('css/plugins.css') }}"> 
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    
    <script src="{{ asset('js/vendor/modernizr-2.8.3.min.js') }}"></script>

    <style>
    .header-area {
        background: #fff;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        padding: 15px 0;
        position: fixed;
        top: 0;        
        left: 0;
        right: 0;
        z-index: 1000;  
    }
    .logo-img {
        max-height: 60px;
        width: auto;
    }
    .nav-link {
        font-weight: 500;
        color: #333 !important;
        text-transform: uppercase;
        font-size: 16px;
        padding: 0.5rem 0.8rem !important;
    }
    .nav-link:hover, .nav-link.active {
        color: #2971f5 !important;
    }
    .header-right {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 20px;
        white-space: nowrap;
    }

    .header-right .phone-block {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 2px;
    }
    .header-right .phone-block .phone-row {
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 6px;
    }
    .header-right .phone-block .phone-row span {
        font-size: 16px;
        font-weight: 500;
    }
    .header-right .phone-block small {
        font-size: 0.8rem;
        color: #666;
    }

    .header-icons {
        display: flex;
        align-items: center;
        flex-shrink: 0;
    }
    .header-icons a {
        color: #333;
        transition: color 0.3s;
    }
    .header-icons a:hover {
        color: #2971f5;
    }
    .cart-badge {
        position: absolute;
        top: -6px;
        right: -6px;
        font-size: 0.6rem;
    }

    .row.align-items-center {
        flex-wrap: nowrap !important;
    }
    .header-area .col-lg-2 {
        width: 16.66666667% !important;
    }
    .header-area .col-lg-5 {
        width: 41.66666667% !important;
    }
    .header-area .col-lg-5:last-child {
        width: 41.66666667% !important;
    }

    body {
        padding-top: 80px; 
    }

    @media (max-width: 991px) {
        .header-right, .d-none {
            display: none !important;
        }
        body {
            padding-top: 60px; 
        }
    }

    .dropdown-menu {
        background-color: #ffffff;
        border: 1px solid rgba(0, 0, 0, 0.15);
        min-width: 160px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .dropdown-item {
        color: #333333;
        padding: 0.5rem 1rem;
        display: block;
        text-decoration: none;
    }
    .dropdown-item:hover,
    .dropdown-item:focus {
        background-color: #f8f9fa;
        color: #333333;
    }
    .dropdown-item.active,
    .dropdown-item:active {
        background-color: #2971f5;
        color: #ffffff !important;
    }
    .dropdown-divider {
        border-top: 1px solid #e9ecef;
    }
    .dashboard_tab_button .nav-link {
        color: #333333;
        background-color: #f8f9fa;
        border-radius: 0;
        padding: 10px 15px;
        margin-bottom: 2px;
        display: block;
        text-decoration: none;
    }
    .dashboard_tab_button .nav-link:hover,
    .dashboard_tab_button .nav-link:focus {
        background-color: #e9ecef;
        color: #333333;
    }
    .dashboard_tab_button .nav-link.active {
        background-color: #2971f5;
        color: #ffffff !important;
    }
    </style>
</head>

<header class="header-area">
    <div class="container">
        <div class="row align-items-center">
            <!-- Логотип -->
            <div class="col-4 col-lg-2">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('img/logo.jpg') }}" alt="Fashion Shop" class="logo-img">
                </a>
            </div>

            <!-- Меню -->
            <div class="col-lg-5 d-none d-lg-block">
                <ul class="nav justify-content-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Главная</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="catalogDropdown" role="button" data-bs-toggle="dropdown">
                            Каталог
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('home', ['category' => 1]) }}">Женщинам</a></li>
                            <li><a class="dropdown-item" href="{{ route('home', ['category' => 2]) }}">Мужчинам</a></li>
                            <li><a class="dropdown-item" href="{{ route('home', ['category' => 3]) }}">Детям</a></li>
                            <li><a class="dropdown-item" href="{{ route('home', ['category' => 4]) }}">Аксессуары</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="infoDropdown" role="button" data-bs-toggle="dropdown">
                            Информация
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('about') }}">О нас</a></li>
                            <li><a class="dropdown-item" href="{{ route('services') }}">Услуги</a></li>
                            <li><a class="dropdown-item" href="{{ route('faq') }}">Вопросы и ответы</a></li>
                            <li><a class="dropdown-item" href="{{ route('contact') }}">Контакты</a></li>
                        </ul>
                    </li>
                </ul>
            </div>

            <!-- Правая часть -->
            <div class="col-8 col-lg-5 d-flex align-items-center justify-content-end header-right">
                <div class="phone-block text-dark">
                    <div class="phone-row">
                        <i class="fa-solid fa-headset"></i>
                        <span>(999) 999-99-99</span>
                    </div>
                    <small>Бесплатная консультация</small>
                </div>

                <div class="header-icons">
                    @auth
                        @if(Auth::user()->role != 'Администратор')
                            <a href="{{ route('cart') }}" class="position-relative" style="margin-right:20px">
                                <i class="fa-solid fa-cart-shopping fa-lg"></i>
                                <span class="badge rounded-pill bg-danger cart-badge">{{ $cartCount }}</span>
                            </a>
                        @endif
                    @endauth
                    @auth
                        <div class="dropdown">
                            <a href="#" class="text-decoration-none" data-bs-toggle="dropdown">
                                <i class="fa-regular fa-user fa-lg"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('account') }}">Аккаунт</a></li>
                                @if(Auth::user()->role == 'Администратор')
                                    <li><a class="dropdown-item" href="{{ route('admin.users.index') }}">Админ панель</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Выйти</a></li>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">{{ csrf_field() }}</form>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-decoration-none me-3">
                            <i class="fa-regular fa-user fa-lg"></i>
                        </a>
                        <a href="{{ route('register') }}" class="text-decoration-none">
                            <i class="fa-solid fa-user-plus fa-lg"></i>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</header>

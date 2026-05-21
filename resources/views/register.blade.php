<?php use Illuminate\Support\Facades\Auth; ?>
<!doctype html>
<html class="no-js" lang="ru">
@include('inc.header')
<body>

<div class="breadcrumbs_area commun_bread">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumb_content">
                    <h3>Регистрация</h3>
                    <ul>
                        <li><a href="{{ route('home') }}">Главная</a></li>
                        <li><i class="fa-solid fa-angle-right"></i></li>
                        <li>регистрация</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="customer_login" style="margin: 40px 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-6">
                @include('inc.messages')
                @auth
                    <div align="center">
                        <h2>Вы уже авторизованы</h2>
                        <a style="margin-top: 20px" href="{{ route('home') }}" class="btn btn-primary">Главная</a>
                    </div>
                @else
                    <div class="account_form register">
                        <h2>Регистрация</h2>
                        <form action="{{ route('register.submit') }}" method="post">
                            @csrf
                            <p><label>Логин <span>*</span></label><input type="text" required name="login" id="login" placeholder="Логин"></p>
                            <p><label>Email <span>*</span></label><input type="email" required name="email" id="email" placeholder="Почта"></p>
                            <p><label>Пароль <span>*</span></label><input type="password" required name="password" id="password" placeholder="Пароль"></p>
                            <div class="mb-3 d-flex align-items-center">
                                <input type="checkbox" name="agree" id="agree" required class="me-2" style="width: 18px; height: 18px; accent-color: #2971f5;">
                                <label for="agree" class="mb-0">
                                    Я согласен на обработку <a href="#" target="_blank">персональных данных</a> *
                                </label>
                            </div>
                            <div class="login_submit">
                                <button type="submit">Зарегистрироваться</button>
                            </div>
                        </form>
                        <p style="margin-top: 15px;">Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a></p>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>

@include('inc.footer')
</body>
</html>

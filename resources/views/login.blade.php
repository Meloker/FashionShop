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
                    <h3>Вход</h3>
                    <ul>
                        <li><a href="{{ route('home') }}">Главная</a></li>
                        <li><i class="fa-solid fa-angle-right"></i></li>
                        <li>вход</li>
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
                    <div class="account_form login">
                        <h2>Вход</h2>
                        <form action="{{ route('login.submit') }}" method="post">
                            @csrf
                            <p><label>Логин <span>*</span></label><input required name="login" id="login" placeholder="Логин"></p>
                            <p><label>Пароль <span>*</span></label><input type="password" required name="password" id="password" placeholder="Пароль"></p>
                            <div class="login_submit">
                                <button type="submit">Войти</button>
                                <label for="remember"><input id="remember" type="checkbox"> Запомнить меня</label>
                                <a href="#">Забыли пароль?</a>
                            </div>
                        </form>
                        <p style="margin-top: 15px;">Ещё нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a></p>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>

@include('inc.footer')
</body>
</html>

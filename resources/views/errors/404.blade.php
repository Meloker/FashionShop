<?php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
?>


<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Fashion Shop – Одежда с доставкой</title>
    <meta name="description" content="Интернет-магазин модной одежды">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('img/favicon.png') }}">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- Локальные CSS -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bundle.css') }}">
    <link rel="stylesheet" href="{{ asset('css/plugins.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    
    <script src="{{ asset('js/vendor/modernizr-2.8.3.min.js') }}"></script>
</head>

<body>

<div style="margin-top: 150px" class="error_section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="error_form">
                    <h1>404</h1>
                    <h2>СТРАНИЦА НЕ НАЙДЕНА</h2>
                    <p>Извините, но страница, которую вы ищете, не существует,<br>была удалена, изменено название
                        или временно недоступна.</p>
                    <a href="{{ route('home') }}">Главная</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- all js here -->
<script src="{{ asset('js/vendor/jquery-1.12.4.min.js') }}"></script>
<script src="{{ asset('js/popper.js') }}"></script>
<script src="{{ asset('js/bootstrap.min.js') }}"></script>
<script src="{{ asset('js/plugins.js') }}"></script>
<script src="{{ asset('js/main.js') }}"></script>
<script src="{{ asset('bootstrap-5.2.3-dist/js/jquery.maskedinput.min.js') }}"></script>
<script src="{{ asset('bootstrap-5.2.3-dist/js/imask.js') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const elements = document.querySelectorAll('[data-mask="number"]');
        if (elements.length) {
            const passportOptions = { mask: '0000000000' };
            elements.forEach(el => {
                IMask(el, passportOptions);
            });
        }
    });
</script>
</body>

</html>

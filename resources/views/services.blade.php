<?php use Illuminate\Support\Facades\Auth; ?>
<!doctype html>
<html class="no-js" lang="zxx">
@include('inc.header')
<body>

<!-- breadcrumbs area start -->
<div class="breadcrumbs_area commun_bread">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumb_content">
                    <h3>Услуги</h3>
                    <ul>
                        <li><a href="{{ route('home') }}">Главная</a></li>
                        <li><i class="fa-solid fa-angle-right"></i></li>
                        <li>Услуги</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumbs area end -->

<!-- services gallery -->
<div class="srrvices_gallery">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6">
                <div class="single_services">
                    <div class="services_thumb">
                        <img src="{{ asset('img/services/service1.jpg') }}" alt="Индивидуальный пошив">
                    </div>
                    <div class="services_content">
                        <h3>ИНДИВИДУАЛЬНЫЙ ПОШИВ</h3>
                        <p>Мы создаём одежду по вашим меркам. Выберите модель, ткань и фасон.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="single_services">
                    <div class="services_thumb">
                        <img src="{{ asset('img/services/service2.jpg') }}" alt="Бесплатная примерка">
                    </div>
                    <div class="services_content">
                        <h3>БЕСПЛАТНАЯ ПРИМЕРКА</h3>
                        <p>Примерьте понравившиеся вещи дома или в нашем шоуруме – это бесплатно.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="single_services">
                    <div class="services_thumb">
                        <img src="{{ asset('img/services/service3.jpg') }}" alt="Консультация стилиста">
                    </div>
                    <div class="services_content">
                        <h3>КОНСУЛЬТАЦИЯ СТИЛИСТА</h3>
                        <p>Поможем подобрать образ для любого случая: работа, вечеринка, отпуск.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- our services -->
<div class="our_services">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="services_title">
                    <h2>НАШИ УСЛУГИ</h2>
                    <p>Мы предлагаем полный спектр услуг для вашего комфорта и стиля.</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="services_item">
                    <div class="services_icone"><i class="fa-solid fa-scissors"></i></div>
                    <div class="services_desc">
                        <h3>ПОШИВ НА ЗАКАЗ</h3>
                        <p>Любая модель одежды по вашим меркам.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="services_item">
                    <div class="services_icone"><i class="fa-solid fa-truck"></i></div>
                    <div class="services_desc">
                        <h3>ЭКСПРЕСС-ДОСТАВКА</h3>
                        <p>Доставим заказ за 1-2 дня по всей России.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="services_item">
                    <div class="services_icone"><i class="fa-solid fa-arrow-rotate-left"></i></div>
                    <div class="services_desc">
                        <h3>ЛЁГКИЙ ВОЗВРАТ</h3>
                        <p>Возврат товара без лишних вопросов в течение 14 дней.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="services_item">
                    <div class="services_icone"><i class="fa-solid fa-star"></i></div>
                    <div class="services_desc">
                        <h3>ПРОГРАММА ЛОЯЛЬНОСТИ</h3>
                        <p>Накопительные скидки для постоянных клиентов.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<br><br>
<!-- unlimited ideas (можно оставить для красоты) -->
<div class="unlimited_services">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-6">
                <div class="services_section_thumb">
                    <img src="{{ asset('img/services/service4.jpg') }}" alt="">
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <div class="unlimited_services_content">
                    <h1>ИНДИВИДУАЛЬНЫЙ ПОДХОД</h1>
                    <p>Для каждого клиента мы ищем уникальное решение. Неважно, нужен вам деловой костюм или вечернее платье – мы поможем воплотить вашу идею в жизнь.</p>
                    <div class="view__work">
                        <a href="#">Подробнее <i class="fa-solid fa-angle-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('inc.footer')


</body>
</html>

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
                    <h3>О нас</h3>
                    <ul>
                        <li><a href="{{ route('home') }}">Главная</a></li>
                        <li><i class="fa-solid fa-angle-right"></i></li>
                        <li>О нас</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumbs area end -->

<!-- about section area -->
<div class="about_section">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-12">
                <div class="about_thumb">
                    <img src="{{ asset('img/about_us.jpg') }}" alt="О нас">
                </div>
            </div>
            <div class="col-lg-6 col-md-12">
                <div class="about_content"><br>
                    <h1>МЫ ПРОДАЁМ СТИЛЬНУЮ <br>ОДЕЖДУ ДЛЯ ВСЕЙ СЕМЬИ</h1>
                    <p>Мы – молодая команда, которая объединила любовь к моде и качеству.
                    Наш интернет-магазин предлагает широкий ассортимент одежды для мужчин, женщин и детей.
                    Мы тщательно отбираем каждую модель, следим за актуальными трендами и гарантируем высокое качество материалов.
                    Наша цель – сделать моду доступной и удобной для каждого.
                    Быстрая доставка, лёгкий возврат и круглосуточная поддержка – вот что отличает нас от других.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- about section end -->

<!-- counterup area -->
<div class="counterup_section">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="single_counterup">
                    <div class="counter_img">
                        <img src="assets/img/cart/count.png" alt="">
                    </div>
                    <div class="counter_info">
                        <h2 class="counter_number">3500</h2>
                        <p>Довольных клиентов</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="single_counterup count-two">
                    <div class="counter_img">
                        <img src="assets/img/cart/count2.png" alt="">
                    </div>
                    <div class="counter_info">
                        <h2 class="counter_number">120</h2>
                        <p>Брендов в каталоге</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="single_counterup">
                    <div class="counter_img">
                        <img src="assets/img/cart/count3.png" alt="">
                    </div>
                    <div class="counter_info">
                        <h2 class="counter_number">5000</h2>
                        <p>Товаров на складе</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="single_counterup count-two">
                    <div class="counter_img">
                        <img src="assets/img/cart/cart5.png" alt="">
                    </div>
                    <div class="counter_info">
                        <div style="display: flex; flex-direction:row; gap:2px; font-size:30px;font-weight:bold;align-items:center;"><h2 class="counter_number">100</h2>%</div>
                        <p>Гарантия качества</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- counterup end -->

<!-- about progress bar (можно оставить для визуала, но заменить текст) -->
<div class="about_progressbar">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-6">
                <div class="progressbar_inner">
                    <h2>Наши преимущества</h2>
                    <div class="progress_skill">
                        <div class="progress">
                            <div class="progress-bar about_prog" role="progressbar" style="width: 95%">
                                <span class="progress_persent">Качество материалов</span>
                            </div>
                        </div>
                        <span class="progress_discount">95%</span>
                    </div>
                    <div class="progress_skill">
                        <div class="progress">
                            <div class="progress-bar about_prog" role="progressbar" style="width: 90%">
                                <span class="progress_persent">Скорость доставки</span>
                            </div>
                        </div>
                        <span class="progress_discount">90%</span>
                    </div>
                    <div class="progress_skill">
                        <div class="progress">
                            <div class="progress-bar about_prog" role="progressbar" style="width: 98%">
                                <span class="progress_persent">Возврат без проблем</span>
                            </div>
                        </div>
                        <span class="progress_discount">98%</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <div class="about__img">
                    <img src="assets/img/shop/about3.jpg" alt="">
                </div>
            </div>
        </div>
    </div>
</div>
<!-- about progress bar end -->

@include('inc.footer')

</body>
</html>

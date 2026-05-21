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
                    <h3>Контакты</h3>
                    <ul>
                        <li><a href="{{ route('home') }}">Главная</a></li>
                        <li><i class="fa-solid fa-angle-right"></i></li>
                        <li>Контакты</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumbs area end -->

<!-- contact area start -->
<div class="contact_area">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-12">
                <div class="contact_message content">
                    <h3>Свяжитесь с нами</h3>
                    <p>Мы всегда готовы помочь вам с выбором размера, возвратом или вопросами по доставке. Наша команда оперативно реагирует на обращения и предоставляет подробные консультации.</p>
                    <ul>
                        <li><i class="fa-solid fa-fax"></i> Адрес: Капитана Воронина, 6А, корпус 207, 210 аудитория, 2 этаж</li>
                        <li><i class="fa-regular fa-envelope"></i> <a href="mailto:support@fashion.ru">support@fashion.ru</a></li>
                        <li><i class="fa-solid fa-phone"></i> (999) 999-99-99</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6 col-md-12">
                <div class="contact_message form">
                    <h3>Напишите нам</h3>
                    <form id="contact-form" method="POST" action="https://whizthemes.com/nazmul/php/mail.php">
                        <p>
                            <label>Ваше имя (обязательно)</label>
                            <input name="name" placeholder="Имя *" type="text" value="{{ Auth::check() ? Auth::user()->login : '' }}">
                        </p>
                        <p>
                            <label>Ваш Email (обязательно)</label>
                            <input name="email" placeholder="Email *" type="email" value="{{ Auth::check() ? Auth::user()->email : '' }}">
                        </p>
                        <p>
                            <label>Тема</label>
                            <input name="subject" placeholder="Тема *" type="text">
                        </p>
                        <div class="contact_textarea">
                            <label>Ваше сообщение</label>
                            <textarea placeholder="Сообщение *" name="message" class="form-control2"></textarea>
                        </div>
                        <button type="submit">Отправить</button>
                        <p class="form-messege"></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- contact area end -->

<!-- contact map start (оставляем прежний) -->
<div class="contact_map">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="mapouter">
                    <div class="gmap_canvas">
                        <iframe id="gmap_canvas"
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d254.74513171837455!2d39.80234602497575!3d64.56278065318166!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4418426a4438f95f%3A0x243c783628402ffe!2z0YPQuy4g0JrQsNC_0LjRgtCw0L3QsCDQktC-0YDQvtC90LjQvdCwLCA20LAsINCh0LXQstC10YDQvtC00LLQuNC90YHQuiwg0JDRgNGF0LDQvdCz0LXQu9GM0YHQutCw0Y8g0L7QsdC7LiwgMTY0NTAw!5e0!3m2!1sru!2sru!4v1746353356105!5m2!1sru!2sru"
                                frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- contact map end -->

@include('inc.footer')

</body>
</html>

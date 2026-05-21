<?php use Illuminate\Support\Facades\Auth; ?>
<!--shipping area start-->
<div class="shipping_area shipping_contact ">
    <div class="container">
        <div class="shipping_contact">
            <div class="row">
                <div class="col-lg-4 col-md-4">
                    <div class="single_shipping">
                        <div class="shipping_icone"><i class="fa-solid fa-phone fa-2xl"></i></div>
                        <div class="shipping_content">
                            <h3>(999) 999-99-99</h3>
                            <p>Бесплатная консультация</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <div class="single_shipping">
                        <div class="shipping_icone"><i class="fa-solid fa-envelope fa-2xl"></i></div>
                        <div class="shipping_content">
                            <h3>support@fashion.ru</h3>
                            <p>Помощь с заказом</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <div class="single_shipping column_3">
                        <div class="shipping_icone"><i class="fa-solid fa-clock fa-2xl"></i></div>
                        <div class="shipping_content">
                            <h3>Ежедневно / 8:00 - 20:00</h3>
                            <p>Время работы</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--shipping area end-->

<!--footer area start-->
<div class="footer_area">
    <div class="container">
        <div class="footer_top">
            <div class="row">
                <!-- Колонка 1: Логотип и контакты -->
                <div class="col-lg-4 col-md-8">
                    <div class="single_footer">
                        <div class="footer_logo">
                            <a href="{{ route('home') }}"><img src="{{ asset('img/logo.jpg') }}" alt="Fashion Shop"></a>
                        </div>
                        <div class="footer_contact">
                            <ul>
                                <li><i class="fa-solid fa-location-dot"></i> Капитана Воронина, 6А корпус, 207-210 аудитория, 2 этаж</li>
                                <li><i class="fa-solid fa-envelope"></i> <a href="mailto:support@fashion.ru">support@fashion.ru</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Колонка 2: Обслуживание -->
                <div class="col-lg-4 col-md-4 col-sm-6">
                    <div class="single_footer">
                        <h3>Обслуживание</h3>
                        <ul>
                            <li><a href="{{ route('contact') }}">Контакты</a></li>
                            <li><a href="{{ route('account') }}?tab=orders">Возврат</a></li>
                            <li><a href="{{ route('account') }}?tab=orders">История заказов</a></li>
                            <li><a href="{{ route('account') }}">Аккаунт</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Колонка 3: Информация -->
                <div class="col-lg-4 col-md-4 col-sm-6">
                    <div class="single_footer">
                        <h3>Информация</h3>
                        <ul>
                            <li><a href="{{ route('about') }}">О нас</a></li>
                            <li><a href="#">Доставка</a></li>
                            <li><a href="#">Политика конфиденциальности</a></li>
                            <li><a href="#">Условия использования</a></li>
                            <li><a href="#">Гарантия</a></li>
                            <li><a href="{{ route('faq') }}">FAQ</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="copyright_area">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-6">
                    <div class="copyright_content">
                        <p>Copyright &copy; 2026, <a href="{{ route('home') }}">Fashion Shop</a>. Все права защищены</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--footer area end-->

<!-- Скрипты -->
<script src="{{ asset('js/vendor/jquery-1.12.4.min.js') }}"></script>
<script src="{{ asset('js/popper.js') }}"></script>
<script src="{{ asset('js/bootstrap.min.js') }}"></script>
<script src="{{ asset('js/plugins.js') }}"></script>
<script src="{{ asset('js/main.js') }}"></script>
<script src="{{ asset('bootstrap-5.2.3-dist/js/jquery.maskedinput.min.js') }}"></script>
<script src="{{ asset('bootstrap-5.2.3-dist/js/imask.js') }}"></script>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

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

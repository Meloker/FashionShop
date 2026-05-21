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
                    <h3>Часто задаваемые вопросы</h3>
                    <ul>
                        <li><a href="{{ route('home') }}">Главная</a></li>
                        <li><i class="fa-solid fa-angle-right"></i></li>
                        <li>Часто задаваемые вопросы</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumbs area end -->

<!-- FAQ content -->
<div class="faq_content_area">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="faq_content_wrapper">
                    <h4>Популярные вопросы от наших клиентов</h4>
                    <p>Здесь мы собрали ответы на наиболее частые вопросы о покупке, доставке и возврате одежды.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- accordion -->
<div class="accordion_area">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div id="accordion" class="card__accordion">
                    <!-- Вопрос 1 -->
                    <div class="card card_dipult">
                        <div class="card-header card_accor" id="headingOne">
                            <button class="btn btn-link" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                Как подобрать размер?
                                <i class="fa fa-plus"></i>
                                <i class="fa fa-minus"></i>
                            </button>
                        </div>
                        <div id="collapseOne" class="collapse show">
                            <div class="card-body">
                                <p>На каждой странице товара есть таблица размеров. Если вы сомневаетесь, свяжитесь с нами — мы поможем с выбором.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Вопрос 2 -->
                    <div class="card card_dipult">
                        <div class="card-header card_accor" id="headingTwo">
                            <button class="btn btn-link collapsed" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                Способы оплаты
                                <i class="fa fa-plus"></i>
                                <i class="fa fa-minus"></i>
                            </button>
                        </div>
                        <div id="collapseTwo" class="collapse">
                            <div class="card-body">
                                <p>Мы принимаем: банковские карты, электронные деньги (Яндекс.Деньги, Qiwi), наличные курьеру и безналичный расчет для юридических лиц.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Вопрос 3 -->
                    <div class="card card_dipult">
                        <div class="card-header card_accor" id="headingThree">
                            <button class="btn btn-link collapsed" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                Как вернуть товар?
                                <i class="fa fa-plus"></i>
                                <i class="fa fa-minus"></i>
                            </button>
                        </div>
                        <div id="collapseThree" class="collapse">
                            <div class="card-body">
                                <p>Вы можете вернуть товар в течение 14 дней с момента получения. Важно, чтобы товар был в оригинальной упаковке, без следов носки.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Вопрос 4 -->
                    <div class="card card_dipult">
                        <div class="card-header card_accor" id="headingFour">
                            <button class="btn btn-link collapsed" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                                Как ухаживать за одеждой?
                                <i class="fa fa-plus"></i>
                                <i class="fa fa-minus"></i>
                            </button>
                        </div>
                        <div id="collapseFour" class="collapse">
                            <div class="card-body">
                                <p>Рекомендации по уходу указаны на ярлыке каждого изделия. Следуйте им, чтобы одежда служила дольше.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('inc.footer')

</body>
</html>

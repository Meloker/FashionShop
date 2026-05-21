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
                    <h3>Аккаунт</h3>
                    <ul>
                        <li><a href="{{ route('home') }}">Главная</a></li>
                        <li><i class="fa-solid fa-angle-right"></i></li>
                        <li>Аккаунт</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumbs area end -->

<div align="center" style="width: 500px; margin: 20px auto">
    @include('inc.messages')
</div>

<!-- account dashboard -->
<section class="main_content_area" style="padding: 40px 0 60px;">
    <div class="container">
        <div class="account_dashboard">
            <div class="row">
                <!-- Боковое меню (левая колонка) -->
                <div class="col-sm-12 col-md-3 col-lg-3 mb-4">
                    <div class="dashboard_tab_button">
                        <ul role="tablist" class="nav flex-column dashboard-list">
                            <li class="nav-item">
                                <a href="#profile" data-bs-toggle="tab" class="nav-link active">
                                    <i class="fa-regular fa-user me-2"></i> Личные данные
                                </a>
                            </li>
                            @auth
                                @if(Auth::user()->role != 'Администратор')
                                    <li class="nav-item">
                                        <a href="#orders" data-bs-toggle="tab" class="nav-link">
                                            <i class="fa-solid fa-box me-2"></i> Мои заказы
                                        </a>
                                    </li>
                                 @endif
                            @endauth
                            <li class="nav-item">
                                <a href="#addresses" data-bs-toggle="tab" class="nav-link">
                                    <i class="fa-solid fa-map-location-dot me-2"></i> Адреса доставки
                                </a>
                            </li>
                            @auth
                                @if(Auth::user()->role == 'Администратор')
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('admin.users.index') }}">
                                            <i class="fa-solid fa-shield-halved me-2"></i> Админ панель
                                        </a>
                                    </li>
                                @endif
                            @endauth
                            <li class="nav-item">
                                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="nav-link text-danger">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i> Выйти
                                </a>
                            </li>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">{{ csrf_field() }}</form>
                        </ul>
                    </div>
                </div>

                <!-- Контент (правая колонка) -->
                <div class="col-sm-12 col-md-9 col-lg-9">
                    <div class="tab-content dashboard_content">
                        <!-- Вкладка: Личные данные -->
                        <div class="tab-pane fade show active" id="profile">
                            <h3>Мои данные</h3>
                            <div class="card shadow-sm border-0">
                                <div class="card-body p-4">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Логин</label>
                                            <input type="text" class="form-control" value="{{ Auth::user()->login }}" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Email</label>
                                            <input type="email" class="form-control" value="{{ Auth::user()->email }}" disabled>
                                        </div>
                                    </div>
                                    <br>
                                    <h5 class="mb-3">Сменить пароль</h5>
                                    <form action="{{ route('password.update') }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label">Текущий пароль</label>
                                            <input type="password" class="form-control" name="current_password" placeholder="Введите текущий пароль" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Новый пароль</label>
                                            <input type="password" class="form-control" name="new_password" placeholder="Введите новый пароль" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Подтвердите новый пароль</label>
                                            <input type="password" class="form-control" name="new_password_confirmation" placeholder="Подтвердите пароль" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Сохранить изменения</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Вкладка: Мои заказы -->
                        <div class="tab-pane fade" id="orders">
                            <h3>Мои заказы</h3>
                            <div class="card shadow-sm border-0">
                                <div class="card-body p-4">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>№ Заказа</th>
                                                    <th>Дата</th>
                                                    <th>Сумма</th>
                                                    <th>Статус</th>
                                                    <th>Действия</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $orders = \App\Models\Order::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
                                                @endphp
                                                @if($orders->isEmpty())
                                                    <tr>
                                                        <td colspan="5" class="text-center py-4">
                                                            <p>У вас пока нет заказов.</p>
                                                            <br>
                                                            <a href="{{ route('home') }}" class="btn btn-dark btn-sm mt-2">
                                                                <i class="fa-solid fa-shop me-2"></i> Перейти к покупкам
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @else
                                                    @foreach($orders as $order)
                                                        <tr>
                                                            <td>#{{ $order->id }}</td>
                                                            <td>{{ $order->created_at->format('d.m.Y') }}</td>
                                                            <td>{{ number_format($order->total, 0, ',', ' ') }} ₽</td>
                                                            <td>
                                                                @if($order->status == 'Выполнен')
                                                                    <span class="badge bg-success">Выполнен</span>
                                                                @elseif($order->status == 'Отменён')
                                                                    <span class="badge bg-danger">Отменён</span>
                                                                @elseif($order->status == 'Новый')
                                                                    <span class="badge bg-primary">Новый</span>
                                                                @else
                                                                    <span class="badge bg-warning text-dark">{{ $order->status }}</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <a href="{{ route('order.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                                                    Подробнее
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Вкладка: Адреса доставки -->
                        <div class="tab-pane fade" id="addresses">
                            <h3>Адреса доставки</h3>
                            <div class="card shadow-sm border-0">
                                <div class="card-body p-4">
                                    <div class="alert alert-info">
                                        <i class="fa-solid fa-circle-info me-2"></i> У вас пока нет сохранённых адресов.
                                    </div>
                                    <button class="btn btn-primary">
                                        <i class="fa-regular fa-plus me-2"></i> Добавить новый адрес
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('inc.footer')

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Получаем параметр tab из URL
        const urlParams = new URLSearchParams(window.location.search);
        const tab = urlParams.get('tab');

        if (tab) {
            // Находим все вкладки и контент
            const tabLinks = document.querySelectorAll('.dashboard_tab_button .nav-link');
            const tabContents = document.querySelectorAll('.dashboard_content .tab-pane');

            // Деактивируем все вкладки
            tabLinks.forEach(link => link.classList.remove('active'));
            tabContents.forEach(content => content.classList.remove('show', 'active'));

            // Активируем нужную вкладку
            const targetLink = document.querySelector(`.dashboard_tab_button .nav-link[href="#${tab}"]`);
            const targetContent = document.getElementById(tab);

            if (targetLink && targetContent) {
                targetLink.classList.add('active');
                targetContent.classList.add('show', 'active');
            }
        }
    });
</script>

</body>
</html>

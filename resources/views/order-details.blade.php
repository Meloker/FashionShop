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
                    <h3>Заказ #{{ $order->id }}</h3>
                    <ul>
                        <li><a href="{{ route('home') }}">Главная</a></li>
                        <li><a href="{{ route('account') }}">Аккаунт</a></li>
                        <li><i class="fa-solid fa-angle-right"></i></li>
                        <li>Заказ #{{ $order->id }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5 class="mb-3">Информация о заказе</h5>
                    <p><strong>№ Заказа:</strong> #{{ $order->id }}</p>
                    <p><strong>Дата оформления:</strong> {{ $order->created_at->format('d.m.Y H:i') }}</p>
                    <p><strong>Статус:</strong>
                        @if($order->status == 'Выполнен')
                            <span class="badge bg-success">Выполнен</span>
                        @elseif($order->status == 'Отменён')
                            <span class="badge bg-danger">Отменён</span>
                        @elseif($order->status == 'Новый')
                            <span class="badge bg-primary">Новый</span>
                        @else
                            <span class="badge bg-warning text-dark">{{ $order->status }}</span>
                        @endif
                    </p>
                    <p><strong>Общая сумма:</strong> {{ number_format($order->total, 0, ',', ' ') }} ₽</p>
                </div>
            </div>

            <h5 class="mb-3">Состав заказа</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Фото</th>
                            <th>Товар</th>
                            <th>Размер</th>
                            <th>Цвет</th>
                            <th>Кол-во</th>
                            <th>Цена</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <img src="{{ asset('storage/'.$item->product->image_url) }}" 
                                         alt="{{ $item->product->name }}" 
                                         style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                                </td>
                                <td>
                                    <a href="{{ route('product.show', $item->product->id) }}" class="text-decoration-none text-dark fw-bold">
                                        {{ $item->product->name }}
                                    </a>
                                </td>
                                <td>{{ $item->size ? $item->size->name : '—' }}</td>
                                <td>
                                    @if($item->color)
                                        <span style="display:inline-block; width: 16px; height: 16px; border-radius: 50%; background-color: {{ $item->color->hex_code }}; border: 1px solid #ddd;"></span>
                                        {{ $item->color->name }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format($item->price, 0, ',', ' ') }} ₽</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 text-end">
                <a href="{{ route('account') }}" class="btn btn-outline-secondary">
                    ← Вернуться к заказам
                </a>
            </div>
        </div>
    </div>
</div>

@include('inc.footer')
</body>
</html>

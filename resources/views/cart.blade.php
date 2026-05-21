<?php use Illuminate\Support\Facades\Auth; ?>
<!doctype html>
<html class="no-js" lang="zxx">
@include('inc.header')
<body>

<!-- breadcrumbs -->
<div class="breadcrumbs_area commun_bread">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumb_content">
                    <h3>Корзина</h3>
                    <ul>
                        <li><a href="{{ route('home') }}">Главная</a></li>
                        <li><i class="fa-solid fa-angle-right"></i></li>
                        <li>Корзина</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- cart content -->
<div class="container" style="margin-top: 30px; margin-bottom: 50px;">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4 text-center">Ваша корзина</h1>

            @if($cartItems->isEmpty())
                <div class="alert alert-info text-center py-5">
                    <h4 class="alert-heading">Ваша корзина пуста</h4>
                    <p>Начните с выбора товаров в нашем каталоге</p>
                    <a href="{{ route('home') }}" class="btn btn-primary mt-3">Перейти к покупкам</a>
                </div>
            @else
                <div class="row">
                    <!-- Список товаров -->
                    <div class="col-lg-8">
                        <div class="card shadow-sm border-0">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th scope="col" style="width: 100px;">Фото</th>
                                                <th scope="col">Товар</th>
                                                <th scope="col" style="width: 150px;">Количество</th>
                                                <th scope="col" class="text-end" style="width: 120px;">Цена</th>
                                                <th scope="col" class="text-end" style="width: 80px;"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($cartItems as $item)
                                                <tr>
                                                    <td>
                                                        <img src="{{ asset('storage/'.$item->product->image_url) }}" 
                                                             alt="{{ $item->product->name }}" 
                                                             class="img-fluid rounded" 
                                                             style="max-width: 80px; max-height: 80px; object-fit: cover;">
                                                    </td>
                                                    <td>
                                                        <h6 class="mb-1">
                                                            <a href="{{ route('product.show', $item->product->id) }}" class="text-decoration-none text-dark fw-bold">
                                                                {{ $item->product->name }}
                                                            </a>
                                                        </h6>
                                                        <div class="small text-muted">
                                                            @if($item->size)
                                                                <span>Размер: {{ $item->size->name }}</span>
                                                            @endif
                                                            @if($item->color)
                                                                <span> | Цвет: </span>
                                                                <span class="d-inline-block rounded-circle" style="background-color: {{ $item->color->hex_code }}; width: 12px; height: 12px; border: 1px solid #ddd;"></span>
                                                                {{ $item->color->name }}
                                                            @endif
                                                            <br>
                                                            <span>Артикул: {{ $item->product->articul }}</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex align-items-center gap-2">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="number" name="quantity" class="form-control form-control-sm" value="{{ $item->kol_vo }}" min="1" style="width: 60px; text-align: center;">
                                                            <button type="submit" class="btn btn-sm btn-primary">Обновить</button>
                                                        </form>
                                                    </td>
                                                    <td class="text-end fw-bold">
                                                        {{ number_format($item->product->price * $item->kol_vo, 0, ',', ' ') }} ₽
                                                    </td>
                                                    <td class="text-end">
                                                        <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                                <i class="fa-solid fa-trash-can"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Итоговая информация -->
                    <div class="col-lg-4 mt-4 mt-lg-0">
                        <div class="card shadow-sm border-0 position-sticky" style="top: 120px; z-index: 1;">
                            <div class="card-header bg-white border-bottom-0 fw-bold fs-5">
                                Детали заказа
                            </div>
                            <div class="card-body">
                                <ul class="list-group list-group-flush mb-3">
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 border-0">
                                        <span>Товары ({{ $cartItems->sum('kol_vo') }} шт.)</span>
                                        <span class="fw-bold">{{ number_format($cartItems->sum(fn($item) => $item->product->price * $item->kol_vo), 0, ',', ' ') }} ₽</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 border-0">
                                        <span>Доставка:</span>
                                        <span class="text-success fw-bold">Бесплатно</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 border-top border-bottom py-3 mt-2">
                                        <span class="fs-5 fw-bold">Итого</span>
                                        <span class="fs-5 fw-bold">{{ number_format($cartItems->sum(fn($item) => $item->product->price * $item->kol_vo), 0, ',', ' ') }} ₽</span>
                                    </li>
                                </ul>
                                <form action="{{ route('checkout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        Перейти к оформлению
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@include('inc.footer')

</body>
</html>

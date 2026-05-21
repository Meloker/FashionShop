<?php use Illuminate\Support\Facades\Auth; ?>
<!doctype html>
<html class="no-js" lang="zxx">
@include('inc.header')

<body>
<!-- Add your site or application content here -->

<div class="breadcrumbs_area commun_bread">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumb_content">
                    <h3>{{ $product->name }}</h3>
                    <ul>
                        <li><a href="{{ route('home') }}">Главная</a></li>
                        <li><i class="fa-solid fa-angle-right"></i></li>
                        <li>{{ $product->name }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div align="center" style="width: 500px; margin: 20px auto">
    @include('inc.messages')
</div>

<div class="container" style="margin-top: 100px">
    <div class="row">
        <div class="col-md-6" style="display: inline-block; vertical-align: middle;">
            <img src="{{ asset('storage/'.$product->image_url) }}" class="img-fluid" alt="{{ $product->name }}">
        </div>
        <div class="col-md-6">
            <h1>{{ $product->name }}</h1>
            <p style="padding: 20px 0;font-size:30px;color:cadetblue" class="h3">{{ number_format($product->price, 0, ',', ' ') }}₽</p>
            <p style="text-align: justify;">{{ $product->description }}</p>
            <p style="padding-top: 10px">Артикул: {{ $product->articul }}</p>
            <p style="padding-top: 10px">На складе: {{ $product->kol_vo_sklad }}</p>

            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
    
                <!-- Выбор размера -->
                <div class="mb-3"><br>
                    <label for="size_id" class="form-label">Размер:</label><br>
                    <select name="size_id" id="size_id">
                        <option value="">Выберите размер</option>
                        @foreach($product->variants->pluck('size')->unique('id') as $size)
                            <option value="{{ $size->id }}">{{ $size->name }}</option>
                        @endforeach
                    </select>
                </div><br><br>
                
                <!-- Выбор цвета -->
                <div class="mb-3">
                    <label for="color_id" class="form-label">Цвет:</label><br>
                    <select name="color_id" id="color_id">
                        <option value="">Выберите цвет</option>
                        @foreach($product->variants->pluck('color')->unique('id') as $color)
                            <option value="{{ $color->id }}" style="background-color: {{ $color->hex_code }}">{{ $color->name }}</option>
                        @endforeach
                    </select>
                </div><br><br>

                <button style="margin-top: 10px" type="submit" class="btn btn-primary w-100">Добавить в корзину</button>
            </form>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-12">
            <h3>Отзывы</h3>

            @auth
                <form action="{{ route('review.store', $product->id) }}" method="POST">
                    @csrf
                    <div>
                        <div>
                            <label>Оценка:</label>
                        </div>
                        <div class="mb-3">
                            <select name="rating" required>
                                <option value="5">5</option>
                                <option value="4">4</option>
                                <option value="3">3</option>
                                <option value="2">2</option>
                                <option value="1">1</option>
                            </select>
                        </div>
                    </div>
                    <br><br>
                    <div class="mb-3">
                        <textarea name="comments" class="form-control" placeholder="Ваш отзыв"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Оставить отзыв</button>
                </form>
            @else
                <p>Чтобы оставить отзыв, <a href="{{ route('login') }}">авторизуйтесь</a></p>
            @endauth

            <div class="mt-4">
                @foreach($product->reviews as $review)
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5>{{ $review->user->login }}</h5>
                            <div class="text-warning">
                                @for($i = 0; $i < $review->rating; $i++)
                                    ★
                                @endfor
                            </div>
                            <p>{{ $review->comments }}</p>
                            <small>{{ $review->created_at->format('d.m.Y H:i') }}</small>
                        </div>
                        @auth
                            @if(Auth::user()->role == 'Администратор')
                                <form action="{{ route('reviews.destroy', $review) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Вы уверены?')">
                                        Удалить отзыв
                                    </button>
                                </form>
                            @endif
                        @endauth
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>


@include('inc.footer')


<!--news letter popup start-->



</body>

</html>

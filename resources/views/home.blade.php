<?php use Illuminate\Support\Facades\Auth; ?>
<!doctype html>
<html class="no-js" lang="zxx">
@include('inc.header')
<body>

<!--slider area start-->
<div class="slider_area owl-carousel">
    <div class="single_slider" style="background-image: url('{{ asset('img/slider/women-collection.jpg') }}');">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12">
                    <div class="slider_content">
                        <h1>Женская коллекция <br><strong>Весна-Лето</strong></h1>
                        <h3>скидка до 30%</h3>
                        <h2>на все платья</h2>
                        <p>Бесплатная доставка от 3000 ₽</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="single_slider" style="background-image: url('{{ asset('img/slider/men-collection.jpg') }}');">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12">
                    <div class="slider_content">
                        <h1>Мужская классика <br><strong>Скидки до 20%</strong></h1>
                        <h3>только до конца месяца</h3>
                        <h2>рубашки и брюки</h2>
                        <p>Гарантия качества</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--slider area end-->

<div align="center" style="width: 500px; margin: 20px auto">
    @include('inc.messages')
</div>

<!--categories banner start-->
<div style="margin-top: 50px" class="categorie_banner">
    <div class="container">
        <div class="row">
            <div style="margin-bottom: 20px" class="col-12">
                
                @auth
                    @if (Auth::user()->role == 'Администратор')
                        <div class="card shadow-sm mb-5 mx-auto" style="max-width: 700px;">
                            <div class="card-body p-4">
                                <h4 class="card-title text-center mb-4">Добавить новый товар</h4>
                                <form action="{{ route('add-product') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                    
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Название товара</label>
                                        <input type="text" class="form-control" id="name" name="name" placeholder="Введите название товара" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="description" class="form-label">Описание</label>
                                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Введите описание товара" required></textarea>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="category_id" class="form-label">Категория</label><br>
                                            <select id="category_id" name="category_id" style="width: 100%;">
                                                @foreach(\App\Models\Category::all() as $category)
                                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="price" class="form-label">Цена (₽)</label>
                                            <input type="number" class="form-control" id="price" name="price" placeholder="1000" min="1" step="1" value="1" required>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Размеры (выберите несколько)</label>
                                            <div class="d-flex flex-wrap gap-3">
                                                @foreach(\App\Models\Size::all() as $size)
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="size_id[]" value="{{ $size->id }}" id="size_{{ $size->id }}">
                                                        <label class="form-check-label" for="size_{{ $size->id }}">{{ $size->name }}</label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Цвета (выберите несколько)</label>
                                            <div class="d-flex flex-wrap gap-3">
                                                @foreach(\App\Models\Color::all() as $color)
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="color_id[]" value="{{ $color->id }}" id="color_{{ $color->id }}" 
                                                               style="accent-color: {{ $color->hex_code }}; {{ $color->hex_code === '#FFFFFF' ? 'border: 1px solid #000;' : '' }}">
                                                        <label class="form-check-label" for="color_{{ $color->id }}" style="color: #000000;">
                                                            {{ $color->name }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="kol_vo_sklad" class="form-label">Количество на складе</label>
                                            <input type="number" class="form-control" id="kol_vo_sklad" name="kol_vo_sklad" placeholder="10" min="1" value="1" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="articul" class="form-label">Артикул</label>
                                            <input type="text" class="form-control" id="articul" name="articul" placeholder="ABC-123" value="1" required>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label for="image_url" class="form-label">Фото товара</label>
                                        <input class="form-control" type="file" id="image_url" name="image_url" accept="image/*" required>
                                    </div>

                                    <button type="submit" class="btn btn-success w-100">Добавить товар</button>
                                </form>
                            </div>
                        </div>
                    @endif
                @endauth
            </div>
        </div>
        <!-- Фильтр по категориям -->
        <div class="category-filter text-center mb-4">
            <a href="{{ route('home') }}" class="btn btn-sm {{ !request('category') ? 'btn-primary' : 'btn-outline-secondary' }}">Все</a>
            @foreach(\App\Models\Category::all() as $cat)
                <a href="{{ route('home', ['category' => $cat->id]) }}" class="btn btn-sm {{ request('category') == $cat->id ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $cat->name }}</a>
            @endforeach
        </div>
        <h3 class="text-center mb-4" style="margin-top: 60px">Список товаров</h3>
        <div class="row">
            @foreach($products as $product)
                <div class="col-md-6 col-lg-4 col-xl-3 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="{{ asset('storage/'. $product->image_url) }}" 
                             class="card-img-top p-3" alt="{{ $product->name }}" 
                             style="height: 250px; object-fit: contain;">
                
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-center text-truncate" title="{{ $product->name }}">
                                {{ $product->name }}
                            </h5>
                    
                            <div class="text-center mt-auto mb-3">
                                <span class="h4 text-primary fw-bold">
                                    {{ number_format($product->price, 0, ',', ' ') }} ₽
                                </span>
                            </div>

                            <div class="d-flex flex-wrap justify-content-center gap-2">
                                <a href="{{ route('product.show', $product->id) }}" class="btn btn-outline-success btn-sm flex-fill">Купить</a>
                        
                                @auth
                                    @if(Auth::user()->role === 'Администратор')
                                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-outline-primary btn-sm flex-fill">Изменить</a>
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="flex-fill">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm w-100" onclick="return confirm('Вы уверены?')">Удалить</button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @if(count($products) == 0)
            <h3 align="center">Товаров нет</h3>
            <br>
        @endif
    </div>
</div>
<!--categories banner end-->

@include('inc.footer')

</body>
</html>

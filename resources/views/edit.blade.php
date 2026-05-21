<?php use Illuminate\Support\Facades\Auth; ?>
<!doctype html>
<html class="no-js" lang="zxx">
@include('inc.header')
<body>

<div style="margin-top: 50px" class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Редактирование товара</h1>

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-lg shadow-md p-6 max-w-2xl mx-auto">
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Название:</label>
                <input required type="text" name="name" value="{{ old('name', $product->name) }}"
                       class="w-full px-4 py-2 border rounded-md">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Описание:</label>
                <textarea required name="description"
                          class="w-full px-4 py-2 border rounded-md h-32">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Категория:</label><br>
                <select name="category_id">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <br><br>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 mb-2">Цена:</label>
                    <input required type="number" name="price" value="{{ old('price', $product->price) }}"
                           class="w-full px-4 py-2 border rounded-md">
                </div>
                <br>
                <div>
                    <label class="block text-gray-700 mb-2">Количество на складе:</label>
                    <input required type="number" name="kol_vo_sklad" value="{{ old('kol_vo_sklad', $product->kol_vo_sklad) }}"
                           class="w-full px-4 py-2 border rounded-md">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Размеры (выберите несколько)</label>
                    <div class="d-flex flex-wrap gap-3">
                        @foreach($sizes as $size)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="size_id[]" value="{{ $size->id }}" id="size_{{ $size->id }}" {{ in_array($size->id, $productSizes) ? 'checked' : '' }}>
                                <label class="form-check-label" for="size_{{ $size->id }}">{{ $size->name }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Цвета (выберите несколько)</label>
                    <div class="d-flex flex-wrap gap-3">
                        @foreach($colors as $color)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="color_id[]" value="{{ $color->id }}" id="color_{{ $color->id }}" 
                                       {{ in_array($color->id, $productColors) ? 'checked' : '' }}
                                       style="accent-color: {{ $color->hex_code }}; {{ $color->hex_code === '#FFFFFF' ? 'border: 1px solid #000;' : '' }}">
                                <label class="form-check-label" for="color_{{ $color->id }}" style="color: #000000;">
                                    {{ $color->name }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Артикул:</label>
                <input type="text" name="articul" value="{{ old('articul', $product->articul) }}"
                       class="w-full px-4 py-2 border rounded-md">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Изображение:</label>
                <input type="file" name="image_url"
                       class="w-full px-4 py-2 border rounded-md">
                @if($product->image_url)
                    <div class="mt-2">
                        <img style="margin-top: 20px" src="{{ asset('storage/'.$product->image_url) }}"
                             class="w-32 h-32 object-contain">
                    </div>
                @endif
            </div>

            <div style="margin-top: 50px" class="flex justify-end space-x-4">
                <a href="{{ route('home') }}" class="btn btn-primary">
                    Отмена
                </a>
                <button type="submit" class="btn btn-primary">
                    Сохранить
                </button>
            </div>
        </div>
    </form>
</div>

@include('inc.footer')

</body>
</html>

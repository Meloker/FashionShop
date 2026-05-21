<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductsRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:1|max:99999999',
            'kol_vo_sklad' => 'required|integer|min:1|max:99999999',
            'articul' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'image_url' => 'nullable|image|max:2048',
            // Для вариантов (если передаются массивами)
            'size_id' => 'nullable|array',
            'size_id.*' => 'exists:sizes,id',
            'color_id' => 'nullable|array',
            'color_id.*' => 'exists:colors,id',
        ];
    }

    public function messages()
    {
        return [
            'price.min' => 'Минимальное значение цены должно быть не меньше 1',
            'price.max' => 'Максимальное значение цены должно быть не больше 99999999',
            'kol_vo_sklad.min' => 'Минимальное количество товаров на складе должно быть не меньше 1',
            'kol_vo_sklad.max' => 'Максимальное количество товаров на складе должно быть не больше 99999999',
            'category_id.required' => 'Выберите категорию',
            'category_id.exists' => 'Выбранная категория не существует',
            'size_id.*.exists' => 'Выбранный размер не существует',
            'color_id.*.exists' => 'Выбранный цвет не существует',

        ];
    }
}

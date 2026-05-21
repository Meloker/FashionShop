<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CartRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'size_id' => 'required|exists:sizes,id',
            'color_id' => 'required|exists:colors,id',
        ];
    }

    public function messages()
    {
        return [
            'size_id.required' => 'Пожалуйста, выберите размер',
            'color_id.required' => 'Пожалуйста, выберите цвет',
            'size_id.exists' => 'Выбранный размер не существует',
            'color_id.exists' => 'Выбранный цвет не существует',
        ];
    }
}

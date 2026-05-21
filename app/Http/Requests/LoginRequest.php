<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'login' => 'required|exists:users,login', // проверяем, что такой логин есть
            'password' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'login.required' => 'Заполните поле Логин',
            'login.exists' => 'Пользователь с таким логином не найден',
            'password.required' => 'Заполните поле Пароль',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'login' => 'required|unique:users|max:255',
            'email' => 'required|email|unique:users|max:255',
            'password' => 'required|min:6',
            'agree' => 'required|accepted',
        ];
    }

    public function messages()
    {
        return [
            'login.required' => 'Заполните поле Логин',
            'login.unique' => 'Этот логин уже занят',
            'email.required' => 'Заполните поле Адрес эл. почты',
            'email.email' => 'Напишите правильный Адрес эл. почты',
            'email.unique' => 'Этот email уже занят',
            'password.required' => 'Заполните поле Пароль',
            'password.min' => 'Пароль должен быть не менее 6 символов',
            'agree.required' => 'Необходимо согласие на обработку персональных данных',
            'agree.accepted' => 'Необходимо согласие на обработку персональных данных',
        ];
    }
}

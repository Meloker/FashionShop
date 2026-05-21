<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $user = $this->route('user'); // Получаем текущего пользователя из маршрута

        return [
            'login' => [
                'required',
                'string',
                'max:255',
                // Игнорируем текущего пользователя при проверке уникальности
                Rule::unique('users')->ignore($user->id),
            ],
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($user->id),
            ],
            'role' => ['required', 'in:Пользователь,Администратор'],
        ];
    }

    // Вот этот метод отвечает за русские сообщения!
    public function messages()
    {
        return [
            'login.required' => 'Заполните поле Логин',
            'login.unique' => 'Этот логин уже занят',
            'email.required' => 'Заполните поле Адрес эл. почты',
            'email.email' => 'Напишите правильный Адрес эл. почты',
            'email.unique' => 'Этот email уже занят',
            'role.required' => 'Выберите роль',
            'role.in' => 'Выберите корректную роль',
        ];
    }
}

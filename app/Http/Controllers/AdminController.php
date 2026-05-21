<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\ProductsRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Http\Request;
use App\Models\user;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Filesystem\Filesystem;


class AdminController extends Controller
{
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(10);
        return view('users', compact('users'));
    }

    public function edit(User $user)
    {
        return view('editusers', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $validated = $request->validate([
            'login' => [
                'required', 
                'string', 
                'max:255',
                // Игнорируем текущего пользователя при проверке уникальности
                \Illuminate\Validation\Rule::unique('users')->ignore($user->id),
            ],
            'email' => [
                'required', 
                'email',
                \Illuminate\Validation\Rule::unique('users')->ignore($user->id),
            ],
            'role' => ['required', 'in:Пользователь,Администратор']
        ]);

        $user->update($request->validated());
        return redirect()->route('admin.users.index')->with('success', 'Данные пользователя обновлены');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Пользователь удален');
    }
}

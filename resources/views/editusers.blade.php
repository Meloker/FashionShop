<?php use Illuminate\Support\Facades\Auth; ?>
<!doctype html>
<html class="no-js" lang="zxx">
@include('inc.header')
<body>

<div align="center" style="width: 500px; margin: 20px auto">
    @include('inc.messages')
</div>

<div style="margin-top: 50px" class="container mx-auto px-4 py-8">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800">Редактирование пользователя</h1>
        <div class="bg-white rounded-xl p-6">
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Логин</label>
                        <input type="text" name="login" value="{{ old('login', $user->login) }}" class="w-full px-4 py-2 border rounded-lg" required>
                    </div>
                    <div><br>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full px-4 py-2 border rounded-lg" required>
                    </div>
                    <div><br>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Роль</label><br>
                        <select name="role" required>
                            <option value="Пользователь" {{ old('role', $user->role) === 'Пользователь' ? 'selected' : '' }}>Пользователь</option>
                            <option value="Администратор" {{ old('role', $user->role) === 'Администратор' ? 'selected' : '' }}>Администратор</option>
                        </select><br><br>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div><p class="text-gray-500">Дата регистрации:</p><p class="font-medium">{{ $user->created_at->format('d.m.Y H:i') }}</p></div>
                            <div><p class="text-gray-500">Последнее изменение:</p><p class="font-medium">{{ $user->updated_at->format('d.m.Y H:i') }}</p></div>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-4 border-t pt-6">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-primary">Назад</a>
                        <button type="submit" class="btn btn-primary">Сохранить изменения</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@include('inc.footer')


</body>
</html>

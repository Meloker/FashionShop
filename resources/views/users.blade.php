<?php use Illuminate\Support\Facades\Auth; ?>
<!doctype html>
<html class="no-js" lang="zxx">
@include('inc.header')
<body>

<div align="center" style="width: 500px; margin: 20px auto">
    @include('inc.messages')
</div>

<div style="margin-top: 50px" class="container mx-auto px-4 py-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Управление пользователями</h1>
        </div>

        <div class="bg-white rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table align="center" class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th width="10%" align="center" scope="col" class="px-6 py-4 text-center text-sm font-medium text-gray-500 uppercase tracking-wider">Логин</th>
                        <th width="10%" align="center" scope="col" class="px-6 py-4 text-center text-sm font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th width="10%" align="center" scope="col" class="px-6 py-4 text-center text-sm font-medium text-gray-500 uppercase tracking-wider">Роль</th>
                        <th width="10%" align="center" scope="col" class="px-6 py-4 text-center text-sm font-medium text-gray-500 uppercase tracking-wider">Дата регистрации</th>
                        <th width="10%" align="center" scope="col" class="px-6 py-4 text-center text-sm font-medium text-gray-500 uppercase tracking-wider">Действия</th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($users as $user)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $user->login }}</div>
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <div class="text-sm text-gray-500">{{ $user->email }}</div>
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                    {{ $user->role === 'Администратор' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap text-sm text-gray-500">
                                {{ $user->created_at->format('d.m.Y H:i') }}
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap text-right text-sm font-medium">
                                <div align="center" class="flex items-center justify-end space-x-4">
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-outline-primary">Изменить</a>
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button style="margin-top: 5px" type="submit" class="btn btn-outline-danger"
                                                onclick="return confirm('Вы уверены, что хотите удалить этого пользователя?')">Удалить</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @if($users->hasPages())
                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

@include('inc.footer')

</body>
</html>

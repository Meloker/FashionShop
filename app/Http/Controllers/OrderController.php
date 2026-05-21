<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout(Request $request)
    {
        $user = Auth::user();
        $cart = Cart::where('user_id', $user->id)->with('items.product', 'items.size', 'items.color')->first();

        // Если корзина пуста или не существует — отправляем обратно с ошибкой
        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Корзина пуста');
        }

        // Начинаем транзакцию (гарантирует, что заказ и позиции создадутся вместе или не создадутся вообще)
        DB::beginTransaction();

        try {
            // Считаем итоговую сумму
            $total = $cart->items->sum(function ($item) {
                return $item->product->price * $item->kol_vo;
            });

            // Создаём заказ
            $order = Order::create([
                'user_id' => $user->id,
                'total' => $total,
                'status' => 'Новый',
            ]);

            // Переносим товары из корзины в таблицу order_items
            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->kol_vo,
                    'price' => $item->product->price,
                    'size_id' => $item->size_id,
                    'color_id' => $item->color_id,
                ]);
            }

            // Очищаем корзину (удаляем все позиции и саму корзину, или только позиции)
            $cart->items()->delete();
            $cart->delete(); // Или оставьте пустую корзину

            DB::commit(); // Фиксируем транзакцию

            return redirect()->route('account')->with('success', 'Заказ успешно оформлен!');

        } catch (\Exception $e) {
            DB::rollBack(); // Если произошла ошибка — откатываем всё
            return back()->with('error', 'Ошибка при оформлении заказа: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        // Находим заказ, который принадлежит текущему пользователю
        $order = Order::where('user_id', Auth::id())
            ->with('items.product', 'items.size', 'items.color')
            ->findOrFail($id);

        return view('order-details', compact('order'));
    }
}

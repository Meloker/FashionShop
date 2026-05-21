<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductsRequest;
use App\Http\Requests\CartRequest;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Review;
use App\Models\User;
use App\Models\Category;
use App\Models\Size;
use App\Models\Color;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProductsController extends Controller
{
    public function product(ProductsRequest $request)
    {
        $product = new Product();
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->kol_vo_sklad = $request->kol_vo_sklad;
        $product->articul = $request->articul;
        $product->category_id = $request->category_id; // добавлено

        if ($request->hasFile('image_url')) {
            $image = $request->file('image_url');
            $path = Storage::disk('public')->putFile('uploads/product/' . $product->articul, $image);
            $product->image_url = $path;
        }

        $product->save();

        // Создание вариантов (если переданы массивы size_id и color_id)
        if ($request->has('size_id') && $request->has('color_id')) {
            foreach ($request->size_id as $sizeId) {
                foreach ($request->color_id as $colorId) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'size_id' => $sizeId,
                        'color_id' => $colorId,
                        'quantity' => 1, // можно задать через поле
                    ]);
                }
            }
        }

        return redirect()->route('home')->with('success', 'Товар успешно добавлен');
    }


    public function add(CartRequest $request, Product $product)
    {
        $user = Auth::user();
        $cart = Cart::firstOrCreate(['user_id' => $user->id]);

        $cartItem = CartItem::firstOrNew([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'size_id' => $request->size_id,
            'color_id' => $request->color_id,
        ]);

        $cartItem->kol_vo += 1;
        $cartItem->save();

        return back()->with('success', 'Товар добавлен в корзину');
    }


    public function show($id)
    {
        $product = Product::with(['reviews.user', 'variants.size', 'variants.color'])->findOrFail($id);
        return view('product', compact('product'));
    }


    public function store(Request $request, Product $product)
    {
        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'rating' => $request->rating,
            'comments' => $request->comments
        ]);

        return back()->with('success', 'Отзыв добавлен');
    }


    public function destroy_review(Review $review)
    {
        $review->delete();
        return redirect()->back()->with('success', 'Отзыв удалён');
    }


    public function cart()
    {
        $user = Auth::user();
        $cart = $user->cart()->with('items.product', 'items.size', 'items.color')->first();
        $cartItems = $cart->items ?? collect();

        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->kol_vo;
        });

        return view('cart', compact('cartItems', 'total'));
    }


    public function update(Request $request, CartItem $item)
    {
        $request->validate([
            'quantity' => 'integer|min:1|max:' . $item->product->kol_vo_sklad
        ]);

        $item->update(['kol_vo' => $request->quantity]);

        return redirect()->route('cart')->with('success', 'Количество обновлено');
    }


    public function destroy(CartItem $item)
    {
        $item->delete();
        return redirect()->route('cart')->with('success', 'Товар удален из корзины');
    }


    public function edit(Product $product)
    {
        $categories = Category::all();
        $sizes = Size::all();
        $colors = Color::all();
        $productSizes = $product->variants->pluck('size_id')->toArray();
        $productColors = $product->variants->pluck('color_id')->toArray();
        return view('edit', compact('product', 'categories', 'sizes', 'colors', 'productSizes', 'productColors'));
    }


    public function update_product(ProductsRequest $request, Product $product)
    {
        $validated = $request->validated();

        if ($request->hasFile('image_url')) {
            Storage::disk('public')->deleteDirectory('uploads/product/' . $product->articul);
            $image = $request->file('image_url');
            $path = Storage::disk('public')->putFile('uploads/product/' . $product->articul, $image);
            $validated['image_url'] = $path;
        }

        $product->update($validated);

        // 1. Удаляем старые варианты этого товара
        ProductVariant::where('product_id', $product->id)->delete();

        // 2. Создаём новые варианты, если переданы массивы
        if ($request->has('size_id') && $request->has('color_id')) {
            foreach ($request->size_id as $sizeId) {
                foreach ($request->color_id as $colorId) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'size_id' => $sizeId,
                        'color_id' => $colorId,
                        'quantity' => 1, // можно добавить отдельное поле для количества
                    ]);
                }
            }
        }

        return redirect()->route('home')->with('success', 'Товар успешно обновлен');
    }


    public function destroy_product(Product $product)
    {
        Storage::disk('public')->deleteDirectory('uploads/product/' . $product->articul);
        $product->delete();
        return redirect()->route('home')->with('success', 'Товар удален');
    }
}

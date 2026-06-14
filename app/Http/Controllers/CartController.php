<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $items = auth()->user()->cartItems()->with('product.category')->get();
        $total = $items->sum(fn($i) => $i->product->price * $i->quantity);

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate(['quantity' => 'sometimes|integer|min:1|max:99']);
        $qty = $request->get('quantity', 1);

        $item = CartItem::firstOrNew([
            'user_id'    => auth()->id(),
            'product_id' => $product->id,
        ]);
        $item->quantity = ($item->exists ? $item->quantity : 0) + $qty;
        $item->save();

        return back()->with('success', "«{$product->name}» добавлен в корзину.");
    }

    public function update(Request $request, CartItem $item)
    {
        $this->authorizeItem($item);
        $request->validate(['quantity' => 'required|integer|min:1|max:99']);
        $item->update(['quantity' => $request->quantity]);

        return back();
    }

    public function remove(CartItem $item)
    {
        $this->authorizeItem($item);
        $item->delete();

        return back()->with('success', 'Товар удалён из корзины.');
    }

    public function checkout()
    {
        $items = auth()->user()->cartItems()->with('product')->get();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста.');
        }
        $total = $items->sum(fn($i) => $i->product->price * $i->quantity);

        return view('cart.checkout', compact('items', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'delivery_address' => 'required|string|max:300',
            'comment'          => 'nullable|string|max:500',
        ]);

        $items = auth()->user()->cartItems()->with('product')->get();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста.');
        }

        $total = $items->sum(fn($i) => $i->product->price * $i->quantity);

        $order = Order::create([
            'user_id'          => auth()->id(),
            'total'            => $total,
            'status'           => 'pending',
            'delivery_address' => $request->delivery_address,
            'comment'          => $request->comment,
        ]);

        foreach ($items as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item->product_id,
                'quantity'   => $item->quantity,
                'price'      => $item->product->price,
            ]);
        }

        auth()->user()->cartItems()->delete();

        return redirect()->route('profile.orders')->with('success', "Заказ №{$order->id} оформлен! Ожидайте подтверждения.");
    }

    private function authorizeItem(CartItem $item): void
    {
        if ($item->user_id !== auth()->id()) {
            abort(403);
        }
    }
}

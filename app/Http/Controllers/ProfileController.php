<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profile.index', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'name'         => 'required|string|max:100',
            'phone'        => 'nullable|string|max:20',
            'address'      => 'nullable|string|max:300',
            'password'     => 'nullable|min:6|confirmed',
        ]);

        $user->name    = $data['name'];
        $user->phone   = $data['phone'] ?? null;
        $user->address = $data['address'] ?? null;

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return back()->with('success', 'Профиль обновлён.');
    }

    public function orders()
    {
        $orders = auth()->user()->orders()->with('items.product')->latest()->paginate(10);

        return view('profile.orders', compact('orders'));
    }

    public function orderShow(\App\Models\Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }
        $order->load('items.product');

        return view('profile.order_show', compact('order'));
    }
}

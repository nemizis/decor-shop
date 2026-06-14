<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Product;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::where('status', 'approved')
            ->with('user', 'product')
            ->latest()
            ->paginate(10);

        return view('reviews.index', compact('reviews'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating'     => 'required|integer|min:1|max:5',
            'text'       => 'required|string|min:10|max:1000',
        ]);

        $product = Product::findOrFail($request->product_id);

        $canReview = auth()->user()->orders()
            ->whereHas('items', fn($q) => $q->where('product_id', $product->id))
            ->where('status', 'completed')
            ->exists();

        if (!$canReview) {
            return back()->with('error', 'Отзыв можно оставить только после покупки товара.');
        }

        $exists = $product->reviews()->where('user_id', auth()->id())->exists();
        if ($exists) {
            return back()->with('error', 'Вы уже оставляли отзыв на этот товар.');
        }

        Review::create([
            'user_id'    => auth()->id(),
            'product_id' => $request->product_id,
            'rating'     => $request->rating,
            'text'       => $request->text,
            'status'     => 'pending',
        ]);

        return back()->with('success', 'Отзыв отправлен на модерацию. Спасибо!');
    }
}

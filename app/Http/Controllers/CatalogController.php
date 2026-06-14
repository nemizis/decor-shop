<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::withCount('products')->get();
        $query      = Product::with('category');

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $sort = $request->get('sort', 'default');
        match ($sort) {
            'price_asc'  => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name'       => $query->orderBy('name'),
            default      => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        return view('catalog.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load('category', 'approvedReviews.user');
        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)->get();

        $canReview = false;
        if (auth()->check()) {
            $canReview = auth()->user()->orders()
                ->whereHas('items', fn($q) => $q->where('product_id', $product->id))
                ->where('status', 'completed')
                ->exists();
            // Check not already reviewed
            if ($canReview) {
                $canReview = !$product->reviews()->where('user_id', auth()->id())->exists();
            }
        }

        return view('catalog.show', compact('product', 'related', 'canReview'));
    }
}

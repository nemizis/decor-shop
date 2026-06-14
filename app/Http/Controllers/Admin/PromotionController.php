<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PromotionController extends Controller
{
    public function index()
    {
        $promotions = Promotion::latest()->paginate(15);
        return view('admin.promotions.index', compact('promotions'));
    }

    public function create()
    {
        return view('admin.promotions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:200',
            'description'      => 'nullable|string',
            'discount_percent' => 'nullable|integer|min:1|max:100',
            'starts_at'        => 'required|date',
            'ends_at'          => 'required|date|after_or_equal:starts_at',
            'is_active'        => 'sometimes|boolean',
            'image'            => 'nullable|image|max:2048',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('promotions', 'public');
        }

        Promotion::create($data);
        return redirect()->route('admin.promotions.index')->with('success', 'Акция добавлена.');
    }

    public function edit(Promotion $promotion)
    {
        return view('admin.promotions.edit', compact('promotion'));
    }

    public function update(Request $request, Promotion $promotion)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:200',
            'description'      => 'nullable|string',
            'discount_percent' => 'nullable|integer|min:1|max:100',
            'starts_at'        => 'required|date',
            'ends_at'          => 'required|date|after_or_equal:starts_at',
            'is_active'        => 'sometimes|boolean',
            'image'            => 'nullable|image|max:2048',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($promotion->image) {
                Storage::disk('public')->delete($promotion->image);
            }
            $data['image'] = $request->file('image')->store('promotions', 'public');
        }

        $promotion->update($data);
        return redirect()->route('admin.promotions.index')->with('success', 'Акция обновлена.');
    }

    public function destroy(Promotion $promotion)
    {
        if ($promotion->image) {
            Storage::disk('public')->delete($promotion->image);
        }
        $promotion->delete();
        return back()->with('success', 'Акция удалена.');
    }

    public function show(Promotion $promotion)
    {
        return redirect()->route('admin.promotions.edit', $promotion);
    }
}

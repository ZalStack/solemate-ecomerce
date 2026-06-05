<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use App\Models\Product;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PromoCodeController extends Controller
{
    public function index()
    {
        $promoCodes = PromoCode::with('product')->latest()->paginate(10);
        return view('admin.promocodes.index', compact('promoCodes'));
    }

    public function create()
    {
        $products = Product::all();
        return view('admin.promocodes.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:promo_codes',
            'name' => 'required|string|max:100',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'min_purchase' => 'required|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'valid_from' => 'required|date',
            'valid_until' => 'required|date|after:valid_from',
            'usage_limit' => 'nullable|integer|min:1',
            'product_id' => 'nullable|exists:products,id',
            'is_active' => 'sometimes|boolean'
        ]);

        // Convert code to uppercase
        $validated['code'] = strtoupper($validated['code']);
        $validated['is_active'] = $request->has('is_active');

        PromoCode::create($validated);

        return redirect()->route('admin.promocodes.index')
            ->with('success', 'Promo code created successfully');
    }

    public function edit(PromoCode $promocode)
    {
        $products = Product::all();
        return view('admin.promocodes.edit', compact('promocode', 'products'));
    }

    public function update(Request $request, PromoCode $promocode)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:promo_codes,code,' . $promocode->id,
            'name' => 'required|string|max:100',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'min_purchase' => 'required|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'valid_from' => 'required|date',
            'valid_until' => 'required|date|after:valid_from',
            'usage_limit' => 'nullable|integer|min:1',
            'product_id' => 'nullable|exists:products,id',
            'is_active' => 'sometimes|boolean'
        ]);

        // Convert code to uppercase
        $validated['code'] = strtoupper($validated['code']);
        $validated['is_active'] = $request->has('is_active');

        $promocode->update($validated);

        return redirect()->route('admin.promocodes.index')
            ->with('success', 'Promo code updated successfully');
    }

    public function destroy(PromoCode $promocode)
    {
        $promocode->delete();
        return redirect()->route('admin.promocodes.index')
            ->with('success', 'Promo code deleted successfully');
    }

    public function toggleStatus(PromoCode $promocode)
    {
        $promocode->update(['is_active' => !$promocode->is_active]);
        return redirect()->back()->with('success', 'Promo code status updated');
    }
}

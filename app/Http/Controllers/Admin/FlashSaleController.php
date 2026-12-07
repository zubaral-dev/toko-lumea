<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FlashSale;
use App\Models\Product;
use Illuminate\Http\Request;

class FlashSaleController extends Controller
{
    public function index()
    {
        $flashSales = FlashSale::with('product')->latest()->paginate(15);
        $products = Product::orderBy('name')->get();

        return view('admin.flash-sales.index', compact('flashSales', 'products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'discount_percentage' => 'required|numeric|min:1|max:99',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'stock_promo' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($data['product_id']);
        $discountedPrice = round($product->price * (1 - ($data['discount_percentage'] / 100)));

        $data['discounted_price'] = $discountedPrice;
        $data['stock_sold'] = 0;
        $data['is_active'] = $request->boolean('is_active', true);

        FlashSale::create($data);

        return redirect()->route('admin.flash-sales.index')
            ->with('success', "Promo Flash Sale untuk {$product->name} berhasil ditambahkan.");
    }

    public function update(Request $request, FlashSale $flashSale)
    {
        $data = $request->validate([
            'discount_percentage' => 'required|numeric|min:1|max:99',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'stock_promo' => 'required|integer|min:1',
            'is_active' => 'nullable|boolean',
        ]);

        $discountedPrice = round($flashSale->product->price * (1 - ($data['discount_percentage'] / 100)));
        $data['discounted_price'] = $discountedPrice;
        $data['is_active'] = $request->boolean('is_active');

        $flashSale->update($data);

        return redirect()->route('admin.flash-sales.index')
            ->with('success', 'Promo Flash Sale berhasil diperbarui.');
    }

    public function destroy(FlashSale $flashSale)
    {
        $flashSale->delete();

        return redirect()->route('admin.flash-sales.index')
            ->with('success', 'Promo Flash Sale berhasil dihapus.');
    }
}

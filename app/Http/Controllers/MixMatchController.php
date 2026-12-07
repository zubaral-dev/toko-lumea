<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\SavedCombination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MixMatchController extends Controller
{
    /**
     * Display the Mix & Match studio page.
     */
    public function index(Request $request)
    {
        $categories = Category::withCount('products')->orderBy('name')->get();

        $query = Product::with(['category', 'activeFlashSale'])->where('stock', '>', 0);

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where('name', 'like', "%{$q}%");
        }

        $products = $query->latest()->get();

        $savedCombinations = collect();
        if (Auth::check()) {
            $savedCombinations = SavedCombination::where('user_id', Auth::id())->latest()->get();
        }

        return view('mix-match.index', compact('categories', 'products', 'savedCombinations'));
    }

    /**
     * Save combination to database for logged in user.
     */
    public function save(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu untuk menyimpan kombinasi ke akun Anda.',
            ], 401);
        }

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'product_ids' => 'required|array|min:1',
            'product_ids.*' => 'exists:products,id',
        ]);

        $products = Product::whereIn('id', $data['product_ids'])->get();
        $totalPrice = $products->sum('effective_price');

        $saved = SavedCombination::create([
            'user_id' => Auth::id(),
            'name' => $data['name'],
            'product_ids' => $data['product_ids'],
            'total_price' => $totalPrice,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kombinasi aksesoris berhasil disimpan ke profil Anda.',
            'combination' => [
                'id' => $saved->id,
                'name' => $saved->name,
                'total_price' => $saved->total_price,
                'items_count' => count($saved->product_ids),
                'created_at' => $saved->created_at->format('d M Y, H:i'),
            ],
        ]);
    }

    /**
     * Delete a saved combination.
     */
    public function destroy(SavedCombination $savedCombination)
    {
        if (Auth::id() !== $savedCombination->user_id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $savedCombination->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kombinasi berhasil dihapus.',
        ]);
    }
}

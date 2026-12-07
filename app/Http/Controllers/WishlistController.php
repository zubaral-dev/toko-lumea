<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;

class WishlistController extends Controller
{
    // Menampilkan Wishlist
    public function index()
    {
        $wishlistIds = session()->get('wishlist', []);

        $products = Product::with('category')
            ->whereIn('id', $wishlistIds)
            ->get();

        return view('wishlist.index', compact('products'));
    }

    // Menambahkan produk ke Wishlist
    public function store(Product $product)
    {
        $wishlist = session()->get('wishlist', []);
            
        if (!in_array($product->id, $wishlist)) {
            $wishlist[] = $product->id;

            session()->put('wishlist', $wishlist);

            return redirect()->route('wishlist')
                ->with('success', 'Produk berhasil ditambahkan ke Wishlist!');
        }

        return redirect()->route('wishlist')
            ->with('info', 'Produk sudah ada di Wishlist!');
    }

    // Menghapus produk dari Wishlist
    public function destroy(Product $product)
    {
        $wishlist = session()->get('wishlist', []);

        $wishlist = array_values(array_filter(
            $wishlist,
            fn ($id) => $id != $product->id
        ));

        session()->put('wishlist', $wishlist);

        return redirect()->route('wishlist')
            ->with('success', 'Produk berhasil dihapus dari Wishlist!');
    }
}

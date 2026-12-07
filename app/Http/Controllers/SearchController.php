<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = trim($request->input('q', ''));

        $products = Product::with('category')
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where('name', 'like', '%' . $query . '%');
            })
            ->latest()
            ->get();

        return view('search.index', compact('query', 'products'));
    }
}

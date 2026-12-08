<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = trim($request->input('q', ''));

        $terms = preg_split('/\s+/', mb_strtolower($query), -1, PREG_SPLIT_NO_EMPTY);

        // Case-insensitive on every database (LIKE is case-sensitive on Postgres).
        $products = Product::with('category')
            ->when(! empty($terms), function ($builder) use ($terms) {
                foreach ($terms as $term) {
                    $like = '%' . addcslashes($term, '%_\\') . '%';
                    $builder->where(function ($q) use ($like) {
                        $q->whereRaw('LOWER(name) LIKE ?', [$like])
                          ->orWhereRaw('LOWER(description) LIKE ?', [$like])
                          ->orWhereHas('category', fn ($c) => $c->whereRaw('LOWER(name) LIKE ?', [$like]));
                    });
                }
            })
            ->latest()
            ->get();

        return view('search.index', compact('query', 'products'));
    }
}

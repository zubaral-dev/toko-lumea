<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;

// HALAMAN UTAMA
Route::get('/', function () {
    $products = Product::with('category')->latest()->get();
    $categories = Category::orderBy('name')->get();

    return view('welcome', compact('products', 'categories'));
})->name('home');


// MIDTRANS CALLBACK
Route::post('/api/midtrans/callback', [MidtransController::class, 'callback'])
    ->name('midtrans.callback');

Route::post('/midtrans/callback', [MidtransController::class, 'callback']);

// MIDTRANS FINISH REDIRECT
Route::get('/checkout/finish', [CheckoutController::class, 'finish'])
    ->name('checkout.finish');


// Live chat routes
Route::middleware(['web'])->group(function () {
    Route::get('/chat/fetch', [App\Http\Controllers\ChatController::class, 'fetch'])->name('chat.fetch');
    Route::post('/chat/store', [App\Http\Controllers\ChatController::class, 'store'])->name('chat.store');
});
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});


// SEARCH
Route::get('/search', [SearchController::class, 'index'])
    ->name('search');

// WISHLIST
Route::get('/wishlist', [WishlistController::class, 'index'])
    ->name('wishlist');

Route::post('/wishlist/{product}', [WishlistController::class, 'store'])
    ->name('wishlist.add');

Route::delete('/wishlist/{product}', [WishlistController::class, 'destroy'])
    ->name('wishlist.remove');


// 1. MIX & MATCH ACCESSORIES
Route::get('/mix-match', [App\Http\Controllers\MixMatchController::class, 'index'])
    ->name('mix-match.index');

Route::post('/mix-match/save', [App\Http\Controllers\MixMatchController::class, 'save'])
    ->name('mix-match.save');

Route::delete('/mix-match/saved/{savedCombination}', [App\Http\Controllers\MixMatchController::class, 'destroy'])
    ->name('mix-match.saved.destroy');


// 2. LIVE SHOPPING & FLASH SALE COUNTDOWN
Route::get('/live-sale', [App\Http\Controllers\LiveSaleController::class, 'index'])
    ->name('live-sale.index');


// KHUSUS PENGGUNA LOGIN
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


    // CHECKOUT
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout');

    Route::post('/checkout/process', [CheckoutController::class, 'process'])
        ->name('checkout.process');


    // USER DASHBOARD
    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');

    Route::put('/user/profile', [UserDashboardController::class, 'updateProfile'])
        ->name('user.profile.update');

    Route::get('/user/orders/{order}/pay', [UserDashboardController::class, 'payOrder'])
        ->name('user.orders.pay');


    // ADMIN
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('admin')
        ->group(function () {

            Route::get('/dashboard', function () {
                $totalRevenue = Order::whereIn('status', [
                    'paid', 'shipped', 'completed'
                ])->sum('total_price');

                $pendingProcessing = Order::where('status', 'paid')->count();

                $recentOrders = Order::with('items')
                    ->latest()
                    ->take(6)
                    ->get();

                return view('admin.dashboard', [
                    'totalProducts' => Product::count(),
                    'totalCategories' => Category::count(),
                    'totalOrders' => Order::count(),
                    'totalRevenue' => $totalRevenue,
                    'pendingProcessing' => $pendingProcessing,
                    'recentOrders' => $recentOrders,
                ]);
            })->name('dashboard');


            // PRODUK
            Route::resource('products', ProductController::class)
                ->except(['show']);


            // KATEGORI
            Route::resource('categories', CategoryController::class)
                ->except(['show', 'create', 'edit']);


            // PESANAN
            Route::get('/orders', [OrderController::class, 'index'])
                ->name('orders.index');

            Route::get('/orders/{order}', [OrderController::class, 'show'])
                ->name('orders.show');

            Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
                ->name('orders.status');

            Route::delete('/orders/{order}', [OrderController::class, 'destroy'])
                ->name('orders.destroy');


            // PELANGGAN
            Route::resource('customers', CustomerController::class)
                ->only(['index', 'show']);


            // LIVE CHAT ADMIN
            Route::get('/chat', [\App\Http\Controllers\Admin\ChatController::class, 'index'])
                ->name('chat.index');
            Route::get('/chat/conversations', [\App\Http\Controllers\Admin\ChatController::class, 'conversations'])
                ->name('chat.conversations');
            Route::get('/chat/{customer}/messages', [\App\Http\Controllers\Admin\ChatController::class, 'getMessages'])
                ->name('chat.messages');
            Route::post('/chat/{customer}/reply', [\App\Http\Controllers\Admin\ChatController::class, 'reply'])
                ->name('chat.reply');


            // FLASH SALE ADMIN
            Route::resource('flash-sales', \App\Http\Controllers\Admin\FlashSaleController::class)
                ->except(['create', 'show', 'edit']);


            // LIVE SHOPPING ADMIN
            Route::resource('live-shoppings', \App\Http\Controllers\Admin\LiveShoppingController::class)
                ->except(['create', 'show', 'edit']);
        });
});

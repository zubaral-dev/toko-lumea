<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of customers.
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'user')
            ->withCount('orders')
            ->withSum(['orders as total_spent' => function ($q) {
                $q->whereIn('status', ['paid', 'shipped', 'completed']);
            }], 'total_price');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%");
            });
        }

        $customers = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => User::where('role', 'user')->count(),
            'with_orders' => User::where('role', 'user')->has('orders')->count(),
            'total_revenue' => \App\Models\Order::whereIn('status', ['paid', 'shipped', 'completed'])->sum('total_price'),
        ];

        return view('admin.customers.index', compact('customers', 'stats'));
    }

    /**
     * Display the specified customer's details and order history.
     */
    public function show(User $customer)
    {
        $orders = $customer->orders()
            ->with('items.product')
            ->latest()
            ->get();

        $totalSpent = $customer->orders()
            ->whereIn('status', ['paid', 'shipped', 'completed'])
            ->sum('total_price');

        $completedOrdersCount = $customer->orders()
            ->whereIn('status', ['paid', 'shipped', 'completed'])
            ->count();

        return view('admin.customers.show', compact('customer', 'orders', 'totalSpent', 'completedOrdersCount'));
    }
}

<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $status = $request->query('status');
        $query = Order::with('items.product')
            ->where('user_id', $user->id)
            ->latest();

        if (!empty($status) && $status !== 'all') {
            $query->where('status', $status);
        }

        $orders = $query->paginate(8)->withQueryString();

        $counts = [
            'all' => Order::where('user_id', $user->id)->count(),
            'pending' => Order::where('user_id', $user->id)->where('status', 'pending')->count(),
            'paid' => Order::where('user_id', $user->id)->whereIn('status', ['paid', 'shipped'])->count(),
            'completed' => Order::where('user_id', $user->id)->where('status', 'completed')->count(),
        ];

        return view('user.dashboard', compact('user', 'orders', 'counts', 'status'));
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:2000'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $updateData = [
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
        ];

        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $user->update($updateData);

        return back()->with('success', 'Profil dan informasi alamat berhasil diperbarui.');
    }

    public function payOrder(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        if ($order->status !== 'pending') {
            return redirect()->route('user.dashboard')
                ->with('error', 'Pesanan ini sudah tidak dalam status menunggu pembayaran.');
        }

        $snapToken = $order->snap_token;
        $isStale = empty($snapToken) || ($order->updated_at && $order->updated_at->lt(now()->subHours(23)));

        // Jika snap_token belum ada atau sudah kedaluwarsa (>23 jam), buat token baru dengan callback URL
        if ($isStale) {
            if (!empty($snapToken)) {
                $order->midtrans_order_id = $order->order_code . '-' . now()->format('His');
            }

            try {
                $snapToken = CheckoutController::generateSnapToken($order, auth()->user()->email);

                $order->update([
                    'midtrans_order_id' => $order->midtrans_order_id ?: $order->order_code,
                    'snap_token' => $snapToken,
                ]);
            } catch (\Throwable $e) {
                return redirect()->route('user.dashboard')
                    ->with('error', 'Gagal memuat pembayaran Midtrans: ' . $e->getMessage());
            }
        }

        return view('checkout-payment', compact('order', 'snapToken'));
    }
}

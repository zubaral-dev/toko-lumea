<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransController extends Controller
{
    public function callback(Request $request): JsonResponse
    {
        $serverKey = config('midtrans.server_key');

        $orderId = (string) $request->input('order_id');
        $statusCode = (string) $request->input('status_code');
        $grossAmount = (string) $request->input('gross_amount');
        $signatureKey = (string) $request->input('signature_key');
        $transactionStatus = (string) $request->input('transaction_status');
        $fraudStatus = (string) $request->input('fraud_status');
        $paymentType = (string) $request->input('payment_type');

        // Validasi signature key Midtrans
        $calculatedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        if ($signatureKey !== $calculatedSignature) {
            Log::warning('Midtrans callback invalid signature', [
                'order_id' => $orderId,
                'received' => $signatureKey,
                'calculated' => $calculatedSignature,
            ]);

            return response()->json(['message' => 'Invalid signature key'], 403);
        }

        $order = Order::with('items.product')
            ->where('midtrans_order_id', $orderId)
            ->orWhere('order_code', $orderId)
            ->first();

        if (!$order) {
            Log::warning("Midtrans callback order not found: {$orderId}");
            return response()->json(['message' => 'Order not found'], 404);
        }

        $isPaid = false;

        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'accept') {
                $isPaid = true;
            }
        } elseif ($transactionStatus === 'settlement') {
            $isPaid = true;
        }

        if ($isPaid) {
            // Jika sebelumnya belum paid, kurangi stok produk
            if ($order->status !== 'paid') {
                foreach ($order->items as $item) {
                    if ($item->product) {
                        $deductQty = min((int) $item->quantity, (int) $item->product->stock);
                        if ($deductQty > 0) {
                            $item->product->decrement('stock', $deductQty);
                        }
                    }
                }
            }

            $order->update([
                'status' => 'paid',
                'transaction_status' => $transactionStatus,
                'payment_type' => $paymentType,
                'paid_at' => $order->paid_at ?: now(),
            ]);
        } elseif (in_array($transactionStatus, ['cancel', 'deny'])) {
            $order->update([
                'status' => 'canceled',
                'transaction_status' => $transactionStatus,
                'payment_type' => $paymentType,
            ]);
        } elseif ($transactionStatus === 'expire') {
            $order->update([
                'status' => 'expired',
                'transaction_status' => $transactionStatus,
                'payment_type' => $paymentType,
            ]);
        } elseif ($transactionStatus === 'pending') {
            $order->update([
                'transaction_status' => 'pending',
                'payment_type' => $paymentType,
            ]);
        }

        Log::info("Midtrans status updated for order {$order->order_code}: {$order->status}");

        return response()->json([
            'status' => 'success',
            'order_code' => $order->order_code,
            'current_status' => $order->status,
        ]);
    }
}

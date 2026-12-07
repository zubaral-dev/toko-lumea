<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class CheckoutController extends Controller
{
    /**
     * Zona wilayah pengiriman (asal toko: Banda Aceh, Aceh).
     */
    public const SHIPPING_ZONES = [
        'banda_aceh' => [
            'code' => 'banda_aceh',
            'label' => 'Banda Aceh & Aceh Besar (Dalam Kota)',
            'extra' => 0,
            'is_aceh' => true,
            'eta_offset' => 'Hari ini – 1 hari',
        ],
        'aceh' => [
            'code' => 'aceh',
            'label' => 'Aceh (Luar Banda Aceh)',
            'extra' => 8000,
            'is_aceh' => true,
            'eta_offset' => '1–2 hari kerja',
        ],
        'sumut' => [
            'code' => 'sumut',
            'label' => 'Sumatera Utara & Sekitarnya',
            'extra' => 15000,
            'is_aceh' => false,
            'eta_offset' => '2–3 hari kerja',
        ],
        'sumatera' => [
            'code' => 'sumatera',
            'label' => 'Sumatera Lainnya (Riau, Sumbar, Sumsel, Lampung)',
            'extra' => 22000,
            'is_aceh' => false,
            'eta_offset' => '3–4 hari kerja',
        ],
        'jawa_bali' => [
            'code' => 'jawa_bali',
            'label' => 'Pulau Jawa & Bali (Jabodetabek, Bandung, Surabaya, Bali)',
            'extra' => 28000,
            'is_aceh' => false,
            'eta_offset' => '3–5 hari kerja',
        ],
        'kalimantan_sulawesi' => [
            'code' => 'kalimantan_sulawesi',
            'label' => 'Kalimantan & Sulawesi',
            'extra' => 38000,
            'is_aceh' => false,
            'eta_offset' => '4–6 hari kerja',
        ],
        'papua_maluku' => [
            'code' => 'papua_maluku',
            'label' => 'NTT, NTB, Maluku & Papua',
            'extra' => 52000,
            'is_aceh' => false,
            'eta_offset' => '5–8 hari kerja',
        ],
    ];

    /**
     * Daftar metode pengiriman & ekspedisi resmi (single source of truth).
     */
    public const SHIPPING_METHODS = [
        'pickup' => [
            'code' => 'pickup',
            'label' => 'Ambil di Tempat (Butik LUMÉA)',
            'description' => 'Ambil langsung di Butik LUMÉA Banda Aceh',
            'eta' => 'Siap diambil dalam 2 jam',
            'base_cost' => 0,
            'aceh_only' => false,
            'flat' => true,
            'badge' => 'Gratis',
        ],
        'lumea_express' => [
            'code' => 'lumea_express',
            'label' => 'Kurir Khusus LUMÉA',
            'description' => 'Pengantaran eksklusif dengan kemasan mewah oleh kurir LUMÉA (Khusus Area Aceh)',
            'eta' => 'Same Day / 1 hari kerja',
            'base_cost' => 15000,
            'aceh_only' => true,
            'flat' => false,
            'badge' => 'Eksklusif LUMÉA',
        ],
        'jne_reg' => [
            'code' => 'jne_reg',
            'label' => 'JNE Reguler',
            'description' => 'Pengiriman reguler ke seluruh Indonesia',
            'eta' => 'Menyesuaikan jarak tujuan',
            'base_cost' => 12000,
            'aceh_only' => false,
            'flat' => false,
            'badge' => null,
        ],
        'jne_yes' => [
            'code' => 'jne_yes',
            'label' => 'JNE YES (Yakin Esok Sampai)',
            'description' => 'Layanan pengiriman kilat prioritas',
            'eta' => '1–2 hari kerja',
            'base_cost' => 22000,
            'aceh_only' => false,
            'flat' => false,
            'badge' => 'Cepat',
        ],
        'jnt_reg' => [
            'code' => 'jnt_reg',
            'label' => 'J&T Express',
            'description' => 'Pengiriman ekspres reguler J&T',
            'eta' => 'Menyesuaikan jarak tujuan',
            'base_cost' => 11000,
            'aceh_only' => false,
            'flat' => false,
            'badge' => null,
        ],
        'sicepat_reg' => [
            'code' => 'sicepat_reg',
            'label' => 'SiCepat REG',
            'description' => 'Pengiriman hemat & terpercaya SiCepat',
            'eta' => 'Menyesuaikan jarak tujuan',
            'base_cost' => 10000,
            'aceh_only' => false,
            'flat' => false,
            'badge' => null,
        ],
    ];

    public static function calculateShippingCost(string $methodCode, string $zoneCode): int
    {
        $method = self::SHIPPING_METHODS[$methodCode] ?? null;
        $zone = self::SHIPPING_ZONES[$zoneCode] ?? null;

        if (!$method) {
            return 0;
        }
        if (!empty($method['flat'])) {
            return (int) $method['base_cost'];
        }
        $extra = $zone ? (int) $zone['extra'] : 0;
        return (int) $method['base_cost'] + $extra;
    }

    public function index()
    {
        $shippingMethods = self::SHIPPING_METHODS;
        $shippingZones = self::SHIPPING_ZONES;
        return view('checkout', compact('shippingMethods', 'shippingZones'));
    }

    public function process(Request $request)
    {
        $validMethods = implode(',', array_keys(self::SHIPPING_METHODS));
        $validZones = implode(',', array_keys(self::SHIPPING_ZONES));

        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'shipping_method' => "required|in:{$validMethods}",
            'shipping_zone' => "required_unless:shipping_method,pickup|nullable|in:{$validZones}",
            'address' => 'required_unless:shipping_method,pickup|nullable|string|max:2000',
            'cart' => 'required|json',
        ]);

        $selectedShipping = self::SHIPPING_METHODS[$data['shipping_method']];
        $zoneCode = $data['shipping_zone'] ?: 'banda_aceh';
        $selectedZone = self::SHIPPING_ZONES[$zoneCode];

        if (!empty($selectedShipping['aceh_only']) && empty($selectedZone['is_aceh'])) {
            return back()->withErrors([
                'shipping_method' => 'Kurir Khusus LUMÉA hanya tersedia untuk wilayah Aceh. Silakan pilih ekspedisi lain.',
            ])->withInput();
        }

        $shippingCost = self::calculateShippingCost($data['shipping_method'], $zoneCode);
        $courierLabel = $data['shipping_method'] === 'pickup'
            ? $selectedShipping['label']
            : "{$selectedShipping['label']} ({$selectedZone['label']})";

        $shippingAddress = $data['shipping_method'] === 'pickup'
            ? ($data['address'] ?: 'Ambil di Tempat - Butik LUMÉA Banda Aceh')
            : trim($data['address']) . ' [' . $selectedZone['label'] . ']';

        $cart = json_decode($data['cart'], true);

        if (!is_array($cart) || empty($cart)) {
            return back()->withErrors([
                'cart' => 'Keranjang masih kosong.',
            ]);
        }

        $quantities = [];

        foreach ($cart as $item) {
            if (
                !is_array($item) ||
                !isset($item['id'], $item['qty']) ||
                !is_numeric($item['id']) ||
                !is_numeric($item['qty']) ||
                (int) $item['qty'] < 1
            ) {
                return back()->withErrors([
                    'cart' => 'Data keranjang tidak valid.',
                ]);
            }

            $id = (int) $item['id'];
            $qty = (int) $item['qty'];

            $quantities[$id] = ($quantities[$id] ?? 0) + $qty;
        }

        $products = Product::with('activeFlashSale')
            ->whereIn('id', array_keys($quantities))
            ->get()
            ->keyBy('id');

        if ($products->count() !== count($quantities)) {
            return back()->withErrors([
                'cart' => 'Ada produk yang sudah tidak tersedia.',
            ]);
        }

        $subtotalProducts = 0;
        $items = [];

        foreach ($quantities as $id => $qty) {
            $product = $products[$id];

            if ($product->stock < $qty) {
                return back()->withErrors([
                    'cart' => "Stok {$product->name} tidak mencukupi.",
                ]);
            }

            // Validasi harga backend (termasuk Flash Sale jika aktif)
            $activeFlashSale = $product->activeFlashSale;
            $flashSaleApplied = null;

            if ($activeFlashSale && ($activeFlashSale->stock_promo - $activeFlashSale->stock_sold) > 0) {
                $price = (int) round((float) $activeFlashSale->discounted_price);
                $flashSaleApplied = $activeFlashSale;
            } else {
                $price = (int) round((float) $product->price);
            }

            if ($price < 0 || $price > 999999999) {
                return back()->withErrors([
                    'cart' => 'Harga produk tidak valid.',
                ]);
            }

            $subtotal = $price * $qty;
            $subtotalProducts += $subtotal;

            $items[] = [
                'product' => $product,
                'quantity' => $qty,
                'price' => $price,
                'subtotal' => $subtotal,
                'flash_sale' => $flashSaleApplied,
            ];
        }

        $grandTotal = $subtotalProducts + $shippingCost;

        if ($grandTotal < 1 || $grandTotal > 999999999) {
            return back()->withErrors([
                'cart' => 'Total pembayaran tidak valid.',
            ]);
        }

        $order = null;

        try {
            DB::transaction(function () use (
                &$order,
                $items,
                $grandTotal,
                $shippingCost,
                $courierLabel,
                $shippingAddress,
                $data,
                $request
            ) {
                $orderCode = 'LUMEA-' .
                    now()->format('YmdHis') . '-' .
                    strtoupper(Str::random(5));

                $order = Order::create([
                    'order_code' => $orderCode,
                    'user_id' => $request->user()->id,
                    'customer_name' => $data['customer_name'],
                    'phone' => $data['phone'],
                    'address' => $shippingAddress,
                    'total_price' => $grandTotal,
                    'shipping_cost' => $shippingCost,
                    'courier' => Str::limit($courierLabel, 255, ''),
                    'status' => 'pending',
                    'midtrans_order_id' => $orderCode,
                    'transaction_status' => 'pending',
                ]);

                if ($request->user() && (!$request->user()->phone || !$request->user()->address)) {
                    $request->user()->update([
                        'phone' => $request->user()->phone ?: $data['phone'],
                        'address' => $request->user()->address ?: $shippingAddress,
                    ]);
                }

                foreach ($items as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product']->id,
                        'product_name' => $item['product']->name,
                        'price' => $item['price'],
                        'quantity' => $item['quantity'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    if (!empty($item['flash_sale'])) {
                        $item['flash_sale']->increment('stock_sold', $item['quantity']);
                    }
                }
            });

            $snapToken = self::generateSnapToken($order, $request->user()?->email);

            $order->update([
                'snap_token' => $snapToken,
            ]);

            return view('checkout-payment', compact(
                'order',
                'snapToken'
            ));

        } catch (\Throwable $e) {
            if ($order && !$order->snap_token) {
                $order->delete();
            }

            report($e);

            $errorMessage = str_contains($e->getMessage(), 'Could not resolve host')
                ? 'Koneksi internet atau DNS ke server pembayaran Midtrans sedang bermasalah. Pastikan internet terhubung lalu coba lagi.'
                : 'Gagal membuat pembayaran: ' . $e->getMessage();

            return back()->withErrors([
                'payment' => $errorMessage,
            ])->withInput();
        }
    }

    /**
     * Generate a Midtrans Snap token for an order with explicit callback URLs.
     */
    public static function generateSnapToken(Order $order, ?string $email = null): string
    {
        if (empty(config('midtrans.server_key'))) {
            throw new \Exception('Server Key Midtrans belum diatur.');
        }

        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized = (bool) config('midtrans.is_sanitized');
        Config::$is3ds = (bool) config('midtrans.is_3ds');
        Config::$curlOptions = [
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
            CURLOPT_CONNECTTIMEOUT => 20,
            CURLOPT_TIMEOUT => 30,
        ];

        $order->loadMissing('items');

        $itemDetails = collect($order->items)->map(function ($item) {
            return [
                'id' => (string) $item->product_id,
                'price' => (int) round((float) $item->price),
                'quantity' => (int) $item->quantity,
                'name' => Str::limit($item->product_name, 50, ''),
            ];
        })->values()->all();

        $shippingCost = (int) round((float) ($order->shipping_cost ?? 0));
        if ($shippingCost > 0) {
            $itemDetails[] = [
                'id' => 'SHIPPING',
                'price' => $shippingCost,
                'quantity' => 1,
                'name' => Str::limit('Ongkir: ' . ($order->courier ?? 'Pengiriman'), 50, ''),
            ];
        }

        $finishUrl = route('checkout.finish');

        return Snap::getSnapToken([
            'transaction_details' => [
                'order_id' => $order->midtrans_order_id ?: $order->order_code,
                'gross_amount' => (int) round((float) $order->total_price),
            ],
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => $order->customer_name,
                'email' => $email ?: 'customer@example.com',
                'phone' => $order->phone,
                'shipping_address' => [
                    'first_name' => $order->customer_name,
                    'phone' => $order->phone,
                    'address' => $order->address,
                ],
            ],
            'callbacks' => [
                'finish' => $finishUrl,
                'unfinish' => $finishUrl,
                'error' => $finishUrl,
            ],
        ]);
    }

    public function finish(Request $request)
    {
        $orderId = (string) $request->query('order_id', '');
        $order = null;

        if ($orderId !== '') {
            $order = Order::with('items.product')
                ->where('midtrans_order_id', $orderId)
                ->orWhere('order_code', $orderId)
                ->first();
        }

        if ($order && $order->status === 'pending' && !empty(config('midtrans.server_key'))) {
            try {
                Config::$serverKey = config('midtrans.server_key');
                Config::$isProduction = (bool) config('midtrans.is_production');

                $statusResp = Transaction::status($order->midtrans_order_id ?: $order->order_code);
                $txStatus = is_array($statusResp)
                    ? ($statusResp['transaction_status'] ?? '')
                    : ($statusResp->transaction_status ?? '');
                $fraudStatus = is_array($statusResp)
                    ? ($statusResp['fraud_status'] ?? '')
                    : ($statusResp->fraud_status ?? '');
                $paymentType = is_array($statusResp)
                    ? ($statusResp['payment_type'] ?? $order->payment_type)
                    : ($statusResp->payment_type ?? $order->payment_type);

                $isPaid = ($txStatus === 'settlement')
                    || ($txStatus === 'capture' && ($fraudStatus === 'accept' || $fraudStatus === ''));

                if ($isPaid) {
                    foreach ($order->items as $item) {
                        if ($item->product) {
                            $deductQty = min((int) $item->quantity, (int) $item->product->stock);
                            if ($deductQty > 0) {
                                $item->product->decrement('stock', $deductQty);
                            }
                        }
                    }

                    $order->update([
                        'status' => 'paid',
                        'transaction_status' => $txStatus,
                        'payment_type' => $paymentType,
                        'paid_at' => $order->paid_at ?: now(),
                    ]);
                } elseif (in_array($txStatus, ['cancel', 'deny'], true)) {
                    $order->update([
                        'status' => 'canceled',
                        'transaction_status' => $txStatus,
                        'payment_type' => $paymentType,
                    ]);
                } elseif ($txStatus === 'expire') {
                    $order->update([
                        'status' => 'expired',
                        'transaction_status' => $txStatus,
                        'payment_type' => $paymentType,
                    ]);
                } elseif ($txStatus === 'pending') {
                    $order->update([
                        'transaction_status' => 'pending',
                        'payment_type' => $paymentType,
                    ]);
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return view('checkout-finish', [
            'order' => $order,
            'queryStatus' => (string) $request->query('transaction_status', ''),
        ]);
    }
}

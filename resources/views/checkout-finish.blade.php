<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pembayaran - LUMÉA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f7f4ef;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            color: #1c1917;
        }

        .card {
            background: #ffffff;
            border-radius: 1.25rem;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
            border: 1px solid #e7e5e4;
            max-width: 460px;
            width: 100%;
            padding: 2.5rem 2rem;
            text-align: center;
        }

        .brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 600;
            letter-spacing: 0.25em;
            color: #1c1917;
        }

        .status-icon {
            width: 56px;
            height: 56px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 1.25rem auto 0.75rem;
        }

        .status-paid { background: #d1fae5; color: #059669; }
        .status-pending { background: #fef3c7; color: #d97706; }
        .status-failed { background: #fee2e2; color: #dc2626; }

        .title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #1c1917;
        }

        .subtitle {
            color: #78716c;
            font-size: 0.85rem;
            margin-top: 0.5rem;
            line-height: 1.5;
        }

        .order-box {
            background: #fafaf9;
            border: 1px solid #e7e5e4;
            border-radius: 0.875rem;
            padding: 1rem;
            margin-top: 1.5rem;
        }

        .order-box .label {
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #a8a29e;
        }

        .order-box .value {
            font-weight: 700;
            font-size: 0.95rem;
            color: #1c1917;
            margin-top: 0.25rem;
            word-break: break-all;
        }

        .rincian {
            border-top: 1px solid #e7e5e4;
            border-bottom: 1px solid #e7e5e4;
            padding: 1rem 0;
            margin: 1.25rem 0 1.5rem;
            text-align: left;
        }

        .rincian-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.84rem;
            color: #57534e;
            padding: 0.3rem 0;
            gap: 1rem;
        }

        .rincian-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 0.65rem;
            margin-top: 0.5rem;
            border-top: 1px solid #f5f5f4;
        }

        .rincian-total .total-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: #292524;
        }

        .rincian-total .total-value {
            font-size: 1.35rem;
            font-weight: 700;
            color: #92400e;
        }

        .actions {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .btn-primary {
            display: block;
            width: 100%;
            background-color: #1c1917;
            color: #ffffff;
            border: none;
            border-radius: 0.875rem;
            padding: 0.95rem 1rem;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .btn-primary:hover { background-color: #92400e; }

        .btn-secondary {
            display: block;
            width: 100%;
            background-color: #fafaf9;
            color: #44403c;
            border: 1px solid #e7e5e4;
            border-radius: 0.875rem;
            padding: 0.85rem 1rem;
            font-size: 0.78rem;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 0.2s, border-color 0.2s;
        }

        .btn-secondary:hover {
            background-color: #f5f5f4;
            border-color: #d6d3d1;
        }
    </style>
</head>
<body>
    @php
        $effectiveStatus = $order?->status;
        if (!$effectiveStatus && in_array($queryStatus, ['settlement', 'capture'], true)) {
            $effectiveStatus = 'paid';
        } elseif (!$effectiveStatus && $queryStatus === 'pending') {
            $effectiveStatus = 'pending';
        }
        $isPaid = in_array($effectiveStatus, ['paid', 'shipped', 'completed'], true);
        $isPending = $effectiveStatus === 'pending';
    @endphp

    <div class="card">
        <div class="brand">LUMÉA</div>

        @if ($isPaid)
            <div class="status-icon status-paid">
                <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h1 class="title">Pembayaran Berhasil!</h1>
            <p class="subtitle">Terima kasih telah berbelanja di LUMÉA. Pesananmu sedang kami proses untuk pengiriman.</p>
        @elseif ($isPending)
            <div class="status-icon status-pending">
                <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h1 class="title">Menunggu Pembayaran</h1>
            <p class="subtitle">Pesananmu telah tercatat. Silakan selesaikan pembayaran sesuai instruksi yang dipilih.</p>
        @else
            <div class="status-icon status-failed">
                <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86l-7.5 13A1 1 0 003.65 18.5h16.7a1 1 0 00.86-1.5l-7.5-13a1 1 0 00-1.72 0z"/>
                </svg>
            </div>
            <h1 class="title">Status Pembayaran</h1>
            <p class="subtitle">Silakan cek riwayat pesananmu di halaman akun untuk melihat status terbaru.</p>
        @endif

        @if ($order)
            <div class="order-box">
                <p class="label">Nomor Pesanan</p>
                <p class="value">{{ $order->order_code }}</p>
            </div>

            <div class="rincian">
                <div class="rincian-row">
                    <span>Status Pesanan</span>
                    <span style="font-weight:600;text-transform:uppercase;color:#1c1917;">{{ $order->status }}</span>
                </div>
                <div class="rincian-row">
                    <span>Pengiriman</span>
                    <span style="text-align:right;">{{ $order->courier ?? '-' }}</span>
                </div>
                <div class="rincian-row">
                    <span>Ongkos Kirim</span>
                    <span>{{ ($order->shipping_cost ?? 0) == 0 ? 'Gratis' : 'Rp' . number_format($order->shipping_cost, 0, ',', '.') }}</span>
                </div>
                <div class="rincian-total">
                    <span class="total-label">Total Pembayaran</span>
                    <span class="total-value">Rp{{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
        @endif

        <div class="actions">
            @auth
                <a href="{{ route('user.dashboard') }}" class="btn-primary">Lihat Pesanan Saya</a>
            @else
                <a href="{{ route('login') }}" class="btn-primary">Masuk untuk Lihat Pesanan</a>
            @endauth
            <a href="{{ route('home') }}" class="btn-secondary">Kembali ke Halaman Utama</a>
        </div>
    </div>

    @if ($isPaid || $isPending)
        <script>
            localStorage.removeItem('zuhad_cart');
        </script>
    @endif
</body>
</html>

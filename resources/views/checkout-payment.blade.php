<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - LUMÉA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <script
        src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ config('midtrans.client_key') }}">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
            box-shadow: 0 1px 6px rgba(0,0,0,.07);
            border: 1px solid #e7e5e4;
            max-width: 420px;
            width: 100%;
            padding: 2.5rem 2rem;
            text-align: center;
        }

        .brand {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 600;
            letter-spacing: .25em;
            color: #1c1917;
        }

        .subtitle {
            color: #78716c;
            font-size: .82rem;
            margin-top: .75rem;
        }

        .order-box {
            background: #fafaf9;
            border: 1px solid #e7e5e4;
            border-radius: .875rem;
            padding: 1rem;
            margin-top: 1.5rem;
        }

        .order-box .label {
            font-size: .68rem;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: #a8a29e;
        }

        .order-box .value {
            font-weight: 700;
            font-size: .95rem;
            color: #1c1917;
            margin-top: .3rem;
            word-break: break-all;
        }

        .rincian {
            border-top: 1px solid #e7e5e4;
            border-bottom: 1px solid #e7e5e4;
            padding: 1.25rem 0;
            margin: 1.5rem 0;
        }

        .rincian-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: .84rem;
            color: #57534e;
            padding: .35rem 0;
        }

        .rincian-divider {
            border-top: 1px solid #f5f5f4;
            margin: .5rem 0;
        }

        .rincian-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: .75rem;
        }

        .rincian-total .total-label {
            font-weight: 600;
            font-size: .9rem;
            color: #292524;
        }

        .rincian-total .total-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #92400e;
        }

        .gratis {
            color: #047857;
            font-weight: 600;
        }

        .pay-btn {
            width: 100%;
            background-color: #1c1917;
            color: #ffffff;
            border: none;
            border-radius: .875rem;
            padding: 1rem;
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .18em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color .2s;
        }

        .pay-btn:hover { background-color: #92400e; }

        .back-link {
            display: inline-block;
            margin-top: 1.25rem;
            font-size: .78rem;
            color: #78716c;
            text-decoration: none;
            transition: color .2s;
        }

        .back-link:hover { color: #92400e; }

        /* success badge */
        .success-badge {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            background: #d1fae5;
            color: #065f46;
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .05em;
            border-radius: 999px;
            padding: .3rem .85rem;
            margin-top: .75rem;
        }
    </style>
</head>

<body>
    <div class="card">

        <div class="brand">LUMÉA</div>

        <div class="success-badge">
            <svg width="13" height="13" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            Pesanan Dibuat
        </div>

        <p class="subtitle">Selesaikan pembayaranmu untuk memproses pesanan.</p>

        <div class="order-box">
            <p class="label">Nomor Pesanan</p>
            <p class="value">{{ $order->order_code }}</p>
        </div>

        <div class="rincian">
            <div class="rincian-row">
                <span>Subtotal Produk</span>
                <span>Rp{{ number_format(max(0, $order->total_price - ($order->shipping_cost ?? 0)), 0, ',', '.') }}</span>
            </div>
            <div class="rincian-row">
                <span>Pengiriman
                    @if($order->courier)
                        <span style="color:#a8a29e;font-size:.75rem">({{ $order->courier }})</span>
                    @endif
                </span>
                @if(($order->shipping_cost ?? 0) == 0)
                    <span class="gratis">Gratis</span>
                @else
                    <span>Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                @endif
            </div>
            <div class="rincian-divider"></div>
            <div class="rincian-total">
                <span class="total-label">Total Pembayaran</span>
                <span class="total-value">Rp{{ number_format($order->total_price, 0, ',', '.') }}</span>
            </div>
        </div>

        <button id="pay-button" class="pay-btn">
            Bayar Sekarang
        </button>

        <a href="{{ route('home') }}" class="back-link">← Kembali ke halaman utama</a>

    </div>

    <script>
        document.getElementById('pay-button').addEventListener('click', function () {
            if (typeof snap === 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Midtrans Belum Siap',
                    text: 'Script pembayaran Midtrans gagal dimuat. Periksa koneksi internet Anda lalu muat ulang halaman.',
                    confirmButtonColor: '#1c1917'
                });
                return;
            }

            const finishUrl = @json(route('checkout.finish', ['order_id' => $order->midtrans_order_id]));
            snap.pay(@json($snapToken), {
                onSuccess: function (result) {
                    localStorage.removeItem('zuhad_cart');
                    window.location.href = finishUrl;
                },
                onPending: function (result) {
                    localStorage.removeItem('zuhad_cart');
                    window.location.href = finishUrl;
                },
                onError: function (result) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Pembayaran Gagal',
                        text: 'Pembayaran gagal diproses. Silakan coba kembali.',
                        confirmButtonColor: '#1c1917'
                    });
                    console.error(result);
                },
                onClose: function () {
                    Swal.fire({
                        icon: 'info',
                        title: 'Pembayaran Belum Selesai',
                        text: 'Kamu menutup jendela pembayaran sebelum menyelesaikan transaksi.',
                        confirmButtonColor: '#1c1917'
                    });
                }
            });
        });
    </script>
</body>
</html>

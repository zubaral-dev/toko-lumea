<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan {{ $order->order_code }} — LUMÉA Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-100 text-stone-800">
<div class="min-h-screen md:flex">

    <!-- SIDEBAR -->
    @include('admin.partials.sidebar', ['active' => 'orders'])

    <!-- KONTEN UTAMA -->
    <main class="min-w-0 flex-1 p-5 md:p-10">
        <div class="mb-6">
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-stone-500 hover:text-amber-800 font-medium">
                ← Kembali ke Daftar Pesanan
            </a>
            <div class="mt-2 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="font-serif text-3xl font-bold text-stone-900">
                        Pesanan {{ $order->order_code }}
                    </h1>
                    <p class="text-xs text-stone-500 mt-1">
                        Dibuat pada {{ $order->created_at->format('d F Y, H:i') }} WIB
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="window.print()" class="rounded border border-stone-300 bg-white px-4 py-2 text-xs font-medium hover:bg-stone-50">
                        Cetak Struk / Invoice
                    </button>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-3">

            <!-- RINCIAN PRODUK & TOTAL -->
            <div class="lg:col-span-2 space-y-6">
                <div class="rounded bg-white p-6 shadow-sm border border-stone-200">
                    <h2 class="font-serif text-lg font-bold text-stone-900 mb-4 pb-3 border-b">
                        Item Pesanan ({{ $order->items->count() }})
                    </h2>

                    <div class="divide-y divide-stone-100">
                        @foreach ($order->items as $item)
                            <div class="py-4 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-4">
                                    <div class="h-16 w-16 flex-shrink-0 overflow-hidden rounded bg-stone-100 border border-stone-200">
                                        @if ($item->product && $item->product->image)
                                            <img src="{{ asset('storage/' . $item->product->image) }}"
                                                 alt="{{ $item->product_name }}"
                                                 class="h-full w-full object-cover">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center text-[10px] text-stone-400">
                                                No Foto
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h3 class="font-medium text-stone-900">{{ $item->product_name }}</h3>
                                        <p class="text-xs text-stone-500 mt-1">
                                            {{ $item->quantity }} × Rp{{ number_format($item->price, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right font-semibold text-stone-900">
                                    Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6 border-t pt-4 space-y-2 text-sm">
                        <div class="flex justify-between text-stone-600">
                            <span>Subtotal Produk</span>
                            <span>Rp{{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-stone-600">
                            <span>Biaya Pengiriman</span>
                            <span class="text-emerald-700 font-medium">Gratis (Promo)</span>
                        </div>
                        <div class="flex justify-between font-bold text-base text-stone-900 border-t pt-3">
                            <span>Total Pembayaran</span>
                            <span class="text-amber-800 text-xl font-serif">Rp{{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- DETAIL MIDTRANS & PEMBAYARAN -->
                <div class="rounded bg-white p-6 shadow-sm border border-stone-200">
                    <h2 class="font-serif text-lg font-bold text-stone-900 mb-4 pb-3 border-b">
                        Status Pembayaran Midtrans
                    </h2>
                    <div class="grid sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <p class="text-stone-500">Midtrans Order ID</p>
                            <p class="font-mono font-semibold text-stone-900 mt-1">{{ $order->midtrans_order_id ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-stone-500">Metode Pembayaran</p>
                            <p class="font-semibold text-stone-900 uppercase mt-1">{{ $order->payment_type ?? 'Belum dipilih' }}</p>
                        </div>
                        <div>
                            <p class="text-stone-500">Status Transaksi Midtrans</p>
                            <p class="font-semibold text-stone-900 uppercase mt-1">{{ $order->transaction_status ?? 'pending' }}</p>
                        </div>
                        <div>
                            <p class="text-stone-500">Waktu Pembayaran</p>
                            <p class="font-semibold text-stone-900 mt-1">
                                {{ $order->paid_at ? $order->paid_at->format('d M Y, H:i') . ' WIB' : 'Belum dibayar' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PANEL KANAN: UPDATE STATUS & INFO PEMBELI -->
            <div class="space-y-6">

                <!-- FORM UPDATE STATUS PESANAN -->
                <div class="rounded bg-white p-6 shadow-sm border border-stone-200">
                    <h2 class="font-serif text-lg font-bold text-stone-900 mb-4 pb-3 border-b">
                        Kelola Status Pesanan
                    </h2>

                    <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-2">Status Pesanan</label>
                            <select name="status" class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700 bg-white">
                                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Menunggu Bayar</option>
                                <option value="paid" {{ $order->status === 'paid' ? 'selected' : '' }}>Lunas (Perlu Dikemas)</option>
                                <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Sedang Dikirim</option>
                                <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Selesai</option>
                                <option value="canceled" {{ $order->status === 'canceled' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-2">Kurir / Ekspedisi</label>
                            <input type="text"
                                   name="courier"
                                   value="{{ old('courier', $order->courier) }}"
                                   placeholder="Contoh: JNE / J&T / SiCepat"
                                   class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-2">Nomor Resi Pengiriman</label>
                            <input type="text"
                                   name="tracking_number"
                                   value="{{ old('tracking_number', $order->tracking_number) }}"
                                   placeholder="Masukkan nomor resi..."
                                   class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700">
                        </div>

                        <button type="submit"
                                class="w-full rounded bg-stone-900 py-3 text-xs font-semibold uppercase tracking-wider text-white hover:bg-amber-800 transition">
                            Simpan Perubahan
                        </button>
                    </form>
                </div>

                <!-- INFORMASI PEMBELI -->
                <div class="rounded bg-white p-6 shadow-sm border border-stone-200">
                    <h2 class="font-serif text-lg font-bold text-stone-900 mb-4 pb-3 border-b">
                        Informasi Penerima
                    </h2>

                    <div class="space-y-3 text-xs">
                        <div>
                            <p class="text-stone-500">Nama Penerima</p>
                            <p class="font-semibold text-stone-900 text-sm mt-0.5">{{ $order->customer_name }}</p>
                        </div>

                        <div>
                            <p class="text-stone-500">Nomor WhatsApp</p>
                            @php
                                $cleanPhone = preg_replace('/[^0-9]/', '', $order->phone);
                                if (str_starts_with($cleanPhone, '0')) {
                                    $cleanPhone = '62' . substr($cleanPhone, 1);
                                }
                            @endphp
                            <div class="mt-1 flex items-center gap-2">
                                <span class="font-semibold text-stone-900">{{ $order->phone }}</span>
                                <a href="https://wa.me/{{ $cleanPhone }}?text=Halo%20{{ urlencode($order->customer_name) }},%20kami%20dari%20LUMÉA%20Accessories%20mengenai%20pesanan%20{{ $order->order_code }}"
                                   target="_blank"
                                   class="rounded bg-emerald-600 px-2 py-1 text-[10px] text-white hover:bg-emerald-700">
                                    Chat WA ↗
                                </a>
                            </div>
                        </div>

                        <div>
                            <p class="text-stone-500">Alamat Lengkap Pengiriman</p>
                            <p class="mt-1 whitespace-pre-line rounded bg-stone-50 p-3 leading-relaxed text-stone-700 border border-stone-200">
                                {{ $order->address }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- HAPUS PESANAN -->
                <div class="rounded border border-red-200 bg-red-50/50 p-4">
                    <p class="text-xs text-red-800 font-semibold">Tindakan Bahaya</p>
                    <p class="text-[11px] text-red-600 mt-1">Hapus riwayat pesanan ini secara permanen dari sistem.</p>
                    <form action="{{ route('admin.orders.destroy', $order) }}"
                          method="POST"
                          class="confirm-form mt-3" data-message="Apakah Anda yakin ingin menghapus pesanan ini secara permanen?"
                          class="mt-3">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded bg-red-600 px-3 py-1.5 text-xs text-white hover:bg-red-700">
                            Hapus Pesanan Ini
                        </button>
                    </form>
                </div>

            </div>

        </div>
    </main>
</div>
</body>
</html>

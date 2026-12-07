<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — LUMÉA Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-100 text-stone-800">
<div class="min-h-screen md:flex">

    <!-- SIDEBAR -->
    @include('admin.partials.sidebar', ['active' => 'dashboard'])

    <!-- KONTEN UTAMA -->
    <main class="min-w-0 flex-1 p-5 md:p-10">
        <p class="text-xs uppercase tracking-[.25em] text-amber-700">Ringkasan Toko</p>
        <h1 class="mt-2 font-serif text-3xl font-bold">Dashboard Admin</h1>
        <p class="mt-2 text-sm text-stone-500">Selamat datang kembali, {{ auth()->user()->name }}.</p>

        <!-- KARTU STATISTIK -->
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded bg-white p-6 shadow-sm border border-stone-200">
                <p class="text-xs uppercase tracking-wider text-stone-500">Total Pendapatan</p>
                <p class="mt-2 text-2xl font-bold text-amber-800 font-serif">
                    Rp{{ number_format($totalRevenue, 0, ',', '.') }}
                </p>
                <p class="mt-1 text-[11px] text-stone-400">Dari pesanan berstatus sukses/lunas</p>
            </div>

            <div class="rounded bg-white p-6 shadow-sm border border-stone-200">
                <p class="text-xs uppercase tracking-wider text-stone-500">Perlu Diproses</p>
                <p class="mt-2 text-2xl font-bold text-emerald-700">
                    {{ $pendingProcessing }}
                </p>
                <p class="mt-1 text-[11px] text-stone-400">Pesanan lunas menunggu pengiriman</p>
            </div>

            <div class="rounded bg-white p-6 shadow-sm border border-stone-200">
                <p class="text-xs uppercase tracking-wider text-stone-500">Total Pesanan</p>
                <p class="mt-2 text-2xl font-bold text-stone-900">
                    {{ $totalOrders }}
                </p>
                <p class="mt-1 text-[11px] text-stone-400">Total transaksi masuk</p>
            </div>

            <div class="rounded bg-white p-6 shadow-sm border border-stone-200">
                <p class="text-xs uppercase tracking-wider text-stone-500">Total Katalog</p>
                <p class="mt-2 text-2xl font-bold text-stone-900">
                    {{ $totalProducts }} Produk
                </p>
                <p class="mt-1 text-[11px] text-stone-400">Dalam {{ $totalCategories }} kategori</p>
            </div>
        </div>

        <!-- PESANAN TERBARU -->
        <section class="mt-10 rounded bg-white p-6 shadow-sm border border-stone-200">
            <div class="flex items-center justify-between pb-4 border-b border-stone-100">
                <div>
                    <h2 class="font-serif text-xl font-bold text-stone-900">Pesanan Terbaru Masuk</h2>
                    <p class="text-xs text-stone-500 mt-1">Daftar transaksi yang baru saja dibuat pelanggan.</p>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="rounded bg-stone-900 px-4 py-2 text-xs text-white hover:bg-amber-800 transition">
                    Lihat Semua Pesanan →
                </a>
            </div>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs uppercase tracking-wider text-stone-500 border-b">
                        <tr>
                            <th class="py-3">Kode Order</th>
                            <th class="py-3">Pembeli</th>
                            <th class="py-3">Total Bayar</th>
                            <th class="py-3">Status</th>
                            <th class="py-3">Waktu</th>
                            <th class="py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($recentOrders as $order)
                            <tr class="hover:bg-stone-50/70 transition">
                                <td class="py-3 font-mono text-xs font-bold text-stone-900">
                                    {{ $order->order_code }}
                                </td>
                                <td class="py-3">
                                    <span class="font-medium text-stone-900">{{ $order->customer_name }}</span>
                                </td>
                                <td class="py-3 font-semibold text-stone-900">
                                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                </td>
                                <td class="py-3">
                                    @php
                                        $badgeClasses = match($order->status) {
                                            'paid' => 'bg-emerald-100 text-emerald-800',
                                            'shipped' => 'bg-blue-100 text-blue-800',
                                            'completed' => 'bg-purple-100 text-purple-800',
                                            'canceled', 'expired' => 'bg-red-100 text-red-800',
                                            default => 'bg-amber-100 text-amber-800',
                                        };
                                        $statusLabel = match($order->status) {
                                            'paid' => 'Lunas',
                                            'shipped' => 'Dikirim',
                                            'completed' => 'Selesai',
                                            'canceled' => 'Batal',
                                            'expired' => 'Kedaluwarsa',
                                            default => 'Menunggu Bayar',
                                        };
                                    @endphp
                                    <span class="inline-block rounded-full px-2.5 py-0.5 text-[11px] font-medium {{ $badgeClasses }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="py-3 text-xs text-stone-500">
                                    {{ $order->created_at->diffForHumans() }}
                                </td>
                                <td class="py-3 text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                       class="text-xs font-semibold text-amber-800 hover:underline">
                                        Detail →
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-stone-400 text-sm">
                                    Belum ada pesanan masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- SHORTCUT PENGELOLAAN -->
        <div class="mt-8 grid gap-6 sm:grid-cols-2">
            <div class="rounded bg-white p-6 shadow-sm border border-stone-200">
                <h3 class="font-serif text-lg font-bold">Katalog Produk</h3>
                <p class="mt-1 text-xs text-stone-500">Tambah produk baru, ubah harga, atau perbarui stok perhiasan.</p>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('admin.products.index') }}" class="rounded bg-stone-900 px-4 py-2 text-xs text-white hover:bg-stone-800">
                        Daftar Produk
                    </a>
                    <a href="{{ route('admin.products.create') }}" class="rounded border border-stone-300 px-4 py-2 text-xs hover:bg-stone-50">
                        + Tambah Produk
                    </a>
                </div>
            </div>

            <div class="rounded bg-white p-6 shadow-sm border border-stone-200">
                <h3 class="font-serif text-lg font-bold">Kategori Produk</h3>
                <p class="mt-1 text-xs text-stone-500">Atur kategori perhiasan (Cincin, Gelang, Kalung, dsb).</p>
                <div class="mt-4">
                    <a href="{{ route('admin.categories.index') }}" class="rounded bg-stone-900 px-4 py-2 text-xs text-white hover:bg-stone-800">
                        Kelola Kategori
                    </a>
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html>

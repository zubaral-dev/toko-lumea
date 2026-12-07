<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pelanggan: {{ $customer->name }} — LUMÉA Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-100 text-stone-800">
<div class="min-h-screen md:flex">

    <!-- SIDEBAR -->
    @include('admin.partials.sidebar', ['active' => 'customers'])

    <!-- KONTEN UTAMA -->
    <main class="min-w-0 flex-1 p-5 md:p-10">
        <div>
            <a href="{{ route('admin.customers.index') }}" class="text-xs text-amber-800 hover:underline">
                &larr; Kembali ke Daftar Pelanggan
            </a>
            <div class="mt-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="font-serif text-3xl font-bold">{{ $customer->name }}</h1>
                    <p class="text-xs text-stone-500 mt-1">Terdaftar sejak {{ $customer->created_at->format('d F Y, H:i') }}</p>
                </div>
                <a href="{{ route('admin.chat.index', ['user_id' => $customer->id]) }}"
                   class="rounded bg-amber-700 px-4 py-2.5 text-xs font-semibold text-white hover:bg-amber-800 transition flex items-center gap-2 w-fit">
                    <span>💬</span>
                    <span>Buka Live Chat dengan Pelanggan</span>
                </a>
            </div>
        </div>

        <!-- INFO GRID -->
        <div class="mt-8 grid gap-6 md:grid-cols-3">
            <!-- Data Kontak & Alamat -->
            <div class="rounded bg-white p-6 shadow-sm border border-stone-200 md:col-span-2">
                <h2 class="font-serif text-base font-bold text-stone-900 border-b pb-3 mb-4">
                    Informasi Profil & Kontak
                </h2>
                <div class="grid gap-4 sm:grid-cols-2 text-xs">
                    <div>
                        <span class="text-stone-400 block mb-1">Nama Lengkap</span>
                        <p class="font-semibold text-stone-800 text-sm">{{ $customer->name }}</p>
                    </div>
                    <div>
                        <span class="text-stone-400 block mb-1">Alamat Email</span>
                        <p class="font-semibold text-stone-800 text-sm">{{ $customer->email }}</p>
                    </div>
                    <div>
                        <span class="text-stone-400 block mb-1">Nomor Telepon</span>
                        <p class="font-semibold text-stone-800 text-sm">{{ $customer->phone ?? 'Belum diisi' }}</p>
                    </div>
                    <div>
                        <span class="text-stone-400 block mb-1">Peran Akun</span>
                        <p class="font-semibold uppercase tracking-wider text-amber-800">{{ $customer->role }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <span class="text-stone-400 block mb-1">Alamat Pengiriman Utama</span>
                        <p class="font-medium text-stone-700 leading-relaxed bg-stone-50 p-3 rounded border border-stone-200">
                            {{ $customer->address ?? 'Pelanggan belum mengisi alamat lengkap di profil.' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Ringkasan Finansial -->
            <div class="rounded bg-white p-6 shadow-sm border border-stone-200 flex flex-col justify-between">
                <div>
                    <h2 class="font-serif text-base font-bold text-stone-900 border-b pb-3 mb-4">
                        Aktivitas Belanja
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <span class="text-xs text-stone-400">Total Pengeluaran (Sukses)</span>
                            <p class="text-2xl font-serif font-bold text-amber-800 mt-1">
                                Rp{{ number_format($totalSpent, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="pt-3 border-t border-stone-100 flex justify-between text-xs">
                            <span class="text-stone-500">Total Pesanan:</span>
                            <span class="font-semibold text-stone-800">{{ $orders->count() }} kali</span>
                        </div>
                        <div class="flex justify-between text-xs">
                            <span class="text-stone-500">Pesanan Selesai / Terkirim:</span>
                            <span class="font-semibold text-emerald-700">{{ $completedOrdersCount }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIWAYAT PESANAN -->
        <div class="mt-8 overflow-hidden rounded bg-white shadow-sm border border-stone-200">
            <div class="p-6 border-b border-stone-100">
                <h2 class="font-serif text-lg font-bold text-stone-900">
                    Riwayat Pesanan Pelanggan ({{ $orders->count() }})
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase tracking-wider text-stone-500">
                        <tr>
                            <th class="px-6 py-4">Kode Pesanan</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Produk Dibeli</th>
                            <th class="px-6 py-4 text-right">Total Tagihan</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($orders as $order)
                            <tr class="hover:bg-stone-50/70 transition">
                                <td class="px-6 py-4 font-mono font-semibold text-xs text-stone-900">
                                    {{ $order->order_code }}
                                </td>
                                <td class="px-6 py-4 text-xs text-stone-500">
                                    {{ $order->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4 text-xs text-stone-700">
                                    <ul class="list-disc list-inside space-y-0.5">
                                        @foreach ($order->items as $item)
                                            <li>{{ $item->product_name ?? $item->product?->name ?? 'Produk' }} ({{ $item->quantity }}x)</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="px-6 py-4 text-right font-serif font-bold text-stone-900">
                                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @php
                                        $statusClasses = [
                                            'pending' => 'bg-amber-100 text-amber-800',
                                            'paid' => 'bg-blue-100 text-blue-800',
                                            'shipped' => 'bg-indigo-100 text-indigo-800',
                                            'completed' => 'bg-emerald-100 text-emerald-800',
                                            'canceled' => 'bg-red-100 text-red-800',
                                            'expired' => 'bg-stone-100 text-stone-600',
                                        ];
                                    @endphp
                                    <span class="inline-block rounded-full px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wider {{ $statusClasses[$order->status] ?? 'bg-stone-100 text-stone-700' }}">
                                        {{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                       class="rounded border border-stone-300 px-3 py-1.5 text-xs text-stone-700 hover:bg-stone-100 transition">
                                        Detail Pesanan &rarr;
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-stone-500 text-xs">
                                    Pelanggan ini belum pernah melakukan pemesanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>

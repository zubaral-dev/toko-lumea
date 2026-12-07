<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan — LUMÉA Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-100 text-stone-800">
<div class="min-h-screen md:flex">

    <!-- SIDEBAR -->
    @include('admin.partials.sidebar', ['active' => 'orders'])

    <!-- KONTEN UTAMA -->
    <main class="min-w-0 flex-1 p-5 md:p-10">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs uppercase tracking-[.25em] text-amber-700">Transaksi Toko</p>
                <h1 class="mt-2 font-serif text-3xl">Kelola Pesanan</h1>
            </div>
        </div>

        @if (session('success'))
            <div class="mt-6 rounded bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <!-- FILTER TABS & SEARCH -->
        <div class="mt-8 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-wrap gap-2 text-xs">
                <a href="{{ route('admin.orders.index') }}"
                   class="rounded-full px-4 py-2 border transition {{ empty($status) || $status === 'all' ? 'bg-stone-900 text-white border-stone-900 font-semibold' : 'bg-white text-stone-600 border-stone-200 hover:bg-stone-50' }}">
                    Semua ({{ $counts['all'] }})
                </a>
                <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}"
                   class="rounded-full px-4 py-2 border transition {{ $status === 'pending' ? 'bg-amber-600 text-white border-amber-600 font-semibold' : 'bg-white text-stone-600 border-stone-200 hover:bg-stone-50' }}">
                    Menunggu Bayar ({{ $counts['pending'] }})
                </a>
                <a href="{{ route('admin.orders.index', ['status' => 'paid']) }}"
                   class="rounded-full px-4 py-2 border transition {{ $status === 'paid' ? 'bg-emerald-600 text-white border-emerald-600 font-semibold' : 'bg-white text-stone-600 border-stone-200 hover:bg-stone-50' }}">
                    Perlu Diproses ({{ $counts['paid'] }})
                </a>
                <a href="{{ route('admin.orders.index', ['status' => 'shipped']) }}"
                   class="rounded-full px-4 py-2 border transition {{ $status === 'shipped' ? 'bg-blue-600 text-white border-blue-600 font-semibold' : 'bg-white text-stone-600 border-stone-200 hover:bg-stone-50' }}">
                    Dikirim ({{ $counts['shipped'] }})
                </a>
                <a href="{{ route('admin.orders.index', ['status' => 'completed']) }}"
                   class="rounded-full px-4 py-2 border transition {{ $status === 'completed' ? 'bg-purple-600 text-white border-purple-600 font-semibold' : 'bg-white text-stone-600 border-stone-200 hover:bg-stone-50' }}">
                    Selesai ({{ $counts['completed'] }})
                </a>
                <a href="{{ route('admin.orders.index', ['status' => 'canceled']) }}"
                   class="rounded-full px-4 py-2 border transition {{ $status === 'canceled' ? 'bg-red-600 text-white border-red-600 font-semibold' : 'bg-white text-stone-600 border-stone-200 hover:bg-stone-50' }}">
                    Batal / Expire ({{ $counts['canceled'] }})
                </a>
            </div>

            <form action="{{ route('admin.orders.index') }}" method="GET" class="flex gap-2">
                @if (!empty($status))
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <input type="text"
                       name="q"
                       value="{{ $search ?? '' }}"
                       placeholder="Cari kode/nama/no. HP..."
                       class="rounded border border-stone-300 bg-white px-3 py-2 text-xs outline-none focus:border-amber-700">
                <button type="submit" class="rounded bg-stone-900 px-4 py-2 text-xs text-white hover:bg-stone-800">
                    Cari
                </button>
            </form>
        </div>

        <!-- TABEL PESANAN -->
        <div class="mt-6 overflow-hidden rounded bg-white shadow-sm border border-stone-200">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase tracking-wider text-stone-500">
                        <tr>
                            <th class="px-5 py-4">Kode Pesanan</th>
                            <th class="px-5 py-4">Pelanggan</th>
                            <th class="px-5 py-4">Item</th>
                            <th class="px-5 py-4">Total</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4">Tanggal</th>
                            <th class="px-5 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($orders as $order)
                            <tr class="hover:bg-stone-50/70 transition">
                                <td class="px-5 py-4 font-mono text-xs font-bold text-stone-900">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-amber-800 hover:underline">
                                        {{ $order->order_code }}
                                    </a>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-medium text-stone-900">{{ $order->customer_name }}</p>
                                    <p class="text-xs text-stone-500">{{ $order->phone }}</p>
                                </td>
                                <td class="px-5 py-4 text-xs text-stone-600">
                                    {{ $order->items->count() }} jenis barang
                                </td>
                                <td class="px-5 py-4 font-semibold text-stone-900">
                                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4">
                                    @php
                                        $badgeClasses = match($order->status) {
                                            'paid' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                            'shipped' => 'bg-blue-100 text-blue-800 border-blue-200',
                                            'completed' => 'bg-purple-100 text-purple-800 border-purple-200',
                                            'canceled', 'expired' => 'bg-red-100 text-red-800 border-red-200',
                                            default => 'bg-amber-100 text-amber-800 border-amber-200',
                                        };
                                        $statusLabel = match($order->status) {
                                            'paid' => 'Lunas (Perlu Dikirim)',
                                            'shipped' => 'Sedang Dikirim',
                                            'completed' => 'Selesai',
                                            'canceled' => 'Dibatalkan',
                                            'expired' => 'Kedaluwarsa',
                                            default => 'Menunggu Bayar',
                                        };
                                    @endphp
                                    <span class="inline-block rounded-full border px-2.5 py-1 text-[11px] font-medium {{ $badgeClasses }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-xs text-stone-500">
                                    {{ $order->created_at->format('d M Y H:i') }}
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                       class="inline-block rounded bg-stone-900 px-3 py-1.5 text-xs text-white hover:bg-amber-800 transition">
                                        Detail →
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-stone-500">
                                    Belum ada pesanan yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($orders->hasPages())
                <div class="border-t border-stone-200 p-4">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </main>
</div>
</body>
</html>

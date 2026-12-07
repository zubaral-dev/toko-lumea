<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pelanggan — LUMÉA Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-100 text-stone-800">
<div class="min-h-screen md:flex">

    <!-- SIDEBAR -->
    @include('admin.partials.sidebar', ['active' => 'customers'])

    <!-- KONTEN UTAMA -->
    <main class="min-w-0 flex-1 p-5 md:p-10">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs uppercase tracking-[.25em] text-amber-700">Data Pengguna</p>
                <h1 class="mt-2 font-serif text-3xl font-bold">Kelola Pelanggan</h1>
                <p class="mt-2 text-sm text-stone-500">
                    Pantau informasi pelanggan terdaftar, total pembelanjaan, dan hubungi mereka via Live Chat.
                </p>
            </div>
        </div>

        <!-- STATS CARDS -->
        <div class="mt-8 grid gap-4 sm:grid-cols-3">
            <div class="rounded bg-white p-6 shadow-sm border border-stone-200">
                <p class="text-xs uppercase tracking-wider text-stone-500">Total Pelanggan</p>
                <p class="mt-2 text-2xl font-bold text-stone-900 font-serif">
                    {{ $stats['total'] }}
                </p>
                <p class="mt-1 text-[11px] text-stone-400">Pengguna terdaftar di toko</p>
            </div>

            <div class="rounded bg-white p-6 shadow-sm border border-stone-200">
                <p class="text-xs uppercase tracking-wider text-stone-500">Pernah Berbelanja</p>
                <p class="mt-2 text-2xl font-bold text-emerald-700 font-serif">
                    {{ $stats['with_orders'] }}
                </p>
                <p class="mt-1 text-[11px] text-stone-400">Pelanggan yang memiliki pesanan</p>
            </div>

            <div class="rounded bg-white p-6 shadow-sm border border-stone-200">
                <p class="text-xs uppercase tracking-wider text-stone-500">Total Transaksi</p>
                <p class="mt-2 text-2xl font-bold text-amber-800 font-serif">
                    Rp{{ number_format($stats['total_revenue'], 0, ',', '.') }}
                </p>
                <p class="mt-1 text-[11px] text-stone-400">Total belanja pesanan sukses</p>
            </div>
        </div>

        <!-- SEARCH BAR & FILTER -->
        <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <form action="{{ route('admin.customers.index') }}" method="GET" class="flex items-center gap-2 max-w-md w-full">
                <div class="relative flex-1">
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Cari nama, email, atau no. hp..."
                           class="w-full rounded border border-stone-300 bg-white py-2.5 pl-9 pr-4 text-xs outline-none focus:border-amber-700">
                    <svg class="w-4 h-4 text-stone-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <button type="submit" class="rounded bg-stone-900 px-4 py-2.5 text-xs font-semibold text-white hover:bg-amber-800 transition">
                    Cari
                </button>
                @if (request('q'))
                    <a href="{{ route('admin.customers.index') }}" class="rounded border border-stone-300 px-3 py-2.5 text-xs text-stone-600 hover:bg-stone-50 transition">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- TABEL PELANGGAN -->
        <div class="mt-6 overflow-hidden rounded bg-white shadow-sm border border-stone-200">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase tracking-wider text-stone-500">
                        <tr>
                            <th class="px-6 py-4">Pelanggan</th>
                            <th class="px-6 py-4">No. Telepon</th>
                            <th class="px-6 py-4 text-center">Jumlah Pesanan</th>
                            <th class="px-6 py-4 text-right">Total Belanja</th>
                            <th class="px-6 py-4 text-center">Terdaftar</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($customers as $customer)
                            <tr class="hover:bg-stone-50/70 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-stone-800 text-amber-300 font-serif font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($customer->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-stone-900">{{ $customer->name }}</p>
                                            <p class="text-xs text-stone-500">{{ $customer->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs text-stone-600 font-mono">
                                    {{ $customer->phone ?? '—' }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block rounded-full bg-stone-100 px-3 py-1 text-xs text-stone-700 font-medium">
                                        {{ $customer->orders_count }} pesanan
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right font-serif font-bold text-stone-900">
                                    Rp{{ number_format($customer->total_spent ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center text-xs text-stone-500">
                                    {{ $customer->created_at->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <!-- Tombol Chat Langsung -->
                                        <a href="{{ route('admin.chat.index', ['user_id' => $customer->id]) }}"
                                           title="Chat dengan {{ $customer->name }}"
                                           class="rounded bg-amber-50 text-amber-800 border border-amber-200 px-3 py-1.5 text-xs font-semibold hover:bg-amber-100 transition flex items-center gap-1.5">
                                            <span>💬</span>
                                            <span>Chat</span>
                                        </a>

                                        <!-- Tombol Detail -->
                                        <a href="{{ route('admin.customers.show', $customer) }}"
                                           class="rounded border border-stone-300 px-3 py-1.5 text-xs text-stone-700 hover:bg-stone-100 transition">
                                            Detail
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-stone-500">
                                    Belum ada data pelanggan yang cocok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($customers->hasPages())
                <div class="p-6 border-t border-stone-100">
                    {{ $customers->links() }}
                </div>
            @endif
        </div>
    </main>
</div>
</body>
</html>

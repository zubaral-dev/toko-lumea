@props(['active' => ''])

<aside class="w-full bg-stone-950 p-6 text-white md:min-h-screen md:w-64 shrink-0 flex flex-col justify-between">
    <div>
        <a href="{{ route('admin.dashboard') }}" class="font-serif text-2xl tracking-[.2em] block">
            LUMÉA<span class="text-amber-400">.</span>
        </a>
        <p class="mt-2 text-xs uppercase tracking-[.2em] text-stone-400">Admin panel</p>
        
        <nav class="mt-10 space-y-2 text-sm">
            <a href="{{ route('admin.dashboard') }}"
               class="block rounded px-4 py-3 transition {{ $active === 'dashboard' ? 'bg-amber-700 font-semibold text-white' : 'hover:bg-stone-800 text-stone-300' }}">
                Dashboard
            </a>
            
            @php
                $pendingOrdersCount = \App\Models\Order::where('status', 'paid')->count();
            @endphp
            <a href="{{ route('admin.orders.index') }}"
               class="flex items-center justify-between rounded px-4 py-3 transition {{ $active === 'orders' ? 'bg-amber-700 font-semibold text-white' : 'hover:bg-stone-800 text-stone-300' }}">
                <span>Kelola Pesanan</span>
                @if ($pendingOrdersCount > 0)
                    <span class="rounded-full bg-amber-400 px-2 py-0.5 text-[10px] font-bold text-stone-950">
                        {{ $pendingOrdersCount }}
                    </span>
                @endif
            </a>

            <a href="{{ route('admin.products.index') }}"
               class="block rounded px-4 py-3 transition {{ $active === 'products' ? 'bg-amber-700 font-semibold text-white' : 'hover:bg-stone-800 text-stone-300' }}">
                Kelola Produk
            </a>

            <a href="{{ route('admin.categories.index') }}"
               class="block rounded px-4 py-3 transition {{ $active === 'categories' ? 'bg-amber-700 font-semibold text-white' : 'hover:bg-stone-800 text-stone-300' }}">
                Kelola Kategori
            </a>

            <a href="{{ route('admin.customers.index') }}"
               class="block rounded px-4 py-3 transition {{ $active === 'customers' ? 'bg-amber-700 font-semibold text-white' : 'hover:bg-stone-800 text-stone-300' }}">
                Kelola Pelanggan
            </a>

            <a href="{{ route('admin.flash-sales.index') }}"
               class="flex items-center justify-between rounded px-4 py-3 transition {{ $active === 'flash-sales' ? 'bg-amber-700 font-semibold text-white' : 'hover:bg-stone-800 text-stone-300' }}">
                <span>Kelola Flash Sale</span>
                <span class="rounded-full bg-amber-500/20 text-amber-300 px-2 py-0.5 text-[10px] font-bold">
                    ⚡ Promo
                </span>
            </a>

            <a href="{{ route('admin.live-shoppings.index') }}"
               class="flex items-center justify-between rounded px-4 py-3 transition {{ $active === 'live-shoppings' ? 'bg-amber-700 font-semibold text-white' : 'hover:bg-stone-800 text-stone-300' }}">
                <span>Kelola Live Shopping</span>
                <span class="rounded-full bg-red-500/20 text-red-400 px-2 py-0.5 text-[10px] font-bold">
                    📹 Live
                </span>
            </a>

            <a href="{{ route('admin.chat.index') }}"
               class="flex items-center justify-between rounded px-4 py-3 transition {{ $active === 'chat' ? 'bg-amber-700 font-semibold text-white' : 'hover:bg-stone-800 text-stone-300' }}">
                <span class="flex items-center gap-2">
                    <span>Live Chat</span>
                </span>
                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/20 text-emerald-400 px-2 py-0.5 text-[10px] font-medium">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    Live
                </span>
            </a>

            <a href="{{ route('home') }}" target="_blank"
               class="block rounded px-4 py-3 hover:bg-stone-800 transition text-stone-400 hover:text-white">
                Lihat Website ↗
            </a>

            <a href="http://localhost/phpmyadmin" target="_blank"
               class="flex items-center justify-between rounded px-4 py-3 hover:bg-stone-800 transition text-stone-400 hover:text-amber-300">
                <span>Database (phpMyAdmin)</span>
                <span class="text-xs font-mono">↗</span>
            </a>
        </nav>
    </div>

    <form action="{{ route('logout') }}" method="POST" class="mt-10 pt-4 border-t border-stone-800">
        @csrf
        <button type="submit" class="w-full rounded border border-stone-700 px-4 py-3 text-left text-sm hover:bg-red-900 transition flex items-center justify-between text-stone-300 hover:text-white">
            <span>Keluar</span>
            <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
        </button>
    </form>
</aside>

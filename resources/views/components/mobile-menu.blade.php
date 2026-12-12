{{-- Mobile menu panel (visible < md). Toggle with #mobile-menu-btn --}}
<div id="mobile-menu" class="hidden md:hidden border-t border-stone-200 bg-[#f6f3ee] px-5 pb-5 pt-3 text-sm">
    <form action="{{ route('search') }}" method="GET" class="mb-4 flex">
        <input type="text" name="q" placeholder="Cari produk…" value="{{ request('q') }}"
               class="min-w-0 flex-1 rounded-l border border-stone-300 bg-white px-3 py-2 text-sm focus:outline-none" />
        <button type="submit" class="rounded-r bg-amber-800 px-4 py-2 text-white hover:bg-amber-900">Cari</button>
    </form>
    <div class="flex flex-col divide-y divide-stone-200 uppercase tracking-[.1em] text-xs">
        <a href="{{ route('home') }}" class="py-3">Beranda</a>
        <a href="{{ route('mix-match.index') }}" class="py-3">Mix &amp; Match</a>
        <a href="{{ route('live-sale.index') }}" class="flex items-center gap-2 py-3 font-semibold text-red-700">
            <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-red-600"></span> Flash Sale &amp; Live
        </a>
        <a href="{{ route('home') }}#kategori" class="py-3">Kategori</a>
        <a href="{{ route('home') }}#tentang" class="py-3">Tentang</a>
        <a href="{{ route('wishlist') }}" class="py-3">Wishlist</a>
        @guest
            <a href="{{ route('login') }}" class="py-3">Login</a>
        @else
            <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}" class="py-3">Profil</a>
        @endguest
    </div>
</div>
<script>
document.getElementById('mobile-menu-btn')?.addEventListener('click', function () {
    document.getElementById('mobile-menu').classList.toggle('hidden');
});
</script>

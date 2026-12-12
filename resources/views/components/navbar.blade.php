<header class="sticky top-0 z-40 border-b border-stone-200 bg-[#f6f3ee]/95 backdrop-blur">
    <nav class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3 sm:gap-5 sm:px-5 sm:py-4">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="font-serif text-xl tracking-[.14em] sm:text-2xl sm:tracking-[.18em]">LUMÉA</a>

        {{-- Nav Links --}}
        <div class="hidden md:flex items-center gap-6 text-[11px] uppercase tracking-[.12em]">
            <a href="{{ route('home') }}"
               class="transition-colors hover:text-amber-800 {{ request()->routeIs('home') ? 'font-semibold text-amber-900 border-b border-amber-800 pb-0.5' : '' }}">
                Beranda
            </a>

            <a href="{{ route('mix-match.index') }}"
               class="transition-colors hover:text-amber-800 {{ request()->routeIs('mix-match.*') ? 'font-semibold text-amber-900 border-b border-amber-800 pb-0.5' : '' }}">
                Mix &amp; Match
            </a>

            <a href="{{ route('live-sale.index') }}"
               class="transition-colors hover:text-amber-800 flex items-center gap-1 {{ request()->routeIs('live-sale.*') ? 'font-semibold text-red-700 border-b border-red-600 pb-0.5' : 'text-red-700 font-semibold' }}">
                <span class="w-1.5 h-1.5 rounded-full bg-red-600 animate-pulse"></span>
                Flash Sale &amp; Live
            </a>

            <a href="{{ route('home') }}#kategori"
               class="transition-colors hover:text-amber-800">
                Kategori
            </a>

            <a href="{{ route('home') }}#tentang"
               class="transition-colors hover:text-amber-800">
                Tentang
            </a>

            {{-- Search --}}
            <form action="{{ route('search') }}" method="GET" class="flex">
                <input type="text" name="q" placeholder="Cari produk…"
                       value="{{ request('q') }}"
                       class="rounded-l border border-stone-300 bg-white px-3 py-1.5 text-xs focus:outline-none w-36" />
                <button type="submit"
                        class="rounded-r bg-amber-800 px-3 py-1.5 text-white text-xs hover:bg-amber-900">
                    Cari
                </button>
            </form>

            {{-- Wishlist --}}
            <a href="{{ route('wishlist') }}"
               class="flex items-center gap-1 hover:text-amber-800 transition-colors {{ request()->routeIs('wishlist') ? 'font-semibold text-amber-900' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
                Wishlist
            </a>
        </div>

        {{-- Cart + Auth --}}
        <div class="flex items-center gap-2 text-xs sm:gap-3">
            <button type="button" onclick="openCart ? openCart() : null"
                    class="flex items-center gap-1 hover:text-amber-800 transition-colors">
                🛒 <span class="hidden sm:inline">Keranjang</span> (<span id="cart-count">0</span>)
            </button>

            @guest
                <a href="{{ route('login') }}"
                   class="hidden sm:inline hover:text-amber-800 transition-colors uppercase tracking-wider">Login</a>
                <a href="{{ route('register') }}"
                   class="bg-stone-900 px-3 py-2 text-white hover:bg-amber-800 transition-colors uppercase tracking-wider sm:px-4">
                    Daftar
                </a>
            @else
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}"
                   class="hidden sm:inline hover:text-amber-800 transition-colors">Profil</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="bg-stone-900 px-3 py-2 text-white hover:bg-amber-800 transition-colors">Keluar</button>
                </form>
            @endguest
            <button type="button" id="mobile-menu-btn" aria-label="Menu" class="ml-1 p-1 md:hidden">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </nav>
    @include('components.mobile-menu')
</header>

{{-- Cart Sidebar Modal (shared across all pages using this navbar) --}}
<div id="cart-modal" class="fixed inset-0 z-50 hidden bg-black/50">
    <div class="ml-auto flex h-full w-full max-w-md flex-col bg-[#f6f3ee] shadow-2xl">

        <div class="flex items-center justify-between border-b border-stone-200 px-6 py-5">
            <h2 class="font-serif text-xl">Keranjang Saya</h2>
            <button type="button" onclick="closeCart()"
                    class="text-2xl text-stone-500 hover:text-stone-900 transition-colors">×</button>
        </div>

        <div id="cart-items" class="flex-1 overflow-y-auto px-6 py-5"></div>

        <div class="border-t border-stone-200 px-6 py-5">
            <div class="flex justify-between font-semibold text-sm">
                <span>Total</span>
                <span id="cart-total">Rp0</span>
            </div>

            @auth
                <button type="button"
                        onclick="window.location.href='{{ route('checkout') }}'"
                        class="mt-4 w-full bg-stone-900 py-3.5 text-xs uppercase tracking-widest text-white hover:bg-amber-800 transition-colors">
                    Lanjut Checkout
                </button>
            @else
                <a href="{{ route('login') }}"
                   class="mt-4 block w-full bg-stone-900 py-3.5 text-center text-xs uppercase tracking-widest text-white hover:bg-amber-800 transition-colors">
                    Login untuk Checkout
                </a>
            @endauth

            <p class="mt-3 text-center text-[10px] text-stone-400">
                Pembayaran aman melalui Midtrans.
            </p>
        </div>
    </div>
</div>

<script>
(function () {
    // Guard: only initialize once (welcome.blade.php may also define these)
    if (window._lumeaCartInit) return;
    window._lumeaCartInit = true;

    const CART_KEY = 'zuhad_cart';
    let cart = [];

    try {
        let saved = localStorage.getItem(CART_KEY);
        if (!saved && localStorage.getItem('lumea_cart')) {
            saved = localStorage.getItem('lumea_cart');
            localStorage.setItem(CART_KEY, saved);
            localStorage.removeItem('lumea_cart');
        }
        cart = JSON.parse(saved || '[]');
        if (!Array.isArray(cart)) cart = [];
    } catch { cart = []; }

    function saveCart() { localStorage.setItem(CART_KEY, JSON.stringify(cart)); renderCart(); }
    function rupiah(n) { return 'Rp' + Number(n).toLocaleString('id-ID'); }
    function escapeHtml(v) {
        return String(v).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'})[c]);
    }

    function updateCartCount() {
        document.querySelectorAll('#cart-count').forEach(el => {
            el.innerText = cart.reduce((t, i) => t + Number(i.qty), 0);
        });
    }

    function renderCart() {
        const container = document.getElementById('cart-items');
        const totalEl   = document.getElementById('cart-total');
        if (!container || !totalEl) return;

        if (cart.length === 0) {
            container.innerHTML = `<div class="py-16 text-center text-sm text-stone-400">Keranjang kamu masih kosong.</div>`;
            totalEl.innerText = rupiah(0); updateCartCount(); return;
        }

        let total = 0;
        container.innerHTML = cart.map((item, i) => {
            const sub = Number(item.price) * Number(item.qty); total += sub;
            return `
                <div class="mb-5 border-b border-stone-200 pb-4">
                    <div class="flex justify-between gap-3">
                        <div>
                            <h3 class="font-serif text-sm">${escapeHtml(item.name)}</h3>
                            <p class="mt-0.5 text-xs text-amber-800">${rupiah(item.price)}</p>
                        </div>
                        <button onclick="removeCartItem(${i})" class="text-xs text-red-500 hover:text-red-700">Hapus</button>
                    </div>
                    <div class="mt-3 flex items-center justify-between">
                        <div class="flex items-center border border-stone-300 bg-white">
                            <button onclick="changeCartItemQty(${i}, -1)" class="px-3 py-1 hover:bg-stone-100">−</button>
                            <span class="px-3 text-sm">${item.qty}</span>
                            <button onclick="changeCartItemQty(${i}, 1)" class="px-3 py-1 hover:bg-stone-100">+</button>
                        </div>
                        <span class="text-sm font-semibold">${rupiah(sub)}</span>
                    </div>
                </div>`;
        }).join('');
        totalEl.innerText = rupiah(total); updateCartCount();
    }

    function changeCartItemQty(index, change) {
        const item = cart[index]; if (!item) return;
        const newQty = Number(item.qty) + change;
        if (newQty < 1) return;
        if (newQty > Number(item.stock)) {
            if (typeof Swal !== 'undefined') Swal.fire({ icon:'warning', title:'Jumlah melebihi stok tersedia.' });
            return;
        }
        item.qty = newQty; saveCart();
    }

    function removeCartItem(index) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Hapus produk ini dari keranjang?', icon:'warning',
                showCancelButton:true, confirmButtonColor:'#d33', cancelButtonColor:'#6b7280',
                confirmButtonText:'Ya, Hapus', cancelButtonText:'Batal'
            }).then(r => { if (r.isConfirmed) { cart.splice(index, 1); saveCart(); } });
        } else {
            cart.splice(index, 1); saveCart();
        }
    }

    function openCart()  { document.getElementById('cart-modal').classList.remove('hidden'); renderCart(); }
    function closeCart() { document.getElementById('cart-modal').classList.add('hidden'); }

    // Expose globally
    window.openCart = openCart;
    window.closeCart = closeCart;
    window.removeCartItem = removeCartItem;
    window.changeCartItemQty = changeCartItemQty;

    // Also expose addProductToCart if not already defined
    if (!window.addProductToCart) {
        window.addProductToCart = function(id, name, price, stock, quantity) {
            const qty = Number(quantity);
            if (!Number.isInteger(qty) || qty < 1) {
                if (typeof Swal !== 'undefined') Swal.fire({ icon:'warning', title:'Jumlah produk tidak valid.' }); return;
            }
            if (stock < 1) {
                if (typeof Swal !== 'undefined') Swal.fire({ icon:'warning', title:'Stok produk habis.' }); return;
            }
            const existing = cart.find(i => String(i.id) === String(id));
            const newQty = (existing ? Number(existing.qty) : 0) + qty;
            if (newQty > stock) {
                if (typeof Swal !== 'undefined') Swal.fire({ icon:'warning', title:'Jumlah melebihi stok yang tersedia.' }); return;
            }
            if (existing) { existing.qty = newQty; }
            else { cart.push({ id: String(id), name: String(name), price: Number(price), qty, stock }); }
            saveCart();
            if (typeof Swal !== 'undefined') Swal.fire({ toast:true, position:'top-end', icon:'success', title:'Produk berhasil ditambahkan ke keranjang!', showConfirmButton:false, timer:2500, timerProgressBar:true });
        };
    }

    document.addEventListener('DOMContentLoaded', function () {
        renderCart();
        const modal = document.getElementById('cart-modal');
        if (modal) modal.addEventListener('click', e => { if (e.target === e.currentTarget) closeCart(); });
    });
})();
</script>

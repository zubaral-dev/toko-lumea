<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>LUMÉA — Perhiasan untuk Momen Abadi</title>
    <!-- Google Fonts: Outfit & Plus Jakarta Sans (Modern Geometric Typography) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .slide { transition: opacity 0.7s ease-in-out; }
    </style>
</head>
<body class="bg-[#f6f3ee] text-[#242321]">

{{-- ===== NAVBAR ===== --}}
<header class="sticky top-0 z-40 border-b border-stone-200 bg-[#f6f3ee]/95 backdrop-blur">
    <nav class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3 sm:gap-5 sm:px-5 sm:py-4">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="font-serif text-xl tracking-[.14em] sm:text-2xl sm:tracking-[.18em]">LUMÉA</a>

        {{-- Nav Links --}}
        <div class="hidden md:flex items-center gap-6 text-[11px] uppercase tracking-[.12em]">
            <a href="{{ route('home') }}" data-nav="beranda" class="hover:text-amber-800 transition-colors font-semibold text-amber-900 border-b border-amber-800 pb-0.5">Beranda</a>
            <a href="{{ route('mix-match.index') }}" class="hover:text-amber-800 transition-colors">Mix & Match</a>
            <a href="{{ route('live-sale.index') }}" class="hover:text-amber-800 transition-colors font-semibold text-red-700 flex items-center gap-1">
                <span class="w-1.5 h-1.5 rounded-full bg-red-600 animate-pulse"></span>
                Flash Sale & Live
            </a>
            <a href="#kategori" data-nav="kategori" class="hover:text-amber-800 transition-colors">Kategori</a>
            <a href="#tentang" data-nav="tentang" class="hover:text-amber-800 transition-colors">Tentang</a>

            {{-- Search --}}
            <form action="{{ route('search') }}" method="GET" class="flex">
                <input type="text" name="q" placeholder="Cari produk…"
                       class="rounded-l border border-stone-300 bg-white px-3 py-1.5 text-xs focus:outline-none w-36" />
                <button type="submit"
                        class="rounded-r bg-amber-800 px-3 py-1.5 text-white text-xs hover:bg-amber-900">
                    Cari
                </button>
            </form>

            {{-- Wishlist --}}
            <a href="{{ route('wishlist') }}"
               class="flex items-center gap-1 hover:text-amber-800 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
                Wishlist
            </a>
        </div>

        {{-- Auth + Cart --}}
        <div class="flex items-center gap-2 text-xs sm:gap-3">
            <button type="button" onclick="openCart()"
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

<main>

    {{-- ===== HERO CAROUSEL ===== --}}
    @php
        $slides = [
            [
                'image'    => 'https://images.unsplash.com/photo-1611652022419-a9419f74343d?w=1400',
                'title'    => 'Sentuhan Anggun untuk Momen Abadi',
                'subtitle' => 'Jelajahi keindahan koleksi eksklusif perhiasan dan aksesoris pilihan yang dirancang cermat.',
                'cta'      => '#produk',
            ],
            [
                'image'    => 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=1400',
                'title'    => 'Glamor yang Tiada Tara',
                'subtitle' => 'Temukan perhiasan yang memancarkan kepercayaan diri pada setiap kesempatan.',
                'cta'      => '#produk',
            ],
            [
                'image'    => 'https://images.unsplash.com/photo-1617038220319-276d3cfab638?w=1400',
                'title'    => 'Keindahan yang Berkelas',
                'subtitle' => 'Setiap detail dirancang untuk menambah sentuhan elegan pada penampilan Anda.',
                'cta'      => '#produk',
            ],
        ];
    @endphp

    <section class="relative w-full overflow-hidden" id="hero-carousel">
        <div class="relative h-[420px] md:h-[520px]">
            @foreach($slides as $index => $slide)
                <div class="slide absolute inset-0 {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}">
                    <img src="{{ $slide['image'] }}" alt="{{ $slide['title'] }}"
                         class="h-full w-full object-cover">
                    <div class="absolute inset-0 bg-black/40 flex flex-col items-center justify-center text-center px-5">
                        <p class="mb-3 text-[10px] uppercase tracking-[.3em] text-amber-300">Koleksi Terbaru</p>
                        <h1 class="max-w-2xl font-serif text-3xl md:text-5xl text-white leading-tight">
                            {{ $slide['title'] }}
                        </h1>
                        <p class="mt-4 max-w-lg text-sm text-white/80">{{ $slide['subtitle'] }}</p>
                        <a href="{{ $slide['cta'] }}"
                           class="mt-7 inline-block border border-white px-8 py-3 text-[10px] uppercase tracking-[.2em] text-white hover:bg-white hover:text-stone-900 transition-colors">
                            Jelajahi Koleksi →
                        </a>
                    </div>
                </div>
            @endforeach

            {{-- Prev/Next --}}
            <button type="button"
                    class="prev absolute left-4 top-1/2 -translate-y-1/2 rounded-full bg-black/40 hover:bg-black/60 p-2.5 text-white transition-colors"
                    aria-label="Previous">&#9664;</button>
            <button type="button"
                    class="next absolute right-4 top-1/2 -translate-y-1/2 rounded-full bg-black/40 hover:bg-black/60 p-2.5 text-white transition-colors"
                    aria-label="Next">&#9654;</button>

            {{-- Dots --}}
            <div class="absolute bottom-5 left-1/2 -translate-x-1/2 flex gap-2">
                @foreach($slides as $i => $s)
                    <button type="button"
                            class="dot h-2.5 w-2.5 rounded-full transition-colors {{ $i === 0 ? 'bg-amber-500' : 'bg-white/60' }}"
                            data-index="{{ $i }}"></button>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== KATEGORI ===== --}}
    @php
        $categoryImages = [
            'Kalung' => 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=600',
            'Cincin' => 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=600',
            'Anting' => 'https://images.unsplash.com/photo-1617038220319-276d3cfab638?w=600',
            'Gelang' => 'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?w=600',
        ];
    @endphp

    <section id="kategori" class="mx-auto max-w-7xl px-5 py-16">
        <div class="mb-10 text-center">
            <p class="text-[10px] uppercase tracking-[.3em] text-amber-800">Jelajahi</p>
            <h2 class="mt-2 font-serif text-3xl uppercase tracking-[.08em]">Kategori Aksesoris</h2>
            <p class="mt-2 text-xs text-stone-500">Temukan koleksi yang melengkapi gaya Anda</p>
        </div>

        <div class="grid grid-cols-2 gap-5 md:grid-cols-4">
            @forelse($categories as $category)
                <a href="#produk" class="group overflow-hidden bg-white shadow-sm hover:shadow-md transition-shadow">
                    <div class="overflow-hidden">
                        <img src="{{ $category->image ? Storage::url($category->image) : ($categoryImages[$category->name] ?? 'https://images.unsplash.com/photo-1611652022419-a9419f74343d?w=600') }}"
                             alt="{{ $category->name }}"
                             class="h-40 w-full object-cover transition duration-500 group-hover:scale-105 md:h-52">
                    </div>
                    <p class="py-3 text-center font-serif text-sm tracking-wide">{{ $category->name }}</p>
                </a>
            @empty
                @foreach($categoryImages as $name => $image)
                    <a href="#produk" class="group overflow-hidden bg-white shadow-sm hover:shadow-md transition-shadow">
                        <div class="overflow-hidden">
                            <img src="{{ $image }}" alt="{{ $name }}"
                                 class="h-40 w-full object-cover transition duration-500 group-hover:scale-105 md:h-52">
                        </div>
                        <p class="py-3 text-center font-serif text-sm tracking-wide">{{ $name }}</p>
                    </a>
                @endforeach
            @endforelse
        </div>
    </section>

    {{-- ===== PRODUK ===== --}}
    <section id="produk" class="mx-auto max-w-7xl px-5 pb-20">
        <div class="mb-10 text-center">
            <p class="text-[10px] uppercase tracking-[.3em] text-amber-800">Pilihan Terbaik</p>
            <h2 class="mt-2 font-serif text-3xl uppercase tracking-[.08em]">Koleksi Paling Dicari</h2>
            <p class="mt-2 text-xs text-stone-500">Pilihan perhiasan favorit dan paling terlaris</p>
        </div>

        <div class="grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-4">
            @forelse($products as $product)
                <article class="group flex flex-col border border-stone-200 bg-[#eeeae3] overflow-hidden hover:shadow-md transition-shadow">

                    {{-- Gambar --}}
                    <div class="overflow-hidden">
                        @if($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}"
                                 alt="{{ $product->name }}"
                                 class="h-48 w-full object-cover transition duration-500 group-hover:scale-105 sm:h-56">
                        @else
                            <img src="https://images.unsplash.com/photo-1611652022419-a9419f74343d?w=600"
                                 alt="{{ $product->name }}"
                                 class="h-48 w-full object-cover transition duration-500 group-hover:scale-105 sm:h-56">
                        @endif
                    </div>

                    <div class="flex flex-col flex-1 p-3">
                        <p class="text-[10px] uppercase tracking-wider text-amber-800">
                            {{ $product->category?->name ?? 'Aksesoris' }}
                        </p>
                        <h3 class="mt-1 font-serif text-base leading-tight">{{ $product->name }}</h3>
                        <p class="mt-1 text-sm font-semibold text-amber-800">
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </p>
                        <p class="mt-0.5 text-[10px] text-stone-400">
                            {{ $product->stock > 0 ? 'Stok: '.$product->stock : 'Stok Habis' }}
                        </p>

                        {{-- Wishlist --}}
                        <form action="{{ route('wishlist.add', $product->id) }}" method="POST" class="mt-2">
                            @csrf
                            <button type="submit"
                                    class="text-rose-500 hover:text-rose-700 transition-colors text-sm"
                                    title="Tambah ke Wishlist">
                                ♡ Simpan ke Wishlist
                            </button>
                        </form>

                        {{-- Qty + Keranjang --}}
                        <div class="mt-auto pt-3">
                            <div class="flex items-center border border-stone-300 bg-white w-fit">
                                <button type="button"
                                        class="px-3 py-1 text-lg leading-none hover:bg-stone-100"
                                        onclick="changeProductQty('qty-{{ $product->id }}', -1)">−</button>
                                <input id="qty-{{ $product->id }}"
                                       type="number" min="1" max="{{ max(1,$product->stock) }}" value="1"
                                       class="w-10 border-0 p-1 text-center text-xs outline-none"
                                       {{ $product->stock < 1 ? 'disabled' : '' }}>
                                <button type="button"
                                        class="px-3 py-1 text-lg leading-none hover:bg-stone-100"
                                        onclick="changeProductQty('qty-{{ $product->id }}', 1)">+</button>
                            </div>

                            <button type="button"
                                    onclick="addProductToCart(
                                        @js((string)$product->id),
                                        @js($product->name),
                                        {{ (float)$product->price }},
                                        {{ (int)$product->stock }},
                                        document.getElementById('qty-{{ $product->id }}').value
                                    )"
                                    class="mt-2 w-full bg-stone-900 py-2.5 text-[9px] uppercase tracking-[.15em] text-white hover:bg-amber-800 transition-colors disabled:bg-stone-400 disabled:cursor-not-allowed"
                                    {{ $product->stock < 1 ? 'disabled' : '' }}>
                                {{ $product->stock > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}
                            </button>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full bg-white p-16 text-center text-sm text-stone-500">
                    Koleksi sedang disiapkan. Produk akan muncul di sini setelah admin menambahkannya.
                </div>
            @endforelse
        </div>
    </section>

    {{-- ===== TENTANG ===== --}}
    <section id="tentang" class="mx-auto mb-20 grid max-w-7xl overflow-hidden bg-[#eae5dd] md:grid-cols-2">
        <div class="flex flex-col justify-center p-8 md:p-14">
            <p class="text-[10px] uppercase tracking-[.3em] text-amber-800">Tentang Kami</p>
            <h2 class="mt-3 font-serif text-3xl uppercase leading-tight">
                Dibuat dengan<br>Kesempurnaan
            </h2>
            <p class="mt-5 text-sm leading-7 text-stone-600">
                Setiap potong perhiasan LUMÉA dipilih dengan teliti untuk menemani momen berharga
                dan menyempurnakan penampilan Anda. Kami percaya bahwa keindahan sejati terletak
                pada detail yang tak terlihat.
            </p>
            <a href="#kategori"
               class="mt-7 w-fit bg-stone-900 px-7 py-3 text-[10px] uppercase tracking-widest text-white hover:bg-amber-800 transition-colors">
                Lihat Kategori →
            </a>
        </div>
        <img src="https://images.unsplash.com/photo-1617038220319-276d3cfab638?w=1200&q=85"
             alt="Detail perhiasan"
             class="h-72 w-full object-cover md:h-full">
    </section>

</main>

{{-- ===== FOOTER ===== --}}
@include('components.ecommerce-footer')

{{-- ===== CART MODAL ===== --}}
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

{{-- ===== JAVASCRIPT ===== --}}
<script>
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
        document.getElementById('cart-count').innerText = cart.reduce((t,i) => t + Number(i.qty), 0);
    }

    function changeProductQty(id, change) {
        const el = document.getElementById(id);
        if (!el || el.disabled) return;
        el.value = Math.max(1, Math.min(Number(el.value) + change, Number(el.max)));
    }

    function addProductToCart(id, name, price, stock, quantity) {
        const qty = Number(quantity);
        if (!Number.isInteger(qty) || qty < 1) {
            Swal.fire({ icon:'warning', title:'Jumlah produk tidak valid.' }); return;
        }
        if (stock < 1) {
            Swal.fire({ icon:'warning', title:'Stok produk habis.' }); return;
        }
        const existing = cart.find(i => String(i.id) === String(id));
        const newQty = (existing ? Number(existing.qty) : 0) + qty;
        if (newQty > stock) {
            Swal.fire({ icon:'warning', title:'Jumlah melebihi stok yang tersedia.' }); return;
        }
        if (existing) { existing.qty = newQty; }
        else { cart.push({ id: String(id), name: String(name), price: Number(price), qty, stock }); }
        saveCart();
        Swal.fire({ toast:true, position:'top-end', icon:'success', title:'Produk berhasil ditambahkan ke keranjang!', showConfirmButton:false, timer:2500, timerProgressBar:true });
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
            Swal.fire({ icon:'warning', title:'Jumlah melebihi stok tersedia.' }); return;
        }
        item.qty = newQty; saveCart();
    }

    function removeCartItem(index) {
        Swal.fire({
            title: 'Hapus produk ini dari keranjang?', icon:'warning',
            showCancelButton:true, confirmButtonColor:'#d33', cancelButtonColor:'#6b7280',
            confirmButtonText:'Ya, Hapus', cancelButtonText:'Batal'
        }).then(r => { if (r.isConfirmed) { cart.splice(index, 1); saveCart(); } });
    }

    function openCart()  { document.getElementById('cart-modal').classList.remove('hidden'); renderCart(); }
    function closeCart() { document.getElementById('cart-modal').classList.add('hidden'); }

    function checkoutCart() {
        if (cart.length === 0) {
            Swal.fire({ toast:true, position:'top-end', icon:'info', title:'Keranjang masih kosong!', showConfirmButton:false, timer:3000, timerProgressBar:true });
            return;
        }
        @guest
            Swal.fire({ icon:'info', title:'Login Diperlukan', text:'Silakan login terlebih dahulu untuk checkout.', confirmButtonColor:'#1c1917' })
                .then(() => { window.location.href = "{{ route('login') }}"; });
            return;
        @endguest
        window.location.href = "{{ route('checkout') }}";
    }

    window.openCart = openCart; window.closeCart = closeCart; window.checkoutCart = checkoutCart;
    window.addProductToCart = addProductToCart; window.changeProductQty = changeProductQty;
    window.removeCartItem = removeCartItem; window.changeCartItemQty = changeCartItemQty;

    document.addEventListener('DOMContentLoaded', renderCart);
    document.getElementById('cart-modal').addEventListener('click', e => { if (e.target === e.currentTarget) closeCart(); });

    // ===== Flash messages via SweetAlert2 =====
    document.addEventListener('DOMContentLoaded', function() {
        @if(session('success'))
            Swal.fire({ toast:true, position:'top-end', icon:'success', title:@json(session('success')), showConfirmButton:false, timer:3000, timerProgressBar:true });
        @endif
        @if(session('info'))
            Swal.fire({ toast:true, position:'top-end', icon:'info', title:@json(session('info')), showConfirmButton:false, timer:3000, timerProgressBar:true });
        @endif
        @if(session('error'))
            Swal.fire({ toast:true, position:'top-end', icon:'error', title:@json(session('error')), showConfirmButton:false, timer:3000, timerProgressBar:true });
        @endif
    });

    // ===== Hero Carousel =====
    document.addEventListener('DOMContentLoaded', function () {
        const slides = document.querySelectorAll('#hero-carousel .slide');
        const dots   = document.querySelectorAll('#hero-carousel .dot');
        let current  = 0, timer;

        function goTo(n) {
            slides[current].classList.remove('opacity-100'); slides[current].classList.add('opacity-0');
            dots[current].classList.remove('bg-amber-500'); dots[current].classList.add('bg-white/60');
            current = (n + slides.length) % slides.length;
            slides[current].classList.add('opacity-100'); slides[current].classList.remove('opacity-0');
            dots[current].classList.add('bg-amber-500'); dots[current].classList.remove('bg-white/60');
        }

        function next() { goTo(current + 1); }
        function startTimer() { timer = setInterval(next, 5000); }
        function resetTimer() { clearInterval(timer); startTimer(); }

        document.querySelector('#hero-carousel .next').addEventListener('click', () => { goTo(current + 1); resetTimer(); });
        document.querySelector('#hero-carousel .prev').addEventListener('click', () => { goTo(current - 1); resetTimer(); });
        dots.forEach((d, i) => d.addEventListener('click', () => { goTo(i); resetTimer(); }));
        startTimer();
    });

    // ===== Active Navbar Underline (Beranda / Kategori / Tentang) =====
    document.addEventListener('DOMContentLoaded', function () {
        const navLinks = document.querySelectorAll('header nav a[data-nav]');
        const activeClasses = ['font-semibold', 'text-amber-900', 'border-b', 'border-amber-800', 'pb-0.5'];
        let clickLockUntil = 0;

        function setActiveNav(key) {
            navLinks.forEach(link => {
                if (link.dataset.nav === key) {
                    link.classList.add(...activeClasses);
                } else {
                    link.classList.remove(...activeClasses);
                }
            });
        }

        function syncNavFromHash() {
            const hash = window.location.hash;
            if (hash === '#kategori') setActiveNav('kategori');
            else if (hash === '#tentang') setActiveNav('tentang');
            else setActiveNav('beranda');
        }

        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                clickLockUntil = Date.now() + 800;
                setActiveNav(link.dataset.nav);
            });
        });

        window.addEventListener('hashchange', syncNavFromHash);

        window.addEventListener('scroll', () => {
            if (Date.now() < clickLockUntil) return;
            const kategoriEl = document.getElementById('kategori');
            const produkEl = document.getElementById('produk');
            const tentangEl = document.getElementById('tentang');
            const y = window.scrollY + 140;

            if (tentangEl && y >= tentangEl.offsetTop) {
                setActiveNav('tentang');
            } else if (kategoriEl && produkEl && y >= kategoriEl.offsetTop && y < produkEl.offsetTop) {
                setActiveNav('kategori');
            } else {
                setActiveNav('beranda');
            }
        }, { passive: true });

        syncNavFromHash();
    });
</script>

</body>
</html>

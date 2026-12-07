@extends('layouts.app')

@section('content')

@include('components.navbar')

<!-- HERO SECTION: FLASH SALE & LIVE SHOPPING -->
<section class="bg-gradient-to-b from-[#1c1917] to-[#292524] py-14 text-white border-b border-amber-900/40 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#d97706_1px,transparent_1px)] [background-size:16px_16px]"></div>
    
    <div class="max-w-7xl mx-auto px-5 text-center relative z-10">
        <span class="inline-flex items-center gap-2 rounded-full bg-amber-500/20 text-amber-300 border border-amber-500/30 px-3.5 py-1 text-xs font-semibold uppercase tracking-widest mb-4">
            <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
            Special Event & Limited Deals
        </span>
        
        <h1 class="font-serif text-3xl md:text-5xl font-bold tracking-tight text-white mb-3">
            Live Shopping & Flash Sale
        </h1>
        
        <p class="text-xs md:text-sm text-stone-300 max-w-2xl mx-auto leading-relaxed mb-8">
            Dapatkan diskon eksklusif perhiasan mewah LUMÉA dengan penawaran berbatas waktu, serta saksikan siaran langsung kurasi produk terbaik bersama host kami.
        </p>

        <!-- MASTER COUNTDOWN TIMER -->
        @if ($countdownTarget)
            <div class="inline-block bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/20 shadow-2xl">
                <p class="text-[11px] uppercase tracking-[.25em] text-amber-300 font-semibold mb-3">
                    ⚡ Flash Sale Berakhir Dalam
                </p>
                <div class="flex items-center justify-center gap-3 md:gap-5 font-mono" id="master-countdown" data-target="{{ $countdownTarget }}">
                    <div class="text-center">
                        <span id="cd-days" class="block text-2xl md:text-4xl font-bold text-white bg-stone-900/80 rounded-xl px-3 py-2 border border-white/10">00</span>
                        <span class="text-[10px] uppercase text-stone-400 mt-1 block tracking-wider">Hari</span>
                    </div>
                    <span class="text-xl md:text-2xl text-amber-400 font-bold -mt-4">:</span>
                    <div class="text-center">
                        <span id="cd-hours" class="block text-2xl md:text-4xl font-bold text-white bg-stone-900/80 rounded-xl px-3 py-2 border border-white/10">00</span>
                        <span class="text-[10px] uppercase text-stone-400 mt-1 block tracking-wider">Jam</span>
                    </div>
                    <span class="text-xl md:text-2xl text-amber-400 font-bold -mt-4">:</span>
                    <div class="text-center">
                        <span id="cd-minutes" class="block text-2xl md:text-4xl font-bold text-white bg-stone-900/80 rounded-xl px-3 py-2 border border-white/10">00</span>
                        <span class="text-[10px] uppercase text-stone-400 mt-1 block tracking-wider">Menit</span>
                    </div>
                    <span class="text-xl md:text-2xl text-amber-400 font-bold -mt-4">:</span>
                    <div class="text-center">
                        <span id="cd-seconds" class="block text-2xl md:text-4xl font-bold text-amber-400 bg-stone-900/80 rounded-xl px-3 py-2 border border-amber-500/30">00</span>
                        <span class="text-[10px] uppercase text-stone-400 mt-1 block tracking-wider">Detik</span>
                    </div>
                </div>
            </div>
        @else
            <div class="inline-block bg-white/10 backdrop-blur-md rounded-2xl px-6 py-3 border border-white/10 text-xs text-stone-300">
                Nantikan penawaran Flash Sale berikutnya dalam waktu dekat!
            </div>
        @endif
    </div>
</section>

<!-- NAVIGATION TABS ANCHOR -->
<div class="bg-white border-b border-stone-200 sticky top-0 z-30 shadow-xs">
    <div class="max-w-7xl mx-auto px-5 flex items-center justify-center gap-8 py-3 text-xs uppercase tracking-wider font-semibold">
        <a href="#flash-sale-section" class="text-amber-800 hover:text-amber-900 flex items-center gap-1.5 transition">
            <span>⚡</span>
            <span>Flash Sale Terbatas</span>
        </a>
        <span class="text-stone-300">&bull;</span>
        <a href="#live-shopping-section" class="text-stone-600 hover:text-amber-800 flex items-center gap-1.5 transition">
            <span>📹</span>
            <span>Jadwal Live Shopping</span>
        </a>
    </div>
</div>

<div class="max-w-7xl mx-auto px-5 py-12 space-y-16">

    <!-- ========================================== -->
    <!-- BAGIAN 1: FLASH SALE DEALS -->
    <!-- ========================================== -->
    <section id="flash-sale-section" class="scroll-mt-16">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4 pb-4 border-b border-stone-200">
            <div>
                <p class="text-[11px] uppercase tracking-[.25em] text-amber-800 font-semibold">Limited Time Offer</p>
                <h2 class="font-serif text-2xl md:text-4xl font-bold text-stone-900 mt-1">
                    ⚡ Produk Flash Sale Sedang Berlangsung
                </h2>
            </div>
            <p class="text-xs text-stone-500 max-w-sm">
                Harga promo divalidasi otomatis saat checkout. Kuota promo terbatas sesuai stok yang dialokasikan.
            </p>
        </div>

        @if ($activeFlashSales->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach ($activeFlashSales as $sale)
                    @php
                        $prod = $sale->product;
                        $remaining = $sale->stock_remaining;
                        $soldPercent = $sale->sold_percentage;
                    @endphp
                    <div class="group bg-white rounded-2xl p-4 shadow-sm border border-stone-200 hover:shadow-xl hover:border-amber-700/50 transition duration-300 flex flex-col justify-between">
                        <div>
                            <!-- Gambar & Diskon Badge -->
                            <div class="relative overflow-hidden rounded-xl bg-stone-100 aspect-square mb-3.5 flex items-center justify-center">
                                @if ($prod->image)
                                    <img src="{{ asset('storage/' . $prod->image) }}"
                                         alt="{{ $prod->name }}"
                                         class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                @else
                                    <div class="w-14 h-14 rounded-full bg-stone-200/80 flex items-center justify-center font-serif text-stone-400 text-xl">
                                        L
                                    </div>
                                @endif

                                <!-- Badge Diskon -->
                                <span class="absolute top-2.5 left-2.5 rounded-full bg-red-600 text-white font-bold px-2.5 py-1 text-xs shadow-md">
                                    -{{ round($sale->discount_percentage) }}%
                                </span>

                                <!-- Badge Flash Sale -->
                                <span class="absolute top-2.5 right-2.5 rounded-full bg-stone-900/80 backdrop-blur-xs text-amber-300 font-mono font-bold px-2 py-0.5 text-[10px]">
                                    ⚡ FLASH DEAL
                                </span>
                            </div>

                            <!-- Detail Produk -->
                            <p class="text-[10px] uppercase tracking-wider text-amber-800 font-semibold mb-1">
                                {{ $prod->category?->name ?? 'Aksesoris' }}
                            </p>
                            <h3 class="font-serif text-sm font-bold text-stone-900 line-clamp-1 mb-2">
                                {{ $prod->name }}
                            </h3>

                            <!-- Harga Normal vs Harga Promo -->
                            <div class="flex items-baseline gap-2 mb-3">
                                <span class="font-serif font-bold text-lg text-amber-800">
                                    Rp{{ number_format($sale->discounted_price, 0, ',', '.') }}
                                </span>
                                <span class="text-xs text-stone-400 line-through font-mono">
                                    Rp{{ number_format($prod->price, 0, ',', '.') }}
                                </span>
                            </div>

                            <!-- Indikator Stok Tersisa -->
                            <div class="mb-4 bg-stone-50 p-2.5 rounded-xl border border-stone-100">
                                <div class="flex justify-between items-center text-[11px] mb-1.5">
                                    <span class="text-stone-500">Stok Promo Tersisa:</span>
                                    <span class="font-bold text-stone-900">{{ $remaining }} pcs</span>
                                </div>
                                <div class="w-full bg-stone-200 rounded-full h-2 overflow-hidden">
                                    <div class="bg-gradient-to-r from-amber-600 to-amber-800 h-2 rounded-full transition-all duration-500" style="width: {{ $soldPercent }}%"></div>
                                </div>
                                <p class="text-[10px] text-stone-400 text-right mt-1">Terjual {{ $soldPercent }}%</p>
                            </div>
                        </div>

                        <!-- Tombol Aksi Beli Sekarang -->
                        <div class="space-y-2">
                            <button type="button"
                                    onclick="buyNowFlashSale({{ $prod->id }}, '{{ addslashes($prod->name) }}', {{ $sale->discounted_price }}, {{ $remaining }})"
                                    class="w-full rounded-xl bg-amber-800 py-3 text-xs font-semibold uppercase tracking-wider text-white hover:bg-amber-900 transition flex items-center justify-center gap-1.5 shadow-sm">
                                <span>⚡</span>
                                <span>Beli Sekarang</span>
                            </button>

                            <button type="button"
                                    onclick="addToCartFlashSale({{ $prod->id }}, '{{ addslashes($prod->name) }}', {{ $sale->discounted_price }}, {{ $remaining }})"
                                    class="w-full rounded-xl border border-stone-300 bg-white py-2 text-xs font-semibold text-stone-700 hover:bg-stone-50 transition">
                                + Tambah ke Keranjang
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-2xl p-12 text-center border border-stone-200 shadow-sm">
                <div class="w-16 h-16 rounded-full bg-amber-50 text-amber-700 flex items-center justify-center text-3xl mx-auto mb-3">
                    ⚡
                </div>
                <h3 class="font-serif text-lg font-bold text-stone-800">Saat Ini Belum Ada Flash Sale Aktif</h3>
                <p class="text-xs text-stone-500 max-w-md mx-auto mt-1 mb-5 leading-relaxed">
                    Semua penawaran kilat periode ini telah berakhir atau stok promo telah habis terjual. Pantau jadwal Flash Sale berikutnya di bawah ini.
                </p>
                <a href="{{ route('home') }}#produk" class="inline-block rounded-xl bg-stone-900 px-6 py-2.5 text-xs font-semibold uppercase tracking-wider text-white hover:bg-amber-800 transition">
                    Jelajahi Katalog Lengkap
                </a>
            </div>
        @endif

        <!-- SNEAK PEEK: FLASH SALE AKAN DATANG -->
        @if ($upcomingFlashSales->isNotEmpty())
            <div class="mt-12 bg-[#fdfcf9] rounded-2xl p-6 border border-stone-200">
                <h3 class="font-serif text-sm font-bold uppercase tracking-wider text-stone-700 mb-4 flex items-center gap-2">
                    <span>⏳</span>
                    <span>Segera Hadir: Flash Sale Berikutnya</span>
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach ($upcomingFlashSales as $up)
                        <div class="bg-white p-3.5 rounded-xl border border-stone-200 flex items-center gap-3">
                            <div class="w-14 h-14 rounded-lg bg-stone-100 overflow-hidden shrink-0 flex items-center justify-center">
                                @if ($up->product->image)
                                    <img src="{{ asset('storage/' . $up->product->image) }}" alt="{{ $up->product->name }}" class="h-full w-full object-cover">
                                @else
                                    <span class="font-serif text-stone-400 font-bold">L</span>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <span class="rounded bg-amber-100 text-amber-800 px-1.5 py-0.5 text-[10px] font-bold">
                                    Diskon {{ round($up->discount_percentage) }}%
                                </span>
                                <h4 class="font-serif text-xs font-bold text-stone-900 truncate mt-1">{{ $up->product->name }}</h4>
                                <p class="text-[11px] text-stone-500 mt-0.5">Mulai: {{ $up->start_time->format('d M, H:i') }} WIB</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </section>

    <!-- ========================================== -->
    <!-- BAGIAN 2: LIVE SHOPPING JADWAL & STREAMING -->
    <!-- ========================================== -->
    <section id="live-shopping-section" class="scroll-mt-16">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4 pb-4 border-b border-stone-200">
            <div>
                <p class="text-[11px] uppercase tracking-[.25em] text-red-700 font-semibold flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-red-600 animate-ping"></span>
                    Interactive Experience
                </p>
                <h2 class="font-serif text-2xl md:text-4xl font-bold text-stone-900 mt-1">
                    📹 Jadwal & Siaran Live Shopping
                </h2>
            </div>
            <p class="text-xs text-stone-500 max-w-sm">
                Tonton siaran langsung kurasi produk, review pemakaian, dan dapatkan promo kejutan khusus pemirsa live stream.
            </p>
        </div>

        <!-- SIARAN YANG SEDANG LIVE SEKARANG -->
        @if ($ongoingLives->isNotEmpty())
            <div class="mb-10">
                <h3 class="font-serif text-base font-bold text-stone-900 mb-4 flex items-center gap-2">
                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-red-600 animate-pulse"></span>
                    <span>Sedang Berlangsung Saat Ini (LIVE NOW)</span>
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($ongoingLives as $live)
                        <div class="bg-white rounded-2xl overflow-hidden shadow-lg border-2 border-red-500/40 flex flex-col justify-between">
                            <!-- Thumbnail / Video Preview -->
                            <div class="relative aspect-video bg-stone-950 flex items-center justify-center overflow-hidden group">
                                @if ($live->thumbnail)
                                    <img src="{{ asset('storage/' . $live->thumbnail) }}" alt="{{ $live->title }}" class="w-full h-full object-cover">
                                @else
                                    <div class="text-center p-6 text-white">
                                        <div class="w-16 h-16 rounded-full bg-red-600/80 flex items-center justify-center text-2xl mx-auto mb-2 animate-bounce">
                                            ▶
                                        </div>
                                        <p class="font-serif text-sm">LUMÉA Live Streaming</p>
                                    </div>
                                @endif

                                <div class="absolute top-3 left-3 flex items-center gap-2">
                                    <span class="rounded-full bg-red-600 text-white px-3 py-1 text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 shadow-md">
                                        <span class="w-2 h-2 rounded-full bg-white animate-ping"></span>
                                        LIVE SEKARANG
                                    </span>
                                </div>

                                <div class="absolute bottom-3 right-3 bg-black/70 backdrop-blur-xs text-white text-[11px] px-2.5 py-1 rounded-md font-mono">
                                    Host: {{ $live->host_name }}
                                </div>
                            </div>

                            <!-- Info Siaran -->
                            <div class="p-6">
                                <h4 class="font-serif text-lg font-bold text-stone-900 mb-2 leading-snug">
                                    {{ $live->title }}
                                </h4>
                                @if ($live->description)
                                    <p class="text-xs text-stone-600 leading-relaxed mb-4 line-clamp-2">
                                        {{ $live->description }}
                                    </p>
                                @endif

                                <div class="flex items-center justify-between pt-4 border-t border-stone-100">
                                    <span class="text-xs text-stone-500 flex items-center gap-1">
                                        <span>📅</span>
                                        <span>{{ $live->schedule_time->format('d M Y, H:i') }} WIB</span>
                                    </span>

                                    <button type="button"
                                            onclick="openLiveModal('{{ addslashes($live->title) }}', '{{ $live->embed_url }}', '{{ $live->stream_url }}')"
                                            class="rounded-xl bg-red-600 px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-white hover:bg-red-700 transition flex items-center gap-2 shadow-md">
                                        <span>▶</span>
                                        <span>Tonton Live Sekarang</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- JADWAL LIVE AKAN DATANG & ARSIP -->
        <div>
            <h3 class="font-serif text-base font-bold text-stone-900 mb-4">
                Jadwal Live Mendatang & Siaran Sebelumnya
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @forelse ($upcomingLives->concat($endedLives) as $item)
                    @php
                        $isUpcoming = $item->status === 'upcoming';
                    @endphp
                    <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-stone-200 flex flex-col justify-between hover:shadow-md transition">
                        <div>
                            <!-- Poster -->
                            <div class="relative aspect-video bg-stone-900 flex items-center justify-center overflow-hidden">
                                @if ($item->thumbnail)
                                    <img src="{{ asset('storage/' . $item->thumbnail) }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                                @else
                                    <div class="text-center p-4 text-stone-400">
                                        <span class="text-3xl">📹</span>
                                        <p class="font-serif text-xs mt-1">LUMÉA Live</p>
                                    </div>
                                @endif

                                <span class="absolute top-2.5 left-2.5 rounded-full {{ $isUpcoming ? 'bg-amber-600 text-white' : 'bg-stone-800 text-stone-300' }} px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-wider">
                                    {{ $isUpcoming ? 'Akan Datang' : 'Selesai' }}
                                </span>
                            </div>

                            <!-- Info -->
                            <div class="p-5">
                                <span class="text-[11px] text-amber-800 font-medium block mb-1">Host: {{ $item->host_name }}</span>
                                <h4 class="font-serif text-sm font-bold text-stone-900 line-clamp-2 mb-2">
                                    {{ $item->title }}
                                </h4>
                                @if ($item->description)
                                    <p class="text-[11px] text-stone-500 line-clamp-2 mb-3">
                                        {{ $item->description }}
                                    </p>
                                @endif
                                <p class="text-xs text-stone-600 flex items-center gap-1 font-mono">
                                    <span>🗓️</span>
                                    <span>{{ $item->schedule_time->format('d M Y, H:i') }} WIB</span>
                                </p>
                            </div>
                        </div>

                        <!-- Tombol Tonton -->
                        <div class="p-5 pt-0">
                            <button type="button"
                                    onclick="openLiveModal('{{ addslashes($item->title) }}', '{{ $item->embed_url }}', '{{ $item->stream_url }}')"
                                    class="w-full rounded-xl border border-stone-300 bg-stone-50 py-2.5 text-xs font-semibold text-stone-700 hover:bg-stone-900 hover:text-white transition flex items-center justify-center gap-1.5">
                                <span>📺</span>
                                <span>{{ $isUpcoming ? 'Pengingat / Buka Link' : 'Tonton Rekaman' }}</span>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center text-stone-400 bg-white rounded-2xl border border-stone-200">
                        <p class="font-serif text-sm">Belum ada jadwal Live Shopping lainnya.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

</div>

<!-- MODAL VIDEO PLAYER STREAMING -->
<div id="liveStreamModal" class="fixed inset-0 z-50 hidden bg-black/80 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-stone-900 text-white rounded-2xl max-w-3xl w-full overflow-hidden shadow-2xl border border-stone-700">
        <div class="p-4 bg-stone-950 flex items-center justify-between border-b border-stone-800">
            <h3 id="modalLiveTitle" class="font-serif text-sm md:text-base font-bold text-white truncate pr-4"></h3>
            <button type="button"
                    onclick="closeLiveModal()"
                    class="text-stone-400 hover:text-white text-2xl leading-none p-1">
                &times;
            </button>
        </div>

        <div class="aspect-video bg-black relative">
            <iframe id="liveIframe"
                    src=""
                    title="Live Stream Player"
                    class="w-full h-full border-0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen></iframe>
        </div>

        <div class="p-4 bg-stone-950 flex items-center justify-between text-xs text-stone-400">
            <span>Siaran streaming eksternal terintegrasi</span>
            <a id="externalStreamLink"
               href="#"
               target="_blank"
               class="text-amber-400 hover:underline flex items-center gap-1 font-semibold">
                <span>Buka di Aplikasi / YouTube ↗</span>
            </a>
        </div>
    </div>
</div>

<script>
    const CART_KEY = 'zuhad_cart';

    // Beli Sekarang Flash Sale (Langsung checkout)
    function buyNowFlashSale(id, name, price, stock) {
        addToCartFlashSale(id, name, price, stock);
        window.location.href = "{{ route('checkout') }}";
    }

    // Tambah Produk Flash Sale ke Keranjang LUMÉA yang sudah ada
    function addToCartFlashSale(id, name, price, stock) {
        let cart = [];
        try {
            cart = JSON.parse(localStorage.getItem(CART_KEY) || '[]');
            if (!Array.isArray(cart)) cart = [];
        } catch {
            cart = [];
        }

        const existing = cart.find(i => String(i.id) === String(id));
        if (existing) {
            existing.qty = Number(existing.qty) + 1;
            existing.price = Number(price); // Terapkan harga promo flash sale
        } else {
            cart.push({
                id: String(id),
                name: String(name),
                price: Number(price),
                qty: 1,
                stock: Number(stock)
            });
        }

        localStorage.setItem(CART_KEY, JSON.stringify(cart));

        // Update count badge di navbar
        const countEl = document.getElementById('cart-count');
        if (countEl) {
            countEl.innerText = cart.reduce((t, i) => t + Number(i.qty), 0);
        }

        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: `⚡ ${name} (Harga Flash Sale) berhasil ditambahkan ke keranjang!`,
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true
        });
    }

    // Master Countdown Timer
    document.addEventListener('DOMContentLoaded', function () {
        const cdContainer = document.getElementById('master-countdown');
        if (!cdContainer) return;

        const targetTime = new Date(cdContainer.dataset.target).getTime();

        const updateCountdown = () => {
            const now = new Date().getTime();
            const distance = targetTime - now;

            if (distance <= 0) {
                document.getElementById('cd-days').innerText = '00';
                document.getElementById('cd-hours').innerText = '00';
                document.getElementById('cd-minutes').innerText = '00';
                document.getElementById('cd-seconds').innerText = '00';

                // Tampilkan info promo selesai
                const info = document.createElement('div');
                info.className = 'text-center mt-3 text-red-400 font-bold text-xs';
                info.innerText = 'Waktu Flash Sale periode ini telah berakhir!';
                if (!document.getElementById('fs-ended-notice')) {
                    info.id = 'fs-ended-notice';
                    cdContainer.parentElement.appendChild(info);
                }
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById('cd-days').innerText = String(days).padStart(2, '0');
            document.getElementById('cd-hours').innerText = String(hours).padStart(2, '0');
            document.getElementById('cd-minutes').innerText = String(minutes).padStart(2, '0');
            document.getElementById('cd-seconds').innerText = String(seconds).padStart(2, '0');
        };

        updateCountdown();
        setInterval(updateCountdown, 1000);
    });

    // Modal Live Streaming Player
    function openLiveModal(title, embedUrl, streamUrl) {
        document.getElementById('modalLiveTitle').innerText = title;
        document.getElementById('liveIframe').src = embedUrl || streamUrl;
        document.getElementById('externalStreamLink').href = streamUrl;
        document.getElementById('liveStreamModal').classList.remove('hidden');
    }

    function closeLiveModal() {
        document.getElementById('liveIframe').src = '';
        document.getElementById('liveStreamModal').classList.add('hidden');
    }

    document.getElementById('liveStreamModal')?.addEventListener('click', function (e) {
        if (e.target === this) closeLiveModal();
    });
</script>

@endsection

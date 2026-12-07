@extends('layouts.app')

@section('content')

@include('components.navbar')

<!-- HERO SECTION -->
<section class="bg-gradient-to-b from-[#f2ece4] to-[#f6f3ee] py-12 border-b border-stone-200/60">
    <div class="max-w-7xl mx-auto px-5 text-center">
        <p class="text-[11px] uppercase tracking-[.3em] text-amber-800 font-semibold mb-2">Exclusive Studio</p>
        <h1 class="font-serif text-3xl md:text-5xl tracking-tight text-stone-900">
            Mix &amp; Match Accessories
        </h1>
        <p class="mt-3 text-xs md:text-sm text-stone-600 max-w-xl mx-auto leading-relaxed">
            Kreasikan perpaduan perhiasan impian Anda. Pilih cincin, kalung, anting, dan gelang untuk melihat harmoni kilau kemewahan LUMÉA secara langsung.
        </p>
        <button type="button" onclick="openARStudio()"
                class="mt-6 inline-flex items-center gap-2 bg-stone-900 hover:bg-amber-800 transition-colors text-white px-6 py-3 text-xs uppercase tracking-widest font-semibold rounded-xl shadow-lg">
            <span>📷</span>
            <span>Virtual Try-On (AR)</span>
            <span class="bg-amber-500 text-stone-900 text-[9px] font-bold px-1.5 py-0.5 rounded-full">AI</span>
        </button>
    </div>
</section>

<!-- AR MODAL — Gunakan style display:none/flex bukan class hidden/flex agar tidak bentrok Tailwind -->
<div id="ar-modal" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(0,0,0,0.92); align-items:center; justify-content:center; padding:1rem;">
    <div style="background:#0c0a09; border-radius:1rem; width:100%; max-width:960px; border:1px solid #292524; box-shadow:0 25px 60px rgba(0,0,0,0.8); overflow:hidden; display:flex; flex-direction:column; max-height:95vh;">

        <!-- Header -->
        <div style="display:flex; align-items:center; justify-content:space-between; padding:1rem 1.5rem; border-bottom:1px solid #292524; flex-shrink:0;">
            <div style="display:flex; align-items:center; gap:0.75rem;">
                <span style="font-size:1.25rem;">📷</span>
                <div>
                    <h2 style="font-family:Georgia,serif; font-size:0.9rem; font-weight:700; color:#fff; margin:0;">Virtual Try-On Studio</h2>
                    <p style="font-size:0.65rem; color:#78716c; margin:0;">Cobalah aksesoris LUMÉA secara langsung via kamera</p>
                </div>
                <span style="background:#f59e0b; color:#1c1917; font-size:0.6rem; font-weight:700; padding:2px 8px; border-radius:999px; text-transform:uppercase;">AI</span>
            </div>
            <button onclick="closeARStudio()" style="background:none; border:none; color:#78716c; font-size:1.75rem; cursor:pointer; line-height:1; padding:0 4px;" title="Tutup">×</button>
        </div>

        <!-- Body: 2 kolom -->
        <div style="display:flex; flex:1; overflow:hidden; min-height:0;">

            <!-- Kiri: Kamera -->
            <div style="flex:2; background:#000; position:relative; min-width:0;">

                <!-- Loading -->
                <div id="ar-loading" style="position:absolute; inset:0; display:flex; flex-direction:column; align-items:center; justify-content:center; color:#fff; z-index:5;">
                    <div style="width:48px; height:48px; border:2px solid #f59e0b; border-top-color:transparent; border-radius:50%; animation:ar-spin 0.8s linear infinite; margin-bottom:12px;"></div>
                    <p style="font-family:Georgia,serif; font-size:0.85rem;">Mengaktifkan kamera...</p>
                    <p style="font-size:0.65rem; color:#78716c; margin-top:4px;">Pastikan izin kamera diaktifkan</p>
                </div>

                <!-- Denied -->
                <div id="ar-denied" style="position:absolute; inset:0; display:none; flex-direction:column; align-items:center; justify-content:center; text-align:center; color:#fff; z-index:5; padding:1.5rem;">
                    <span style="font-size:3rem; margin-bottom:12px;">📵</span>
                    <p style="font-family:Georgia,serif; font-size:1rem; font-weight:700;">Izin Kamera Ditolak</p>
                    <p style="font-size:0.7rem; color:#78716c; margin-top:8px; max-width:220px;">Izinkan akses kamera di pengaturan browser, lalu klik Coba Lagi.</p>
                    <button onclick="initARCamera()" style="margin-top:16px; background:#b45309; color:#fff; border:none; padding:8px 20px; border-radius:8px; font-size:0.7rem; font-weight:600; cursor:pointer;">Coba Lagi</button>
                </div>

                <!-- Video + Canvas -->
                <div style="position:relative; width:100%; aspect-ratio:16/9; overflow:hidden;">
                    <video id="ar-video" autoplay playsinline muted
                           style="width:100%; height:100%; object-fit:cover; transform:scaleX(-1); display:block;"></video>
                    <canvas id="ar-canvas"
                            style="position:absolute; top:0; left:0; width:100%; height:100%; pointer-events:none;"></canvas>

                    <!-- AI Tracker status -->
                    <div id="ar-ai-badge" style="position:absolute; top:10px; left:10px; display:none;">
                        <span id="ar-ai-badge-text" style="background:rgba(12,10,9,0.78); color:#fbbf24; font-size:0.6rem; font-weight:600; padding:4px 10px; border-radius:999px; border:1px solid rgba(245,158,11,0.35);">
                            ⏳ Memuat AI Tracker...
                        </span>
                    </div>

                    <!-- LIVE badge -->
                    <div id="ar-status-badge" style="position:absolute; top:10px; right:10px; display:none;">
                        <span style="background:rgba(22,163,74,0.9); color:#fff; font-size:0.6rem; font-weight:700; padding:4px 10px; border-radius:999px; display:flex; align-items:center; gap:5px;">
                            <span style="width:6px; height:6px; background:#fff; border-radius:50%; display:inline-block; animation:ar-pulse 1s infinite;"></span>
                            LIVE
                        </span>
                    </div>
                </div>

                <!-- Hint bar -->
                <div style="background:#1c1917; padding:8px 16px; display:flex; align-items:center; gap:8px;">
                    <span style="font-size:0.75rem;">💡</span>
                    <span id="ar-hint" style="font-size:0.65rem; color:#78716c;">Pilih produk dari panel kanan, lalu arahkan kamera ke wajah/tangan Anda</span>
                </div>
            </div>

            <!-- Kanan: Produk -->
            <div style="width:280px; flex-shrink:0; background:#1c1917; border-left:1px solid #292524; display:flex; flex-direction:column; overflow:hidden;">
                <div style="padding:12px 14px; border-bottom:1px solid #292524; flex-shrink:0;">
                    <p style="font-size:0.6rem; text-transform:uppercase; letter-spacing:0.1em; color:#f59e0b; font-weight:700; margin:0 0 8px;">Pilih Aksesoris</p>
                    <div style="display:flex; flex-wrap:wrap; gap:5px;">
                        <button onclick="filterARCategory('all',this)" class="ar-cat-btn"
                                style="font-size:0.6rem; padding:3px 10px; border-radius:999px; border:none; cursor:pointer; font-weight:600; background:#b45309; color:#fff;">Semua</button>
                        @foreach($categories as $cat)
                        <button onclick="filterARCategory('{{ $cat->id }}',this)" class="ar-cat-btn"
                                style="font-size:0.6rem; padding:3px 10px; border-radius:999px; border:none; cursor:pointer; font-weight:600; background:#44403c; color:#d6d3d1;">{{ $cat->name }}</button>
                        @endforeach
                    </div>
                </div>

                <!-- List produk -->
                <div id="ar-product-list" style="flex:1; overflow-y:auto; padding:10px 14px; display:flex; flex-direction:column; gap:7px;">
                    @foreach($products as $product)
                    <div class="ar-product-item"
                         data-id="{{ $product->id }}"
                         data-name="{{ addslashes($product->name) }}"
                         data-category-id="{{ $product->category_id ?? '' }}"
                         data-category="{{ strtolower($product->category?->name ?? '') }}"
                         data-price="{{ $product->effective_price }}"
                         data-image="{{ $product->image ? asset('storage/' . $product->image) : '' }}"
                         onclick="selectARProduct(this)"
                         style="background:#292524; border-radius:10px; padding:8px 10px; cursor:pointer; border:2px solid transparent; transition:all 0.2s; display:flex; align-items:center; gap:10px;">
                        <div style="width:38px; height:38px; border-radius:8px; overflow:hidden; flex-shrink:0; background:#44403c; display:flex; align-items:center; justify-content:center;">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                     style="width:100%; height:100%; object-fit:cover;">
                            @else
                                <span style="color:#78716c; font-family:Georgia,serif; font-size:0.85rem;">L</span>
                            @endif
                        </div>
                        <div style="min-width:0; flex:1;">
                            <p style="font-size:0.65rem; font-weight:600; color:#fff; margin:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $product->name }}</p>
                            <p style="font-size:0.6rem; color:#fbbf24; margin:1px 0 0;">Rp{{ number_format($product->effective_price, 0, ',', '.') }}</p>
                            <p style="font-size:0.58rem; color:#78716c; margin:0; text-transform:capitalize;">{{ $product->category?->name ?? 'Aksesoris' }}</p>
                        </div>
                        <div class="ar-check-icon" style="display:none; width:18px; height:18px; background:#b45309; border-radius:50%; align-items:center; justify-content:center; flex-shrink:0; font-size:0.6rem; color:#fff;">✓</div>
                    </div>
                    @endforeach
                </div>

                <!-- Selected info -->
                <div id="ar-selected-info" style="display:none; padding:12px 14px; border-top:1px solid #292524; flex-shrink:0;">
                    <p style="font-size:0.6rem; text-transform:uppercase; letter-spacing:0.1em; color:#f59e0b; font-weight:700; margin:0 0 6px;">Sedang Dicoba</p>
                    <div style="background:#292524; border-radius:8px; padding:10px;">
                        <p id="ar-selected-name" style="font-size:0.7rem; font-weight:600; color:#fff; margin:0;"></p>
                        <p id="ar-selected-price" style="font-size:0.65rem; color:#fbbf24; margin:3px 0 0;"></p>
                        <p id="ar-selected-tip" style="font-size:0.6rem; color:#78716c; margin:5px 0 0; line-height:1.5;"></p>
                    </div>
                    <button onclick="addARProductToCart()"
                            style="margin-top:10px; width:100%; background:#b45309; color:#fff; border:none; padding:10px; border-radius:8px; font-size:0.65rem; font-weight:700; text-transform:uppercase; letter-spacing:0.05em; cursor:pointer;">
                        🛒 Tambah ke Keranjang
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes ar-spin  { to { transform: rotate(360deg); } }
@keyframes ar-pulse { 0%,100% { opacity:1; } 50% { opacity:0.3; } }
.ar-product-item:hover { background:#3c3835 !important; }
</style>

<!-- MAIN STUDIO WORKSPACE -->
<div class="max-w-7xl mx-auto px-5 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- PANEL KIRI: PREVIEW KOMBINASI (STICKY CANVAS) -->
        <div class="lg:col-span-5 lg:sticky lg:top-24">
            <div class="bg-white rounded-2xl shadow-lg border border-stone-200 overflow-hidden">
                <!-- Header Panel -->
                <div class="bg-stone-950 p-5 text-white flex items-center justify-between border-b border-amber-900/40">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-amber-700/80 text-amber-300 flex items-center justify-center font-serif text-xs font-bold">
                            ✨
                        </div>
                        <div>
                            <h2 class="font-serif text-base font-bold tracking-wide">Studio Kombinasi</h2>
                            <p class="text-[11px] text-stone-400">Pratinjau koleksi perhiasan pilihan Anda</p>
                        </div>
                    </div>
                    <span id="selected-badge" class="rounded-full bg-amber-500/20 text-amber-300 px-2.5 py-1 text-[11px] font-semibold">
                        0 Dipilih
                    </span>
                </div>

                <!-- Canvas Visual Kombinasi -->
                <div class="p-5 bg-gradient-to-b from-stone-50/70 to-white min-h-[220px]">
                    <div id="visual-tray" class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        <!-- Item visual slots rendered by JavaScript -->
                    </div>

                    <!-- Placeholder ketika belum ada produk dipilih -->
                    <div id="empty-tray-placeholder" class="py-12 flex flex-col items-center justify-center text-center text-stone-400">
                        <div class="w-16 h-16 rounded-full bg-stone-100 border border-stone-200 flex items-center justify-center text-2xl mb-3 shadow-inner">
                            💍
                        </div>
                        <p class="font-serif text-sm font-semibold text-stone-700">Kombinasi Masih Kosong</p>
                        <p class="text-xs text-stone-500 max-w-xs mt-1">
                            Pilih produk aksesoris dari etalase di samping untuk melihat kecocokan padu padannya.
                        </p>
                    </div>
                </div>

                <!-- Daftar Rincian Produk & Total Harga -->
                <div class="p-5 border-t border-stone-100 bg-white">
                    <div id="items-list-container" class="space-y-2.5 max-h-48 overflow-y-auto mb-4 pr-1 divide-y divide-stone-100">
                        <!-- List of selected items with name, price, and delete button -->
                    </div>

                    <!-- Ringkasan Total -->
                    <div class="bg-stone-50 rounded-xl p-4 border border-stone-200 mb-5">
                        <div class="flex justify-between items-center text-xs text-stone-500 mb-1">
                            <span>Jumlah Produk</span>
                            <span id="summary-count" class="font-semibold text-stone-800">0 Item</span>
                        </div>
                        <div class="flex justify-between items-center pt-2 border-t border-stone-200">
                            <span class="font-serif text-sm font-bold text-stone-900">Total Harga</span>
                            <span id="summary-total" class="font-serif text-xl font-bold text-amber-800">Rp0</span>
                        </div>
                    </div>

                    <!-- Tombol Aksi Utama -->
                    <div class="space-y-2.5">
                        <button type="button"
                                id="btn-add-all-cart"
                                onclick="addAllToCart()"
                                disabled
                                class="w-full rounded-xl bg-stone-900 py-3.5 text-xs font-semibold uppercase tracking-wider text-white hover:bg-amber-800 disabled:bg-stone-300 disabled:cursor-not-allowed transition duration-300 flex items-center justify-center gap-2 shadow-sm">
                            <span>🛒</span>
                            <span>Tambahkan Semua ke Keranjang</span>
                        </button>

                        <div class="grid grid-cols-2 gap-2">
                            <button type="button"
                                    id="btn-save-combo"
                                    onclick="promptSaveCombination()"
                                    disabled
                                    class="rounded-xl border border-stone-300 bg-white py-2.5 text-xs font-semibold text-stone-700 hover:bg-stone-50 disabled:opacity-50 disabled:cursor-not-allowed transition flex items-center justify-center gap-1.5">
                                <span>💾</span>
                                <span>Simpan Kombinasi</span>
                            </button>

                            <button type="button"
                                    id="btn-reset-combo"
                                    onclick="resetCombination()"
                                    disabled
                                    class="rounded-xl border border-red-200 bg-red-50/50 py-2.5 text-xs font-semibold text-red-700 hover:bg-red-100 disabled:opacity-50 disabled:cursor-not-allowed transition flex items-center justify-center gap-1.5">
                                <span>🔄</span>
                                <span>Reset</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Tab Koleksi Kombinasi Tersimpan -->
                @if (Auth::check() && $savedCombinations->isNotEmpty())
                    <div class="p-5 border-t border-stone-100 bg-stone-50/60">
                        <h3 class="font-serif text-xs font-bold uppercase tracking-wider text-stone-700 mb-3 flex items-center gap-1.5">
                            <span>⭐</span>
                            <span>Kombinasi Tersimpan Anda ({{ $savedCombinations->count() }})</span>
                        </h3>
                        <div class="space-y-2">
                            @foreach ($savedCombinations as $saved)
                                <div class="bg-white p-3 rounded-lg border border-stone-200 flex items-center justify-between text-xs">
                                    <div>
                                        <p class="font-semibold text-stone-800">{{ $saved->name }}</p>
                                        <p class="text-[11px] text-stone-500">
                                            {{ count($saved->product_ids ?? []) }} aksesoris &bull; 
                                            <strong class="text-amber-800">Rp{{ number_format($saved->total_price, 0, ',', '.') }}</strong>
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <button type="button"
                                                onclick="loadSavedCombination({{ json_encode($saved->product_ids) }})"
                                                class="rounded bg-amber-50 text-amber-800 border border-amber-200 px-2 py-1 text-[11px] font-semibold hover:bg-amber-100 transition">
                                            Muat
                                        </button>
                                        <button type="button"
                                                onclick="deleteSavedCombination({{ $saved->id }})"
                                                class="text-red-500 hover:text-red-700 p-1">
                                            &times;
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- PANEL KANAN: ETALASE PRODUK & FILTER -->
        <div class="lg:col-span-7">
            <!-- Filter & Search Bar -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-stone-200 mb-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <!-- Search Input -->
                    <div class="relative flex-1">
                        <input type="text"
                               id="product-search"
                               placeholder="Cari aksesoris (kalung, cincin, gelang...)"
                               class="w-full rounded-xl border border-stone-300 bg-stone-50 py-2.5 pl-10 pr-4 text-xs outline-none focus:border-amber-700 focus:bg-white transition">
                        <svg class="w-4 h-4 text-stone-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>

                    <!-- Category Pills Filter -->
                    <div class="flex items-center gap-1.5 overflow-x-auto pb-1 md:pb-0 scrollbar-none">
                        <button type="button"
                                onclick="filterCategory('all', this)"
                                class="category-pill active-pill whitespace-nowrap rounded-full px-3.5 py-1.5 text-xs font-semibold transition bg-stone-900 text-white">
                            Semua
                        </button>
                        @foreach ($categories as $cat)
                            <button type="button"
                                    onclick="filterCategory('{{ $cat->id }}', this)"
                                    class="category-pill whitespace-nowrap rounded-full px-3.5 py-1.5 text-xs font-medium transition bg-stone-100 text-stone-600 hover:bg-stone-200">
                                {{ $cat->name }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- GRID PRODUK AKSESORIS -->
            <div id="products-grid" class="grid grid-cols-2 sm:grid-cols-3 gap-5">
                @forelse ($products as $product)
                    @php
                        $price = $product->effective_price;
                        $hasFlashSale = $product->activeFlashSale !== null;
                    @endphp
                    <div class="product-card group bg-white rounded-2xl p-3.5 shadow-sm border border-stone-200 flex flex-col justify-between transition duration-300 hover:shadow-md hover:border-amber-700/40"
                         data-id="{{ $product->id }}"
                         data-name="{{ addslashes($product->name) }}"
                         data-price="{{ $price }}"
                         data-stock="{{ $product->stock }}"
                         data-category="{{ $product->category_id ?? 'uncategorized' }}"
                         data-category-name="{{ addslashes($product->category?->name ?? 'Aksesoris') }}"
                         data-image="{{ $product->image ? asset('storage/' . $product->image) : '' }}">
                        
                        <div>
                            <!-- Gambar Produk -->
                            <div class="relative overflow-hidden rounded-xl bg-stone-100 aspect-square mb-3 flex items-center justify-center">
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         alt="{{ $product->name }}"
                                         class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                @else
                                    <div class="w-12 h-12 rounded-full bg-stone-200/80 flex items-center justify-center font-serif text-stone-400 text-lg">
                                        L
                                    </div>
                                @endif

                                @if ($hasFlashSale)
                                    <span class="absolute top-2 left-2 rounded-full bg-red-600 text-white px-2 py-0.5 text-[10px] font-bold">
                                        ⚡ -{{ round($product->activeFlashSale->discount_percentage) }}%
                                    </span>
                                @endif

                                <span class="badge-selected hidden absolute top-2 right-2 rounded-full bg-amber-700 text-white p-1 shadow-sm">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </span>
                            </div>

                            <!-- Informasi Produk -->
                            <p class="text-[10px] uppercase tracking-wider text-amber-800 font-semibold mb-1">
                                {{ $product->category?->name ?? 'Aksesoris' }}
                            </p>
                            <h3 class="font-serif text-xs md:text-sm font-bold text-stone-900 line-clamp-1 mb-1">
                                {{ $product->name }}
                            </h3>
                            <div class="flex items-center gap-1.5 mb-2">
                                <span class="font-serif font-bold text-amber-900 text-xs md:text-sm">
                                    Rp{{ number_format($price, 0, ',', '.') }}
                                </span>
                                @if ($hasFlashSale)
                                    <span class="text-[10px] text-stone-400 line-through">
                                        Rp{{ number_format($product->price, 0, ',', '.') }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Tombol Tambah ke Kombinasi -->
                        <button type="button"
                                onclick="toggleProductSelection({{ $product->id }})"
                                id="btn-select-{{ $product->id }}"
                                class="btn-select-product w-full rounded-xl border border-stone-300 bg-stone-50 py-2 text-xs font-semibold text-stone-700 hover:bg-stone-900 hover:text-white transition">
                            + Pilih
                        </button>
                    </div>
                @empty
                    <div class="col-span-full py-16 text-center text-stone-400">
                        <p class="font-serif text-base">Belum ada produk aksesoris tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>

<script>
    // State Kombinasi Aksesoris
    let selectedProducts = [];
    const CART_KEY = 'zuhad_cart';

    function toggleProductSelection(id) {
        const card = document.querySelector(`.product-card[data-id="${id}"]`);
        if (!card) return;

        const index = selectedProducts.findIndex(p => p.id === id);
        if (index > -1) {
            // Sudah dipilih, hapus dari kombinasi
            selectedProducts.splice(index, 1);
        } else {
            // Tambahkan ke kombinasi
            selectedProducts.push({
                id: id,
                name: card.dataset.name,
                price: parseFloat(card.dataset.price),
                stock: parseInt(card.dataset.stock) || 1,
                categoryName: card.dataset.categoryName,
                image: card.dataset.image
            });
        }

        renderSelectionUI();
    }

    function removeProduct(id) {
        selectedProducts = selectedProducts.filter(p => p.id !== id);
        renderSelectionUI();
    }

    function resetCombination() {
        if (selectedProducts.length === 0) return;
        
        Swal.fire({
            title: 'Kosongkan kombinasi?',
            text: 'Semua aksesoris yang sedang dipilih akan direset.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#1c1917',
            cancelButtonColor: '#a8a29e',
            confirmButtonText: 'Ya, Kosongkan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                selectedProducts = [];
                renderSelectionUI();
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'info',
                    title: 'Kombinasi telah dikosongkan.',
                    showConfirmButton: false,
                    timer: 2000
                });
            }
        });
    }

    function renderSelectionUI() {
        const tray = document.getElementById('visual-tray');
        const emptyPlaceholder = document.getElementById('empty-tray-placeholder');
        const listContainer = document.getElementById('items-list-container');
        const badge = document.getElementById('selected-badge');
        const summaryCount = document.getElementById('summary-count');
        const summaryTotal = document.getElementById('summary-total');
        
        const btnAddCart = document.getElementById('btn-add-all-cart');
        const btnSave = document.getElementById('btn-save-combo');
        const btnReset = document.getElementById('btn-reset-combo');

        // Update counts and total
        const count = selectedProducts.length;
        const total = selectedProducts.reduce((sum, item) => sum + item.price, 0);

        badge.innerText = `${count} Dipilih`;
        summaryCount.innerText = `${count} Aksesoris`;
        summaryTotal.innerText = 'Rp' + total.toLocaleString('id-ID');

        // Toggle buttons state
        const hasItems = count > 0;
        btnAddCart.disabled = !hasItems;
        btnSave.disabled = !hasItems;
        btnReset.disabled = !hasItems;

        // Update cards button state & badge
        document.querySelectorAll('.product-card').forEach(card => {
            const cardId = parseInt(card.dataset.id);
            const isSelected = selectedProducts.some(p => p.id === cardId);
            const btn = document.getElementById(`btn-select-${cardId}`);
            const badgeSelected = card.querySelector('.badge-selected');

            if (isSelected) {
                card.classList.add('border-amber-700', 'bg-amber-50/20');
                if (btn) {
                    btn.classList.add('bg-amber-800', 'text-white', 'border-amber-800');
                    btn.innerText = '✓ Dipilih';
                }
                if (badgeSelected) badgeSelected.classList.remove('hidden');
            } else {
                card.classList.remove('border-amber-700', 'bg-amber-50/20');
                if (btn) {
                    btn.classList.remove('bg-amber-800', 'text-white', 'border-amber-800');
                    btn.innerText = '+ Pilih';
                }
                if (badgeSelected) badgeSelected.classList.add('hidden');
            }
        });

        if (!hasItems) {
            tray.innerHTML = '';
            listContainer.innerHTML = '';
            emptyPlaceholder.classList.remove('hidden');
            return;
        }

        emptyPlaceholder.classList.add('hidden');

        // Render Visual Tray
        tray.innerHTML = selectedProducts.map(item => `
            <div class="relative group bg-white rounded-xl border border-stone-200 p-2 shadow-xs flex flex-col items-center text-center">
                <button type="button"
                        onclick="removeProduct(${item.id})"
                        class="absolute -top-1.5 -right-1.5 w-5 h-5 rounded-full bg-red-600 text-white text-[10px] font-bold flex items-center justify-center hover:bg-red-700 shadow-sm transition">
                    &times;
                </button>
                <div class="w-16 h-16 rounded-lg bg-stone-100 overflow-hidden mb-1 flex items-center justify-center">
                    ${item.image ? `<img src="${item.image}" alt="${item.name}" class="h-full w-full object-cover">` : `<span class="font-serif text-stone-400 font-bold">L</span>`}
                </div>
                <span class="text-[9px] uppercase tracking-wider text-amber-800 font-medium">${item.categoryName}</span>
                <p class="font-serif text-[11px] font-bold text-stone-800 line-clamp-1">${item.name}</p>
            </div>
        `).join('');

        // Render Item Breakdown List
        listContainer.innerHTML = selectedProducts.map(item => `
            <div class="pt-2 flex items-center justify-between text-xs">
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-700"></span>
                    <span class="text-stone-800 font-medium line-clamp-1">${item.name}</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="font-serif font-bold text-amber-900">Rp${item.price.toLocaleString('id-ID')}</span>
                    <button type="button"
                            onclick="removeProduct(${item.id})"
                            class="text-red-500 hover:text-red-700 font-bold text-sm">
                        &times;
                    </button>
                </div>
            </div>
        `).join('');
    }

    // Tambahkan Semua Produk Terpilih ke Keranjang LUMÉA (zuhad_cart)
    function addAllToCart() {
        if (selectedProducts.length === 0) return;

        let cart = [];
        try {
            cart = JSON.parse(localStorage.getItem(CART_KEY) || '[]');
            if (!Array.isArray(cart)) cart = [];
        } catch {
            cart = [];
        }

        selectedProducts.forEach(item => {
            const existing = cart.find(i => String(i.id) === String(item.id));
            if (existing) {
                existing.qty = Number(existing.qty) + 1;
            } else {
                cart.push({
                    id: String(item.id),
                    name: String(item.name),
                    price: Number(item.price),
                    qty: 1,
                    stock: Number(item.stock)
                });
            }
        });

        localStorage.setItem(CART_KEY, JSON.stringify(cart));

        // Update cart count if navbar count element exists
        const countEl = document.getElementById('cart-count');
        if (countEl) {
            countEl.innerText = cart.reduce((t, i) => t + Number(i.qty), 0);
        }

        Swal.fire({
            title: 'Berhasil Ditambahkan!',
            text: `${selectedProducts.length} aksesoris pilihan kombinasi telah dimasukkan ke keranjang belanja Anda.`,
            icon: 'success',
            showCancelButton: true,
            confirmButtonColor: '#1c1917',
            cancelButtonColor: '#b45309',
            confirmButtonText: 'Lihat Keranjang / Checkout',
            cancelButtonText: 'Lanjut Mix & Match'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "{{ route('checkout') }}";
            }
        });
    }

    // Simpan Kombinasi
    function promptSaveCombination() {
        if (selectedProducts.length === 0) return;

        @guest
            Swal.fire({
                title: 'Login Diperlukan',
                text: 'Silakan masuk ke akun Anda untuk menyimpan kombinasi perhiasan ini.',
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#1c1917',
                cancelButtonColor: '#a8a29e',
                confirmButtonText: 'Login Sekarang',
                cancelButtonText: 'Batal'
            }).then((res) => {
                if (res.isConfirmed) {
                    window.location.href = "{{ route('login') }}";
                }
            });
            return;
        @endguest

        Swal.fire({
            title: 'Simpan Kombinasi Aksesoris',
            input: 'text',
            inputLabel: 'Beri nama untuk kombinasi ini:',
            inputPlaceholder: 'Contoh: Elegan Pesta Malam, Set Cincin & Kalung Emas',
            showCancelButton: true,
            confirmButtonColor: '#1c1917',
            cancelButtonColor: '#a8a29e',
            confirmButtonText: 'Simpan',
            cancelButtonText: 'Batal',
            inputValidator: (value) => {
                if (!value || value.trim() === '') {
                    return 'Nama kombinasi tidak boleh kosong!';
                }
            }
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                const name = result.value.trim();
                const productIds = selectedProducts.map(p => p.id);
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

                fetch("{{ route('mix-match.save') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        name: name,
                        product_ids: productIds
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Tersimpan!',
                            text: data.message,
                            confirmButtonColor: '#1c1917'
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        Swal.fire('Gagal', data.message || 'Terjadi kesalahan.', 'error');
                    }
                })
                .catch(err => {
                    console.error(err);
                    Swal.fire('Error', 'Gagal menyimpan kombinasi.', 'error');
                });
            }
        });
    }

    // Muat Kombinasi yang Disimpan
    function loadSavedCombination(productIds) {
        selectedProducts = [];
        if (!Array.isArray(productIds)) return;

        productIds.forEach(id => {
            const card = document.querySelector(`.product-card[data-id="${id}"]`);
            if (card) {
                selectedProducts.push({
                    id: id,
                    name: card.dataset.name,
                    price: parseFloat(card.dataset.price),
                    stock: parseInt(card.dataset.stock) || 1,
                    categoryName: card.dataset.categoryName,
                    image: card.dataset.image
                });
            }
        });

        renderSelectionUI();

        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: 'Kombinasi berhasil dimuat ke studio!',
            showConfirmButton: false,
            timer: 2500
        });
    }

    // Hapus Kombinasi yang Disimpan
    function deleteSavedCombination(savedId) {
        Swal.fire({
            title: 'Hapus kombinasi ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#b91c1c',
            cancelButtonColor: '#a8a29e',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((res) => {
            if (res.isConfirmed) {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                fetch(`/mix-match/saved/${savedId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    }
                })
                .then(r => r.json())
                .then(d => {
                    if (d.success) {
                        window.location.reload();
                    }
                });
            }
        });
    }

    // Filter Kategori
    function filterCategory(catId, btn) {
        document.querySelectorAll('.category-pill').forEach(b => {
            b.classList.remove('bg-stone-900', 'text-white');
            b.classList.add('bg-stone-100', 'text-stone-600');
        });
        btn.classList.remove('bg-stone-100', 'text-stone-600');
        btn.classList.add('bg-stone-900', 'text-white');

        const query = document.getElementById('product-search').value.toLowerCase().trim();
        applyFilter(catId, query);
    }

    // Pencarian Realtime
    document.getElementById('product-search').addEventListener('input', function (e) {
        const query = e.target.value.toLowerCase().trim();
        const activePill = document.querySelector('.category-pill.bg-stone-900');
        const catId = activePill ? (activePill.getAttribute('onclick').match(/'([^']+)'/)?.[1] || 'all') : 'all';
        applyFilter(catId, query);
    });

    function applyFilter(catId, query) {
        document.querySelectorAll('.product-card').forEach(card => {
            const productCat = card.dataset.category;
            const productName = card.dataset.name.toLowerCase();

            const matchCat = (catId === 'all' || productCat === catId);
            const matchQuery = (!query || productName.includes(query));

            if (matchCat && matchQuery) {
                card.classList.remove('hidden');
            } else {
                card.classList.add('hidden');
            }
        });
    }
</script>

<!-- ============================================================ -->
<!-- MediaPipe Vision CDN                                         -->
<!-- ============================================================ -->
<script type="module">
import { FaceLandmarker, HandLandmarker, FilesetResolver } from
       "https://cdn.jsdelivr.net/npm/@mediapipe/tasks-vision@0.10.14/vision_bundle.mjs";

// ===== State =====
let arStream = null, arAnimFrame = null, arActive = false;
let arSelectedProduct = null, arBgRemovedCanvas = null;
let faceLandmarker = null, handLandmarker = null;
let detectorsLoaded = false, detectorsLoading = false;
let lastFace = null, lastHands = [];
let lastVideoTime = -1, lastMediaPipeTs = 0;

const AR_TIPS = {
    kalung  : 'Arahkan wajah & leher ke kamera — kalung otomatis mengikuti posisi leher Anda',
    anting  : 'Arahkan wajah ke kamera — anting otomatis mengikuti posisi kedua telinga',
    cincin  : 'Angkat & buka jari tangan ke kamera — cincin otomatis menempel di jari manis',
    gelang  : 'Angkat pergelangan tangan ke kamera — gelang otomatis mengikuti pergelangan Anda',
    default : 'Arahkan wajah atau tangan ke kamera untuk mencoba aksesoris'
};

function detectAccessoryType(product) {
    if (!product) return 'default';
    const text = ((product.category || '') + ' ' + (product.name || '')).toLowerCase();
    if (text.includes('kalung') || text.includes('necklace') || text.includes('liontin')) return 'kalung';
    if (text.includes('anting') || text.includes('earring')) return 'anting';
    if (text.includes('cincin') || text.includes('ring')) return 'cincin';
    if (text.includes('gelang') || text.includes('bracelet') || text.includes('bangle')) return 'gelang';
    return 'default';
}

function getARTip(product) {
    return AR_TIPS[detectAccessoryType(product)] || AR_TIPS.default;
}

function updateAIBadge(text, color = '#fbbf24') {
    const badge = document.getElementById('ar-ai-badge');
    const label = document.getElementById('ar-ai-badge-text');
    if (!badge || !label) return;
    badge.style.display = 'block';
    label.textContent = text;
    label.style.color = color;
}

// ===== Init MediaPipe with GPU -> CPU fallback =====
async function createWithFallback(factoryFn, vision, opts) {
    try {
        return await factoryFn(vision, {
            ...opts,
            baseOptions: { ...opts.baseOptions, delegate: 'GPU' }
        });
    } catch (gpuErr) {
        console.warn('GPU delegate failed, falling back to CPU:', gpuErr);
        return await factoryFn(vision, {
            ...opts,
            baseOptions: { ...opts.baseOptions, delegate: 'CPU' }
        });
    }
}

async function loadDetectors() {
    if (detectorsLoaded || detectorsLoading) return;
    detectorsLoading = true;
    updateAIBadge('⏳ Memuat AI Face & Hand Tracker...', '#fbbf24');

    try {
        const vision = await FilesetResolver.forVisionTasks(
            "https://cdn.jsdelivr.net/npm/@mediapipe/tasks-vision@0.10.14/wasm"
        );

        const [fl, hl] = await Promise.all([
            createWithFallback(FaceLandmarker.createFromOptions.bind(FaceLandmarker), vision, {
                baseOptions: { modelAssetPath: "https://storage.googleapis.com/mediapipe-models/face_landmarker/face_landmarker/float16/1/face_landmarker.task" },
                runningMode: "VIDEO",
                numFaces: 1,
                minFaceDetectionConfidence: 0.3,
                minFacePresenceConfidence: 0.3,
                minTrackingConfidence: 0.3,
                outputFacialTransformationMatrixes: false
            }),
            createWithFallback(HandLandmarker.createFromOptions.bind(HandLandmarker), vision, {
                baseOptions: { modelAssetPath: "https://storage.googleapis.com/mediapipe-models/hand_landmarker/hand_landmarker/float16/1/hand_landmarker.task" },
                runningMode: "VIDEO",
                numHands: 2,
                minHandDetectionConfidence: 0.3,
                minHandPresenceConfidence: 0.3,
                minTrackingConfidence: 0.3
            })
        ]);

        faceLandmarker = fl;
        handLandmarker = hl;
        detectorsLoaded = true;
        updateAIBadge('🤖 AI Face & Hand Aktif', '#4ade80');
    } catch (e) {
        console.warn('MediaPipe load error:', e);
        updateAIBadge('⚠️ Mode Kamera Standar', '#fca5a5');
    } finally {
        detectorsLoading = false;
    }
}

// ===== Modal =====
window.openARStudio = function() {
    document.getElementById('ar-modal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
    initARCamera();
};
window.closeARStudio = function() {
    stopARCamera();
    document.getElementById('ar-modal').style.display = 'none';
    document.body.style.overflow = '';
};
function stopARCamera() {
    arActive = false;
    if (arAnimFrame) { cancelAnimationFrame(arAnimFrame); arAnimFrame = null; }
    if (arStream) { arStream.getTracks().forEach(t => t.stop()); arStream = null; }
    const v = document.getElementById('ar-video');
    if (v) v.srcObject = null;
}

async function initARCamera() {
    const loading = document.getElementById('ar-loading');
    const denied  = document.getElementById('ar-denied');
    const badge   = document.getElementById('ar-status-badge');
    loading.style.display = 'flex'; denied.style.display = 'none'; badge.style.display = 'none';

    try {
        const stream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: 'user', width: { ideal: 1280 }, height: { ideal: 720 } },
            audio: false
        });
        arStream = stream;
        const video = document.getElementById('ar-video');
        video.srcObject = stream;
        await video.play();

        const canvas = document.getElementById('ar-canvas');
        canvas.width = video.videoWidth || 1280;
        canvas.height = video.videoHeight || 720;

        loading.style.display = 'none';
        badge.style.display = 'flex';
        arActive = true;
        lastVideoTime = -1;
        lastMediaPipeTs = 0;

        // Start render loop immediately, load AI detectors in background
        startARLoop();
        loadDetectors();
    } catch(err) {
        console.warn('Camera error:', err);
        loading.style.display = 'none'; denied.style.display = 'flex';
    }
}

// ===== Background Removal (otomatis hanya di fitur Mix & Match) =====
function removeBg(srcImg) {
    const w = srcImg.naturalWidth || srcImg.width;
    const h = srcImg.naturalHeight || srcImg.height;
    const off = document.createElement('canvas');
    off.width = w;
    off.height = h;
    const ctx = off.getContext('2d');
    ctx.drawImage(srcImg, 0, 0);
    const imgData = ctx.getImageData(0, 0, w, h);
    const d = imgData.data;

    // Jika gambar sudah memiliki transparansi (PNG tanpa background), langsung gunakan
    const cornerAlpha = (x, y) => d[(y * w + x) * 4 + 3];
    if (
        cornerAlpha(0, 0) < 250 ||
        cornerAlpha(w - 1, 0) < 250 ||
        cornerAlpha(0, h - 1) < 250 ||
        cornerAlpha(w - 1, h - 1) < 250
    ) {
        return off;
    }

    // Ambil palet warna dari tepi gambar (untuk menangani gradasi/bayangan background)
    const palette = [];
    const sampleStepX = Math.max(1, Math.floor(w / 12));
    const sampleStepY = Math.max(1, Math.floor(h / 12));
    for (let x = 0; x < w; x += sampleStepX) {
        let iTop = x * 4;
        palette.push([d[iTop], d[iTop + 1], d[iTop + 2]]);
        let iBot = ((h - 1) * w + x) * 4;
        palette.push([d[iBot], d[iBot + 1], d[iBot + 2]]);
    }
    for (let y = 0; y < h; y += sampleStepY) {
        let iLeft = (y * w) * 4;
        palette.push([d[iLeft], d[iLeft + 1], d[iLeft + 2]]);
        let iRight = (y * w + (w - 1)) * 4;
        palette.push([d[iRight], d[iRight + 1], d[iRight + 2]]);
    }

    const total = w * h;
    const isBg = new Uint8Array(total);
    const queue = new Int32Array(total);
    let qHead = 0, qTail = 0;

    // Seed semua pixel di tepi luar sebagai titik awal flood-fill
    for (let x = 0; x < w; x++) {
        const topIdx = x;
        if (!isBg[topIdx]) { isBg[topIdx] = 1; queue[qTail++] = topIdx; }
        const botIdx = (h - 1) * w + x;
        if (!isBg[botIdx]) { isBg[botIdx] = 1; queue[qTail++] = botIdx; }
    }
    for (let y = 1; y < h - 1; y++) {
        const leftIdx = y * w;
        if (!isBg[leftIdx]) { isBg[leftIdx] = 1; queue[qTail++] = leftIdx; }
        const rightIdx = y * w + (w - 1);
        if (!isBg[rightIdx]) { isBg[rightIdx] = 1; queue[qTail++] = rightIdx; }
    }

    const stepThreshSq = 28 * 28;
    const globalThreshSq = 72 * 72;

    while (qHead < qTail) {
        const idx = queue[qHead++];
        const x = idx % w;
        const y = (idx - x) / w;
        const pOff = idx * 4;
        const pr = d[pOff], pg = d[pOff + 1], pb = d[pOff + 2];

        const neighbors = [
            x > 0 ? idx - 1 : -1,
            x < w - 1 ? idx + 1 : -1,
            y > 0 ? idx - w : -1,
            y < h - 1 ? idx + w : -1
        ];

        for (let k = 0; k < 4; k++) {
            const nIdx = neighbors[k];
            if (nIdx < 0 || isBg[nIdx]) continue;
            const nOff = nIdx * 4;
            const nr = d[nOff], ng = d[nOff + 1], nb = d[nOff + 2];

            const dr = nr - pr, dg = ng - pg, db = nb - pb;
            if (dr * dr + dg * dg + db * db > stepThreshSq) continue;

            // Cek jarak warna terhadap palet tepi
            let minPalSq = Infinity;
            for (let p = 0; p < palette.length; p++) {
                const cr = nr - palette[p][0], cg = ng - palette[p][1], cb = nb - palette[p][2];
                const distSq = cr * cr + cg * cg + cb * cb;
                if (distSq < minPalSq) minPalSq = distSq;
            }
            if (minPalSq <= globalThreshSq) {
                isBg[nIdx] = 1;
                queue[qTail++] = nIdx;
            }
        }
    }

    // Terapkan alpha + pelembutan tepi (feathering 1px) dan hitung bounding box objek
    let minX = w, minY = h, maxX = -1, maxY = -1;
    for (let y = 0; y < h; y++) {
        for (let x = 0; x < w; x++) {
            const idx = y * w + x;
            const pOff = idx * 4;
            if (isBg[idx]) {
                d[pOff + 3] = 0;
            } else {
                let bgNeighbors = 0;
                if (x > 0 && isBg[idx - 1]) bgNeighbors++;
                if (x < w - 1 && isBg[idx + 1]) bgNeighbors++;
                if (y > 0 && isBg[idx - w]) bgNeighbors++;
                if (y < h - 1 && isBg[idx + w]) bgNeighbors++;
                if (bgNeighbors > 0) {
                    d[pOff + 3] = Math.round(255 * (1 - bgNeighbors * 0.18));
                }
                if (x < minX) minX = x;
                if (x > maxX) maxX = x;
                if (y < minY) minY = y;
                if (y > maxY) maxY = y;
            }
        }
    }

    ctx.putImageData(imgData, 0, 0);

    // Crop rapat ke objek agar ukuran overlay AR proporsional
    if (maxX > minX && maxY > minY) {
        const pad = 4;
        const cx = Math.max(0, minX - pad);
        const cy = Math.max(0, minY - pad);
        const cw = Math.min(w - cx, maxX - minX + 1 + pad * 2);
        const ch = Math.min(h - cy, maxY - minY + 1 + pad * 2);
        const cropped = document.createElement('canvas');
        cropped.width = cw;
        cropped.height = ch;
        cropped.getContext('2d').drawImage(off, cx, cy, cw, ch, 0, 0, cw, ch);
        return cropped;
    }
    return off;
}

// Mirror normalized X because video has scaleX(-1)
function mx(normX, W) { return (1 - normX) * W; }

// ===== Render Loop =====
function startARLoop() {
    const video = document.getElementById('ar-video');
    const canvas = document.getElementById('ar-canvas');
    const ctx = canvas.getContext('2d');

    function loop() {
        if (!arActive) return;
        if (video.videoWidth > 0 && canvas.width !== video.videoWidth) {
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
        }
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        if (video.readyState >= 2 && video.videoWidth > 0 && video.currentTime !== lastVideoTime) {
            lastVideoTime = video.currentTime;
            const nowMs = Math.max(lastMediaPipeTs + 1, Math.floor(performance.now()));
            lastMediaPipeTs = nowMs;

            if (faceLandmarker) {
                try {
                    const fr = faceLandmarker.detectForVideo(video, nowMs);
                    lastFace = fr.faceLandmarks && fr.faceLandmarks.length > 0 ? fr.faceLandmarks[0] : null;
                } catch(e) { /* ignore frame error */ }
            }
            if (handLandmarker) {
                try {
                    const hr = handLandmarker.detectForVideo(video, nowMs);
                    lastHands = hr.landmarks || [];
                } catch(e) { /* ignore frame error */ }
            }
        }

        if (arSelectedProduct && arBgRemovedCanvas) {
            drawTrackedOverlay(ctx, canvas);
        } else {
            drawIdleIndicators(ctx, canvas);
        }
        arAnimFrame = requestAnimationFrame(loop);
    }
    loop();
}

// ===== Draw idle indicators =====
function drawIdleIndicators(ctx, canvas) {
    const W = canvas.width, H = canvas.height;
    let yOff = H - 16;
    if (lastFace) {
        const nose = lastFace[1];
        ctx.save();
        ctx.beginPath();
        ctx.arc(mx(nose.x, W), nose.y * H, 6, 0, Math.PI * 2);
        ctx.fillStyle = 'rgba(34,197,94,0.7)';
        ctx.fill();
        ctx.fillStyle = 'rgba(74,222,128,0.95)';
        ctx.font = '600 12px Outfit, sans-serif';
        ctx.fillText('✓ Wajah terdeteksi', 14, yOff);
        ctx.restore();
        yOff -= 20;
    }
    if (lastHands.length > 0) {
        const wrist = lastHands[0][0];
        ctx.save();
        ctx.beginPath();
        ctx.arc(mx(wrist.x, W), wrist.y * H, 6, 0, Math.PI * 2);
        ctx.fillStyle = 'rgba(59,130,246,0.7)';
        ctx.fill();
        ctx.fillStyle = 'rgba(96,165,250,0.95)';
        ctx.font = '600 12px Outfit, sans-serif';
        ctx.fillText(`✓ Tangan terdeteksi (${lastHands.length})`, 14, yOff);
        ctx.restore();
    }
}

// ===== Draw Tracked Overlay =====
function drawTrackedOverlay(ctx, canvas) {
    const W = canvas.width, H = canvas.height;
    const type = detectAccessoryType(arSelectedProduct);
    const imgAspect = arBgRemovedCanvas.height / Math.max(1, arBgRemovedCanvas.width);

    if (type === 'kalung') {
        if (lastFace) {
            const chin = lastFace[152];
            const forehead = lastFace[10];
            const leftJaw = lastFace[234];
            const rightJaw = lastFace[454];
            const faceW = Math.abs(mx(rightJaw.x, W) - mx(leftJaw.x, W));
            const faceH = Math.abs(chin.y - forehead.y) * H;
            const cx = mx(chin.x, W);
            const cy = Math.min(H * 0.85, (chin.y * H) + (faceH * 0.22));
            const nW = faceW * 1.45;
            const nH = nW * imgAspect;
            // Angle of jaw line
            const dx = mx(leftJaw.x, W) - mx(rightJaw.x, W);
            const dy = (leftJaw.y - rightJaw.y) * H;
            const angle = Math.atan2(dy, dx);
            drawRotatedImg(ctx, cx, cy + nH * 0.25, nW, nH, angle);
            drawLabel(ctx, W, H);
            return;
        }
        drawWaitingGuide(ctx, W, H, 'face', 'Arahkan wajah & leher Anda ke kamera...');
    }
    else if (type === 'anting') {
        if (lastFace) {
            // 177 = left lower cheek/earlobe, 401 = right lower cheek/earlobe, 234 & 454 = ear tragion
            const leftEar  = lastFace[234];
            const rightEar = lastFace[454];
            const faceW = Math.abs(mx(rightEar.x, W) - mx(leftEar.x, W));
            const eW = faceW * 0.26;
            const eH = eW * imgAspect;

            const lx = mx(leftEar.x, W);
            const ly = leftEar.y * H + eH * 0.15;
            drawImg(ctx, lx - eW * 0.35, ly, eW, eH);

            const rx = mx(rightEar.x, W);
            const ry = rightEar.y * H + eH * 0.15;
            drawImg(ctx, rx - eW * 0.65, ry, eW, eH, true);

            drawLabel(ctx, W, H);
            return;
        }
        drawWaitingGuide(ctx, W, H, 'face', 'Arahkan wajah Anda ke kamera...');
    }
    else if (type === 'cincin') {
        if (lastHands.length > 0) {
            const hand = lastHands[0];
            // Ring finger: 13 = MCP (pangkal), 14 = PIP (tengah)
            const mcp = hand[13];
            const pip = hand[14];
            const cx = ((mx(mcp.x, W) + mx(pip.x, W)) / 2);
            const cy = ((mcp.y + pip.y) / 2) * H;
            const segLen = Math.hypot(mx(pip.x, W) - mx(mcp.x, W), (pip.y - mcp.y) * H);
            const rW = Math.max(segLen * 1.4, W * 0.055);
            const rH = rW * imgAspect;
            // Rotate perpendicular to finger axis
            const angle = Math.atan2((pip.y - mcp.y) * H, mx(pip.x, W) - mx(mcp.x, W)) + Math.PI / 2;
            drawRotatedImg(ctx, cx, cy, rW, rH, angle);
            drawLabel(ctx, W, H);
            return;
        }
        drawWaitingGuide(ctx, W, H, 'hand', 'Angkat tangan & buka jari Anda ke depan kamera...');
    }
    else if (type === 'gelang') {
        if (lastHands.length > 0) {
            const hand = lastHands[0];
            const wrist = hand[0];
            const indexMcp = hand[5];
            const pinkyMcp = hand[17];
            const middleMcp = hand[9];
            // Palm width across knuckles
            const palmW = Math.hypot(mx(indexMcp.x, W) - mx(pinkyMcp.x, W), (indexMcp.y - pinkyMcp.y) * H);
            const bW = Math.max(palmW * 1.25, W * 0.11);
            const bH = bW * imgAspect;
            const bx = mx(wrist.x, W);
            const by = wrist.y * H;
            const angle = Math.atan2((middleMcp.y - wrist.y) * H, mx(middleMcp.x, W) - mx(wrist.x, W)) + Math.PI / 2;
            drawRotatedImg(ctx, bx, by, bW, bH, angle);
            drawLabel(ctx, W, H);
            return;
        }
        drawWaitingGuide(ctx, W, H, 'hand', 'Angkat pergelangan tangan Anda ke depan kamera...');
    }
    else {
        // Kategori lain (misal Tas, Bros, dll) — tampilkan preview rapi di samping kamera
        const dW = W * 0.26;
        const dH = dW * imgAspect;
        drawImg(ctx, 20, H - dH - 20, dW, dH);
        drawLabel(ctx, W, H);
    }
}

function drawWaitingGuide(ctx, W, H, mode, msg) {
    const t = (Date.now() % 2000) / 2000;
    if (mode === 'face') {
        drawFaceGuide(ctx, W, H);
        drawScanLine(ctx, W, H * 0.14, H * 0.65, t);
    } else {
        drawHandGuide(ctx, W, H);
        drawScanLine(ctx, W, H * 0.45, H * 0.88, t);
    }
    ctx.save();
    ctx.fillStyle = 'rgba(0,0,0,0.65)';
    ctx.beginPath();
    if (ctx.roundRect) ctx.roundRect(W/2 - 170, H * 0.86, 340, 32, 999);
    else ctx.rect(W/2 - 170, H * 0.86, 340, 32);
    ctx.fill();
    ctx.fillStyle = '#fbbf24';
    ctx.font = '600 12px Outfit, sans-serif';
    ctx.textAlign = 'center';
    ctx.fillText(msg, W / 2, H * 0.86 + 20);
    ctx.restore();
    drawLabel(ctx, W, H);
}

function drawImg(ctx, x, y, w, h, flip = false) {
    ctx.save();
    ctx.shadowColor = 'rgba(0,0,0,0.45)';
    ctx.shadowBlur = 12;
    if (flip) {
        ctx.translate(x + w, y);
        ctx.scale(-1, 1);
        ctx.drawImage(arBgRemovedCanvas, 0, 0, w, h);
    } else {
        ctx.drawImage(arBgRemovedCanvas, x, y, w, h);
    }
    ctx.restore();
}

function drawRotatedImg(ctx, cx, cy, w, h, angle) {
    ctx.save();
    ctx.shadowColor = 'rgba(0,0,0,0.45)';
    ctx.shadowBlur = 12;
    ctx.translate(cx, cy);
    ctx.rotate(angle);
    ctx.drawImage(arBgRemovedCanvas, -w / 2, -h / 2, w, h);
    ctx.restore();
}

function drawFaceGuide(ctx, W, H) {
    ctx.save(); ctx.globalAlpha = 0.25; ctx.strokeStyle = '#f59e0b'; ctx.lineWidth = 1.5; ctx.setLineDash([5, 7]);
    ctx.beginPath(); ctx.ellipse(W/2, H*0.36, W*0.15, H*0.22, 0, 0, Math.PI*2); ctx.stroke(); ctx.restore();
}
function drawHandGuide(ctx, W, H) {
    ctx.save(); ctx.globalAlpha = 0.25; ctx.strokeStyle = '#f59e0b'; ctx.lineWidth = 1.5; ctx.setLineDash([5, 7]);
    ctx.beginPath();
    if (ctx.roundRect) ctx.roundRect(W*0.28, H*0.45, W*0.44, H*0.42, 12);
    else ctx.rect(W*0.28, H*0.45, W*0.44, H*0.42);
    ctx.stroke(); ctx.restore();
}
function drawScanLine(ctx, W, yMin, yMax, t) {
    const y = yMin + t * (yMax - yMin); ctx.save();
    const g = ctx.createLinearGradient(0, y-3, 0, y+3);
    g.addColorStop(0, 'transparent'); g.addColorStop(0.5, 'rgba(245,158,11,0.5)'); g.addColorStop(1, 'transparent');
    ctx.fillStyle = g; ctx.fillRect(0, y-3, W, 6); ctx.restore();
}
function drawLabel(ctx, W, H) {
    if (!arSelectedProduct) return;
    ctx.save();
    const name = arSelectedProduct.name, price = 'Rp' + Number(arSelectedProduct.price).toLocaleString('id-ID');
    const fSize = Math.max(11, W * 0.013), pad = 12;
    ctx.font = `600 ${fSize}px Outfit, sans-serif`;
    const tw = Math.max(ctx.measureText(name).width, ctx.measureText(price).width);
    const boxW = tw + pad * 2, boxH = fSize * 3, bx = W - boxW - 12, by = H - boxH - 12;
    ctx.globalAlpha = 0.88; ctx.fillStyle = '#1c1917'; ctx.beginPath();
    if (ctx.roundRect) ctx.roundRect(bx, by, boxW, boxH, 8); else ctx.rect(bx, by, boxW, boxH);
    ctx.fill(); ctx.globalAlpha = 1;
    ctx.fillStyle = '#fff'; ctx.textAlign = 'left';
    ctx.fillText(name.length > 22 ? name.slice(0, 20) + '…' : name, bx + pad, by + fSize * 1.2);
    ctx.fillStyle = '#fbbf24'; ctx.fillText(price, bx + pad, by + fSize * 2.4); ctx.restore();
}

// ===== Product Selection =====
window.selectARProduct = function(el) {
    document.querySelectorAll('.ar-product-item').forEach(item => {
        item.style.borderColor = 'transparent'; item.style.background = '#292524';
        const c = item.querySelector('.ar-check-icon'); if (c) c.style.display = 'none';
    });
    el.style.borderColor = '#b45309'; el.style.background = '#44403c';
    const c = el.querySelector('.ar-check-icon'); if (c) c.style.display = 'flex';
    arSelectedProduct = { id: el.dataset.id, name: el.dataset.name, price: el.dataset.price, category: el.dataset.category || '', image: el.dataset.image };
    arBgRemovedCanvas = null;

    const tip = getARTip(arSelectedProduct);
    document.getElementById('ar-selected-info').style.display = 'block';
    document.getElementById('ar-selected-name').textContent = arSelectedProduct.name;
    document.getElementById('ar-selected-price').textContent = 'Rp' + Number(arSelectedProduct.price).toLocaleString('id-ID');
    document.getElementById('ar-selected-tip').textContent = tip;
    document.getElementById('ar-hint').textContent = tip;

    if (arSelectedProduct.image) {
        const img = new Image(); img.crossOrigin = 'anonymous';
        img.onload = () => {
            try { arBgRemovedCanvas = removeBg(img); }
            catch(e) {
                const fb = document.createElement('canvas'); fb.width = img.width; fb.height = img.height;
                fb.getContext('2d').drawImage(img, 0, 0); arBgRemovedCanvas = fb;
            }
        };
        img.onerror = () => { arBgRemovedCanvas = null; };
        img.src = arSelectedProduct.image;
    }
};

window.filterARCategory = function(catId, btn) {
    document.querySelectorAll('.ar-cat-btn').forEach(b => { b.style.background = '#44403c'; b.style.color = '#d6d3d1'; });
    btn.style.background = '#b45309'; btn.style.color = '#fff';
    document.querySelectorAll('.ar-product-item').forEach(item => { item.style.display = (catId === 'all' || item.dataset.categoryId === catId) ? '' : 'none'; });
};

window.addARProductToCart = function() {
    if (!arSelectedProduct) return;
    const CART_KEY = 'zuhad_cart'; let cart = [];
    try { cart = JSON.parse(localStorage.getItem(CART_KEY) || '[]'); if (!Array.isArray(cart)) cart = []; } catch { cart = []; }
    const ex = cart.find(i => String(i.id) === String(arSelectedProduct.id));
    if (ex) ex.qty = Number(ex.qty) + 1; else cart.push({ id: String(arSelectedProduct.id), name: String(arSelectedProduct.name), price: Number(arSelectedProduct.price), qty: 1, stock: 99 });
    localStorage.setItem(CART_KEY, JSON.stringify(cart));
    document.querySelectorAll('#cart-count').forEach(el => { el.innerText = cart.reduce((t,i) => t + Number(i.qty), 0); });
    if (typeof Swal !== 'undefined') Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: `✨ ${arSelectedProduct.name} ditambahkan!`, showConfirmButton: false, timer: 2500, timerProgressBar: true });
};

// Close on backdrop / ESC
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('ar-modal');
    if (modal) modal.addEventListener('click', e => { if (e.target === modal) window.closeARStudio(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') window.closeARStudio(); });
});
</script>

@endsection

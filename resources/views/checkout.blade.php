<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - LUMÉA Accessories</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-serif-brand { font-family: 'Cormorant Garamond', serif; }

        /* Shipping option cards */
        .ship-card {
            border: 2px solid #e7e5e4;
            border-radius: 12px;
            padding: 14px 16px;
            cursor: pointer;
            transition: border-color .18s, background .18s, box-shadow .18s;
            background: #fff;
            display: flex;
            align-items: center;
            gap: 14px;
            position: relative;
        }
        .ship-card:hover { border-color: #b45309; }
        .ship-card.selected {
            border-color: #b45309;
            background: #fffbeb;
            box-shadow: 0 0 0 1px #b45309 inset;
        }
        .ship-card.disabled-card {
            opacity: .45;
            cursor: not-allowed;
            pointer-events: none;
        }

        /* Zone info banner */
        .zone-banner {
            background: linear-gradient(135deg, #1c1917 0%, #44403c 100%);
            color: #fff;
            border-radius: 12px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }

        /* Animated price change */
        .price-flash {
            animation: priceFlash .4s ease;
        }
        @keyframes priceFlash {
            0%   { background: #fef3c7; }
            100% { background: transparent; }
        }

        /* Shopee-style badge */
        .badge-aceh  { background: #f59e0b; color: #fff; }
        .badge-green { background: #10b981; color: #fff; }
        .badge-fast  { background: #3b82f6; color: #fff; }
        .badge-lock  { background: #ef4444; color: #fff; }

        .badge {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .05em;
            text-transform: uppercase;
            padding: 2px 8px;
            border-radius: 999px;
        }

        /* Smooth zone change animation on price */
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-4px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .slide-in { animation: slideIn .25s ease; }

        /* Summary sticky */
        .summary-sticky { position: sticky; top: 1.5rem; }

        /* Zone distance visual */
        .zone-distance-bar {
            height: 6px;
            border-radius: 999px;
            background: #e7e5e4;
            overflow: hidden;
            margin-top: 4px;
        }
        .zone-distance-fill {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, #10b981, #f59e0b, #ef4444);
            transition: width .4s ease;
        }

        input[type="radio"] { accent-color: #b45309; }
        select:focus, textarea:focus, input:focus {
            outline: none;
            border-color: #b45309 !important;
            box-shadow: 0 0 0 3px rgba(180,83,9,.12);
        }
    </style>
</head>

<body class="bg-[#f7f4ef] text-gray-900">

    {{-- NAV --}}
    <nav class="bg-white border-b border-stone-200 px-6 py-4 shadow-sm">
        <div class="max-w-5xl mx-auto flex justify-between items-center">
            <a href="/" class="font-serif-brand text-2xl tracking-widest text-stone-900">LUMÉA</a>
            <a href="/" class="text-sm text-stone-500 hover:text-amber-700 transition flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Kembali Belanja
            </a>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 py-8">

        {{-- Header --}}
        <div class="mb-7">
            <h1 class="font-serif-brand text-3xl text-stone-900">Checkout</h1>
            <p class="text-stone-500 text-sm mt-1">
                Ongkir dihitung otomatis berdasarkan jarak dari 📍 <strong>Butik LUMÉA Banda Aceh</strong> ke alamat tujuanmu.
            </p>
        </div>

        @if ($errors->any())
        <div class="mb-5 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
            <p class="font-semibold mb-1">Ada kesalahan:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form">
            @csrf
            <input type="hidden" name="cart" id="cart-data">

            <div class="grid lg:grid-cols-5 gap-6">

                {{-- LEFT COLUMN: 3/5 --}}
                <div class="lg:col-span-3 space-y-5">

                    {{-- ══════════════════════════════
                         SECTION 1: INFO PELANGGAN
                    ══════════════════════════════ --}}
                    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
                        <div class="border-b border-stone-100 px-6 py-4">
                            <h2 class="font-semibold text-stone-900 text-sm uppercase tracking-wider">👤 Informasi Penerima</h2>
                        </div>
                        <div class="px-6 py-5 space-y-4">
                            <div>
                                <label class="block text-xs font-medium text-stone-500 mb-1.5 uppercase tracking-wider">Nama Lengkap</label>
                                <input type="text"
                                       name="customer_name"
                                       value="{{ old('customer_name', auth()->user()->name ?? '') }}"
                                       required
                                       placeholder="Nama sesuai KTP"
                                       class="w-full border border-stone-300 rounded-xl px-4 py-3 text-sm bg-white transition">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-stone-500 mb-1.5 uppercase tracking-wider">Nomor WhatsApp</label>
                                <input type="text"
                                       name="phone"
                                       value="{{ old('phone', auth()->user()->phone ?? '') }}"
                                       required
                                       placeholder="08xx xxxx xxxx"
                                       class="w-full border border-stone-300 rounded-xl px-4 py-3 text-sm bg-white transition">
                            </div>
                        </div>
                    </div>

                    {{-- ══════════════════════════════
                         SECTION 2: ALAMAT + ZONA
                    ══════════════════════════════ --}}
                    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
                        <div class="border-b border-stone-100 px-6 py-4">
                            <h2 class="font-semibold text-stone-900 text-sm uppercase tracking-wider">📦 Alamat Pengiriman</h2>
                        </div>
                        <div class="px-6 py-5 space-y-4">

                            {{-- Alamat lengkap --}}
                            <div>
                                <label class="block text-xs font-medium text-stone-500 mb-1.5 uppercase tracking-wider" id="address-label">Alamat Lengkap</label>
                                <textarea name="address"
                                          id="address-input"
                                          required
                                          rows="3"
                                          oninput="autoDetectZoneFromAddress(this.value)"
                                          placeholder="Contoh: Jl. Sudirman No. 10, Jakarta Selatan — ketik kotamu dan zona akan terdeteksi otomatis"
                                          class="w-full border border-stone-300 rounded-xl px-4 py-3 text-sm bg-white transition resize-none">{{ old('address', auth()->user()->address ?? '') }}</textarea>
                                <p class="text-[11px] text-amber-700 mt-1.5 flex items-center gap-1" id="zone-detect-hint" style="display:none!important">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    <span id="zone-detect-text">Zona terdeteksi otomatis</span>
                                </p>
                            </div>

                            {{-- Zone selector — Shopee style --}}
                            <div>
                                <label class="block text-xs font-medium text-stone-500 mb-2 uppercase tracking-wider">Wilayah / Provinsi Tujuan</label>

                                {{-- Distance bar visual --}}
                                <div class="mb-3 p-3 bg-stone-50 rounded-xl border border-stone-200">
                                    <div class="flex items-center justify-between text-xs text-stone-500 mb-2">
                                        <span class="flex items-center gap-1 font-medium text-stone-700">
                                            <span class="w-2 h-2 rounded-full bg-green-500 inline-block"></span>
                                            Banda Aceh (Asal)
                                        </span>
                                        <span class="flex items-center gap-1 font-medium" id="zone-dest-label">
                                            <span class="w-2 h-2 rounded-full bg-amber-500 inline-block" id="zone-dest-dot"></span>
                                            <span id="zone-dest-name">Banda Aceh</span>
                                        </span>
                                    </div>
                                    <div class="zone-distance-bar">
                                        <div class="zone-distance-fill" id="zone-distance-fill" style="width:5%"></div>
                                    </div>
                                    <div class="flex justify-between text-[10px] text-stone-400 mt-1.5">
                                        <span>Dalam Kota</span>
                                        <span id="zone-eta-text">Hari ini – 1 hari</span>
                                        <span>Jauh</span>
                                    </div>
                                </div>

                                @php $selectedZone = old('shipping_zone', 'banda_aceh'); @endphp
                                <select name="shipping_zone"
                                        id="shipping-zone"
                                        onchange="onZoneChange(true)"
                                        class="w-full border border-stone-300 rounded-xl px-4 py-3 text-sm bg-white transition">
                                    @foreach ($shippingZones as $zCode => $zone)
                                    <option value="{{ $zCode }}"
                                            data-extra="{{ $zone['extra'] }}"
                                            data-is-aceh="{{ $zone['is_aceh'] ? '1' : '0' }}"
                                            data-eta="{{ $zone['eta_offset'] }}"
                                            data-pct="{{ match($zCode) {
                                                'banda_aceh' => 5,
                                                'aceh'       => 20,
                                                'sumut'      => 38,
                                                'sumatera'   => 52,
                                                'jawa_bali'  => 68,
                                                'kalimantan_sulawesi' => 82,
                                                'papua_maluku' => 97,
                                                default      => 50
                                            } }}"
                                            {{ $selectedZone === $zCode ? 'selected' : '' }}>
                                        {{ $zone['label'] }}{{ $zone['extra'] > 0 ? ' (+Rp'.number_format($zone['extra'],0,',','.').')' : ' — Lokal' }}
                                    </option>
                                    @endforeach
                                </select>
                                <p class="text-[11px] text-stone-400 mt-1.5">
                                    💡 Ketik kotamu di kolom alamat — zona akan terdeteksi otomatis
                                </p>
                            </div>

                        </div>
                    </div>

                    {{-- ══════════════════════════════
                         SECTION 3: PILIH EKSPEDISI
                    ══════════════════════════════ --}}
                    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
                        <div class="border-b border-stone-100 px-6 py-4 flex items-center justify-between">
                            <h2 class="font-semibold text-stone-900 text-sm uppercase tracking-wider">🚚 Metode Pengiriman</h2>
                            <span id="zone-pill" class="text-[11px] font-semibold bg-stone-900 text-white px-3 py-1 rounded-full">
                                Tujuan: Banda Aceh
                            </span>
                        </div>

                        @php $selectedMethod = old('shipping_method', 'lumea_express'); @endphp

                        <div class="px-6 py-5 space-y-3" id="shipping-options">
                            @foreach ($shippingMethods as $code => $method)
                            <label class="ship-card {{ $selectedMethod === $code ? 'selected' : '' }}"
                                   data-code="{{ $code }}"
                                   id="card-{{ $code }}">

                                <input type="radio"
                                       name="shipping_method"
                                       value="{{ $code }}"
                                       data-base-cost="{{ $method['base_cost'] }}"
                                       data-aceh-only="{{ !empty($method['aceh_only']) ? '1' : '0' }}"
                                       data-flat="{{ !empty($method['flat']) ? '1' : '0' }}"
                                       data-label="{{ $method['label'] }}"
                                       {{ $selectedMethod === $code ? 'checked' : '' }}
                                       onchange="updateShippingSelection(this)"
                                       class="shrink-0 w-4 h-4">

                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-1.5 mb-0.5">
                                        <span class="font-semibold text-sm text-stone-900">{{ $method['label'] }}</span>
                                        @if(!empty($method['badge']))
                                        <span class="badge {{ $method['base_cost'] === 0 && !empty($method['flat']) ? 'badge-green' : (!empty($method['aceh_only']) ? 'badge-aceh' : 'badge-fast') }}">
                                            {{ $method['badge'] }}
                                        </span>
                                        @endif
                                        <span class="aceh-only-notice badge badge-lock hidden">Khusus Aceh</span>
                                    </div>
                                    <p class="text-xs text-stone-500">{{ $method['description'] }}</p>
                                    <p class="text-[11px] text-amber-700 font-medium mt-0.5 method-eta">⏱ {{ $method['eta'] }}</p>
                                </div>

                                <div class="text-right shrink-0">
                                    <span class="method-price font-bold text-sm {{ !empty($method['flat']) && $method['base_cost'] === 0 ? 'text-green-600' : 'text-stone-900' }}">
                                        {{ !empty($method['flat']) && $method['base_cost'] === 0 ? 'Gratis' : 'Rp'.number_format($method['base_cost'],0,',','.') }}
                                    </span>
                                    @if(!empty($method['aceh_only']))
                                    <p class="text-[10px] text-stone-400 mt-0.5">Area Aceh saja</p>
                                    @endif
                                </div>
                            </label>
                            @endforeach
                        </div>

                        {{-- Pickup info box --}}
                        <div id="pickup-info-box"
                             class="mx-6 mb-5 p-4 rounded-xl bg-green-50 border border-green-200 text-xs text-green-900 {{ $selectedMethod === 'pickup' ? '' : 'hidden' }}">
                            <p class="font-semibold mb-1">📍 Lokasi Butik LUMÉA</p>
                            <p>Jl. T. Nyak Arief / Kemang Raya, Banda Aceh</p>
                            <p class="text-green-700 mt-1">Buka setiap hari 10.00–21.00 WIB • Tunjukkan nomor pesanan ke staf kami.</p>
                        </div>
                    </div>

                </div>

                {{-- RIGHT COLUMN: 2/5 — Summary --}}
                <div class="lg:col-span-2">
                    <div class="summary-sticky">
                        <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">

                            <div class="border-b border-stone-100 px-6 py-4">
                                <h2 class="font-semibold text-stone-900 text-sm uppercase tracking-wider">🛒 Ringkasan Pesanan</h2>
                            </div>

                            {{-- Items list --}}
                            <div id="checkout-items" class="px-6 py-4 space-y-3 max-h-56 overflow-y-auto">
                                <p class="text-stone-400 text-sm">Memuat keranjang…</p>
                            </div>

                            {{-- Ongkir breakdown — Shopee style --}}
                            <div class="px-6 pb-2 pt-1">
                                <div class="bg-stone-50 rounded-xl border border-stone-200 p-4 space-y-2.5 text-sm">

                                    <div class="flex justify-between text-stone-600">
                                        <span>Subtotal Produk</span>
                                        <span id="checkout-subtotal" class="font-medium">Rp0</span>
                                    </div>

                                    {{-- Ongkir row — highlighted --}}
                                    <div class="flex justify-between items-start gap-2">
                                        <div class="text-stone-600">
                                            <span>Ongkos Kirim</span>
                                            <p class="text-[10px] text-stone-400 mt-0.5" id="checkout-shipping-name">-</p>
                                        </div>
                                        <span id="checkout-shipping-cost"
                                              class="font-semibold whitespace-nowrap text-stone-900">
                                            Rp0
                                        </span>
                                    </div>

                                    {{-- Zone surcharge info --}}
                                    <div id="zone-surcharge-row" class="hidden">
                                        <div class="flex items-center gap-1.5 text-[11px] text-amber-700 bg-amber-50 border border-amber-100 rounded-lg px-2.5 py-1.5">
                                            <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                            Biaya jarak: <strong id="zone-surcharge-amt"></strong>
                                        </div>
                                    </div>

                                    <div class="border-t border-stone-200 pt-2.5">
                                        <div class="flex justify-between items-center">
                                            <span class="font-bold text-stone-900">Total Pembayaran</span>
                                            <span id="checkout-total" class="text-xl font-bold text-amber-800 slide-in">Rp0</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="px-6 pb-6 pt-4">
                                <button type="submit"
                                        id="checkout-button"
                                        disabled
                                        class="w-full bg-stone-900 text-white py-4 rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-amber-800 transition disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer">
                                    Lanjutkan Pembayaran
                                </button>
                                <p class="text-[11px] text-stone-400 text-center mt-3 flex items-center justify-center gap-1">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                                    Pembayaran aman via Midtrans
                                </p>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </form>
    </main>

    <script>
    // ─── Zone % distance mapping ──────────────────────────────────────────────
    const ZONE_PCT = {
        banda_aceh:           5,
        aceh:                20,
        sumut:               38,
        sumatera:            52,
        jawa_bali:           68,
        kalimantan_sulawesi: 82,
        papua_maluku:        97,
    };

    // ─── DOM refs ─────────────────────────────────────────────────────────────
    const cart            = JSON.parse(localStorage.getItem('zuhad_cart') || '[]');
    const itemsContainer  = document.getElementById('checkout-items');
    const subtotalEl      = document.getElementById('checkout-subtotal');
    const shipNameEl      = document.getElementById('checkout-shipping-name');
    const shipCostEl      = document.getElementById('checkout-shipping-cost');
    const totalEl         = document.getElementById('checkout-total');
    const cartInput       = document.getElementById('cart-data');
    const checkoutBtn     = document.getElementById('checkout-button');
    const addressInput    = document.getElementById('address-input');
    const addressLabel    = document.getElementById('address-label');
    const pickupInfoBox   = document.getElementById('pickup-info-box');
    const zoneSelect      = document.getElementById('shipping-zone');
    const zonePill        = document.getElementById('zone-pill');
    const zoneDistFill    = document.getElementById('zone-distance-fill');
    const zoneDestName    = document.getElementById('zone-dest-name');
    const zoneEtaText     = document.getElementById('zone-eta-text');
    const zoneSurchargeRow= document.getElementById('zone-surcharge-row');
    const zoneSurchargeAmt= document.getElementById('zone-surcharge-amt');
    const zoneDetectHint  = document.getElementById('zone-detect-hint');
    const zoneDetectText  = document.getElementById('zone-detect-text');

    let productsSubtotal      = 0;
    let userManuallyPickedZone = false;

    // ─── Helpers ──────────────────────────────────────────────────────────────
    function rupiah(n) {
        return 'Rp' + Number(n).toLocaleString('id-ID');
    }

    function escapeHtml(v) {
        return String(v).replace(/[&<>"']/g, c => ({
            '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'
        })[c]);
    }

    function getZoneInfo() {
        const opt = zoneSelect.options[zoneSelect.selectedIndex];
        return {
            code:   opt.value,
            label:  opt.text.split('(')[0].replace('—','').trim(),
            extra:  Number(opt.dataset.extra  || 0),
            isAceh: opt.dataset.isAceh === '1',
            eta:    opt.dataset.eta    || '',
            pct:    Number(opt.dataset.pct    || 50),
        };
    }

    function getCheckedRadio() {
        return document.querySelector('input[name="shipping_method"]:checked');
    }

    function calculateMethodCost(radio, zone) {
        const base   = Number(radio.dataset.baseCost || 0);
        const isFlat = radio.dataset.flat === '1';
        return isFlat ? base : base + zone.extra;
    }

    // ─── Flash price animation ─────────────────────────────────────────────
    function flashEl(el) {
        el.classList.remove('price-flash');
        void el.offsetWidth;
        el.classList.add('price-flash');
    }

    // ─── Update zone bar + labels ─────────────────────────────────────────
    function updateZoneVisuals(zone) {
        zoneDistFill.style.width = zone.pct + '%';
        zoneDestName.textContent = zone.label;
        zoneEtaText.textContent  = zone.eta;
        if (zonePill) zonePill.textContent = 'Tujuan: ' + zone.label;
    }

    // ─── Refresh all shipping card prices ────────────────────────────────
    function refreshMethodPrices() {
        const zone = getZoneInfo();
        updateZoneVisuals(zone);

        let needSwitch = false;
        const checkedRadio = getCheckedRadio();

        document.querySelectorAll('.ship-card').forEach(card => {
            const radio    = card.querySelector('input[type="radio"]');
            const priceEl  = card.querySelector('.method-price');
            const noticeEl = card.querySelector('.aceh-only-notice');
            const acehOnly = radio.dataset.acehOnly === '1';
            const isFlat   = radio.dataset.flat     === '1';
            const base     = Number(radio.dataset.baseCost || 0);
            const cost     = isFlat ? base : base + zone.extra;

            // Price label
            if (isFlat && base === 0) {
                priceEl.textContent = 'Gratis';
            } else {
                priceEl.textContent = rupiah(cost);
            }
            flashEl(priceEl);

            // Aceh-only handling
            if (acehOnly && !zone.isAceh) {
                noticeEl.classList.remove('hidden');
                card.classList.add('disabled-card');
                radio.disabled = true;
                if (radio.checked) needSwitch = true;
            } else {
                noticeEl.classList.add('hidden');
                card.classList.remove('disabled-card');
                radio.disabled = false;
            }
        });

        // If currently selected method is now disabled, switch to jne_reg
        if (needSwitch) {
            const fallback = document.querySelector('input[value="jne_reg"]');
            if (fallback) {
                fallback.checked = true;
                updateShippingSelection(fallback);
            }
        }
    }

    // ─── Update totals in sidebar ────────────────────────────────────────
    function updateTotals() {
        const zone    = getZoneInfo();
        const checked = getCheckedRadio();
        if (!checked) return;

        const cost  = calculateMethodCost(checked, zone);
        const extra = (checked.dataset.flat === '1') ? 0 : zone.extra;
        const total = productsSubtotal + cost;

        subtotalEl.textContent   = rupiah(productsSubtotal);
        shipCostEl.textContent   = cost === 0 ? 'Gratis' : rupiah(cost);
        shipNameEl.textContent   = checked.dataset.label || '-';
        totalEl.textContent      = rupiah(total);

        // Surcharge info row
        if (extra > 0 && checked.dataset.flat !== '1') {
            zoneSurchargeRow.classList.remove('hidden');
            zoneSurchargeAmt.textContent = rupiah(extra) + ' (jarak wilayah)';
        } else {
            zoneSurchargeRow.classList.add('hidden');
        }

        flashEl(totalEl);
    }

    // ─── Shipping card selection ─────────────────────────────────────────
    function updateShippingSelection(radio) {
        document.querySelectorAll('.ship-card').forEach(c => c.classList.remove('selected'));
        const parentCard = radio.closest('.ship-card');
        if (parentCard) parentCard.classList.add('selected');

        if (radio.value === 'pickup') {
            pickupInfoBox.classList.remove('hidden');
            addressInput.required = false;
            addressLabel.textContent = 'Catatan (Opsional — Ambil di Tempat)';
        } else {
            pickupInfoBox.classList.add('hidden');
            addressInput.required = true;
            addressLabel.textContent = 'Alamat Lengkap';
        }

        updateTotals();
    }

    // ─── Zone change handler ─────────────────────────────────────────────
    function onZoneChange(isManual) {
        if (isManual) userManuallyPickedZone = true;
        refreshMethodPrices();
        updateTotals();
    }

    // ─── Auto-detect zone from typed address ────────────────────────────
    function autoDetectZoneFromAddress(text) {
        if (userManuallyPickedZone) return;
        const addr = (text || '').toLowerCase();
        if (!addr || addr.length < 4) return;

        let detected = null;

        if (/(papua|jayapura|sorong|merauke|maluku|ambon|ternate|ntt|kupang|ntb|lombok|mataram|flores|ende|maumere)/i.test(addr)) {
            detected = 'papua_maluku';
        } else if (/(kalimantan|banjarmasin|balikpapan|samarinda|pontianak|palangkaraya|sulawesi|makassar|manado|palu|kendari|gorontalo|mamuju)/i.test(addr)) {
            detected = 'kalimantan_sulawesi';
        } else if (/(jakarta|bogor|depok|tangerang|bekasi|bandung|jawa|semarang|yogyakarta|jogja|solo|surabaya|malang|banten|bali|denpasar|jember|kediri)/i.test(addr)) {
            detected = 'jawa_bali';
        } else if (/(padang|pekanbaru|riau|jambi|palembang|bengkulu|lampung|batam|kepri|bangka|sumbar|sumsel|muara enim)/i.test(addr)) {
            detected = 'sumatera';
        } else if (/(medan|binjai|deli serdang|siantar|sumut|sumatera utara|nias|sibolga|tebing tinggi)/i.test(addr)) {
            detected = 'sumut';
        } else if (/(lhokseumawe|langsa|sabang|meulaboh|pidie|bireuen|takengon|subulussalam|nagan|aceh timur|aceh utara|aceh barat|aceh selatan|aceh tengah|aceh tamiang|simeulue|singkil)/i.test(addr)) {
            detected = 'aceh';
        } else if (/(banda aceh|aceh besar|darussalam|ulee kareng|syiah kuala|lampineung|blang oi|peunayong)/i.test(addr)) {
            detected = 'banda_aceh';
        }

        if (detected && zoneSelect.value !== detected) {
            zoneSelect.value = detected;
            onZoneChange(false);

            // Show hint
            const labels = {
                banda_aceh:'Banda Aceh & Aceh Besar',
                aceh:'Aceh (Luar Banda Aceh)',
                sumut:'Sumatera Utara',
                sumatera:'Sumatera Lainnya',
                jawa_bali:'Jawa & Bali',
                kalimantan_sulawesi:'Kalimantan & Sulawesi',
                papua_maluku:'Papua, Maluku & NTT',
            };
            if (zoneDetectHint && zoneDetectText) {
                zoneDetectText.textContent = 'Zona terdeteksi: ' + (labels[detected] || detected);
                zoneDetectHint.style.removeProperty('display');
                setTimeout(() => zoneDetectHint.style.setProperty('display','none','important'), 4000);
            }
        }
    }

    // ─── Render cart items ───────────────────────────────────────────────
    function renderCheckout() {
        if (!Array.isArray(cart) || cart.length === 0) {
            itemsContainer.innerHTML = '<p class="text-red-500 text-sm">Keranjang masih kosong.</p>';
            return;
        }

        productsSubtotal = 0;

        itemsContainer.innerHTML = cart.map(item => {
            const sub = Number(item.price) * Number(item.qty);
            productsSubtotal += sub;
            return `
                <div class="flex justify-between items-start gap-3 text-sm">
                    <div class="flex items-center gap-2 min-w-0">
                        ${item.image ? `<img src="${escapeHtml(item.image)}" class="w-10 h-10 rounded-lg object-cover border border-stone-200 shrink-0">` : ''}
                        <div class="min-w-0">
                            <p class="font-medium text-stone-900 truncate">${escapeHtml(item.name)}</p>
                            <p class="text-stone-400 text-xs">${item.qty} × ${rupiah(item.price)}</p>
                        </div>
                    </div>
                    <p class="font-semibold text-stone-900 whitespace-nowrap">${rupiah(sub)}</p>
                </div>`;
        }).join('<div class="border-t border-stone-100"></div>');

        cartInput.value = JSON.stringify(cart.map(i => ({ id: i.id, qty: i.qty })));

        refreshMethodPrices();
        updateTotals();
        checkoutBtn.disabled = false;
    }

    // ─── Init ────────────────────────────────────────────────────────────
    renderCheckout();

    if (addressInput && addressInput.value) {
        autoDetectZoneFromAddress(addressInput.value);
    }

    const initChecked = getCheckedRadio();
    if (initChecked) updateShippingSelection(initChecked);
    </script>

</body>
</html>

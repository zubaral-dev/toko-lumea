<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Flash Sale — LUMÉA Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-100 text-stone-800">
<div class="min-h-screen md:flex">

    <!-- SIDEBAR -->
    @include('admin.partials.sidebar', ['active' => 'flash-sales'])

    <!-- KONTEN UTAMA -->
    <main class="min-w-0 flex-1 p-5 md:p-10">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs uppercase tracking-[.25em] text-amber-700">Promosi & Diskon Terbatas</p>
                <h1 class="mt-2 font-serif text-3xl font-bold">Kelola Flash Sale</h1>
                <p class="mt-2 text-sm text-stone-500">
                    Atur promo diskon countdown dan alokasi stok untuk etalase Flash Sale.
                </p>
            </div>
            <button type="button"
                    onclick="openCreateModal()"
                    class="rounded bg-stone-900 px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-white hover:bg-amber-800 transition flex items-center gap-2 w-fit">
                <span>⚡</span>
                <span>+ Buat Flash Sale Baru</span>
            </button>
        </div>

        @if (session('success'))
            <div class="mt-6 rounded bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-6 rounded bg-red-50 border border-red-200 p-4 text-sm text-red-800">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- TABEL FLASH SALE -->
        <div class="mt-8 overflow-hidden rounded bg-white shadow-sm border border-stone-200">
            <div class="p-6 border-b border-stone-100 flex justify-between items-center">
                <h2 class="font-serif text-lg font-bold text-stone-900">
                    Daftar Promo Flash Sale ({{ $flashSales->total() }})
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase tracking-wider text-stone-500">
                        <tr>
                            <th class="px-6 py-4">Produk</th>
                            <th class="px-6 py-4">Harga Normal</th>
                            <th class="px-6 py-4">Diskon & Harga Promo</th>
                            <th class="px-6 py-4 text-center">Stok Promo</th>
                            <th class="px-6 py-4">Periode Promo</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($flashSales as $sale)
                            @php
                                $now = now();
                                $isOngoing = $sale->is_active && $sale->start_time <= $now && $sale->end_time >= $now && ($sale->stock_promo - $sale->stock_sold) > 0;
                                $isUpcoming = $sale->is_active && $sale->start_time > $now;
                                $isEnded = $sale->end_time < $now || ($sale->stock_promo - $sale->stock_sold) <= 0 || !$sale->is_active;
                            @endphp
                            <tr class="hover:bg-stone-50/70 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @if ($sale->product->image)
                                            <img src="{{ asset('storage/' . $sale->product->image) }}" alt="{{ $sale->product->name }}" class="h-12 w-12 rounded object-cover border border-stone-200">
                                        @else
                                            <div class="h-12 w-12 rounded bg-stone-100 border border-stone-200 flex items-center justify-center text-stone-400 text-xs font-serif">
                                                L
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-semibold text-stone-900">{{ $sale->product->name }}</p>
                                            <span class="text-[11px] text-stone-400">ID: #{{ $sale->product->id }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-mono text-xs text-stone-500 line-through">
                                    Rp{{ number_format($sale->product->price, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <span class="rounded bg-red-100 text-red-700 px-2 py-0.5 text-xs font-bold">
                                            -{{ round($sale->discount_percentage) }}%
                                        </span>
                                        <span class="font-serif font-bold text-amber-800 text-sm">
                                            Rp{{ number_format($sale->discounted_price, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="inline-block text-left w-28">
                                        <div class="flex justify-between text-[11px] mb-1">
                                            <span class="text-stone-500">Sisa: <strong class="text-stone-800">{{ $sale->stock_remaining }}</strong></span>
                                            <span class="text-stone-400">/ {{ $sale->stock_promo }}</span>
                                        </div>
                                        <div class="w-full bg-stone-200 rounded-full h-1.5 overflow-hidden">
                                            <div class="bg-amber-600 h-1.5 rounded-full" style="width: {{ $sale->sold_percentage }}%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <p class="text-stone-700 font-medium">{{ $sale->start_time->format('d M Y, H:i') }}</p>
                                    <p class="text-stone-400 mt-0.5">s/d {{ $sale->end_time->format('d M Y, H:i') }}</p>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if ($isOngoing)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 text-emerald-800 px-2.5 py-1 text-[11px] font-semibold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                            Sedang Berlangsung
                                        </span>
                                    @elseif ($isUpcoming)
                                        <span class="inline-block rounded-full bg-amber-100 text-amber-800 px-2.5 py-1 text-[11px] font-semibold">
                                            Akan Datang
                                        </span>
                                    @else
                                        <span class="inline-block rounded-full bg-stone-100 text-stone-500 px-2.5 py-1 text-[11px] font-semibold">
                                            Berakhir / Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button"
                                                onclick="openEditModal({{ $sale->id }}, {{ $sale->discount_percentage }}, '{{ $sale->start_time->format('Y-m-d\TH:i') }}', '{{ $sale->end_time->format('Y-m-d\TH:i') }}', {{ $sale->stock_promo }}, {{ $sale->is_active ? 1 : 0 }}, '{{ addslashes($sale->product->name) }}', {{ $sale->product->price }})"
                                                class="rounded border border-stone-300 px-3 py-1.5 text-xs text-stone-700 hover:bg-stone-100 transition">
                                            Edit
                                        </button>

                                        <form action="{{ route('admin.flash-sales.destroy', $sale) }}"
                                              method="POST"
                                              class="confirm-form" data-message="Hapus promo Flash Sale untuk {{ $sale->product->name }}?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded bg-red-50 text-red-700 border border-red-200 px-3 py-1.5 text-xs hover:bg-red-100 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-stone-500">
                                    Belum ada promo Flash Sale. Klik tombol "+ Buat Flash Sale Baru" di atas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($flashSales->hasPages())
                <div class="p-6 border-t border-stone-100">
                    {{ $flashSales->links() }}
                </div>
            @endif
        </div>
    </main>
</div>

<!-- MODAL TAMBAH FLASH SALE -->
<div id="create-modal" class="fixed inset-0 z-50 hidden bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-lg w-full p-6 shadow-2xl">
        <h3 class="font-serif text-lg font-bold mb-4 pb-2 border-b text-stone-900">Buat Promo Flash Sale Baru</h3>
        
        <form action="{{ route('admin.flash-sales.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-2">Pilih Produk <span class="text-red-500">*</span></label>
                <select name="product_id"
                        id="create_product_id"
                        required
                        onchange="updateCreatePricePreview()"
                        class="w-full rounded border border-stone-300 p-2.5 text-xs bg-white outline-none focus:border-amber-700">
                    <option value="">-- Pilih Produk yang Dipromosikan --</option>
                    @foreach ($products as $p)
                        <option value="{{ $p->id }}" data-price="{{ $p->price }}">{{ $p->name }} — Rp{{ number_format($p->price, 0, ',', '.') }} (Stok Toko: {{ $p->stock }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-2">Diskon (%) <span class="text-red-500">*</span></label>
                    <input type="number"
                           name="discount_percentage"
                           id="create_discount"
                           min="1"
                           max="99"
                           value="30"
                           required
                           oninput="updateCreatePricePreview()"
                           class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-2">Estimasi Harga Promo</label>
                    <div id="create_price_preview" class="p-2.5 bg-amber-50 rounded border border-amber-200 text-amber-900 font-serif font-bold text-xs">
                        Pilih produk dahulu
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-2">Waktu Mulai <span class="text-red-500">*</span></label>
                    <input type="datetime-local"
                           name="start_time"
                           value="{{ now()->format('Y-m-d\TH:i') }}"
                           required
                           class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-2">Waktu Berakhir <span class="text-red-500">*</span></label>
                    <input type="datetime-local"
                           name="end_time"
                           value="{{ now()->addDays(2)->format('Y-m-d\TH:i') }}"
                           required
                           class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-2">Alokasi Stok Promo (Unit) <span class="text-red-500">*</span></label>
                <input type="number"
                       name="stock_promo"
                       min="1"
                       value="10"
                       required
                       class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700">
                <p class="mt-1 text-[11px] text-stone-400">Jumlah kuota yang dijual dengan harga Flash Sale.</p>
            </div>

            <div class="pt-2 flex items-center">
                <label class="flex items-center gap-2 text-xs text-stone-700 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-stone-300 text-amber-800 focus:ring-amber-700">
                    <span class="font-medium">Aktifkan promo segera</span>
                </label>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t">
                <button type="button" onclick="closeCreateModal()" class="rounded border px-4 py-2 text-xs text-stone-700 hover:bg-stone-50">
                    Batal
                </button>
                <button type="submit" class="rounded bg-stone-900 text-white px-5 py-2 text-xs font-semibold uppercase tracking-wider hover:bg-amber-800 transition">
                    Simpan Flash Sale
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT FLASH SALE -->
<div id="edit-modal" class="fixed inset-0 z-50 hidden bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-lg w-full p-6 shadow-2xl">
        <h3 class="font-serif text-lg font-bold mb-4 pb-2 border-b text-stone-900">Edit Promo Flash Sale</h3>
        
        <form id="edit-form" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <span class="block text-xs text-stone-400 mb-1">Produk</span>
                <p id="edit_product_name" class="font-semibold text-stone-900 text-sm"></p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-2">Diskon (%) <span class="text-red-500">*</span></label>
                    <input type="number"
                           name="discount_percentage"
                           id="edit_discount"
                           min="1"
                           max="99"
                           required
                           oninput="updateEditPricePreview()"
                           class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-2">Estimasi Harga Promo</label>
                    <div id="edit_price_preview" class="p-2.5 bg-amber-50 rounded border border-amber-200 text-amber-900 font-serif font-bold text-xs">
                        -
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-2">Waktu Mulai <span class="text-red-500">*</span></label>
                    <input type="datetime-local"
                           name="start_time"
                           id="edit_start_time"
                           required
                           class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-2">Waktu Berakhir <span class="text-red-500">*</span></label>
                    <input type="datetime-local"
                           name="end_time"
                           id="edit_end_time"
                           required
                           class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-2">Alokasi Stok Promo (Unit) <span class="text-red-500">*</span></label>
                <input type="number"
                       name="stock_promo"
                       id="edit_stock_promo"
                       min="1"
                       required
                       class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700">
            </div>

            <div class="pt-2 flex items-center">
                <label class="flex items-center gap-2 text-xs text-stone-700 cursor-pointer">
                    <input type="checkbox" name="is_active" id="edit_is_active" value="1" class="rounded border-stone-300 text-amber-800 focus:ring-amber-700">
                    <span class="font-medium">Status Aktif</span>
                </label>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t">
                <button type="button" onclick="closeEditModal()" class="rounded border px-4 py-2 text-xs text-stone-700 hover:bg-stone-50">
                    Batal
                </button>
                <button type="submit" class="rounded bg-stone-900 text-white px-5 py-2 text-xs font-semibold uppercase tracking-wider hover:bg-amber-800 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentEditPrice = 0;

    function openCreateModal() {
        document.getElementById('create-modal').classList.remove('hidden');
        updateCreatePricePreview();
    }
    function closeCreateModal() {
        document.getElementById('create-modal').classList.add('hidden');
    }

    function updateCreatePricePreview() {
        const select = document.getElementById('create_product_id');
        const discountInput = document.getElementById('create_discount');
        const preview = document.getElementById('create_price_preview');
        
        const option = select.options[select.selectedIndex];
        if (option && option.dataset.price) {
            const price = parseFloat(option.dataset.price);
            const discount = parseFloat(discountInput.value) || 0;
            const discounted = Math.round(price * (1 - (discount / 100)));
            preview.innerText = 'Rp' + discounted.toLocaleString('id-ID');
        } else {
            preview.innerText = 'Pilih produk dahulu';
        }
    }

    function openEditModal(id, discount, start, end, stock, isActive, productName, price) {
        document.getElementById('edit-form').action = '/admin/flash-sales/' + id;
        document.getElementById('edit_product_name').innerText = productName + ' (Harga Normal: Rp' + parseFloat(price).toLocaleString('id-ID') + ')';
        document.getElementById('edit_discount').value = discount;
        document.getElementById('edit_start_time').value = start;
        document.getElementById('edit_end_time').value = end;
        document.getElementById('edit_stock_promo').value = stock;
        document.getElementById('edit_is_active').checked = isActive == 1;
        
        currentEditPrice = price;
        updateEditPricePreview();

        document.getElementById('edit-modal').classList.remove('hidden');
    }

    function updateEditPricePreview() {
        const discountInput = document.getElementById('edit_discount');
        const preview = document.getElementById('edit_price_preview');
        if (currentEditPrice > 0) {
            const discount = parseFloat(discountInput.value) || 0;
            const discounted = Math.round(currentEditPrice * (1 - (discount / 100)));
            preview.innerText = 'Rp' + discounted.toLocaleString('id-ID');
        }
    }

    function closeEditModal() {
        document.getElementById('edit-modal').classList.add('hidden');
    }
</script>
</body>
</html>

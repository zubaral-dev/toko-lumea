<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Akun Saya — LUMÉA Accessories</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f6f3ee] text-[#242321] min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <header class="sticky top-0 z-40 border-b border-stone-200 bg-[#f6f3ee]/95 backdrop-blur">
        <nav class="mx-auto flex max-w-7xl items-center justify-between gap-5 px-5 py-5">
            <a href="{{ route('home') }}" class="font-serif text-2xl tracking-[.18em]">
                LUMÉA
            </a>

            <div class="flex items-center gap-6 text-xs uppercase tracking-[.12em]">
                <a href="{{ route('home') }}" class="hover:text-amber-800 transition">
                    ← Kembali Belanja
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="rounded bg-stone-900 px-4 py-2 text-white hover:bg-amber-800 transition">
                        Keluar
                    </button>
                </form>
            </div>
        </nav>
    </header>

    <main class="mx-auto max-w-7xl flex-1 px-5 py-10 w-full">

        <!-- HEADER AKUN -->
        <div class="mb-10 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between border-b border-stone-300 pb-8">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[.25em] text-amber-800">
                    Dashboard Pelanggan
                </p>
                <h1 class="font-serif text-3xl font-bold mt-1 text-stone-900">
                    Selamat Datang, {{ $user->name }}
                </h1>
                <p class="text-xs text-stone-500 mt-1">
                    {{ $user->email }} @if($user->phone) • {{ $user->phone }} @endif
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="rounded bg-stone-900 px-5 py-2.5 text-xs text-white hover:bg-amber-800 transition uppercase tracking-wider">
                    Jelajahi Koleksi Perhiasan
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-8 rounded bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800 flex items-center justify-between">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-8 rounded bg-red-50 border border-red-200 p-4 text-sm text-red-800 flex items-center justify-between">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-8 rounded bg-red-50 border border-red-200 p-4 text-sm text-red-800">
                <p class="font-semibold mb-1">Perhatian:</p>
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- STATISTIK PESANAN -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
            <div class="bg-white p-5 rounded-lg border border-stone-200 shadow-sm">
                <p class="text-[11px] text-stone-500 uppercase tracking-wider">Total Pesanan</p>
                <p class="text-2xl font-bold font-serif text-stone-900 mt-1">{{ $counts['all'] }}</p>
            </div>
            <div class="bg-white p-5 rounded-lg border border-stone-200 shadow-sm">
                <p class="text-[11px] text-amber-700 uppercase tracking-wider font-semibold">Menunggu Bayar</p>
                <p class="text-2xl font-bold font-serif text-amber-700 mt-1">{{ $counts['pending'] }}</p>
            </div>
            <div class="bg-white p-5 rounded-lg border border-stone-200 shadow-sm">
                <p class="text-[11px] text-emerald-700 uppercase tracking-wider font-semibold">Sedang Diproses/Kirim</p>
                <p class="text-2xl font-bold font-serif text-emerald-700 mt-1">{{ $counts['paid'] }}</p>
            </div>
            <div class="bg-white p-5 rounded-lg border border-stone-200 shadow-sm">
                <p class="text-[11px] text-purple-700 uppercase tracking-wider font-semibold">Pesanan Selesai</p>
                <p class="text-2xl font-bold font-serif text-purple-700 mt-1">{{ $counts['completed'] }}</p>
            </div>
        </div>

        <!-- LAYOUT UTAMA: TABEL PESANAN & FORM PROFIL -->
        <div class="grid lg:grid-cols-3 gap-10">

            <!-- KOLOM KIRI: DAFTAR PESANAN SAYA -->
            <div class="lg:col-span-2 space-y-6">

                <div class="flex items-center justify-between pb-3 border-b border-stone-300">
                    <h2 class="font-serif text-2xl font-bold text-stone-900">
                        Riwayat Pesanan Saya
                    </h2>

                    <!-- FILTER STATUS -->
                    <div class="flex gap-2 text-xs">
                        <a href="{{ route('user.dashboard') }}"
                           class="rounded-full px-3 py-1 border transition {{ empty($status) || $status === 'all' ? 'bg-stone-900 text-white border-stone-900' : 'bg-white text-stone-600 border-stone-200 hover:bg-stone-50' }}">
                            Semua
                        </a>
                        <a href="{{ route('user.dashboard', ['status' => 'pending']) }}"
                           class="rounded-full px-3 py-1 border transition {{ $status === 'pending' ? 'bg-amber-700 text-white border-amber-700' : 'bg-white text-stone-600 border-stone-200 hover:bg-stone-50' }}">
                            Belum Bayar
                        </a>
                        <a href="{{ route('user.dashboard', ['status' => 'paid']) }}"
                           class="rounded-full px-3 py-1 border transition {{ $status === 'paid' ? 'bg-emerald-700 text-white border-emerald-700' : 'bg-white text-stone-600 border-stone-200 hover:bg-stone-50' }}">
                            Lunas
                        </a>
                    </div>
                </div>

                @forelse ($orders as $order)
                    <div class="bg-white rounded-lg border border-stone-200 shadow-sm overflow-hidden">
                        <!-- HEADER KARTU ORDER -->
                        <div class="p-4 sm:p-5 bg-stone-50/70 border-b border-stone-200 flex flex-wrap items-center justify-between gap-3 text-xs">
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="font-mono font-bold text-stone-900">
                                    {{ $order->order_code }}
                                </span>
                                <span class="text-stone-400">•</span>
                                <span class="text-stone-500">
                                    {{ $order->created_at->format('d M Y, H:i') }} WIB
                                </span>
                            </div>

                            @php
                                $badgeClasses = match($order->status) {
                                    'paid' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                    'shipped' => 'bg-blue-100 text-blue-800 border-blue-200',
                                    'completed' => 'bg-purple-100 text-purple-800 border-purple-200',
                                    'canceled', 'expired' => 'bg-red-100 text-red-800 border-red-200',
                                    default => 'bg-amber-100 text-amber-800 border-amber-200',
                                };
                                $statusLabel = match($order->status) {
                                    'paid' => 'Lunas (Sedang Diproses)',
                                    'shipped' => 'Sedang Dikirim',
                                    'completed' => 'Selesai',
                                    'canceled' => 'Dibatalkan',
                                    'expired' => 'Kedaluwarsa',
                                    default => 'Menunggu Pembayaran',
                                };
                            @endphp
                            <span class="inline-block rounded-full border px-3 py-1 text-[11px] font-semibold {{ $badgeClasses }}">
                                {{ $statusLabel }}
                            </span>
                        </div>

                        <!-- ITEMS DI DALAM PESANAN -->
                        <div class="p-4 sm:p-5 divide-y divide-stone-100">
                            @foreach ($order->items as $item)
                                <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        <div class="h-14 w-14 flex-shrink-0 overflow-hidden rounded bg-stone-100 border border-stone-200">
                                            @if ($item->product && $item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}"
                                                     alt="{{ $item->product_name }}"
                                                     class="h-full w-full object-cover">
                                            @else
                                                <div class="flex h-full w-full items-center justify-center text-[9px] text-stone-400">
                                                    Foto
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-serif text-sm font-semibold text-stone-900">
                                                {{ $item->product_name }}
                                            </p>
                                            <p class="text-xs text-stone-500 mt-0.5">
                                                {{ $item->quantity }} pcs × Rp{{ number_format($item->price, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </div>
                                    <p class="font-semibold text-sm text-stone-900">
                                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                    </p>
                                </div>
                            @endforeach
                        </div>

                        <!-- RESI PENGIRIMAN BILA ADA -->
                        @if ($order->tracking_number)
                            <div class="mx-4 sm:mx-5 mb-4 p-3 bg-blue-50 border border-blue-200 rounded text-xs text-blue-900">
                                <span class="font-semibold">📦 Pengiriman:</span>
                                Kurir {{ $order->courier ?? 'Ekspedisi' }} — No. Resi:
                                <span class="font-mono font-bold select-all bg-white px-2 py-0.5 rounded border border-blue-300 ml-1">
                                    {{ $order->tracking_number }}
                                </span>
                            </div>
                        @endif

                        <!-- FOOTER KARTU ORDER & TOMBOL AKSI -->
                        <div class="p-4 sm:p-5 bg-stone-50/50 border-t border-stone-200 flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <span class="text-xs text-stone-500">Total Pembayaran:</span>
                                <span class="ml-2 font-serif text-lg font-bold text-amber-800">
                                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="flex items-center gap-3">
                                @if ($order->status === 'pending')
                                    <a href="{{ route('user.orders.pay', $order) }}"
                                       class="rounded bg-amber-700 px-5 py-2.5 text-xs font-semibold text-white hover:bg-amber-800 transition uppercase tracking-wider shadow-sm">
                                        Bayar Sekarang →
                                    </a>
                                @elseif ($order->status === 'paid' || $order->status === 'shipped')
                                    <span class="text-xs text-emerald-700 font-medium flex items-center gap-1">
                                        ✓ Pembayaran Berhasil Diproses
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-lg p-12 text-center border border-stone-200 shadow-sm">
                        <p class="font-serif text-lg text-stone-600 mb-2">Belum ada riwayat pesanan</p>
                        <p class="text-xs text-stone-400 mb-6">Pilih aksesoris favoritmu dan lakukan pesanan pertama sekarang.</p>
                        <a href="{{ route('home') }}" class="rounded bg-stone-900 px-6 py-3 text-xs text-white hover:bg-amber-800 transition uppercase tracking-wider">
                            Mulai Belanja Sekarang
                        </a>
                    </div>
                @endforelse

                @if ($orders->hasPages())
                    <div class="mt-6">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>

            <!-- KOLOM KANAN: PROFIL & ALAMAT PENGIRIMAN -->
            <div class="space-y-6">
                <div class="bg-white rounded-lg border border-stone-200 shadow-sm p-6">
                    <h2 class="font-serif text-xl font-bold text-stone-900 mb-2 pb-3 border-b">
                        Data Diri & Alamat Pengiriman
                    </h2>
                    <p class="text-xs text-stone-500 mb-6">
                        Data ini otomatis digunakan saat Anda melakukan checkout di toko kami.
                    </p>

                    <form action="{{ route('user.profile.update') }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Lengkap</label>
                            <input type="text"
                                   name="name"
                                   value="{{ old('name', $user->name) }}"
                                   required
                                   class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">Alamat Email</label>
                            <input type="email"
                                   value="{{ $user->email }}"
                                   disabled
                                   class="w-full rounded border border-stone-200 bg-stone-100 p-2.5 text-xs text-stone-500 cursor-not-allowed">
                            <p class="text-[10px] text-stone-400 mt-1">Email digunakan sebagai ID akun masuk.</p>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">Nomor WhatsApp</label>
                            <input type="text"
                                   name="phone"
                                   value="{{ old('phone', $user->phone) }}"
                                   placeholder="Contoh: 081234567890"
                                   class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">Alamat Lengkap Pengiriman</label>
                            <textarea name="address"
                                      rows="4"
                                      placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota, kode pos"
                                      class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700">{{ old('address', $user->address) }}</textarea>
                        </div>

                        <div class="border-t pt-4">
                            <p class="text-xs font-semibold text-stone-700 mb-2">Ubah Kata Sandi (Opsional)</p>
                            <div class="space-y-2">
                                <input type="password"
                                       name="password"
                                       placeholder="Password baru (kosongkan jika tidak ingin ganti)"
                                       class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700">
                                <input type="password"
                                       name="password_confirmation"
                                       placeholder="Ulangi password baru"
                                       class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700">
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full rounded bg-stone-900 py-3 text-xs font-semibold uppercase tracking-wider text-white hover:bg-amber-800 transition">
                            Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>

        </div>

    </main>

    <!-- FOOTER -->
    <footer class="mt-20 border-t border-stone-200 bg-white px-5 py-6 text-center text-xs text-stone-400">
        <p class="font-serif text-lg tracking-[.2em] text-stone-900">
            LUMÉA
        </p>
        <p class="mt-1">
            © {{ date('Y') }} LUMÉA Accessories. Seluruh Hak Cipta Dilindungi.
        </p>
    </footer>

    @include('components.live-chat-widget')

</body>
</html>

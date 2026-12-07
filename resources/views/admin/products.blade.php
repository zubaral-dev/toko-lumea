<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk — LUMÉA Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-100 text-stone-800">
<div class="min-h-screen md:flex">
    <!-- SIDEBAR -->
    @include('admin.partials.sidebar', ['active' => 'products'])

    <main class="min-w-0 flex-1 p-5 md:p-10">
        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs uppercase tracking-[.25em] text-amber-700">Inventaris toko</p>
                <h1 class="mt-2 font-serif text-3xl">Kelola Produk</h1>
                <p class="mt-2 text-sm text-stone-500">Tambah, perbarui, dan hapus produk LUMÉA.</p>
            </div>
            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center justify-center bg-stone-900 px-5 py-3 text-sm text-white hover:bg-amber-800">+ Tambah Produk</a>
        </div>

        @if(session('success'))
            <div class="mb-6 rounded border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif

        <div class="mb-8 grid gap-4 sm:grid-cols-2">
            <div class="rounded bg-white p-6 shadow-sm">
                <p class="text-sm text-stone-500">Total Produk</p>
                <p class="mt-2 text-3xl font-semibold">{{ $totalProducts }}</p>
            </div>
            <div class="rounded bg-white p-6 shadow-sm">
                <p class="text-sm text-stone-500">Total Kategori</p>
                <p class="mt-2 text-3xl font-semibold">{{ $totalCategories }}</p>
            </div>
        </div>

        <div class="overflow-hidden rounded bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-stone-200 text-xs uppercase tracking-wider text-stone-600">
                        <tr>
                            <th class="p-4">Foto</th><th class="p-4">Nama Produk</th><th class="p-4">Kategori</th>
                            <th class="p-4">Harga</th><th class="p-4">Stok</th><th class="p-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($products as $product)
                        <tr class="border-t border-stone-100">
                            <td class="p-4">
                                @if($product->image)
                                    <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="h-14 w-14 rounded object-cover">
                                @else
                                    <div class="flex h-14 w-14 items-center justify-center bg-stone-100 text-xs text-stone-400">No foto</div>
                                @endif
                            </td>
                            <td class="p-4 font-medium">{{ $product->name }}</td>
                            <td class="p-4">{{ $product->category?->name ?? 'Belum dikategorikan' }}</td>
                            <td class="p-4">Rp{{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="p-4">{{ $product->stock }}</td>
                            <td class="p-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="rounded bg-stone-800 px-3 py-2 text-xs text-white hover:bg-amber-800">Edit</a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="confirm-form" data-message="Yakin ingin menghapus produk ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded bg-red-700 px-3 py-2 text-xs text-white hover:bg-red-800">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-10 text-center text-stone-500">Belum ada produk. Klik “Tambah Produk” untuk mulai mengisi katalog.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>

<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Edit Produk — LUMÉA</title>@vite(['resources/css/app.css','resources/js/app.js'])</head>
<body class="min-h-screen bg-stone-100 text-stone-800">
<main class="mx-auto max-w-3xl px-5 py-10">
    <a href="{{ route('admin.products.index') }}" class="text-sm text-amber-800 hover:underline">← Kembali ke daftar produk</a>
    <h1 class="mt-5 font-serif text-3xl">Edit Produk</h1>
    <p class="mt-2 text-sm text-stone-500">Perbarui informasi produk LUMÉA.</p>
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="mt-8 rounded bg-white p-6 shadow-sm md:p-8">
        @csrf
        @method('PUT')

<div class="mb-5">
    <label class="mb-2 block text-sm font-medium">Nama Produk</label>
    <input name="name" value="{{ old('name', $product->name ?? '') }}" required class="w-full border border-stone-300 bg-white p-3 outline-none focus:border-amber-700">
    @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>
<div class="mb-5">
    <label class="mb-2 block text-sm font-medium">Kategori</label>
    <select name="category_id" class="w-full border border-stone-300 bg-white p-3">
        <option value="">Tanpa kategori</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id ?? '') == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    @error('category_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>
<div class="mb-5">
    <label class="mb-2 block text-sm font-medium">Deskripsi</label>
    <textarea name="description" rows="4" class="w-full border border-stone-300 bg-white p-3">{{ old('description', $product->description ?? '') }}</textarea>
</div>
<div class="mb-5 grid gap-5 sm:grid-cols-2">
    <div><label class="mb-2 block text-sm font-medium">Harga (Rp)</label><input type="number" name="price" min="0" step="1" value="{{ old('price', $product->price ?? '') }}" required class="w-full border border-stone-300 bg-white p-3">@error('price')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
    <div><label class="mb-2 block text-sm font-medium">Stok</label><input type="number" name="stock" min="0" value="{{ old('stock', $product->stock ?? '') }}" required class="w-full border border-stone-300 bg-white p-3">@error('stock')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
</div>
<div class="mb-7">
    <label class="mb-2 block text-sm font-medium">Foto Produk (maksimal 2 MB)</label>
    <input type="file" name="image" accept="image/*" class="w-full border border-stone-300 bg-white p-3">
    @if(isset($product) && $product->image)<img src="{{ asset('storage/'.$product->image) }}" class="mt-3 h-24 w-24 rounded object-cover" alt="Foto produk saat ini">@endif
    @error('image')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>

        <div class="flex flex-wrap gap-3"><button class="bg-stone-900 px-6 py-3 text-sm text-white hover:bg-amber-800">Simpan Perubahan</button><a href="{{ route('admin.products.index') }}" class="bg-stone-200 px-6 py-3 text-sm">Batal</a></div>
    </form>
</main></body></html>

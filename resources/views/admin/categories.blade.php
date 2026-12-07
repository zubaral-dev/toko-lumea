<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori — LUMÉA Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-100 text-stone-800">
<div class="min-h-screen md:flex">

    <!-- SIDEBAR -->
    @include('admin.partials.sidebar', ['active' => 'categories'])

    <!-- KONTEN UTAMA -->
    <main class="min-w-0 flex-1 p-5 md:p-10">
        <div>
            <p class="text-xs uppercase tracking-[.25em] text-amber-700">Katalog Toko</p>
            <h1 class="mt-2 font-serif text-3xl">Kelola Kategori</h1>
            <p class="mt-2 text-sm text-stone-500">Kategori membantu mengelompokkan koleksi perhiasan di etalase toko.</p>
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

        <div class="mt-8 grid gap-8 lg:grid-cols-3">

            <!-- FORM TAMBAH KATEGORI -->
            <div class="rounded bg-white p-6 shadow-sm border border-stone-200 h-fit">
                <h2 class="font-serif text-lg font-bold text-stone-900 mb-4 pb-2 border-b">
                    Tambah Kategori Baru
                </h2>

                <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-2">Nama Kategori <span class="text-red-500">*</span></label>
                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Contoh: Kalung Emas, Cincin Berlian..."
                               required
                               class="w-full rounded border border-stone-300 p-3 text-xs outline-none focus:border-amber-700">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-2">Foto / Gambar <span class="text-stone-400 font-normal">(Opsional)</span></label>
                        <input type="file"
                               name="image"
                               accept="image/jpeg,image/png,image/jpg,image/webp,image/gif"
                               onchange="previewCreateImage(event)"
                               class="w-full text-xs text-stone-600 file:mr-3 file:py-2 file:px-4 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-stone-100 file:text-stone-700 hover:file:bg-stone-200 cursor-pointer border border-stone-300 rounded p-1">
                        <p class="mt-1 text-[11px] text-stone-500">Format: JPG, PNG, WEBP (Maks. 2MB)</p>
                        
                        <div id="create-preview-wrapper" class="mt-3 hidden">
                            <p class="text-[11px] text-stone-500 mb-1">Preview Gambar:</p>
                            <img id="create-preview-img" src="" alt="Preview" class="h-24 w-24 rounded object-cover border border-stone-200 shadow-sm">
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full rounded bg-stone-900 py-3 text-xs font-semibold uppercase tracking-wider text-white hover:bg-amber-800 transition">
                        + Tambah Kategori
                    </button>
                </form>
            </div>

            <!-- TABEL DAFTAR KATEGORI -->
            <div class="lg:col-span-2 overflow-hidden rounded bg-white shadow-sm border border-stone-200">
                <div class="p-6 border-b border-stone-100 flex justify-between items-center">
                    <h2 class="font-serif text-lg font-bold text-stone-900">
                        Daftar Kategori Tersedia ({{ $categories->count() }})
                    </h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase tracking-wider text-stone-500">
                            <tr>
                                <th class="px-6 py-4">Foto</th>
                                <th class="px-6 py-4">Nama Kategori</th>
                                <th class="px-6 py-4">Slug URL</th>
                                <th class="px-6 py-4 text-center">Jumlah Produk</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @forelse ($categories as $cat)
                                <tr class="hover:bg-stone-50/70 transition">
                                    <td class="px-6 py-4">
                                        @if ($cat->image)
                                            <img src="{{ Storage::url($cat->image) }}" alt="{{ $cat->name }}" class="h-12 w-12 rounded object-cover border border-stone-200 shadow-xs">
                                        @else
                                            <div class="h-12 w-12 rounded bg-stone-100 border border-stone-200 flex items-center justify-center text-stone-400">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-stone-900">
                                        {{ $cat->name }}
                                    </td>
                                    <td class="px-6 py-4 font-mono text-xs text-stone-500">
                                        {{ $cat->slug }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-block rounded-full bg-stone-100 px-3 py-1 text-xs text-stone-700 font-medium">
                                            {{ $cat->products_count }} produk
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <!-- FORM EDIT INLINE / DIALOG -->
                                            <button type="button"
                                                    onclick="editCategory({{ $cat->id }}, '{{ addslashes($cat->name) }}', '{{ $cat->image ? Storage::url($cat->image) : '' }}')"
                                                    class="rounded border border-stone-300 px-3 py-1 text-xs text-stone-700 hover:bg-stone-100">
                                                Edit
                                            </button>

                                            <form action="{{ route('admin.categories.destroy', $cat) }}"
                                                  method="POST"
                                                  class="confirm-form" data-message="Hapus kategori {{ $cat->name }}? Produk di dalamnya tidak akan terhapus.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded bg-red-50 text-red-700 border border-red-200 px-3 py-1 text-xs hover:bg-red-100">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-stone-500">
                                        Belum ada kategori yang dibuat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
</div>

<!-- MODAL EDIT KATEGORI -->
<div id="edit-modal" class="fixed inset-0 z-50 hidden bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg max-w-md w-full p-6 shadow-xl">
        <h3 class="font-serif text-lg font-bold mb-4 text-stone-900 border-b pb-2">Edit Kategori</h3>
        <form id="edit-form" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-2">Nama Kategori <span class="text-red-500">*</span></label>
                <input type="text"
                       id="edit-name"
                       name="name"
                       required
                       class="w-full rounded border border-stone-300 p-3 text-xs outline-none focus:border-amber-700">
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-2">Foto / Gambar Kategori</label>
                
                <!-- Current image display -->
                <div id="edit-current-image-wrapper" class="mb-3 hidden">
                    <p class="text-[11px] text-stone-500 mb-1">Foto Saat Ini:</p>
                    <div class="flex items-center gap-3">
                        <img id="edit-current-image" src="" alt="Foto Kategori" class="h-16 w-16 rounded object-cover border border-stone-200 shadow-sm">
                        <label class="flex items-center gap-1.5 text-xs text-red-600 hover:text-red-700 cursor-pointer">
                            <input type="checkbox" name="remove_image" id="edit-remove-image" value="1" class="rounded border-stone-300 text-red-600 focus:ring-red-500">
                            <span>Hapus foto saat ini</span>
                        </label>
                    </div>
                </div>

                <input type="file"
                       id="edit-image"
                       name="image"
                       accept="image/jpeg,image/png,image/jpg,image/webp,image/gif"
                       onchange="previewEditImage(event)"
                       class="w-full text-xs text-stone-600 file:mr-3 file:py-2 file:px-4 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-stone-100 file:text-stone-700 hover:file:bg-stone-200 cursor-pointer border border-stone-300 rounded p-1">
                <p class="mt-1 text-[11px] text-stone-500">Pilih file baru jika ingin mengganti foto. Maks 2MB.</p>
                
                <div id="edit-new-preview-wrapper" class="mt-3 hidden">
                    <p class="text-[11px] text-emerald-600 font-medium mb-1">Preview foto baru:</p>
                    <img id="edit-new-preview-img" src="" alt="Preview Baru" class="h-20 w-20 rounded object-cover border border-stone-200 shadow-sm">
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t">
                <button type="button" onclick="closeEditModal()" class="rounded border border-stone-300 px-4 py-2 text-xs text-stone-700 hover:bg-stone-50">
                    Batal
                </button>
                <button type="submit" class="rounded bg-stone-900 text-white px-4 py-2 text-xs hover:bg-amber-800 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function editCategory(id, name, imageUrl) {
        document.getElementById('edit-form').action = '/admin/categories/' + id;
        document.getElementById('edit-name').value = name;
        document.getElementById('edit-image').value = '';
        document.getElementById('edit-remove-image').checked = false;
        document.getElementById('edit-new-preview-wrapper').classList.add('hidden');
        
        const currentWrapper = document.getElementById('edit-current-image-wrapper');
        const currentImg = document.getElementById('edit-current-image');
        
        if (imageUrl && imageUrl.trim() !== '') {
            currentImg.src = imageUrl;
            currentWrapper.classList.remove('hidden');
        } else {
            currentImg.src = '';
            currentWrapper.classList.add('hidden');
        }

        document.getElementById('edit-modal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('edit-modal').classList.add('hidden');
    }

    function previewCreateImage(event) {
        const file = event.target.files[0];
        const wrapper = document.getElementById('create-preview-wrapper');
        const img = document.getElementById('create-preview-img');
        if (file) {
            img.src = URL.createObjectURL(file);
            wrapper.classList.remove('hidden');
        } else {
            wrapper.classList.add('hidden');
        }
    }

    function previewEditImage(event) {
        const file = event.target.files[0];
        const wrapper = document.getElementById('edit-new-preview-wrapper');
        const img = document.getElementById('edit-new-preview-img');
        if (file) {
            img.src = URL.createObjectURL(file);
            wrapper.classList.remove('hidden');
            document.getElementById('edit-remove-image').checked = false;
        } else {
            wrapper.classList.add('hidden');
        }
    }
</script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Live Shopping — LUMÉA Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-100 text-stone-800">
<div class="min-h-screen md:flex">

    <!-- SIDEBAR -->
    @include('admin.partials.sidebar', ['active' => 'live-shoppings'])

    <!-- KONTEN UTAMA -->
    <main class="min-w-0 flex-1 p-5 md:p-10">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs uppercase tracking-[.25em] text-amber-700">Streaming Interaktif Toko</p>
                <h1 class="mt-2 font-serif text-3xl font-bold">Kelola Live Shopping</h1>
                <p class="mt-2 text-sm text-stone-500">
                    Jadwalkan dan kelola siaran langsung interaktif dengan pelanggan menggunakan YouTube Live atau streaming eksternal.
                </p>
            </div>
            <button type="button"
                    onclick="openCreateModal()"
                    class="rounded bg-stone-900 px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-white hover:bg-amber-800 transition flex items-center gap-2 w-fit">
                <span>📹</span>
                <span>+ Tambah Jadwal Live</span>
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

        <!-- TABEL LIVE SHOPPING -->
        <div class="mt-8 overflow-hidden rounded bg-white shadow-sm border border-stone-200">
            <div class="p-6 border-b border-stone-100 flex justify-between items-center">
                <h2 class="font-serif text-lg font-bold text-stone-900">
                    Daftar Acara Live Streaming ({{ $lives->total() }})
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-stone-50 border-b border-stone-200 text-xs uppercase tracking-wider text-stone-500">
                        <tr>
                            <th class="px-6 py-4">Poster / Banner</th>
                            <th class="px-6 py-4">Acara & Host</th>
                            <th class="px-6 py-4">Jadwal Tayang</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4">URL Streaming</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($lives as $live)
                            <tr class="hover:bg-stone-50/70 transition">
                                <td class="px-6 py-4">
                                    @if ($live->thumbnail)
                                        <img src="{{ asset('storage/' . $live->thumbnail) }}" alt="{{ $live->title }}" class="h-14 w-24 rounded object-cover border border-stone-200 shadow-xs">
                                    @else
                                        <div class="h-14 w-24 rounded bg-stone-900 text-amber-300 border border-stone-200 flex items-center justify-center text-xs font-serif">
                                            LIVE
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-bold text-stone-900 text-sm">{{ $live->title }}</p>
                                    <p class="text-xs text-amber-800 mt-0.5">Host: {{ $live->host_name }}</p>
                                    @if ($live->description)
                                        <p class="text-[11px] text-stone-400 mt-1 line-clamp-1 max-w-xs">{{ $live->description }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <p class="font-semibold text-stone-800">{{ $live->schedule_time->format('d M Y') }}</p>
                                    <p class="text-stone-500 font-mono">{{ $live->schedule_time->format('H:i') }} WIB</p>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if ($live->status === 'live')
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-red-100 text-red-700 px-3 py-1 text-[11px] font-bold uppercase tracking-wider">
                                            <span class="w-2 h-2 rounded-full bg-red-600 animate-ping"></span>
                                            LIVE SEKARANG
                                        </span>
                                    @elseif ($live->status === 'upcoming')
                                        <span class="inline-block rounded-full bg-amber-100 text-amber-800 px-3 py-1 text-[11px] font-semibold">
                                            Akan Datang
                                        </span>
                                    @else
                                        <span class="inline-block rounded-full bg-stone-100 text-stone-500 px-3 py-1 text-[11px] font-semibold">
                                            Selesai
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs font-mono">
                                    <a href="{{ $live->stream_url }}" target="_blank" class="text-amber-800 hover:underline flex items-center gap-1 max-w-[200px] truncate">
                                        <span>Buka Link</span>
                                        <span>↗</span>
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button"
                                                onclick="openEditModal({{ $live->id }}, '{{ addslashes($live->title) }}', '{{ addslashes($live->host_name) }}', '{{ $live->schedule_time->format('Y-m-d\TH:i') }}', '{{ addslashes($live->stream_url) }}', '{{ $live->status }}', '{{ addslashes($live->description ?? '') }}')"
                                                class="rounded border border-stone-300 px-3 py-1.5 text-xs text-stone-700 hover:bg-stone-100 transition">
                                            Edit
                                        </button>

                                        <form action="{{ route('admin.live-shoppings.destroy', $live) }}"
                                              method="POST"
                                              class="confirm-form" data-message="Hapus jadwal live '{{ $live->title }}'?">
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
                                <td colspan="6" class="px-6 py-12 text-center text-stone-500">
                                    Belum ada jadwal Live Shopping. Tambahkan jadwal live streaming baru di atas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($lives->hasPages())
                <div class="p-6 border-t border-stone-100">
                    {{ $lives->links() }}
                </div>
            @endif
        </div>
    </main>
</div>

<!-- MODAL TAMBAH LIVE SHOPPING -->
<div id="create-modal" class="fixed inset-0 z-50 hidden bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-lg w-full p-6 shadow-2xl overflow-y-auto max-h-[90vh]">
        <h3 class="font-serif text-lg font-bold mb-4 pb-2 border-b text-stone-900">Tambah Jadwal Live Shopping</h3>
        
        <form action="{{ route('admin.live-shoppings.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-2">Judul Acara Live <span class="text-red-500">*</span></label>
                <input type="text"
                       name="title"
                       placeholder="Contoh: Eksplorasi Koleksi Kalung Emas & Special Flash Sale"
                       required
                       class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-2">Nama Host <span class="text-red-500">*</span></label>
                    <input type="text"
                           name="host_name"
                           placeholder="Contoh: Sarah & Nadia"
                           required
                           class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-2">Jadwal Tanggal & Jam <span class="text-red-500">*</span></label>
                    <input type="datetime-local"
                           name="schedule_time"
                           value="{{ now()->addHours(2)->format('Y-m-d\TH:i') }}"
                           required
                           class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-2">URL Streaming (YouTube Live / Eksternal) <span class="text-red-500">*</span></label>
                <input type="url"
                       name="stream_url"
                       placeholder="https://www.youtube.com/watch?v=..."
                       required
                       class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700 font-mono">
                <p class="mt-1 text-[11px] text-stone-400">Masukkan tautan streaming YouTube Live atau platform video.</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-2">Status Siaran <span class="text-red-500">*</span></label>
                    <select name="status" class="w-full rounded border border-stone-300 p-2.5 text-xs bg-white outline-none focus:border-amber-700">
                        <option value="upcoming">Akan Datang (Upcoming)</option>
                        <option value="live">Sedang Berlangsung (LIVE NOW)</option>
                        <option value="ended">Selesai (Ended)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-2">Thumbnail / Poster (Opsional)</label>
                    <input type="file"
                           name="thumbnail"
                           accept="image/*"
                           class="w-full text-xs text-stone-600 file:mr-2 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-stone-100 file:text-stone-700 hover:file:bg-stone-200 cursor-pointer border border-stone-300 rounded p-1">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-2">Deskripsi Acara (Opsional)</label>
                <textarea name="description"
                          rows="3"
                          placeholder="Jelaskan promo menarik, giveaway, atau topik yang dibahas dalam siaran..."
                          class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t">
                <button type="button" onclick="closeCreateModal()" class="rounded border px-4 py-2 text-xs text-stone-700 hover:bg-stone-50">
                    Batal
                </button>
                <button type="submit" class="rounded bg-stone-900 text-white px-5 py-2 text-xs font-semibold uppercase tracking-wider hover:bg-amber-800 transition">
                    Simpan Jadwal Live
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT LIVE SHOPPING -->
<div id="edit-modal" class="fixed inset-0 z-50 hidden bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-lg w-full p-6 shadow-2xl overflow-y-auto max-h-[90vh]">
        <h3 class="font-serif text-lg font-bold mb-4 pb-2 border-b text-stone-900">Edit Jadwal Live Shopping</h3>
        
        <form id="edit-form" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-2">Judul Acara Live <span class="text-red-500">*</span></label>
                <input type="text"
                       name="title"
                       id="edit_title"
                       required
                       class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-2">Nama Host <span class="text-red-500">*</span></label>
                    <input type="text"
                           name="host_name"
                           id="edit_host_name"
                           required
                           class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-2">Jadwal Tanggal & Jam <span class="text-red-500">*</span></label>
                    <input type="datetime-local"
                           name="schedule_time"
                           id="edit_schedule_time"
                           required
                           class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-2">URL Streaming <span class="text-red-500">*</span></label>
                <input type="url"
                       name="stream_url"
                       id="edit_stream_url"
                       required
                       class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700 font-mono">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-2">Status Siaran <span class="text-red-500">*</span></label>
                    <select name="status" id="edit_status" class="w-full rounded border border-stone-300 p-2.5 text-xs bg-white outline-none focus:border-amber-700">
                        <option value="upcoming">Akan Datang (Upcoming)</option>
                        <option value="live">Sedang Berlangsung (LIVE NOW)</option>
                        <option value="ended">Selesai (Ended)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-2">Ganti Thumbnail / Poster</label>
                    <input type="file"
                           name="thumbnail"
                           accept="image/*"
                           class="w-full text-xs text-stone-600 file:mr-2 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-stone-100 file:text-stone-700 hover:file:bg-stone-200 cursor-pointer border border-stone-300 rounded p-1">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-2">Deskripsi Acara</label>
                <textarea name="description"
                          id="edit_description"
                          rows="3"
                          class="w-full rounded border border-stone-300 p-2.5 text-xs outline-none focus:border-amber-700"></textarea>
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
    function openCreateModal() {
        document.getElementById('create-modal').classList.remove('hidden');
    }
    function closeCreateModal() {
        document.getElementById('create-modal').classList.add('hidden');
    }

    function openEditModal(id, title, host, schedule, url, status, description) {
        document.getElementById('edit-form').action = '/admin/live-shoppings/' + id;
        document.getElementById('edit_title').value = title;
        document.getElementById('edit_host_name').value = host;
        document.getElementById('edit_schedule_time').value = schedule;
        document.getElementById('edit_stream_url').value = url;
        document.getElementById('edit_status').value = status;
        document.getElementById('edit_description').value = description;

        document.getElementById('edit-modal').classList.remove('hidden');
    }
    function closeEditModal() {
        document.getElementById('edit-modal').classList.add('hidden');
    }
</script>
</body>
</html>

@extends('layouts.app')

@section('content')

@include('components.navbar')

<div class="max-w-7xl mx-auto px-5 py-8">
    <h1 class="font-serif text-3xl mb-4">Hasil Pencarian</h1>

    @if($query)
        <p class="mb-6 text-sm text-stone-600">
            Hasil pencarian untuk: <strong>{{ $query }}</strong>
        </p>
    @else
        <p class="mb-6 text-sm text-stone-600">Masukkan kata kunci pencarian di atas.</p>
    @endif

    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
        @forelse($products as $product)
            <article class="border border-stone-200 bg-[#eeeae3] p-3">
                @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}"
                         alt="{{ $product->name }}"
                         class="h-44 w-full object-cover" />
                @else
                    <img src="https://images.unsplash.com/photo-1611652022419-a9419f74343d?w=600"
                         alt="{{ $product->name }}"
                         class="h-44 w-full object-cover" />
                @endif
                <p class="mt-3 text-xs text-amber-800">{{ $product->category?->name ?? 'Aksesoris' }}</p>
                <h3 class="mt-1 font-serif">{{ $product->name }}</h3>
                <p class="mt-2 text-sm text-amber-800">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                <form action="{{ route('wishlist.add', $product) }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit"
                            class="w-full bg-stone-900 py-2 text-xs text-white hover:bg-amber-800">
                        ♡ Tambah Wishlist
                    </button>
                </form>
            </article>
        @empty
            <div class="col-span-full py-16 text-center text-stone-500">
                @if($query)
                    Produk "{{ $query }}" tidak ditemukan.
                @else
                    Belum ada kata kunci pencarian.
                @endif
            </div>
        @endforelse
    </div>
</div>

@endsection

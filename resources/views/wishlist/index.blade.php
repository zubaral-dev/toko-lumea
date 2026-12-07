@extends('layouts.app')

@section('content')

@include('components.navbar')

<div class="max-w-7xl mx-auto px-5 py-8">
    <div class="mb-8">
        <h1 class="font-serif text-3xl">Wishlist Saya</h1>
        <p class="mt-2 text-sm text-stone-500">Koleksi produk yang kamu sukai.</p>
    </div>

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
                <form action="{{ route('wishlist.remove', $product) }}"
                      method="POST"
                      class="mt-3 confirm-form"
                      data-message="Hapus {{ $product->name }} dari Wishlist?">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full border border-red-400 py-2 text-xs text-red-600 hover:bg-red-50">
                        Hapus dari Wishlist
                    </button>
                </form>
            </article>
        @empty
            <div class="col-span-full bg-white py-16 text-center">
                <div class="mb-4 text-5xl text-stone-300">♡</div>
                <h2 class="font-serif text-xl">Wishlist Masih Kosong</h2>
                <p class="mt-2 text-sm text-stone-500">Yuk, temukan perhiasan favoritmu!</p>
                <a href="{{ route('home') }}#produk"
                   class="mt-6 inline-block bg-stone-900 px-6 py-3 text-xs text-white hover:bg-amber-800">
                    Jelajahi Produk
                </a>
            </div>
        @endforelse
    </div>
</div>

@endsection
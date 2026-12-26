@extends('mainLayout')

@section('content')
    @include('shared.navbar')

    <main class="max-w-7xl mx-auto px-6 py-10">
        <h1 class="text-3xl font-bold mb-6">
            {{ $search ? 'Mencari: ' . $search : 'Semua produk' }}
        </h1>

        <div class="flex flex-wrap gap-3 mb-8">
            <a href="{{ route('shop-route') }}" class="px-4 py-2 rounded-full text-xs border {{ !$search ? 'bg-black text-white border-black' : 'bg-white border-neutral-300' }}">Semua</a>
            @foreach($categories as $cat)
                <a href="{{ route('search-product-route', ['search' => $cat->name]) }}" class="px-4 py-2 rounded-full text-xs border {{ $search == $cat->name ? 'bg-black text-white border-black' : 'bg-white border-neutral-300' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

        <p class="text-xs text-neutral-500 mb-6 pb-3 border-b border-neutral-200">{{ $products->total() }} Hasil</p>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($products as $produk)
                <a href="{{ route('detail-product-route', $produk->id) }}" class="bg-neutral-50 rounded-2xl p-4 hover:shadow-md transition flex flex-col">
                    <div class="aspect-square rounded-xl overflow-hidden bg-white mb-4">
                        @if($produk->image_thumbnail)
                            <img src="{{ asset('storage/' . $produk->image_thumbnail) }}" class="w-full h-full object-cover" alt="{{ $produk->name }}">
                        @endif
                    </div>
                    <h2 class="text-sm font-bold">{{ $produk->name }}</h2>
                    <p class="text-xs text-neutral-500 mt-1">Kategori: {{ $produk->category->name }}</p>
                    <p class="text-xs text-neutral-500">Varian: {{ $produk->variants->count() }}</p>
                    <p class="text-sm font-bold mt-auto pt-3">
                        Rp {{ number_format($produk->discount_price ?? $produk->price, 0, ',', '.') }}
                    </p>
                </a>
            @empty
                <p class="col-span-full text-center text-sm text-neutral-500 py-12">Produk untuk kategori tersebut belum tersedia.</p>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $products->links() }}
        </div>
    </main>
@endsection
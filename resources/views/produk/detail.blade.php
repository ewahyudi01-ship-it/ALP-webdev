@extends('mainLayout')

@section('content')
    @include('shared.navbar')

    <main class="max-w-6xl mx-auto px-6 py-12 grid grid-cols-1 lg:grid-cols-2 gap-10">
        {{-- Galeri Multi Gambar --}}
        <div>
            <div class="aspect-square rounded-2xl overflow-hidden bg-neutral-100 mb-4">
                <img id="mainImage" src="{{ $product->image_thumbnail ? asset('storage/' . $product->image_thumbnail) : '' }}" class="w-full h-full object-cover" alt="{{ $product->name }}">
            </div>
            <div class="flex gap-3 overflow-x-auto pb-2">
                @if($product->image_thumbnail)
                    <img onclick="document.getElementById('mainImage').src=this.src" src="{{ asset('storage/' . $product->image_thumbnail) }}" class="w-20 h-20 object-cover rounded-lg cursor-pointer border border-neutral-300">
                @endif
                @foreach($product->images as $img)
                    <img onclick="document.getElementById('mainImage').src=this.src" src="{{ asset('storage/' . $img->image) }}" class="w-20 h-20 object-cover rounded-lg cursor-pointer border border-neutral-200 hover:border-black">
                @endforeach
            </div>
        </div>

        {{-- Info & Wajib Pilih Varian --}}
        <div>
            <span class="text-xs font-semibold uppercase text-neutral-500">{{ $product->category->name }}</span>
            <h1 class="text-3xl font-bold mt-1">{{ $product->name }}</h1>
            <p class="text-2xl font-bold mt-4">
                Rp {{ number_format($product->discount_price ?? $product->price, 0, ',', '.') }}
            </p>
            @if($product->discount_price)
                <p class="text-xs text-neutral-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            @endif
            <p class="text-sm text-neutral-600 mt-5 leading-relaxed">{{ $product->description }}</p>

            @if($errors->any())
                <div class="mt-4 p-3 rounded-lg bg-red-50 text-red-600 text-xs">{{ $errors->first() }}</div>
            @endif

            <form method="POST" class="mt-6 space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold mb-2">Pilih Varian (Ukuran / Warna) <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($product->variants as $v)
                            <label class="flex items-center gap-2 border border-neutral-300 rounded-xl px-3 py-2 text-xs cursor-pointer hover:border-black">
                                <input type="radio" name="product_variant_id" value="{{ $v->id }}" required>
                                <span>{{ $v->size }} - {{ $v->color }} (Stok: {{ $v->stock }})</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold mb-2">Jumlah</label>
                    <input type="number" name="kuantitas" value="1" min="1" class="w-24 border border-neutral-300 rounded-lg px-3 py-2 text-xs">
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit" formaction="{{ route('tambah-keranjang') }}" class="flex-1 py-3 rounded-full border border-neutral-900 text-xs font-semibold hover:bg-neutral-100">
                        + Keranjang
                    </button>
                    <button type="submit" formaction="{{ route('buy-now-route') }}" class="flex-1 py-3 rounded-full bg-neutral-900 text-white text-xs font-semibold hover:bg-neutral-700">
                        Beli Sekarang
                    </button>
                </div>
            </form>
        </div>
    </main>
@endsection
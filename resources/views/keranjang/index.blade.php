@extends('mainLayout')

@section('content')
    @include('shared.navbar')

    <main class="max-w-5xl mx-auto px-6 py-12">
        <h1 class="text-3xl font-bold mb-6">Keranjang Belanja</h1>

        @if(session('success'))
            <div class="mb-4 p-3 rounded-lg bg-green-50 text-green-700 text-xs">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-3 rounded-lg bg-red-50 text-red-600 text-xs">{{ session('error') }}</div>
        @endif

        @if($items->isEmpty())
            <div class="p-10 text-center bg-neutral-50 rounded-2xl text-sm text-neutral-500">
                Keranjang kamu masih kosong. <a href="{{ route('shop-route') }}" class="text-black font-semibold underline">Belanja sekarang</a>
            </div>
        @else
            <div class="space-y-4">
                @php $grandTotal = 0; @endphp
                @foreach($items as$item)
                    @php
                        $harga = $item->variant->product->discount_price ?? $item->variant->product->price;
                        $subtotal = $harga * $item->kuantitas;
                        $grandTotal +=$subtotal;
                    @endphp
                    <div class="flex flex-wrap items-center justify-between gap-4 p-4 border border-neutral-200 rounded-2xl bg-white">
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 rounded-xl bg-neutral-100 overflow-hidden">
                                @if($item->variant->product->image_thumbnail)
                                    <img src="{{ asset('storage/' . $item->variant->product->image_thumbnail) }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div>
                                <p class="text-sm font-bold">{{ $item->variant->product->name }}</p>
                                <p class="text-xs text-neutral-500">Varian: {{ $item->variant->size }} / {{$item->variant->color }}</p>
                                <p class="text-xs font-semibold mt-1">Rp {{ number_format($harga, 0, ',', '.') }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <form action="{{ route('update-keranjang', $item->id) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                <input type="number" name="kuantitas" value="{{ $item->kuantitas }}" min="1" class="w-16 border border-neutral-300 rounded-lg px-2 py-1 text-xs">
                                <button type="submit" class="px-3 py-1 rounded-lg bg-neutral-100 text-xs hover:bg-neutral-200">Ubah</button>
                            </form>
                            <form action="{{ route('hapus-keranjang', $item->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-1 rounded-lg text-red-600 text-xs hover:bg-red-50">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8 p-6 bg-neutral-50 rounded-2xl flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xs text-neutral-500">Total Pembayaran</p>
                    <p class="text-2xl font-bold">Rp {{ number_format($grandTotal, 0, ',', '.') }}</p>
                </div>
                <form action="{{ route('checkout-route') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-8 py-3 rounded-full bg-neutral-900 text-white text-xs font-semibold hover:bg-neutral-700">
                        Checkout & Scan WA Admin
                    </button>
                </form>
            </div>
        @endif
    </main>
@endsection
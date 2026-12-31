@extends('mainLayout')

@section('content')
    @include('shared.navbar')

    <main class="max-w-5xl mx-auto px-6 py-12 space-y-12">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold">Kelola Banner Website</h1>
            <a href="{{ route('dashboard-route') }}" class="text-xs underline">Kembali ke Dashboard</a>
        </div>

        {{-- Hero Banner --}}
        <section class="space-y-4">
            <h2 class="text-lg font-bold">1. Hero Banner (Atas Halaman Utama)</h2>
            <form action="{{ $heroBanners->isNotEmpty() ? route('update-hero-banner', $heroBanners->first()->id) : route('store-hero-banner') }}" method="POST" enctype="multipart/form-data" class="flex flex-wrap gap-3 items-center">
                @csrf
                <input type="file" name="image" accept="image/*" required class="text-xs border border-neutral-300 rounded-lg p-1.5">
                <button type="submit" class="px-5 py-2 rounded-full bg-neutral-900 text-white text-xs font-semibold" 
                    onclick="return confirm('Are you sure want to update the banner?')">Upload Hero Banner</button>
                    @error('image')
                        <p class="mt-2 text-sm font-medium text-red-400 z-10">
                            {{ $message }}
                        </p>
                    @enderror
            </form>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($heroBanners as $hb)
                    <div class="border border-neutral-200 rounded-xl p-3 space-y-2">
                        @if ($hb?->image)
                        <img src="{{ asset('storage/' . $hb->image) }}" class="w-full h-36 object-cover rounded-lg">
                        <form action="{{ route('delete-hero-banner', $hb->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                        </form>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Promo Banner (4 posisi: kaos, celana, rok, survei) --}}
        <section class="space-y-4 pt-6 border-t border-neutral-200">
            <h2 class="text-lg font-bold">2. Promo Banner (Kaos, Celana, Rok, Survei)</h2>
            <form action="{{ route('store-promo-banner') }}" method="POST" enctype="multipart/form-data" class="flex flex-wrap gap-3 items-center">
                @csrf
                <select name="posisi" required class="border border-neutral-300 rounded-lg px-3 py-2 text-xs">
                    <option value="kaos">Butuh Kaos?</option>
                    <option value="celana">Celana Panjang</option>
                    <option value="rok">Rok</option>
                    <option value="survei">Halaman Survei</option>
                </select>
                <input type="file" name="image" accept="image/*" required class="text-xs border border-neutral-300 rounded-lg p-1.5">
                <button type="submit" class="px-5 py-2 rounded-full bg-neutral-900 text-white text-xs font-semibold">Upload Promo Banner</button>
                    @error('image')
                        <p class="mt-2 text-sm font-medium text-red-400 z-10">
                            {{ $message }}
                        </p>
                    @enderror
            </form>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($promoBanners as $pb)
                    <div class="border border-neutral-200 rounded-xl p-3 space-y-2">
                        <span class="inline-block px-2 py-0.5 text-[10px] font-bold uppercase bg-neutral-100 rounded">{{ $pb->posisi }}</span>
                        <img src="{{ asset('storage/' . $pb->image) }}" required class="w-full h-36 object-cover rounded-lg">
                        <form action="{{ route('delete-promo-banner', $pb->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>

                        </form>
                    </div>
                @endforeach
            </div>
        </section>
    </main>
@endsection
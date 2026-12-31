@extends('mainLayout')

@section('content')
    @include('shared.navbar')

    {{-- 1. Hero Banner --}}
    <header class="relative w-full h-[70vh] lg:h-[80vh] overflow-hidden bg-neutral-100">
        @if($heroBanners?->image)
            <img src="{{ asset('storage/' . $heroBanners?->image) }}" class="w-full h-full object-cover" alt="Hero Banner">
        @endif
        <div class="absolute inset-0 bg-white/10 flex items-center">
            <div class="max-w-7xl mx-auto px-6 lg:px-12 w-full hero-text">
                <h1 class="text-3xl lg:text-5xl font-bold leading-tight max-w-xl text-neutral-900">
                    Siap, untuk meningkatkan kebutuhan tampilan mu
                </h1>
                <p class="mt-3 text-sm lg:text-base text-neutral-700">Dengan pakaian yang memukau</p>
                <a href="{{ route('shop-route') }}" class="inline-block mt-6 px-6 py-2.5 bg-neutral-900 text-white text-xs font-medium rounded-full hover:bg-neutral-700 transition">
                    Belanja Sekarang
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 lg:px-12 py-14 space-y-16">
        {{-- 2. Rekomendasi Produk + Search Kategori --}}
        <section class="fade-section">
            <h2 class="text-4xl font-bold mb-6">Rekomendasi Produk</h2>
            <form action="{{ route('search-product-route') }}" method="GET" class="max-w-md mb-8">
                <div class="flex items-center border border-neutral-300 rounded-full px-4 py-2 bg-neutral-50">
                    <input type="text" name="search" placeholder="Cari kategori (Kaos, Celana, Rok)..." class="w-full bg-transparent text-xs focus:outline-none">
                    <button type="submit" class="text-xs font-medium px-3">Cari</button>
                </div>
            </form>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($products as $item)
                    <a href="{{ route('detail-product-route', $item->id) }}" class="group bg-neutral-50 rounded-2xl p-4 hover:shadow-md transition">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-center mb-3">{{ $item->category->name }}</p>
                        <div class="aspect-square rounded-xl overflow-hidden bg-white">
                            @if($item->image_thumbnail)
                                <img src="{{ asset('storage/' . $item->image_thumbnail) }}" class="w-full h-full object-cover group-hover:scale-105 transition" alt="{{ $item->name }}">
                            @endif
                        </div>
                        <p class="mt-3 text-xs font-semibold truncate">{{ $item->name }}</p>
                        <p class="text-xs text-neutral-600">Rp {{ number_format($item->discount_price ?? $item->price, 0, ',', '.') }}</p>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- 3. Banner Butuh Kaos + Produk Kaos --}}
        <section class="fade-section space-y-8">
            <div class="relative w-full h-64 lg:h-180 rounded-2xl overflow-hidden bg-neutral-200 flex items-center px-8 lg:px-14">
                @if($kaosBanner?->image)
                    <img src="{{ asset('storage/' . $kaosBanner?->image) }}" class="absolute inset-0 w-full h-full object-cover" alt="Banner Kaos">
                @endif
                <h2 class="relative z-10 text-3xl font-bold text-neutral-900">Butuh Kaos?</h2>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($kaosProducts as $item)
                    <a href="{{ route('detail-product-route', $item->id) }}" class="group bg-neutral-50 rounded-2xl p-4 hover:shadow-md transition">
                        <div class="aspect-square rounded-xl overflow-hidden bg-white">
                            @if($item->image_thumbnail)
                                <img src="{{ asset('storage/' . $item->image_thumbnail) }}" class="w-full h-full object-cover group-hover:scale-105 transition" alt="{{ $item->name }}">
                            @endif
                        </div>
                        <p class="mt-3 text-xs font-semibold truncate">{{ $item->name }}</p>
                        <p class="text-xs text-neutral-600">Rp {{ number_format($item->discount_price ?? $item->price, 0, ',', '.') }}</p>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- 4. Banner Celana Panjang + Produk Celana --}}
        <section class="fade-section space-y-8">
            <div class="relative w-full h-64 lg:h-180 rounded-2xl overflow-hidden bg-orange-100 flex items-center px-8 lg:px-14">
                @if($celanaBanner && $celanaBanner->image)
                    <img src="{{ asset('storage/' . $celanaBanner->image) }}" class="absolute inset-0 w-full h-full object-cover" alt="Banner Celana">
                @endif
                <h2 class="relative z-10 text-3xl font-bold text-neutral-900">Celana Panjang</h2>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($celanaProducts as $item)
                    <a href="{{ route('detail-product-route', $item->id) }}" class="group bg-neutral-50 rounded-2xl p-4 hover:shadow-md transition">
                        <div class="aspect-square rounded-xl overflow-hidden bg-white">
                            @if($item->image_thumbnail)
                                <img src="{{ asset('storage/' . $item->image_thumbnail) }}" class="w-full h-full object-cover group-hover:scale-105 transition" alt="{{ $item->name }}">
                            @endif
                        </div>
                        <p class="mt-3 text-xs font-semibold truncate">{{ $item->name }}</p>
                        <p class="text-xs text-neutral-600">Rp {{ number_format($item->discount_price ?? $item->price, 0, ',', '.') }}</p>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- 5. Banner Rok + Produk Rok --}}
        <section class="fade-section space-y-8">
            <div class="relative w-full h-64 lg:h-180 rounded-2xl overflow-hidden bg-sky-100 flex items-center px-8 lg:px-14">
                @if($rokBanner && $rokBanner->image)
                    <img src="{{ asset('storage/' . $rokBanner->image) }}" class="absolute inset-0 w-full h-full object-cover" alt="Banner Rok">
                @endif
                <h2 class="relative z-10 text-3xl font-bold text-neutral-900">Rok</h2>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($rokProducts as $item)
                    <a href="{{ route('detail-product-route', $item->id) }}" class="group bg-neutral-50 rounded-2xl p-4 hover:shadow-md transition">
                        <div class="aspect-square rounded-xl overflow-hidden bg-white">
                            @if($item->image_thumbnail)
                                <img src="{{ asset('storage/' . $item->image_thumbnail) }}" class="w-full h-full object-cover group-hover:scale-105 transition" alt="{{ $item->name }}">
                            @endif
                        </div>
                        <p class="mt-3 text-xs font-semibold truncate">{{ $item->name }}</p>
                        <p class="text-xs text-neutral-600">Rp {{ number_format($item->discount_price ?? $item->price, 0, ',', '.') }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    </main>

    {{-- 6. Footer (No WA Admin + Peta Lokasi) --}}
    <footer class="bg-gradient-to-b from-slate-50 to-slate-100 border-t border-neutral-200 py-16">
        <div class="max-w-5xl mx-auto px-6 text-center">
            <h3 class="text-2xl lg:text-3xl font-bold">Tidak hanya berdiri disini saja</h3>
            <p class="text-sm text-neutral-600 mt-1 mb-10">Online | Offline</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                <div class="bg-white rounded-2xl p-8 shadow-sm border border-neutral-200 flex flex-col items-center gap-3">
                    <span class="text-xs font-semibold text-neutral-500">VIA: WhatsApp</span>
                    <div class="w-12 h-12 rounded-full bg-green-500 text-white flex items-center justify-center font-bold text-lg">WA</div>
                    <p class="text-sm font-semibold">{{ $admin->no_wa ?? 'Belum diatur' }}</p>
                </div>

                <div class="bg-white rounded-2xl p-2 shadow-sm border border-neutral-200 overflow-hidden h-56">
                    @if($lokasi && $lokasi->koordinat)
                        <iframe src="{{ $lokasi->koordinat }}" class="w-full h-full rounded-xl border-0" allowfullscreen loading="lazy"></iframe>
                    @else
                        <div class="w-full h-full flex items-center justify-center text-xs text-neutral-400">Lokasi belum diatur</div>
                    @endif
                </div>
            </div>

            <p class="mt-10 text-xs text-neutral-400">&copy; 2026 Kaos Polos Reglan Surabaya.</p>
        </div>
    </footer>
@endsection
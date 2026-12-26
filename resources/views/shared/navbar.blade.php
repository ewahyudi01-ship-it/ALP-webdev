<nav class="sticky top-0 z-50 w-full bg-white/95 backdrop-blur border-b border-neutral-200">
    <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between gap-4">
        <a href="{{ route('home-route') }}" class="font-bold tracking-tight text-sm lg:text-base uppercase whitespace-nowrap">
            Kaos Polos Reglan Surabaya
        </a>

        <div class="hidden md:flex items-center gap-6 text-xs font-medium tracking-wider uppercase text-neutral-700">
            <a href="{{ route('shop-route') }}" class="hover:text-black">Shop</a>
            <a href="{{ route('search-product-route', ['search' => 'Celana']) }}" class="hover:text-black">Celana</a>
            <a href="{{ route('search-product-route', ['search' => 'Kaos']) }}" class="hover:text-black">Kaos</a>
            <a href="{{ route('search-product-route', ['search' => 'Rok']) }}" class="hover:text-black">Rok</a>
            <a href="{{ route('survey-route') }}" class="hover:text-black">Survei</a>
        </div>

        <div class="flex items-center gap-4">
            <a href="{{ route('shop-route') }}" title="Cari Produk" class="p-1.5 hover:bg-neutral-100 rounded-full">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z"/>
                </svg>
            </a>

            @guest
                <a href="{{ route('login') }}" title="Masuk / Daftar" class="p-1.5 hover:bg-neutral-100 rounded-full">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 7.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.1a7.5 7.5 0 0 1 15 0"/>
                    </svg>
                </a>
            @endguest

            @auth
                <div class="relative group">
                    <button class="flex items-center gap-1.5 p-1.5 hover:bg-neutral-100 rounded-full">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 7.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.1a7.5 7.5 0 0 1 15 0"/>
                        </svg>
                        <span class="hidden lg:inline text-xs font-medium">{{ Auth::user()->name }}</span>
                    </button>

                    <div class="hidden group-hover:block absolute right-0 mt-1 w-48 bg-white border border-neutral-200 rounded-xl shadow-lg py-2 text-xs">
                        <a href="{{ route('profile-route') }}" class="block px-4 py-2 hover:bg-neutral-100">Profil Saya</a>
                        <a href="{{ route('keranjang-route') }}" class="block px-4 py-2 hover:bg-neutral-100">Keranjang</a>
                        <a href="{{ route('user-history-route') }}" class="block px-4 py-2 hover:bg-neutral-100">Riwayat Transaksi</a>
                        @if(Auth::user()->role === 'admin')
                            <hr class="my-1 border-neutral-200">
                            <a href="{{ route('dashboard-route') }}" class="block px-4 py-2 font-semibold text-blue-600 hover:bg-neutral-100">Dashboard Admin</a>
                        @endif
                        <hr class="my-1 border-neutral-200">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-neutral-100">Keluar</button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>
    </div>
</nav>
@extends('mainLayout')

@section('content')
    @include('shared.navbar')

    <main class="max-w-6xl mx-auto px-6 py-12">
        <h1 class="text-3xl font-bold mb-8">Dashboard Admin</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-10">
            <a href="{{ route('list-produk-route') }}" class="p-5 bg-neutral-50 border border-neutral-200 rounded-2xl hover:border-black transition">
                <p class="text-xs text-neutral-500">Kelola</p>
                <p class="text-base font-bold mt-1">Produk</p>
            </a>
            <a href="{{ route('edit-banner-route') }}" class="p-5 bg-neutral-50 border border-neutral-200 rounded-2xl hover:border-black transition">
                <p class="text-xs text-neutral-500">Kelola</p>
                <p class="text-base font-bold mt-1">Banner</p>
            </a>
            <a href="{{ route('edit-lokasi-route') }}" class="p-5 bg-neutral-50 border border-neutral-200 rounded-2xl hover:border-black transition">
                <p class="text-xs text-neutral-500">Kelola</p>
                <p class="text-base font-bold mt-1">Lokasi Footer</p>
            </a>
            <a href="{{ route('list-survei-route') }}" class="p-5 bg-neutral-50 border border-neutral-200 rounded-2xl hover:border-black transition">
                <p class="text-xs text-neutral-500">Kelola</p>
                <p class="text-base font-bold mt-1">Survei / Voting</p>
            </a>
            <a href="{{ route('notification-route') }}" class="p-5 bg-indigo-50 border border-indigo-200 rounded-2xl hover:border-indigo-500 transition">
                <p class="text-xs text-indigo-600">{{ $totalCatatan }} Transaksi</p>
                <p class="text-base font-bold mt-1">Catatan Belanja</p>
            </a>
        </div>

        <h2 class="text-lg font-bold mb-4">Aktivitas Pembelian Terbaru</h2>
        <div class="space-y-3">
            @forelse($recentCatatan as $c)
                <div class="p-4 border border-neutral-200 rounded-xl bg-white flex flex-wrap justify-between gap-2 text-xs">
                    <div>
                        <p class="font-bold">{{ $c->user->name }} — {{ $c->order->invoice_number }}</p>
                        <p class="text-neutral-600 mt-0.5">{{ $c->catatan }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold">Rp {{ number_format($c->nominal_bayar, 0, ',', '.') }}</p>
                        <p class="text-neutral-400">{{ $c->tanggal_transaksi }}</p>
                    </div>
                </div>
            @empty
                <p class="text-xs text-neutral-500">Belum ada transaksi masuk.</p>
            @endforelse
        </div>
    </main>
@endsection
@extends('mainLayout')

@section('content')
    @include('shared.navbar')

    <main class="max-w-5xl mx-auto px-6 py-12">
        <h1 class="text-3xl font-bold mb-6">Riwayat Transaksi Saya</h1>

        <div class="space-y-4">
            @forelse($orders as $order)
                <div class="border border-neutral-200 rounded-2xl p-5 bg-white">
                    <div class="flex flex-wrap justify-between items-center gap-2 pb-3 border-b border-neutral-100">
                        <div>
                            <p class="text-sm font-bold">{{ $order->invoice_number }}</p>
                            <p class="text-xs text-neutral-500">{{ $order->tanggal_order }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</p>
                            <a href="{{ route('checkout-qr-route', $order->id) }}" class="text-xs text-indigo-600 font-semibold hover:underline">Lihat QR WA</a>
                        </div>
                    </div>
                    <ul class="mt-3 text-xs text-neutral-700 space-y-1">
                        @foreach($order->items as $item)
                            <li>{{ $item->variant->product->name }} ({{ $item->variant->size }}/{{ $item->variant->color }}) x{{ $item->kuantitas }} — Rp {{ number_format($item->harga_saat_beli, 0, ',', '.') }}</li>
                        @endforeach
                    </ul>
                </div>
            @empty
                <p class="text-sm text-neutral-500">Belum ada riwayat transaksi.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $orders->links() }}</div>
    </main>
@endsection
@extends('mainLayout')

@section('content')
    @include('shared.navbar')

    <main class="max-w-xl mx-auto px-6 py-12 text-center">
        <div class="bg-white border border-neutral-200 rounded-2xl p-8 shadow-sm space-y-5">
            <h1 class="text-2xl font-bold">Pesanan Berhasil Dibuat!</h1>
            <p class="text-xs text-neutral-500">Invoice: <strong>{{ $order->invoice_number }}</strong></p>

            <p class="text-sm text-neutral-700">
                Silakan <strong>scan QR code</strong> di bawah ini dengan HP kamu untuk terhubung langsung ke WhatsApp Admin dan menyelesaikan pembayaran.
            </p>

            <div class="flex justify-center py-4">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=240x240&data={{ urlencode($waUrl) }}"
                     alt="QR Code WhatsApp Admin"
                     class="w-60 h-60 border border-neutral-200 rounded-xl p-2 bg-white">
            </div>

            <div class="bg-neutral-50 rounded-xl p-4 text-left text-xs space-y-1">
                <p><strong>No. WA Admin:</strong> {{ $noWaAdmin }}</p>
                <p><strong>Total Belanja:</strong> Rp {{ number_format($order->total_harga, 0, ',', '.') }}</p>
                <hr class="my-2 border-neutral-200">
                @foreach($order->items as $item)
                    <p>- {{ $item->variant->product->name }} ({{ $item->variant->size }}/{{ $item->variant->color }}) x{{ $item->kuantitas }}</p>
                @endforeach
            </div>

            <div class="flex justify-center gap-3 pt-2">
                <a href="{{ route('user-history-route') }}" class="px-5 py-2.5 rounded-full border border-neutral-300 text-xs font-medium hover:bg-neutral-100">
                    Lihat Riwayat
                </a>
                <a href="{{ route('home-route') }}" class="px-5 py-2.5 rounded-full bg-neutral-900 text-white text-xs font-medium hover:bg-neutral-700">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </main>
@endsection
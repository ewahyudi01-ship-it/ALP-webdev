@extends('mainLayout')

@section('content')
    @include('shared.navbar')

    <main class="max-w-6xl mx-auto px-6 py-12">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Catatan Transaksi Pelanggan</h1>
            <a href="{{ route('dashboard-route') }}" class="text-xs underline">Kembali ke Dashboard</a>
        </div>

        <div class="overflow-x-auto border border-neutral-200 rounded-2xl">
            <table class="w-full text-left text-xs">
                <thead class="bg-neutral-50 border-b border-neutral-200">
                    <tr>
                        <th class="p-4">Tanggal</th>
                        <th class="p-4">Invoice</th>
                        <th class="p-4">Customer</th>
                        <th class="p-4">Detail Catatan</th>
                        <th class="p-4">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    @foreach($catatans as $c)
                        <tr>
                            <td class="p-4">{{ $c->tanggal_transaksi }}</td>
                            <td class="p-4 font-semibold">{{ $c->order->invoice_number }}</td>
                            <td class="p-4">{{ $c->user->name }}</td>
                            <td class="p-4">{{ $c->catatan }}</td>
                            <td class="p-4 font-bold">Rp {{ number_format($c->nominal_bayar, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $catatans->links() }}</div>
    </main>
@endsection
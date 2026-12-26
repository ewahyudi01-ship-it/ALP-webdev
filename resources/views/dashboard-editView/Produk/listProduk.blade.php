@extends('mainLayout')

@section('content')
    @include('shared.navbar')

    <main class="max-w-6xl mx-auto px-6 py-12">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Daftar Produk</h1>
            <a href="{{ route('new-produk-route') }}" class="px-5 py-2 rounded-full bg-neutral-900 text-white text-xs font-semibold">+ Tambah Produk</a>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 rounded-lg bg-green-50 text-green-700 text-xs">{{ session('success') }}</div>
        @endif

        <div class="overflow-x-auto border border-neutral-200 rounded-2xl">
            <table class="w-full text-left text-xs">
                <thead class="bg-neutral-50 border-b border-neutral-200">
                    <tr>
                        <th class="p-4">Foto</th>
                        <th class="p-4">Nama</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Harga</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    @foreach($products as $p)
                        <tr>
                            <td class="p-4">
                                @if($p->image_thumbnail)
                                    <img src="{{ asset('storage/' . $p->image_thumbnail) }}" class="w-12 h-12 rounded-lg object-cover">
                                @endif
                            </td>
                            <td class="p-4 font-semibold">{{ $p->name }}</td>
                            <td class="p-4">{{ $p->category->name }}</td>
                            <td class="p-4">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                            <td class="p-4 flex gap-2">
                                <a href="{{ route('edit-produk', $p->id) }}" class="px-3 py-1 rounded bg-neutral-100 hover:bg-neutral-200">Edit</a>
                                <form action="{{ route('delete-produk', $p->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 rounded text-red-600 hover:bg-red-50">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $products->links() }}</div>
    </main>
@endsection
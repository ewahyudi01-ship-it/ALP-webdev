@extends('mainLayout')

@section('content')
    @include('shared.navbar')

    <main class="max-w-xl mx-auto px-6 py-12">
        <form action="{{ route('update-lokasi-route', $lokasi->id) }}" method="POST" class="bg-white border border-neutral-200 rounded-2xl p-8 space-y-4">
            @csrf
            <h1 class="text-2xl font-bold">Edit Lokasi Footer</h1>
            @if(session('success'))
                <div class="p-3 rounded-lg bg-green-50 text-green-700 text-xs">{{ session('success') }}</div>
            @endif
            <div>
                <label class="block text-xs font-medium mb-1">Nama Lokasi</label>
                <input type="text" name="nama_lokasi" value="{{ $lokasi->nama_lokasi }}" required class="w-full border border-neutral-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">URL Embed Google Maps</label>
                <textarea name="koordinat" rows="3" required class="w-full border border-neutral-300 rounded-lg px-3 py-2 text-xs">{{ $lokasi->koordinat }}</textarea>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-full bg-neutral-900 text-white text-xs font-semibold">Simpan Lokasi</button>
        </form>
    </main>
@endsection
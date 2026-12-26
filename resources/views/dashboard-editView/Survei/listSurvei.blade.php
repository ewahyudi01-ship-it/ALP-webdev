@extends('mainLayout')

@section('content')
    @include('shared.navbar')

    <main class="max-w-3xl mx-auto px-6 py-12 space-y-6">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold">Kelola Opsi Survei</h1>
            <a href="{{ route('dashboard-route') }}" class="text-xs underline">Kembali ke Dashboard</a>
        </div>

        @if(session('success'))
            <div class="p-3 rounded-lg bg-green-50 text-green-700 text-xs">{{ session('success') }}</div>
        @endif

        <form action="{{ route('save-survei') }}" method="POST" class="flex gap-3">
            @csrf
            <input type="text" name="nama_trend" placeholder="Tambah trend baru (mis: Oversize)" required class="flex-1 border border-neutral-300 rounded-lg px-3 py-2 text-sm">
            <button type="submit" class="px-6 py-2 rounded-full bg-neutral-900 text-white text-xs font-semibold">Tambah</button>
        </form>

        <div class="space-y-2">
            @foreach($surveys as $s)
                <div class="flex justify-between items-center p-4 border border-neutral-200 rounded-xl bg-white text-sm">
                    <span><strong>{{ $s->nama_trend }}</strong> <span class="text-xs text-neutral-500">({{ $s->votes_count }} vote)</span></span>
                    <form action="{{ route('delete-survei', $s->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>
    </main>
@endsection
{{-- profile.blade.php --}}
@extends('mainLayout')

@section('content')
    @include('shared.navbar')

    <main class="max-w-xl mx-auto px-6 py-12">
        <div class="bg-white border border-neutral-200 rounded-2xl p-8 shadow-sm space-y-4">
            <h1 class="text-2xl font-bold">Profil Saya</h1>
            @if(session('success'))
                <div class="p-3 rounded-lg bg-green-50 text-green-700 text-xs">{{ session('success') }}</div>
            @endif
            <div class="text-sm space-y-2 pt-2">
                <p><span class="text-neutral-500">Nama:</span> <strong>{{ $user->name }}</strong></p>
                <p><span class="text-neutral-500">Email:</span> <strong>{{ $user->email }}</strong></p>
                <p><span class="text-neutral-500">No. WA:</span> <strong>{{ $user->no_wa ?? '-' }}</strong></p>
                <p><span class="text-neutral-500">Role:</span> <strong class="uppercase">{{ $user->role }}</strong></p>
            </div>
            <div class="pt-4">
                <a href="{{ route('edit-profile', $user->id) }}" class="inline-block px-6 py-2.5 rounded-full bg-neutral-900 text-white text-xs font-semibold hover:bg-neutral-700">
                    Edit Profil
                </a>
            </div>
        </div>
    </main>
@endsection
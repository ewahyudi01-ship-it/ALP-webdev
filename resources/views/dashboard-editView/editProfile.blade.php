{{-- editProfile.blade.php --}}
@extends('mainLayout')

@section('content')
    @include('shared.navbar')

    <main class="max-w-xl mx-auto px-6 py-12">
        <form action="{{ route('update-profile', $user->id) }}" method="POST" class="bg-white border border-neutral-200 rounded-2xl p-8 shadow-sm space-y-4">
            @csrf
            <h1 class="text-2xl font-bold mb-2">Edit Profil</h1>
            <div>
                <label class="block text-xs font-medium mb-1">Nama</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full border border-neutral-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full border border-neutral-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">No. WhatsApp</label>
                <input type="text" name="no_wa" value="{{ old('no_wa', $user->no_wa) }}" class="w-full border border-neutral-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Password Baru (kosongkan jika tidak diubah)</label>
                <input type="password" name="password" class="w-full border border-neutral-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-full bg-neutral-900 text-white text-xs font-semibold hover:bg-neutral-700">
                Simpan Perubahan
            </button>
        </form>
    </main>
@endsection
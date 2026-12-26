{{-- register.blade.php --}}
@extends('mainLayout')

@section('content')
    @include('shared.navbar')

    <div class="min-h-[85vh] bg-slate-50 flex items-center justify-center px-6 py-10">
        <form action="{{ route('register') }}" method="POST" class="w-full max-w-md bg-white border border-neutral-200 rounded-2xl p-8 shadow-sm space-y-4">
            @csrf
            <h1 class="text-2xl font-bold text-center">Buat Akun Baru</h1>

            <div>
                <label class="block text-xs font-medium mb-1">Nama Lengkap:</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full border border-neutral-300 rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-xs font-medium mb-1">No. WhatsApp:</label>
                <input type="text" name="no_wa" value="{{ old('no_wa') }}" placeholder="6281234567890" required class="w-full border border-neutral-300 rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-xs font-medium mb-1">E-mail:</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full border border-neutral-300 rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-xs font-medium mb-1">Password:</label>
                <input type="password" name="password" required class="w-full border border-neutral-300 rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-xs font-medium mb-1">Konfirmasi Password:</label>
                <input type="password" name="password_confirmation" required class="w-full border border-neutral-300 rounded-lg px-3 py-2 text-sm">
            </div>

            @if($errors->any())
                <p class="text-xs text-red-500">{{ $errors->first() }}</p>
            @endif

            <button type="submit" class="w-full py-2.5 rounded-lg bg-indigo-500 hover:bg-indigo-600 text-white text-xs font-semibold tracking-wider">
                DAFTAR
            </button>

            <p class="text-center text-xs text-neutral-500">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-indigo-600 font-semibold">Masuk di sini</a>
            </p>
        </form>
    </div>
@endsection
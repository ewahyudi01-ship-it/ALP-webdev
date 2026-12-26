{{-- login.blade.php --}}
@extends('mainLayout')

@section('content')
    @include('shared.navbar')

    <div class="min-h-[85vh] bg-slate-50 flex items-center justify-center px-6">
        <form action="/login" method="POST" class="w-full max-w-md bg-white border border-neutral-200 rounded-2xl p-8 shadow-sm space-y-5">
            @csrf
            <h1 class="text-2xl font-bold text-center">Selamat datang kembali!</h1>

            <div>
                <label class="block text-xs font-medium mb-1">E-mail:</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full border border-neutral-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-xs font-medium mb-1">Password:</label>
                <input type="password" name="password" required class="w-full border border-neutral-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-indigo-500">
            </div>

            @error('email') <p class="text-xs text-red-500">{{ $message }}</p> @enderror

            <button type="submit" class="w-full py-2.5 rounded-lg bg-indigo-500 hover:bg-indigo-600 text-white text-xs font-semibold tracking-wider">
                LOG IN
            </button>

            <p class="text-center text-xs text-neutral-500">
                Belum punya akun? <a href="{{ route('register') }}" class="text-indigo-600 font-semibold">Daftar di sini</a>
            </p>
        </form>
    </div>
@endsection
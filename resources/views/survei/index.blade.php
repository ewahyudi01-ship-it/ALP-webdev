@extends('mainLayout')

@section('content')
    @include('shared.navbar')

    <div class="w-full h-64 lg:h-80 bg-indigo-400 overflow-hidden">
        @if($surveyBanner && $surveyBanner->image)
            <img src="{{ asset('storage/' . $surveyBanner->image) }}" class="w-full h-full object-cover" alt="Banner Survei">
        @endif
    </div>

    <main class="max-w-5xl mx-auto px-6 py-12">
        <h1 class="text-3xl font-bold">Survei terbaru</h1>

        <div class="flex flex-wrap justify-between items-center mt-6 pb-4 border-b border-neutral-200 text-xs">
            <span><strong>Voting</strong> | {{ $totalVotes }} Hasil votingan</span>
            <span class="font-semibold">Anda hanya bisa voting sekali ya!</span>
        </div>

        @if(session('success'))
            <div class="mt-4 p-3 rounded-lg bg-green-50 text-green-700 text-xs">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mt-4 p-3 rounded-lg bg-red-50 text-red-600 text-xs">{{ session('error') }}</div>
        @endif

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-10">
            @foreach($surveys as $item)
                <div class="border border-neutral-300 rounded-2xl p-6 text-center shadow-sm bg-white">
                    <div class="text-4xl font-extrabold">{{ $item->votes_count }}</div>
                    <p class="text-[11px] text-neutral-400 mt-2">orang memilih</p>
                    <p class="text-sm font-semibold mt-1 mb-4">{{ $item->nama_trend }}</p>

                    @auth
                        <form action="{{ route('vote-survey', $item->id) }}" method="POST">
                            @csrf
                            <button type="submit" {{ $sudahVote ? 'disabled' : '' }} class="px-6 py-1.5 rounded-full text-xs font-medium text-white {{ $sudahVote ? 'bg-neutral-300 cursor-not-allowed' : 'bg-indigo-500 hover:bg-indigo-600' }}">
                                Vote
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="inline-block px-6 py-1.5 rounded-full text-xs font-medium text-white bg-indigo-500 hover:bg-indigo-600">
                            Vote
                        </a>
                    @endauth
                </div>
            @endforeach
        </div>
    </main>
@endsection
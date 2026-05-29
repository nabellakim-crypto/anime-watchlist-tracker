@extends('layouts.app')

@section('content')
    <section class="rounded-3xl bg-gradient-to-br from-slate-900 via-slate-800 to-slate-950 px-6 py-16 text-white shadow-xl sm:px-10">
        <div class="max-w-3xl">
            <h1 class="text-4xl font-semibold tracking-tight sm:text-5xl">Track your anime journey in one place.</h1>
            <p class="mt-4 text-slate-200">Search anime, add to your watchlist, rate what you watch, and keep your collection organized.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('anime.search') }}" class="rounded-full bg-slate-100 px-5 py-3 text-sm font-semibold text-slate-900 shadow-sm hover:bg-white">Browse Anime</a>
            </div>
            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                @guest
                    <a href="{{ route('login') }}" class="rounded-3xl bg-amber-400 px-5 py-4 text-sm font-semibold text-slate-950 shadow-lg hover:bg-amber-300">Login to start tracking</a>
                    <a href="{{ route('register') }}" class="rounded-3xl border border-white/20 px-5 py-4 text-sm font-semibold text-white hover:bg-white/10">Create account</a>
                @else
                    <a href="{{ route('dashboard') }}" class="rounded-3xl bg-amber-400 px-5 py-4 text-sm font-semibold text-slate-950 shadow-lg hover:bg-amber-300">Open your dashboard</a>
                    <a href="{{ route('watchlist.index') }}" class="rounded-3xl border border-white/20 px-5 py-4 text-sm font-semibold text-white hover:bg-white/10">View watchlist</a>
                @endguest
            </div>
        </div>
    </section>

    <section class="mt-12 space-y-10">
        <div>
            <h2 class="text-2xl font-semibold">Trending Anime</h2>
            <div class="mt-6 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($trending as $item)
                    <article class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                        <img src="{{ $item->poster_url }}" alt="{{ $item->title }} poster" class="h-56 w-full rounded-3xl object-cover" />
                        <div class="mt-4">
                            <a href="{{ route('anime.show', ['anime' => $item->mal_id]) }}" class="text-lg font-semibold text-slate-900 hover:text-slate-700">{{ $item->title }}</a>
                            <p class="mt-2 text-sm text-slate-500">Score: {{ $item->score ?: 'N/A' }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

        <div>
            <h2 class="text-2xl font-semibold">Top Rated</h2>
            <div class="mt-6 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($topRated as $item)
                    <article class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                        <img src="{{ $item->poster_url }}" alt="{{ $item->title }} poster" class="h-56 w-full rounded-3xl object-cover" />
                        <div class="mt-4">
                            <a href="{{ route('anime.show', ['anime' => $item->mal_id]) }}" class="text-lg font-semibold text-slate-900 hover:text-slate-700">{{ $item->title }}</a>
                            <p class="mt-2 text-sm text-slate-500">Score: {{ $item->score ?: 'N/A' }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection

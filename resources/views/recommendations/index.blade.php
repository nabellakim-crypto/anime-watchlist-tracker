@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold">Recommendations</h1>
                    <p class="mt-2 text-sm text-slate-500">Personalized suggestions based on what you've finished and rated.</p>
                </div>
                <a href="{{ route('dashboard') }}" class="rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-700">Back to dashboard</a>
            </div>
        </div>

        @if (!empty($topGenres))
            <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h2 class="text-lg font-semibold">Your favorite genres</h2>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach ($topGenres as $genre)
                        <span class="rounded-full bg-slate-100 px-4 py-2 text-sm text-slate-700">{{ $genre }}</span>
                    @endforeach
                </div>
            </div>
        @endif

        <section class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h2 class="text-xl font-semibold">Anime Picks</h2>
            <div class="mt-6 grid gap-4">
                @forelse ($animeRecommendations as $anime)
                    <article class="rounded-3xl border border-slate-200 p-4 shadow-sm">
                        <div class="flex gap-4">
                            <img src="{{ $anime->poster_url }}" alt="{{ $anime->title }}" class="h-24 w-20 rounded-3xl object-cover" />
                            <div>
                                <a href="{{ route('anime.show', $anime) }}" class="text-lg font-semibold text-slate-900 hover:text-slate-700">{{ $anime->title }}</a>
                                <p class="mt-2 text-sm text-slate-500">Score: {{ $anime->score ?: 'N/A' }}</p>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="text-slate-600">No anime recommendations available yet.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection

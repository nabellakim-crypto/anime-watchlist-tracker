@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-6">
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h1 class="text-2xl font-semibold">Search Anime</h1>
            <form method="GET" action="{{ route('anime.search') }}" class="mt-6 grid gap-4 md:grid-cols-4">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search title..." class="rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3" />
                <input type="text" name="genre" value="{{ request('genre') }}" placeholder="Genre" class="rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3" />
                <input type="number" name="year" value="{{ request('year') }}" placeholder="Year" class="rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3" />
                <select name="sort" class="rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3">
                    <option value="">Sort by</option>
                    <option value="score" {{ request('sort') === 'score' ? 'selected' : '' }}>Score</option>
                    <option value="year" {{ request('sort') === 'year' ? 'selected' : '' }}>Year</option>
                </select>
                <button type="submit" class="md:col-span-4 rounded-2xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white hover:bg-slate-700">Search</button>
            </form>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
            @forelse ($anime as $item)
                <article class="rounded-3xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
                    <img src="{{ $item->poster_url }}" alt="{{ $item->title }}" class="h-72 w-full rounded-3xl object-cover" />
                    <div class="mt-4">
                        <a href="{{ route('anime.show', ['anime' => $item->mal_id]) }}" class="text-lg font-semibold text-slate-900 hover:text-slate-700">{{ $item->title }}</a>
                        <div class="mt-3 flex items-center justify-between text-sm text-slate-500">
                            <span>Score: {{ $item->score ?: '—' }}</span>
                            <span>{{ $item->year ?: 'Unknown' }}</span>
                        </div>
                        <p class="mt-3 text-sm text-slate-600 line-clamp-2">{{ $item->synopsis }}</p>
                        <div class="mt-4 flex flex-wrap gap-2">
                            @foreach ($item->genres ?? [] as $genre)
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-600">{{ $genre }}</span>
                            @endforeach
                        </div>
                    </div>
                </article>
            @empty
                <p class="text-slate-600">No anime found. Try another search or filter.</p>
            @endforelse
        </div>

        <div>
            {{ $anime->links() }}
        </div>
    </div>
@endsection

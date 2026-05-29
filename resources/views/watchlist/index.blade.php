@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold">My Watchlist</h1>
                    <p class="mt-2 text-sm text-slate-500">Track what you're currently watching, completed, on hold, or dropped.</p>
                </div>
                <div class="grid gap-3 sm:grid-cols-3">
                    <a href="{{ route('dashboard') }}" class="rounded-2xl bg-slate-900 px-5 py-3 text-center text-sm font-semibold text-white hover:bg-slate-700">Dashboard</a>
                    <a href="{{ route('anime.search') }}" class="rounded-2xl border border-slate-200 px-5 py-3 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">Search Anime</a>
                </div>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            @forelse ($watchlistItems as $item)
                @php $watchable = $item->watchable; @endphp
                <article class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                    <div class="flex gap-4">
                        <img src="{{ $watchable->poster_url }}" alt="{{ $watchable->title }}" class="h-28 w-20 rounded-3xl object-cover" />
                        <div class="flex-1">
                            @if ($watchable instanceof \App\Models\Anime)
                                <a href="{{ route('anime.show', ['anime' => $watchable->jikan_id]) }}" class="text-lg font-semibold text-slate-900 hover:text-slate-700">{{ $watchable->title }}</a>
                            @else
                                <span class="text-lg font-semibold text-slate-900">{{ $watchable->title }}</span>
                            @endif
                            <p class="mt-2 text-sm text-slate-500">{{ \Illuminate\Support\Str::headline($item->status) }}</p>
                            <div class="mt-3 flex flex-wrap items-center gap-3 text-sm text-slate-600">
                                <span>Rating: {{ $item->rating ?: 'Not rated' }}</span>
                                <span>Added {{ $item->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        <div class="flex flex-col items-end gap-3">
                            <form method="POST" action="{{ route('watchlist.destroy', $item) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-2xl bg-rose-500 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-600">Remove</button>
                            </form>
                            <form method="POST" action="{{ route('watchlist.update', $item) }}" class="w-full">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm">
                                    <option value="watching" {{ $item->status === 'watching' ? 'selected' : '' }}>Watching</option>
                                    <option value="completed" {{ $item->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="on_hold" {{ $item->status === 'on_hold' ? 'selected' : '' }}>On hold</option>
                                    <option value="dropped" {{ $item->status === 'dropped' ? 'selected' : '' }}>Dropped</option>
                                </select>
                                <button type="submit" class="mt-3 w-full rounded-2xl bg-slate-900 px-3 py-2 text-sm font-semibold text-white hover:bg-slate-700">Save</button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-slate-600">Your watchlist is empty. Search anime to add favorites.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection

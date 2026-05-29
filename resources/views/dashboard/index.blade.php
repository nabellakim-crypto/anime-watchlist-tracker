@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold">Dashboard</h1>
                    <p class="mt-2 text-sm text-slate-500">Your personal watch progress, completed totals, and genre distribution.</p>
                </div>
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    <a href="{{ route('watchlist.index') }}" class="rounded-2xl bg-slate-900 px-5 py-3 text-center text-sm font-semibold text-white hover:bg-slate-700">My Watchlist</a>
                    <a href="{{ route('anime.search') }}" class="rounded-2xl border border-slate-200 px-5 py-3 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">Search Anime</a>
                    <a href="{{ route('recommendations.index') }}" class="rounded-2xl border border-slate-200 px-5 py-3 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">Recommendations</a>
                </div>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-3">
            <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h2 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Completed</h2>
                <p class="mt-4 text-5xl font-semibold text-slate-900">{{ $completedCount }}</p>
                <p class="mt-2 text-sm text-slate-500">Anime you finished watching.</p>
            </div>
            <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h2 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Watching</h2>
                <p class="mt-4 text-5xl font-semibold text-slate-900">{{ $watchingCount }}</p>
                <p class="mt-2 text-sm text-slate-500">Titles still in your queue.</p>
            </div>
            <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h2 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Total Titles</h2>
                <p class="mt-4 text-5xl font-semibold text-slate-900">{{ $totalCount }}</p>
                <p class="mt-2 text-sm text-slate-500">Entries across your anime watchlist.</p>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-3">
            <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200 xl:col-span-2">
                <h2 class="text-lg font-semibold">Genre distribution</h2>
                <div class="mt-6 space-y-4">
                    @forelse ($genreDistribution as $genre => $count)
                        <div>
                            <div class="mb-2 flex items-center justify-between text-sm text-slate-600">
                                <span>{{ $genre }}</span>
                                <span>{{ $count }}</span>
                            </div>
                            <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-slate-900" style="width: {{ min(100, intval(($count / max($totalCount, 1)) * 100)) }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-slate-600">Add titles to your watchlist to see genre insights.</p>
                    @endforelse
                </div>
            </div>
            <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h2 class="text-lg font-semibold">Recent Activity</h2>
                <ul class="mt-6 space-y-3 text-sm text-slate-600">
                    @forelse ($recentItems as $item)
                        <li class="rounded-3xl bg-slate-50 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $item->viewable->title ?? 'Unknown title' }}</p>
                                    <p class="mt-1 text-slate-500">Viewed {{ $item->viewed_at->diffForHumans() }} • {{ class_basename($item->viewable_type) }}</p>
                                </div>
                                <span class="text-xs uppercase tracking-[0.2em] text-slate-500">{{ $item->viewed_at->format('M j, Y') }}</span>
                            </div>
                        </li>
                    @empty
                        <li class="text-slate-600">No recent activity yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection

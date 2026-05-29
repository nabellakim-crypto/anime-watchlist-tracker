@extends('layouts.app')

@section('content')
    <div class="grid gap-8 lg:grid-cols-[3fr_2fr]">
        <section class="space-y-6 rounded-3xl bg-white p-8 shadow-sm ring-1 ring-slate-200">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-start">
                <img src="{{ $anime->poster_url }}" alt="{{ $anime->title }} cover" class="h-96 w-full max-w-sm rounded-3xl object-cover shadow-lg" />
                <div class="space-y-4">
                    <h1 class="text-3xl font-semibold">{{ $anime->title }}</h1>
                    <div class="flex flex-wrap gap-3 text-sm text-slate-500">
                        <span>{{ $anime->year ?: 'Unknown year' }}</span>
                        <span>{{ $anime->season ?: 'Unknown season' }}</span>
                        <span>{{ $anime->episodes ? $anime->episodes . ' episodes' : 'Episode count unknown' }}</span>
                        <span>Score: {{ $anime->score ?: 'N/A' }}</span>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($anime->genres ?? [] as $genre)
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-sm text-slate-600">{{ $genre }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <h2 class="text-xl font-semibold">Synopsis</h2>
                <p class="text-slate-700">{{ $anime->synopsis }}</p>
            </div>

            <section class="space-y-4 rounded-3xl border border-slate-200 bg-slate-50 p-6">
                <h2 class="text-xl font-semibold">Reviews</h2>
                @forelse ($reviews as $review)
                    <article class="rounded-3xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
                        <div class="flex items-center justify-between gap-4 text-sm text-slate-500">
                            <span>{{ $review->user->name ?? 'Anonymous' }}</span>
                            <span>{{ $review->created_at->format('M j, Y') }}</span>
                        </div>
                        <div class="mt-3 flex items-center gap-2 text-sm font-semibold text-slate-900">
                            <span>Rating:</span>
                            <span>{{ $review->rating }} star{{ $review->rating > 1 ? 's' : '' }}</span>
                        </div>
                        <p class="mt-3 text-sm text-slate-600">{{ $review->body ?: 'No comment provided.' }}</p>
                    </article>
                @empty
                    <p class="text-slate-600">No reviews yet. Be the first to share your thoughts.</p>
                @endforelse
            </section>

            @auth
                <form method="POST" action="{{ route('reviews.store') }}" class="space-y-4 rounded-3xl border border-slate-200 bg-slate-50 p-6">
                    @csrf
                    <input type="hidden" name="reviewable_type" value="anime" />
                    <input type="hidden" name="reviewable_id" value="{{ $anime->mal_id }}" />

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Your rating</label>
                        <select name="rating" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3">
                            @for ($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}">{{ $i }} star{{ $i > 1 ? 's' : '' }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Review</label>
                        <textarea name="body" rows="4" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700" placeholder="Share what you liked..."></textarea>
                    </div>
                    <button type="submit" class="rounded-2xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white hover:bg-slate-700">Save review</button>
                </form>
            @else
                <div class="rounded-3xl border border-amber-200 bg-amber-50 p-6 text-slate-800">
                    <p class="text-sm">Log in to write a review for this anime.</p>
                </div>
            @endauth

            @auth
                <form method="POST" action="{{ route('watchlist.store') }}" class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                    @csrf
                    <input type="hidden" name="watchable_type" value="anime" />
                    <input type="hidden" name="watchable_id" value="{{ $anime->mal_id }}" />

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Status</label>
                            <select name="status" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3">
                                <option value="watching">Watching</option>
                                <option value="completed">Completed</option>
                                <option value="on_hold">On hold</option>
                                <option value="dropped">Dropped</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Rating</label>
                            <select name="rating" class="mt-2 w-full rounded-2xl border border-slate-300 bg-white px-4 py-3">
                                <option value="">No rating</option>
                                @for ($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}">{{ $i }} star{{ $i > 1 ? 's' : '' }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="mt-6 rounded-2xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-700">Add to watchlist</button>
                </form>
            @else
                <div class="rounded-3xl border border-amber-200 bg-amber-50 p-6 text-slate-800">
                    <p class="text-sm">Log in to add this anime to your watchlist and save your progress.</p>
                </div>
            @endauth
        </section>

        <aside class="space-y-6">
            <section class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h2 class="text-xl font-semibold">Details</h2>
                <dl class="mt-4 space-y-3 text-sm text-slate-600">
                    <div class="flex justify-between"><dt>Status</dt><dd>Anime</dd></div>
                    <div class="flex justify-between"><dt>Score</dt><dd>{{ $anime->score ?: 'N/A' }}</dd></div>
                    <div class="flex justify-between"><dt>Episodes</dt><dd>{{ $anime->episodes ?: 'Unknown' }}</dd></div>
                    <div class="flex justify-between"><dt>Season</dt><dd>{{ $anime->season ?: 'Unknown' }}</dd></div>
                </dl>
            </section>
        </aside>
    </div>
@endsection

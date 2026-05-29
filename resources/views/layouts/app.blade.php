<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Anime Watchlist') }}</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900">
        <nav class="border-b border-slate-200 bg-white shadow-sm">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                <div>
                    <a href="{{ route('landing') }}" class="text-lg font-semibold text-slate-900">Anime Watchlist</a>
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <a href="{{ route('anime.search') }}" class="text-slate-600 hover:text-slate-900">Search Anime</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-md bg-slate-900 px-4 py-2 text-white hover:bg-slate-700">Dashboard</a>
                        <a href="{{ route('watchlist.index') }}" class="rounded-md border border-slate-200 px-4 py-2 text-slate-700 hover:bg-slate-100">My Watchlist</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="rounded-md border border-slate-200 px-4 py-2 text-slate-700 hover:bg-slate-100">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="rounded-md border border-slate-200 px-4 py-2 text-slate-700 hover:bg-slate-100">Login</a>
                        <a href="{{ route('register') }}" class="rounded-md bg-slate-900 px-4 py-2 text-white hover:bg-slate-700">Register</a>
                    @endauth
                </div>
            </div>
        </nav>

        <main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            @include('partials.flash')
            @yield('content')
        </main>
    </body>
</html>

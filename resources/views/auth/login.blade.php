@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-xl rounded-3xl bg-white p-8 shadow-lg ring-1 ring-slate-200">
        <h1 class="text-3xl font-semibold">Login</h1>
        <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 focus:border-slate-900 focus:outline-none" />
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Password</label>
                <input type="password" name="password" required class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 focus:border-slate-900 focus:outline-none" />
            </div>
            <button type="submit" class="w-full rounded-2xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white hover:bg-slate-700">Sign in</button>
        </form>

        <div class="mt-6 text-center text-sm text-slate-600">
            <p>Don't have an account? <a href="{{ route('register') }}" class="font-semibold text-slate-900 hover:text-slate-700">Sign up</a></p>
        </div>
    </div>
@endsection

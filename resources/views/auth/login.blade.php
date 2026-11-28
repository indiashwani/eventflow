@extends('layouts.app')

@section('title', 'Sign In — EventFlow SaaS')

@section('content')
<div class="max-w-md mx-auto my-12 px-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
        <h2 class="text-2xl font-extrabold text-slate-900">Sign in to EventFlow</h2>
        <p class="text-sm text-slate-500 mt-1">Super Admin &amp; Event Organizer Portal</p>

        @if($errors->any())
            <div class="mt-4 rounded-xl bg-rose-50 border border-rose-200 p-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-600">
                <span>Keep me signed in</span>
            </label>
            <button type="submit" class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm shadow-sm">Sign In</button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-200 flex items-center justify-between text-xs text-slate-600">
            <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:underline">Create Organizer Account</a>
            <a href="{{ route('scanner.login') }}" class="font-semibold text-emerald-600 hover:underline">Gate Staff Login &rarr;</a>
        </div>
    </div>
</div>
@endsection

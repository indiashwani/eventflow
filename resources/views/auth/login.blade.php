@extends('layouts.app')

@section('title', 'Sign In — EventFlow SaaS')

@section('content')
<div class="max-w-md mx-auto my-12 px-4">
    <div class="bg-white border-2 border-slate-900 shadow-[8px_8px_0px_0px_#0f172a] p-7 sm:p-8">
        <span class="inline-block px-2.5 py-1 bg-indigo-600 text-white border border-slate-900 text-[10px] font-black uppercase tracking-widest">Account Portal</span>
        <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-tight text-slate-900 mt-3">Sign In</h2>
        <p class="text-xs font-semibold text-slate-600 mt-1">Super Admin, Organizer &amp; Team Login</p>

        @if($errors->any())
            <div class="mt-4 border-2 border-slate-900 bg-rose-50 p-3 text-xs font-bold text-rose-900">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-600">
            </div>
            <div>
                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Password</label>
                <input type="password" name="password" required class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-600">
            </div>
            <label class="flex items-center gap-2 text-xs font-bold text-slate-700">
                <input type="checkbox" name="remember" class="w-4 h-4 border-2 border-slate-900 text-indigo-600">
                <span>Keep me signed in</span>
            </label>
            <button type="submit" class="w-full py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white border-2 border-slate-900 shadow-[4px_4px_0px_0px_#0f172a] hover:translate-x-[1px] hover:translate-y-[1px] transition-all font-black text-xs uppercase tracking-wider">
                Sign In &rarr;
            </button>
        </form>

        <div class="mt-6 pt-5 border-t-2 border-slate-200 flex items-center justify-between text-xs">
            <a href="{{ route('register') }}" class="font-black uppercase text-indigo-600 hover:underline">Create Organizer Account</a>
            <a href="{{ route('scanner.login') }}" class="font-black uppercase text-emerald-700 hover:underline">Gate Staff Login &rarr;</a>
        </div>
    </div>
</div>
@endsection

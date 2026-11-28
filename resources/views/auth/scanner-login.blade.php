@extends('layouts.app')

@section('title', 'Gate Staff Scanner Login — EventFlow SaaS')

@section('content')
<div class="max-w-md mx-auto my-12 px-4">
    <div class="bg-slate-900 text-white rounded-2xl shadow-xl p-8 border border-slate-800">
        <span class="px-2.5 py-1 rounded bg-emerald-500/20 text-emerald-300 text-xs font-bold">GATE SCANNER ACCESS</span>
        <h2 class="text-2xl font-extrabold mt-3">Gate Staff Login</h2>
        <p class="text-sm text-slate-400 mt-1">Sign in with your assigned staff email and either your password or 6-digit Event Access PIN.</p>

        @if($errors->any())
            <div class="mt-4 rounded-xl bg-rose-500/20 border border-rose-400/40 p-3 text-sm text-rose-200">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('scanner.login') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-300 mb-1">Staff Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl bg-slate-800 border border-slate-700 px-3.5 py-2.5 text-sm text-white">
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-300 mb-1">Password or 6-Digit Access PIN</label>
                <input type="password" name="credential" required class="w-full rounded-xl bg-slate-800 border border-slate-700 px-3.5 py-2.5 text-sm text-white">
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-sm">Launch Mobile QR Scanner</button>
        </form>
    </div>
</div>
@endsection

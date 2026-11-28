@extends('layouts.app')

@section('title', 'Gate Staff Scanner Login — EventFlow SaaS')

@section('content')
<div class="max-w-md mx-auto my-12 px-4">
    <div class="bg-slate-900 text-white border-2 border-slate-950 shadow-[8px_8px_0px_0px_#059669] p-8">
        <span class="px-2.5 py-1 bg-emerald-600 border border-white text-white text-[10px] font-black uppercase tracking-widest">GATE SCANNER ACCESS</span>
        <h2 class="text-2xl font-black uppercase mt-4">Gate Staff Login</h2>
        <p class="text-xs font-medium text-slate-300 mt-1">Sign in with your assigned staff email and either your password or 6-digit Event Access PIN.</p>

        @if($errors->any())
            <div class="mt-4 border-2 border-rose-400 bg-rose-950/60 p-3 text-xs font-bold text-rose-200">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('scanner.login') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-black uppercase tracking-wider text-slate-300 mb-1.5">Staff Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full bg-slate-800 border-2 border-slate-600 px-3.5 py-2.5 text-sm font-semibold text-white focus:border-emerald-400 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-black uppercase tracking-wider text-slate-300 mb-1.5">Password or 6-Digit Access PIN</label>
                <input type="password" name="credential" required class="w-full bg-slate-800 border-2 border-slate-600 px-3.5 py-2.5 text-sm font-semibold text-white focus:border-emerald-400 focus:outline-none">
            </div>
            <button type="submit" class="w-full py-3.5 bg-emerald-600 hover:bg-emerald-500 text-white border-2 border-white shadow-[4px_4px_0px_0px_#4f46e5] font-black text-xs uppercase tracking-wider">Launch Mobile QR Scanner &rarr;</button>
        </form>
    </div>
</div>
@endsection

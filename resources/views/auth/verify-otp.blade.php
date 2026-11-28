@extends('layouts.app')

@section('title', 'Verify Email OTP — EventFlow SaaS')

@section('content')
<div class="max-w-md mx-auto my-12 px-4">
    <div class="bg-white border-2 border-slate-900 shadow-[8px_8px_0px_0px_#0f172a] p-8 text-center">
        <div class="w-12 h-12 bg-indigo-600 text-white border-2 border-slate-900 flex items-center justify-center mx-auto font-black text-xl">@</div>
        <h2 class="text-2xl font-black uppercase text-slate-900 mt-4">Verify Your Email</h2>
        <p class="text-xs font-semibold text-slate-600 mt-2">Enter the 6-digit OTP sent to <strong>{{ $user->email }}</strong>.</p>

        @if($errors->any())
            <div class="mt-4 border-2 border-slate-900 bg-rose-50 p-3 text-xs font-bold text-rose-900">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('otp.verify') }}" class="mt-6 space-y-4">
            @csrf
            <input type="text" name="otp_code" maxlength="6" required placeholder="123456" class="w-full text-center tracking-[0.5em] text-2xl font-black border-2 border-slate-900 bg-slate-50 px-4 py-3">
            <button type="submit" class="w-full py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white border-2 border-slate-900 shadow-[4px_4px_0px_0px_#0f172a] font-black text-xs uppercase tracking-wider">Verify &amp; Open Dashboard</button>
        </form>

        <form method="POST" action="{{ route('otp.resend') }}" class="mt-4">
            @csrf
            <button type="submit" class="text-xs font-black uppercase text-indigo-600 hover:underline">Resend OTP</button>
        </form>
        <div class="mt-3">
            <a href="{{ route('organizer.dashboard') }}" class="text-xs font-bold text-slate-500 hover:text-slate-900">Continue to dashboard &rarr;</a>
        </div>
    </div>
</div>
@endsection

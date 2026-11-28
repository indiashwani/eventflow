@extends('layouts.app')

@section('title', 'Verify Email OTP — EventFlow SaaS')

@section('content')
<div class="max-w-md mx-auto my-12 px-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8 text-center">
        <div class="w-12 h-12 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center mx-auto font-black text-xl">@</div>
        <h2 class="text-2xl font-extrabold text-slate-900 mt-4">Verify Your Email</h2>
        <p class="text-sm text-slate-600 mt-2">Enter the 6-digit OTP sent to <strong>{{ $user->email }}</strong>.</p>

        @if($errors->any())
            <div class="mt-4 rounded-xl bg-rose-50 border border-rose-200 p-3 text-sm text-rose-700">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('otp.verify') }}" class="mt-6 space-y-4">
            @csrf
            <input type="text" name="otp_code" maxlength="6" required placeholder="123456" class="w-full text-center tracking-[0.5em] text-2xl font-black rounded-xl border border-slate-300 px-4 py-3">
            <button type="submit" class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm">Verify &amp; Open Dashboard</button>
        </form>

        <form method="POST" action="{{ route('otp.resend') }}" class="mt-4">
            @csrf
            <button type="submit" class="text-xs font-semibold text-indigo-600 hover:underline">Resend OTP</button>
        </form>
        <div class="mt-3">
            <a href="{{ route('organizer.dashboard') }}" class="text-xs text-slate-400 hover:text-slate-600">Continue to dashboard &rarr;</a>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Create Organizer Account — EventFlow SaaS')

@section('content')
<div class="max-w-lg mx-auto my-10 px-4">
    <div class="bg-white border-2 border-slate-900 shadow-[8px_8px_0px_0px_#4f46e5] p-7 sm:p-8" x-data="{ orgName: '{{ old('organization_name') }}', slug: '{{ old('slug') }}' }">
        <span class="inline-block px-2.5 py-1 bg-emerald-600 text-white border border-slate-900 text-[10px] font-black uppercase tracking-widest">{{ $trialDays }}-Day Free Trial Ready</span>
        <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-tight text-slate-900 mt-3">Create Organizer Account</h2>
        <p class="text-xs font-semibold text-slate-600 mt-1">Launch your branded portal (/org/slug) with up to {{ $trialVisitors }} trial visitors or choose a monthly plan.</p>

        @if($errors->any())
            <div class="mt-4 border-2 border-slate-900 bg-rose-50 p-3 text-xs font-bold text-rose-900">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
            @csrf
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1">Your Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1">Mobile Number</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="+91 98765 43210" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold">
                </div>
            </div>

            <div>
                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1">Organization / Brand Name</label>
                <input type="text" name="organization_name" x-model="orgName" @input="slug = orgName.toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'')" required placeholder="Royal Events" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold">
            </div>

            <div>
                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1">Unique Branded URL Handle</label>
                <div class="flex border-2 border-slate-900 bg-white">
                    <span class="bg-slate-900 text-white px-3 py-2.5 text-xs font-black flex items-center">/org/</span>
                    <input type="text" name="slug" x-model="slug" placeholder="royal-events" class="flex-1 px-3 py-2.5 text-sm font-bold focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold">
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1">Password</label>
                    <input type="password" name="password" required minlength="8" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" required minlength="8" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold">
                </div>
            </div>

            <div>
                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Choose Starting Option</label>
                <div class="grid sm:grid-cols-2 gap-3">
                    <label class="border-2 border-slate-900 bg-slate-50 p-3 cursor-pointer hover:bg-indigo-50 flex items-start gap-2">
                        <input type="radio" name="start_mode" value="trial" {{ request('mode', 'trial') === 'trial' ? 'checked' : '' }} class="mt-1">
                        <div>
                            <p class="text-xs font-black uppercase text-slate-900">{{ $trialDays }}-Day Free Trial</p>
                            <p class="text-[11px] text-slate-600 mt-0.5">Up to {{ $trialVisitors }} visitors, auto-purged after {{ $trialDays }} days.</p>
                        </div>
                    </label>
                    <label class="border-2 border-slate-900 bg-slate-50 p-3 cursor-pointer hover:bg-indigo-50 flex items-start gap-2">
                        <input type="radio" name="start_mode" value="paid" {{ request('mode') === 'paid' ? 'checked' : '' }} class="mt-1">
                        <div>
                            <p class="text-xs font-black uppercase text-slate-900">Select Paid Plan</p>
                            <p class="text-[11px] text-slate-600 mt-0.5">100 / 500 / 1,000+ visitors with 30-day validity.</p>
                        </div>
                    </label>
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white border-2 border-slate-900 shadow-[5px_5px_0px_0px_#0f172a] font-black text-xs uppercase tracking-wider">
                Create Account &amp; Continue &rarr;
            </button>
        </form>
    </div>
</div>
@endsection

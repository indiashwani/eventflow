@extends('layouts.app')

@section('title', 'Create Organizer Account — EventFlow SaaS')

@section('content')
<div class="max-w-lg mx-auto my-10 px-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8" x-data="{ orgName: '{{ old('organization_name') }}', slug: '{{ old('slug') }}' }">
        <h2 class="text-2xl font-extrabold text-slate-900">Create Organizer Account</h2>
        <p class="text-sm text-slate-500 mt-1">Get your branded public page &amp; start with a {{ $trialDays }}-Day Free Trial ({{ $trialVisitors }} visitors) or select a monthly plan.</p>

        @if($errors->any())
            <div class="mt-4 rounded-xl bg-rose-50 border border-rose-200 p-3 text-sm text-rose-700">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
            @csrf
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Your Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Mobile Number</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="+91 98765 43210" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Organization / Brand Name</label>
                <input type="text" name="organization_name" x-model="orgName" @input="slug = orgName.toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'')" required placeholder="Royal Events" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Unique Branded URL Handle</label>
                <div class="flex rounded-xl border border-slate-300 overflow-hidden">
                    <span class="bg-slate-100 px-3 py-2.5 text-xs text-slate-500 flex items-center">/org/</span>
                    <input type="text" name="slug" x-model="slug" placeholder="royal-events" class="flex-1 px-3 py-2.5 text-sm focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                    <input type="password" name="password" required minlength="8" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" required minlength="8" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Choose Starting Option</label>
                <div class="grid sm:grid-cols-2 gap-3">
                    <label class="border border-slate-200 rounded-xl p-3 cursor-pointer hover:border-indigo-500 flex items-start gap-2">
                        <input type="radio" name="start_mode" value="trial" {{ request('mode', 'trial') === 'trial' ? 'checked' : '' }} class="mt-1">
                        <div>
                            <p class="text-sm font-bold text-slate-900">{{ $trialDays }}-Day Free Trial</p>
                            <p class="text-xs text-slate-500">Up to {{ $trialVisitors }} visitors, auto-purged after {{ $trialDays }} days.</p>
                        </div>
                    </label>
                    <label class="border border-slate-200 rounded-xl p-3 cursor-pointer hover:border-indigo-500 flex items-start gap-2">
                        <input type="radio" name="start_mode" value="paid" {{ request('mode') === 'paid' ? 'checked' : '' }} class="mt-1">
                        <div>
                            <p class="text-sm font-bold text-slate-900">Select Paid Plan</p>
                            <p class="text-xs text-slate-500">100 / 500 / 1,000+ visitors with 30-day validity.</p>
                        </div>
                    </label>
                </div>
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm shadow-sm">
                Create Account &amp; Continue
            </button>
        </form>
    </div>
</div>
@endsection

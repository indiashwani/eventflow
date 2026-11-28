@extends('layouts.app')

@section('title', 'Contact Us — '.$siteName)

@section('content')
<section class="bg-slate-900 text-white border-b-4 border-indigo-600 py-14 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="inline-block px-3 py-1 bg-indigo-600 border-2 border-white text-[11px] font-black uppercase tracking-widest mb-4">
            Direct Event Desk
        </span>
        <h1 class="text-4xl sm:text-6xl font-black uppercase tracking-tighter leading-[0.95] max-w-4xl">
            YOUR NEXT BIG EVENT STARTS HERE.
        </h1>
        <p class="mt-4 text-base sm:text-lg text-slate-300 max-w-2xl font-medium">
            Need custom visitor capacity beyond 5,000+, multi-gate event check-in setup, or a guided walkthrough of {{ $siteName }}? Send your inquiry directly to our platform leadership team.
        </p>
    </div>
</section>

<section class="py-14 sm:py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid lg:grid-cols-12 gap-10 items-start">
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] p-6 space-y-4">
                <p class="text-xs font-black uppercase tracking-widest text-indigo-600">01 / Direct Routing</p>
                <h2 class="text-2xl font-black uppercase tracking-tight text-slate-900">Instant Admin Notification</h2>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Every submission on this page is stored in our Super Admin command center and delivered directly to the Super Admin inbox so your request is never missed.
                </p>
            </div>

            <div class="bg-indigo-600 text-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] p-6 space-y-3">
                <p class="text-xs font-black uppercase tracking-widest text-indigo-200">02 / Self-Serve Quick Start</p>
                <h3 class="text-xl font-black uppercase">Launch In 2 Minutes</h3>
                <p class="text-xs text-indigo-100 leading-relaxed">
                    Want to test QR passes and mobile gate scanning right now? Activate your 5-day Free Trial with up to 10 visitors.
                </p>
                <div class="pt-2 flex flex-wrap gap-2">
                    <a href="{{ route('register') }}" class="px-4 py-2.5 bg-white text-slate-900 border-2 border-slate-900 text-xs font-black uppercase tracking-wider hover:bg-slate-100">Start Free Trial</a>
                    <a href="{{ route('public.organizer', 'royal-events') }}" class="px-4 py-2.5 bg-slate-900 text-white border-2 border-white text-xs font-black uppercase tracking-wider hover:bg-slate-800">View Demo Page</a>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7">
            @include('partials.contact-form', ['sourcePage' => 'contact_page', 'categories' => $categories])
        </div>
    </div>
</section>
@endsection

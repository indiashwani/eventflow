@extends('layouts.app')

@section('title', \App\Models\Setting::getValue('site_name', 'EventFlow SaaS').' — Modern Event Management & QR Check-In')

@section('content')
<!-- SECTION 02: BRUTALIST HERO SECTION -->
<section class="bg-slate-900 text-white border-b-4 border-slate-900 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 lg:py-24 grid lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-7 space-y-6">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-indigo-600 border-2 border-white text-[11px] font-black uppercase tracking-widest">
                <span>Multi-Tenant Event &amp; QR Check-In SaaS</span>
            </div>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black uppercase tracking-tighter leading-[0.95]">
                WE DON'T JUST PLAN EVENTS. <span class="text-indigo-400">WE CREATE EXPERIENCES.</span>
            </h1>

            <p class="text-base sm:text-lg text-slate-300 max-w-2xl leading-relaxed font-medium">
                From extraordinary celebrations to powerful corporate experiences, we transform your vision into unforgettable moments — with branded registration portals (<code class="text-emerald-400 font-bold">/org/slug</code>), signed QR passes, automated reminders, and real-time gate check-in.
            </p>

            <div class="flex flex-wrap gap-4 pt-2">
                <a href="#services" class="px-6 py-4 bg-indigo-600 hover:bg-indigo-500 text-white border-2 border-white shadow-[5px_5px_0px_0px_#ffffff] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[3px_3px_0px_0px_#ffffff] transition-all text-xs sm:text-sm font-black uppercase tracking-wider">
                    Explore Our Services
                </a>
                <a href="{{ route('contact.show') }}" class="px-6 py-4 bg-white hover:bg-slate-100 text-slate-900 border-2 border-white shadow-[5px_5px_0px_0px_#4f46e5] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[3px_3px_0px_0px_#4f46e5] transition-all text-xs sm:text-sm font-black uppercase tracking-wider">
                    Let's Create Something Amazing
                </a>
                <a href="{{ route('register') }}" class="px-5 py-4 bg-emerald-600 hover:bg-emerald-500 text-white border-2 border-white text-xs sm:text-sm font-black uppercase tracking-wider">
                    {{ $trialDays }}-Day Free Trial ({{ $trialVisitors }} Guests)
                </a>
            </div>
        </div>

        <!-- Asymmetrical Brutalist Visual Composition -->
        <div class="lg:col-span-5">
            <div class="bg-white text-slate-900 border-2 border-white shadow-[10px_10px_0px_0px_#4f46e5] p-6 space-y-5">
                <div class="flex items-center justify-between border-b-2 border-slate-900 pb-3">
                    <span class="text-xs font-black uppercase tracking-widest">Live Gate Command</span>
                    <span class="px-2.5 py-1 bg-emerald-600 text-white text-[10px] font-black uppercase border border-slate-900">Real-Time Sync</span>
                </div>

                <div class="grid grid-cols-3 gap-3 text-center">
                    <div class="border-2 border-slate-900 p-3 bg-slate-50">
                        <p class="text-2xl sm:text-3xl font-black text-slate-900">100+</p>
                        <p class="text-[10px] font-extrabold uppercase text-slate-600 mt-1">Base Tier</p>
                    </div>
                    <div class="border-2 border-slate-900 p-3 bg-indigo-50">
                        <p class="text-2xl sm:text-3xl font-black text-indigo-700">HMAC</p>
                        <p class="text-[10px] font-extrabold uppercase text-indigo-900 mt-1">SHA-256 QR</p>
                    </div>
                    <div class="border-2 border-slate-900 p-3 bg-emerald-50">
                        <p class="text-2xl sm:text-3xl font-black text-emerald-700">PDF</p>
                        <p class="text-[10px] font-extrabold uppercase text-emerald-900 mt-1">Instant Pass</p>
                    </div>
                </div>

                <div class="bg-emerald-600 text-white border-2 border-slate-900 p-4 flex items-center justify-between gap-3">
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-widest text-emerald-100">GENUINE PASS — ENTRY ALLOWED</p>
                        <p class="font-black text-base mt-0.5">Signed QR &bull; Instant Gate Verify</p>
                    </div>
                    <span class="px-3 py-1 bg-white text-slate-900 border-2 border-slate-900 text-xs font-black uppercase">VALID</span>
                </div>

                <div class="flex items-center justify-between text-xs font-bold text-slate-700 pt-1">
                    <span>Demo: <a href="{{ route('public.organizer', 'royal-events') }}" class="underline text-indigo-600 font-black">/org/royal-events</a></span>
                    <a href="{{ route('scanner.login') }}" class="underline text-slate-900 font-black">Gate Scanner &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 03: ABOUT US -->
<section id="about" class="py-16 sm:py-20 bg-white border-b-2 border-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-12 gap-10 items-start">
        <div class="lg:col-span-5 space-y-4">
            <span class="inline-block px-3 py-1 bg-slate-900 text-white text-[11px] font-black uppercase tracking-widest">01 / About Us</span>
            <h2 class="text-3xl sm:text-4xl font-black uppercase tracking-tight text-slate-900 leading-none">
                Engineered For Modern Event Teams &amp; Organizers.
            </h2>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                {{ \App\Models\Setting::getValue('site_name', 'EventFlow SaaS') }} is a multi-tenant event management, guest registration, and cryptographic QR check-in platform built so every organizer can launch branded event portals, control guest approvals, automate reminders, and verify entry at the gate without complex hardware.
            </p>
            <div class="pt-2">
                <a href="{{ route('register') }}" class="inline-block px-5 py-3 bg-slate-900 hover:bg-indigo-600 text-white border-2 border-slate-900 text-xs font-black uppercase tracking-wider transition">
                    Launch Your Organizer Portal &rarr;
                </a>
            </div>
        </div>

        <div class="lg:col-span-7 grid sm:grid-cols-2 gap-4">
            <div class="border-2 border-slate-900 bg-slate-50 p-6 shadow-[5px_5px_0px_0px_#0f172a]">
                <p class="text-4xl font-black text-indigo-600">04</p>
                <p class="text-sm font-black uppercase text-slate-900 mt-2">Dedicated Role Portals</p>
                <p class="text-xs text-slate-600 mt-1">Super Admin Control Center, Organizer Dashboard, Scoped Gate Scanner Staff, and Public Visitor Pages.</p>
            </div>
            <div class="border-2 border-slate-900 bg-slate-50 p-6 shadow-[5px_5px_0px_0px_#4f46e5]">
                <p class="text-4xl font-black text-slate-900">100%</p>
                <p class="text-sm font-black uppercase text-slate-900 mt-2">Multi-Tenant Isolation</p>
                <p class="text-xs text-slate-600 mt-1">Strict organization-level data isolation across events, leads, forms, team PINs, and attendance logs.</p>
            </div>
            <div class="border-2 border-slate-900 bg-indigo-600 text-white p-6 shadow-[5px_5px_0px_0px_#0f172a]">
                <p class="text-4xl font-black">10d/5d/1d</p>
                <p class="text-sm font-black uppercase mt-2">Automated Reminder Engine</p>
                <p class="text-xs text-indigo-100 mt-1">Idempotent pre-event email reminders including 3 daily eve alerts with inline QR pass &amp; venue map.</p>
            </div>
            <div class="border-2 border-slate-900 bg-white p-6 shadow-[5px_5px_0px_0px_#059669]">
                <p class="text-4xl font-black text-emerald-600">02s</p>
                <p class="text-sm font-black uppercase text-slate-900 mt-2">Instant QR &amp; PDF Delivery</p>
                <p class="text-xs text-slate-600 mt-1">Auto-Approve or 1-click Manual Approve immediately sends an inline PNG QR invitation and PDF pass.</p>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 04: OUR SERVICES -->
<section id="services" class="py-16 sm:py-20 bg-slate-50 border-b-2 border-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div>
                <span class="inline-block px-3 py-1 bg-indigo-600 text-white border-2 border-slate-900 text-[11px] font-black uppercase tracking-widest">02 / Our Services</span>
                <h2 class="text-3xl sm:text-4xl font-black uppercase tracking-tight text-slate-900 mt-3">Event Formats &amp; Platform Capabilities</h2>
            </div>
            <a href="{{ route('contact.show') }}" class="text-xs font-black uppercase tracking-wider underline text-indigo-600">Need a custom setup? Talk to us &rarr;</a>
        </div>

        @php
            $services = [
                ['code' => 'S1', 'title' => 'Business Conferences & Summits', 'desc' => 'Multi-day schedules, VIP & Speaker pass categories, custom registration fields, and multi-gate check-in.', 'cat' => 'Business Conference'],
                ['code' => 'S2', 'title' => 'Corporate Events & Launches', 'desc' => 'Manual or Auto guest approval workflows, branded invitations with company logos, and instant PDF passes.', 'cat' => 'Corporate Event'],
                ['code' => 'S3', 'title' => 'Exhibitions & Trade Shows', 'desc' => 'High-volume visitor capacity with +100 / +500 / +1,000 scaling blocks and duplicate-entry blocking.', 'cat' => 'Exhibition'],
                ['code' => 'S4', 'title' => 'Workshops, Seminars & Colleges', 'desc' => 'Shareable short links, poster QR codes, automated 10d/5d/1d reminders, and attendance CSV exports.', 'cat' => 'Workshop'],
                ['code' => 'S5', 'title' => 'Networking & Private Events', 'desc' => 'Invite-only review screens with single-use signed approval links and polite decline notifications.', 'cat' => 'Networking Event'],
                ['code' => 'S6', 'title' => 'Weddings, Concerts & Celebrations', 'desc' => 'Mobile-friendly guest registration, custom photo uploads, and fast browser-camera gate verification.', 'cat' => 'Wedding'],
            ];
        @endphp

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($services as $svc)
                <div class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[3px_3px_0px_0px_#4f46e5] transition-all p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="w-10 h-10 bg-slate-900 text-white font-black text-xs flex items-center justify-center">{{ $svc['code'] }}</span>
                            <span class="text-[11px] font-black uppercase tracking-wider text-indigo-600">Supported Category</span>
                        </div>
                        <h3 class="text-xl font-black uppercase text-slate-900">{{ $svc['title'] }}</h3>
                        <p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ $svc['desc'] }}</p>
                    </div>
                    <div class="pt-5 mt-5 border-t-2 border-slate-200 flex items-center justify-between">
                        <a href="{{ route('contact.show', ['event_type' => $svc['cat']]) }}" class="text-xs font-black uppercase tracking-wider text-indigo-600 hover:underline">
                            Plan This Event &rarr;
                        </a>
                        <a href="{{ route('register') }}" class="text-xs font-bold text-slate-600 hover:text-slate-900">Try Free</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- SECTION 05: WHY CHOOSE US -->
<section id="why-us" class="py-16 sm:py-20 bg-indigo-950 text-white border-b-2 border-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-12">
            <span class="inline-block px-3 py-1 bg-emerald-600 border-2 border-white text-[11px] font-black uppercase tracking-widest">03 / Why Choose Us</span>
            <h2 class="text-3xl sm:text-5xl font-black uppercase tracking-tight mt-3 leading-none">Built For Zero Gate Chaos &amp; Total Control.</h2>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
            @php
                $pillars = [
                    ['num' => '01', 'title' => 'Dynamic Form Builder', 'body' => 'Add, rename, reorder, and mark required custom fields including dropdowns, radios, checkboxes, and file uploads.'],
                    ['num' => '02', 'title' => 'Tamper-Proof QR Security', 'body' => 'Every QR encodes an HMAC-SHA256 signed opaque token — zero personal visitor data exposed in QR text.'],
                    ['num' => '03', 'title' => 'Atomic Double-Entry Guard', 'body' => 'Database row locking ensures two phones scanning the same pass simultaneously never grant two entries.'],
                    ['num' => '04', 'title' => 'Mobile PWA Camera Scanner', 'body' => 'Works on any Android or iPhone HTTPS browser via html5-qrcode with instant audio-visual Green/Red feedback.'],
                    ['num' => '05', 'title' => 'Present vs. No-Show Reports', 'body' => 'Track Registered, Approved, Checked-In Present, and Not Arrived visitors live with 1-click CSV export.'],
                    ['num' => '06', 'title' => 'Delegated Team Permissions', 'body' => 'Assign gate scanner PINs to 2–5 team members per event and explicitly control who can delete leads.'],
                ];
            @endphp
            @foreach($pillars as $pillar)
                <div class="bg-slate-900 border-2 border-white p-6 shadow-[5px_5px_0px_0px_#4f46e5]">
                    <p class="text-xs font-black text-emerald-400 uppercase tracking-widest">{{ $pillar['num'] }}</p>
                    <h3 class="text-lg font-black uppercase mt-2">{{ $pillar['title'] }}</h3>
                    <p class="text-xs sm:text-sm text-slate-300 mt-2 leading-relaxed">{{ $pillar['body'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- SECTION 06: OUR WORK / LIVE EVENT PORTALS -->
<section id="portfolio" class="py-16 sm:py-20 bg-white border-b-2 border-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div>
                <span class="inline-block px-3 py-1 bg-slate-900 text-white text-[11px] font-black uppercase tracking-widest">04 / Live Event Portals</span>
                <h2 class="text-3xl sm:text-4xl font-black uppercase tracking-tight text-slate-900 mt-3">Active Published Events On Platform</h2>
            </div>
            <a href="{{ route('public.organizer', 'royal-events') }}" class="px-4 py-2.5 bg-indigo-600 text-white border-2 border-slate-900 shadow-[4px_4px_0px_0px_#0f172a] text-xs font-black uppercase">Open Demo Organizer Page &rarr;</a>
        </div>

        @if($liveEvents->isEmpty())
            <div class="border-2 border-slate-900 bg-slate-50 p-8 text-center">
                <p class="font-bold text-slate-700">No published public events yet. Create your first event in minutes!</p>
            </div>
        @else
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($liveEvents as $ev)
                    <div class="border-2 border-slate-900 bg-slate-50 shadow-[6px_6px_0px_0px_#0f172a] flex flex-col justify-between overflow-hidden">
                        <div>
                            @if($ev->banner_path)
                                <img src="{{ asset('storage/'.$ev->banner_path) }}" alt="{{ $ev->title }}" loading="lazy" class="w-full h-44 object-cover border-b-2 border-slate-900">
                            @else
                                <div class="w-full h-36 bg-indigo-600 border-b-2 border-slate-900 p-5 flex flex-col justify-between text-white">
                                    <span class="inline-block self-start px-2.5 py-1 bg-slate-900 text-white text-[10px] font-black uppercase">{{ $ev->category }}</span>
                                    <p class="text-xs font-extrabold uppercase tracking-wider text-indigo-100">{{ $ev->organization?->name }}</p>
                                </div>
                            @endif
                            <div class="p-5">
                                <p class="text-xs font-black uppercase text-indigo-600">{{ $ev->event_start_at->format('d M Y • h:i A') }}</p>
                                <h3 class="text-lg font-black uppercase text-slate-900 mt-1">{{ $ev->title }}</h3>
                                <p class="text-xs font-semibold text-slate-600 mt-1">{{ $ev->venue_name }}@if($ev->city), {{ $ev->city }}@endif</p>
                            </div>
                        </div>
                        <div class="px-5 pb-5 flex gap-2">
                            <a href="{{ route('public.event', ['slug' => $ev->organization->slug, 'eventSlug' => $ev->slug]) }}"
                               class="flex-1 text-center py-2.5 bg-slate-900 hover:bg-indigo-600 text-white border-2 border-slate-900 text-xs font-black uppercase tracking-wider transition">
                                Register &rarr;
                            </a>
                            <a href="{{ route('public.organizer', $ev->organization->slug) }}"
                               class="px-3 py-2.5 bg-white hover:bg-slate-100 text-slate-900 border-2 border-slate-900 text-xs font-black uppercase">
                                Org
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- INTERACTIVE '+' SCALING PRICING CALCULATOR (PRESERVED CORE FEATURE) -->
<section id="pricing" class="py-16 sm:py-20 bg-slate-50 border-b-2 border-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-12">
            <span class="inline-block px-3 py-1 bg-indigo-600 text-white border-2 border-slate-900 text-[11px] font-black uppercase tracking-widest">05 / Transparent Scaling</span>
            <h2 class="text-3xl sm:text-4xl font-black uppercase tracking-tight text-slate-900 mt-3">Monthly Plans With '+' Capacity Scaling</h2>
            <p class="mt-2 text-sm sm:text-base text-slate-600 font-medium">Use the <strong class="text-indigo-600">+</strong> and <strong>-</strong> stepper on any paid tier to calculate exact visitor capacity and discounted block pricing in real time.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($plans as $plan)
                <div
                    x-data="{
                        extraBlocks: 0,
                        baseLimit: {{ (int) $plan->base_visitor_limit }},
                        basePrice: {{ (float) $plan->base_price }},
                        step: {{ (int) $plan->increment_step }},
                        addonPrice: {{ (float) $plan->addon_block_price }},
                        maxBlocks: {{ (int) $plan->max_extra_blocks }},
                        get totalVisitors() { return this.baseLimit + (this.extraBlocks * this.step); },
                        get totalPrice() { return this.basePrice + (this.extraBlocks * this.addonPrice); }
                    }"
                    class="border-2 border-slate-900 p-6 flex flex-col justify-between {{ $plan->is_featured ? 'bg-indigo-50 shadow-[8px_8px_0px_0px_#4f46e5]' : 'bg-white shadow-[6px_6px_0px_0px_#0f172a]' }}"
                >
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-lg font-black uppercase text-slate-900">{{ $plan->name }}</h3>
                            @if($plan->is_featured)
                                <span class="px-2 py-0.5 bg-indigo-600 text-white border border-slate-900 text-[10px] font-black uppercase">POPULAR</span>
                            @elseif($plan->is_trial)
                                <span class="px-2 py-0.5 bg-emerald-600 text-white border border-slate-900 text-[10px] font-black uppercase">{{ $plan->validity_days }} DAYS</span>
                            @endif
                        </div>
                        <p class="mt-2 text-xs text-slate-600 min-h-[34px]">{{ $plan->description }}</p>

                        <div class="mt-5 pb-4 border-b-2 border-slate-200">
                            <div class="flex items-baseline gap-1">
                                <span class="text-3xl font-black text-slate-900">&#8377;<span x-text="totalPrice.toLocaleString('en-IN')"></span></span>
                                <span class="text-xs font-bold text-slate-500">/ {{ $plan->is_trial ? $plan->validity_days.' days' : 'month' }}</span>
                            </div>
                            <p class="text-xs font-black uppercase text-indigo-700 mt-1">
                                <span x-text="totalVisitors.toLocaleString('en-IN')"></span> Visitors Capacity
                            </p>
                        </div>

                        @if(!$plan->is_trial && $plan->increment_step > 0)
                            <div class="mt-4 p-3 bg-slate-100 border-2 border-slate-900">
                                <div class="flex items-center justify-between text-[11px] font-extrabold text-slate-800 mb-2">
                                    <span>+{{ number_format($plan->increment_step) }} Step</span>
                                    <span class="text-emerald-700">&#8377;{{ number_format($plan->addon_block_price) }}/block</span>
                                </div>
                                <div class="flex items-center justify-between bg-white border-2 border-slate-900 p-1">
                                    <button type="button" @click="if(extraBlocks > 0) extraBlocks--" class="w-8 h-8 bg-slate-200 hover:bg-slate-300 font-black text-slate-900">-</button>
                                    <span class="text-xs font-black text-slate-900" x-text="totalVisitors.toLocaleString('en-IN') + ' Guests'"></span>
                                    <button type="button" @click="if(extraBlocks < maxBlocks) extraBlocks++" class="w-8 h-8 bg-indigo-600 hover:bg-indigo-700 font-black text-white">+</button>
                                </div>
                            </div>
                        @endif

                        <ul class="mt-5 space-y-2 text-xs text-slate-700 font-medium">
                            @foreach(($plan->features ?? []) as $feat)
                                <li class="flex items-start gap-2">
                                    <span class="text-emerald-600 font-black">&#10003;</span>
                                    <span>{{ $feat }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('register', ['mode' => $plan->is_trial ? 'trial' : 'paid']) }}"
                           class="block w-full text-center py-3 border-2 border-slate-900 font-black text-xs uppercase tracking-wider transition {{ $plan->is_featured ? 'bg-indigo-600 hover:bg-indigo-700 text-white shadow-[4px_4px_0px_0px_#0f172a]' : 'bg-slate-900 hover:bg-indigo-600 text-white' }}">
                            {{ $plan->is_trial ? 'Start '.$plan->validity_days.'-Day Free Trial' : 'Choose '.$plan->name }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- SECTION 07: INTERACTIVE WORKFLOW & EXPERIENCE SLIDER -->
<section id="testimonials" class="py-16 sm:py-20 bg-white border-b-2 border-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"
         x-data="experienceSlider()"
         @mouseenter="paused = true"
         @mouseleave="paused = false"
         @touchstart.passive="touchStartX = $event.touches[0].clientX; paused = true"
         @touchend.passive="handleSwipe($event.changedTouches[0].clientX); paused = false">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="inline-block px-3 py-1 bg-slate-900 text-white text-[11px] font-black uppercase tracking-widest">06 / Platform Experience Flow</span>
                <h2 class="text-3xl sm:text-4xl font-black uppercase tracking-tight text-slate-900 mt-3">How Every Event Runs End-To-End</h2>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" @click="prev()" aria-label="Previous slide" class="px-4 py-2.5 bg-white border-2 border-slate-900 shadow-[3px_3px_0px_0px_#0f172a] font-black text-sm hover:bg-indigo-600 hover:text-white">&larr;</button>
                <button type="button" @click="next()" aria-label="Next slide" class="px-4 py-2.5 bg-white border-2 border-slate-900 shadow-[3px_3px_0px_0px_#0f172a] font-black text-sm hover:bg-indigo-600 hover:text-white">&rarr;</button>
            </div>
        </div>

        <div class="border-2 border-slate-900 bg-slate-900 text-white shadow-[8px_8px_0px_0px_#4f46e5] p-6 sm:p-10 min-h-[240px] flex flex-col justify-between">
            <template x-for="(slide, idx) in slides" :key="idx">
                <div x-show="active === idx" class="space-y-4">
                    <div class="flex items-center justify-between gap-4">
                        <span class="px-3 py-1 bg-indigo-600 border border-white text-[11px] font-black uppercase tracking-widest" x-text="slide.tag"></span>
                        <span class="text-xs font-black text-slate-400" x-text="(idx + 1) + ' / ' + slides.length"></span>
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-black uppercase tracking-tight" x-text="slide.title"></h3>
                    <p class="text-sm sm:text-base text-slate-300 max-w-3xl leading-relaxed" x-text="slide.body"></p>
                </div>
            </template>

            <div class="flex items-center gap-2 pt-6 mt-6 border-t border-slate-700">
                <template x-for="(slide, idx) in slides" :key="'dot-'+idx">
                    <button type="button" @click="active = idx" :aria-label="'Go to slide ' + (idx + 1)"
                            :class="active === idx ? 'w-8 bg-indigo-500' : 'w-3 bg-slate-600'"
                            class="h-3 transition-all border border-white"></button>
                </template>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 08: CONTACT US CONVERSION BLOCK -->
<section id="contact" class="py-16 sm:py-24 bg-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-12 gap-10 items-start">
        <div class="lg:col-span-5 space-y-5">
            <span class="inline-block px-3 py-1 bg-indigo-600 text-white border-2 border-slate-900 text-[11px] font-black uppercase tracking-widest">07 / Contact Us</span>
            <h2 class="text-3xl sm:text-5xl font-black uppercase tracking-tighter text-slate-900 leading-[0.95]">
                YOUR NEXT BIG EVENT STARTS HERE.
            </h2>
            <p class="text-sm sm:text-base text-slate-700 font-medium leading-relaxed">
                Have questions about large conferences, custom enterprise capacity, or onboarding your team? Send us a message — every inquiry goes straight to our Super Admin dashboard and inbox.
            </p>
            <div class="bg-slate-900 text-white border-2 border-slate-900 p-5 shadow-[5px_5px_0px_0px_#4f46e5] space-y-2 text-xs">
                <p class="font-black uppercase tracking-widest text-emerald-400">Dedicated Contact Page Available</p>
                <p class="text-slate-300">Share this direct link with corporate clients or event partners:</p>
                <a href="{{ route('contact.show') }}" class="inline-block font-black underline text-white">{{ route('contact.show') }} &rarr;</a>
            </div>
        </div>

        <div class="lg:col-span-7">
            @include('partials.contact-form', ['sourcePage' => 'homepage', 'categories' => $categories])
        </div>
    </div>
</section>

@push('scripts')
<script>
function experienceSlider() {
    return {
        active: 0,
        paused: false,
        touchStartX: 0,
        slides: [
            { tag: 'Step 01 • Branded Portal', title: 'Unique Organizer Page & Custom Lead Form', body: 'Every organizer gets /org/your-brand with logo, cover banner, and a drag-ordered form builder supporting dropdowns, radios, checkboxes, and file uploads.' },
            { tag: 'Step 02 • Auto or Manual Mode', title: 'Flexible Approval & Instant Signed QR Pass', body: 'Keep Auto-Approve enabled for instant QR delivery on form submission, or switch to Manual Approve in Organization Settings to review guests first.' },
            { tag: 'Step 03 • Inline PNG + PDF', title: 'High-Contrast QR Invitations In Every Inbox', body: 'Every approved guest receives an organization-branded HTML invitation with a GD-rendered inline PNG QR code plus a printable A4 PDF ticket.' },
            { tag: 'Step 04 • Automated Cron Engine', title: '10-Day, 5-Day & 3x 1-Day Before Reminders', body: 'Idempotent scheduled reminders automatically deliver venue maps, gate opening times, and the visitor QR pass before event day.' },
            { tag: 'Step 05 • Mobile Gate Scanner', title: 'Real-Time Camera Check-In & Duplicate Lock', body: 'Gate staff scan tickets via mobile browser camera with Green Valid, Amber Duplicate, and Red Denied alerts synced across all gates.' },
            { tag: 'Step 06 • Live Analytics', title: 'Present vs. No-Show Tracking & CSV Export', body: 'Monitor exact attendance counts live, export the Not-Arrived No-Show guest list to CSV in one click, and send bulk follow-up reminders.' }
        ],
        init() {
            setInterval(() => {
                if (!this.paused) this.next();
            }, 5000);
        },
        next() {
            this.active = (this.active + 1) % this.slides.length;
        },
        prev() {
            this.active = (this.active - 1 + this.slides.length) % this.slides.length;
        },
        handleSwipe(endX) {
            const diff = this.touchStartX - endX;
            if (Math.abs(diff) > 40) {
                diff > 0 ? this.next() : this.prev();
            }
        }
    }
}
</script>
@endpush
@endsection

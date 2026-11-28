<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ \App\Models\Setting::getValue('site_name', 'EventFlow SaaS') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: 0.01ms !important; transition-duration: 0.01ms !important; }
        }
    </style>
    @stack('head')
</head>
<body class="bg-slate-100 text-slate-900 antialiased selection:bg-indigo-600 selection:text-white" x-data="{ sidebarOpen: false }">
    @php $siteName = \App\Models\Setting::getValue('site_name', 'EventFlow SaaS'); @endphp
    <div class="min-h-screen flex">
        <!-- Mobile backdrop -->
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-slate-950/70 z-40 lg:hidden"></div>

        <!-- Brutalist Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed lg:static inset-y-0 left-0 z-50 w-72 bg-slate-900 text-white border-r-2 border-slate-950 flex flex-col transition-transform duration-200 lg:translate-x-0 shrink-0">
            <div class="h-16 px-5 flex items-center justify-between border-b-2 border-slate-800">
                <a href="{{ auth()->user()->isSuperAdmin() ? route('admin.dashboard') : (auth()->user()->isOrganizer() ? route('organizer.dashboard') : route('scanner.home')) }}" class="flex items-center gap-3">
                    <span class="w-9 h-9 bg-indigo-600 text-white border-2 border-white shadow-[2px_2px_0px_0px_#4f46e5] flex items-center justify-center text-xs font-black tracking-tighter">EF</span>
                    <div class="leading-none">
                        <span class="block font-black text-base uppercase tracking-tight">EventFlow</span>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-indigo-400">
                            {{ auth()->user()->isSuperAdmin() ? 'Super Admin' : (auth()->user()->isOrganizer() ? 'Organizer' : 'Team') }}
                        </span>
                    </div>
                </a>
                <button @click="sidebarOpen = false" aria-label="Close Sidebar" class="lg:hidden px-2.5 py-1 border-2 border-slate-700 text-slate-300 hover:text-white font-black">&times;</button>
            </div>

            <nav class="flex-1 px-3 py-5 space-y-1.5 text-xs overflow-y-auto">
                @if(auth()->user()->isSuperAdmin())
                    @php
                        $newInquiriesCount = \Illuminate\Support\Facades\Schema::hasTable('contact_inquiries')
                            ? \App\Models\ContactInquiry::where('status', 'new')->count()
                            : 0;
                    @endphp
                    <p class="px-3 text-[10px] font-black uppercase tracking-widest text-indigo-400 mb-2">Platform Control (/admin)</p>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between px-3 py-2.5 border-2 transition {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white border-white font-black shadow-[3px_3px_0px_0px_#4f46e5]' : 'border-transparent text-slate-300 font-bold hover:bg-slate-800 hover:text-white' }}">
                        <span>Overview &amp; Revenue</span>
                    </a>
                    <a href="{{ route('admin.inquiries') }}" class="flex items-center justify-between px-3 py-2.5 border-2 transition {{ request()->routeIs('admin.inquiries*') ? 'bg-indigo-600 text-white border-white font-black shadow-[3px_3px_0px_0px_#4f46e5]' : 'border-transparent text-slate-300 font-bold hover:bg-slate-800 hover:text-white' }}">
                        <span>Contact Inquiries</span>
                        @if($newInquiriesCount > 0)
                            <span class="px-2 py-0.5 bg-emerald-500 text-slate-950 border border-slate-950 text-[10px] font-black">{{ $newInquiriesCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.plans') }}" class="flex items-center px-3 py-2.5 border-2 transition {{ request()->routeIs('admin.plans') ? 'bg-indigo-600 text-white border-white font-black shadow-[3px_3px_0px_0px_#4f46e5]' : 'border-transparent text-slate-300 font-bold hover:bg-slate-800 hover:text-white' }}">Plans &amp; '+' Pricing</a>
                    <a href="{{ route('admin.tenants') }}" class="flex items-center px-3 py-2.5 border-2 transition {{ request()->routeIs('admin.tenants') ? 'bg-indigo-600 text-white border-white font-black shadow-[3px_3px_0px_0px_#4f46e5]' : 'border-transparent text-slate-300 font-bold hover:bg-slate-800 hover:text-white' }}">Organizers &amp; Trials</a>
                    <a href="{{ route('admin.settings') }}" class="flex items-center px-3 py-2.5 border-2 transition {{ request()->routeIs('admin.settings') ? 'bg-indigo-600 text-white border-white font-black shadow-[3px_3px_0px_0px_#4f46e5]' : 'border-transparent text-slate-300 font-bold hover:bg-slate-800 hover:text-white' }}">Razorpay, SMTP &amp; Trial</a>
                    <a href="{{ route('admin.operations') }}" class="flex items-center px-3 py-2.5 border-2 transition {{ request()->routeIs('admin.operations') ? 'bg-indigo-600 text-white border-white font-black shadow-[3px_3px_0px_0px_#4f46e5]' : 'border-transparent text-slate-300 font-bold hover:bg-slate-800 hover:text-white' }}">Coupons, Support &amp; Logs</a>
                    <a href="{{ route('admin.profile') }}" class="flex items-center px-3 py-2.5 border-2 transition {{ request()->routeIs('admin.profile*') ? 'bg-indigo-600 text-white border-white font-black shadow-[3px_3px_0px_0px_#4f46e5]' : 'border-transparent text-slate-300 font-bold hover:bg-slate-800 hover:text-white' }}">My Admin Profile</a>
                @elseif(auth()->user()->isOrganizer())
                    @php $org = auth()->user()->organization; @endphp
                    <p class="px-3 text-[10px] font-black uppercase tracking-widest text-indigo-400 mb-2">Organizer Portal (/org)</p>
                    <a href="{{ route('organizer.dashboard') }}" class="flex items-center px-3 py-2.5 border-2 transition {{ request()->routeIs('organizer.dashboard') ? 'bg-indigo-600 text-white border-white font-black shadow-[3px_3px_0px_0px_#4f46e5]' : 'border-transparent text-slate-300 font-bold hover:bg-slate-800 hover:text-white' }}">Overview</a>
                    <a href="{{ route('organizer.events.index') }}" class="flex items-center px-3 py-2.5 border-2 transition {{ request()->routeIs('organizer.events.*') ? 'bg-indigo-600 text-white border-white font-black shadow-[3px_3px_0px_0px_#4f46e5]' : 'border-transparent text-slate-300 font-bold hover:bg-slate-800 hover:text-white' }}">My Events &amp; Forms</a>
                    <a href="{{ route('organizer.leads.index') }}" class="flex items-center px-3 py-2.5 border-2 transition {{ request()->routeIs('organizer.leads.*') ? 'bg-indigo-600 text-white border-white font-black shadow-[3px_3px_0px_0px_#4f46e5]' : 'border-transparent text-slate-300 font-bold hover:bg-slate-800 hover:text-white' }}">Leads &amp; No-Show Report</a>
                    <a href="{{ route('organizer.team.index') }}" class="flex items-center px-3 py-2.5 border-2 transition {{ request()->routeIs('organizer.team.*') ? 'bg-indigo-600 text-white border-white font-black shadow-[3px_3px_0px_0px_#4f46e5]' : 'border-transparent text-slate-300 font-bold hover:bg-slate-800 hover:text-white' }}">Gate Staff &amp; Team</a>
                    <a href="{{ route('scanner.home') }}" class="flex items-center px-3 py-2.5 border-2 border-emerald-500/40 bg-emerald-600/15 text-emerald-300 font-black hover:bg-emerald-600 hover:text-white transition">Open Gate QR Scanner &rarr;</a>
                    <a href="{{ route('organizer.billing') }}" class="flex items-center px-3 py-2.5 border-2 transition {{ request()->routeIs('organizer.billing*') ? 'bg-indigo-600 text-white border-white font-black shadow-[3px_3px_0px_0px_#4f46e5]' : 'border-transparent text-slate-300 font-bold hover:bg-slate-800 hover:text-white' }}">Plans, '+' Add-ons &amp; Billing</a>
                    <a href="{{ route('organizer.settings') }}" class="flex items-center px-3 py-2.5 border-2 transition {{ request()->routeIs('organizer.settings') ? 'bg-indigo-600 text-white border-white font-black shadow-[3px_3px_0px_0px_#4f46e5]' : 'border-transparent text-slate-300 font-bold hover:bg-slate-800 hover:text-white' }}">Branding &amp; Public Page</a>
                    <a href="{{ route('organizer.profile') }}" class="flex items-center px-3 py-2.5 border-2 transition {{ request()->routeIs('organizer.profile*') ? 'bg-indigo-600 text-white border-white font-black shadow-[3px_3px_0px_0px_#4f46e5]' : 'border-transparent text-slate-300 font-bold hover:bg-slate-800 hover:text-white' }}">My Account Profile</a>
                    <a href="{{ route('organizer.support') }}" class="flex items-center px-3 py-2.5 border-2 transition {{ request()->routeIs('organizer.support') ? 'bg-indigo-600 text-white border-white font-black shadow-[3px_3px_0px_0px_#4f46e5]' : 'border-transparent text-slate-300 font-bold hover:bg-slate-800 hover:text-white' }}">Support Tickets</a>

                    @if($org)
                        <div class="pt-4 mt-4 border-t-2 border-slate-800 px-3">
                            <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest mb-1.5">Your Public Portal</p>
                            <a href="{{ route('public.organizer', $org->slug) }}" target="_blank" class="inline-block px-2.5 py-1.5 bg-slate-800 border border-slate-700 text-[11px] font-bold text-indigo-300 hover:text-white break-all">
                                /org/{{ $org->slug }} &nearr;
                            </a>
                        </div>
                    @endif
                @else
                    <p class="px-3 text-[10px] font-black uppercase tracking-widest text-indigo-400 mb-2">Team Portal</p>
                    @if(auth()->user()->canManageLeads())
                        <a href="{{ route('organizer.leads.index') }}" class="flex items-center px-3 py-2.5 border-2 transition {{ request()->routeIs('organizer.leads.*') ? 'bg-indigo-600 text-white border-white font-black shadow-[3px_3px_0px_0px_#4f46e5]' : 'border-transparent text-slate-300 font-bold hover:bg-slate-800 hover:text-white' }}">Assigned Event Leads</a>
                    @endif
                    <a href="{{ route('scanner.home') }}" class="flex items-center px-3 py-2.5 border-2 border-emerald-500/40 bg-emerald-600/15 text-emerald-300 font-black hover:bg-emerald-600 hover:text-white transition">Open Gate QR Scanner &rarr;</a>
                    <a href="{{ route('staff.profile') }}" class="flex items-center px-3 py-2.5 border-2 transition {{ request()->routeIs('staff.profile*') ? 'bg-indigo-600 text-white border-white font-black shadow-[3px_3px_0px_0px_#4f46e5]' : 'border-transparent text-slate-300 font-bold hover:bg-slate-800 hover:text-white' }}">My Account Profile</a>
                @endif
            </nav>

            <div class="p-4 border-t-2 border-slate-800 bg-slate-950 text-xs">
                <p class="font-black text-white truncate uppercase tracking-tight">{{ auth()->user()->name }}</p>
                <p class="text-slate-400 truncate text-[11px]">{{ auth()->user()->email }}</p>
                <div class="mt-3 grid grid-cols-2 gap-2">
                    <a href="{{ auth()->user()->isSuperAdmin() ? route('admin.profile') : (auth()->user()->isOrganizer() ? route('organizer.profile') : route('staff.profile')) }}"
                       class="text-center px-2.5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white border border-white font-black uppercase text-[10px] tracking-wider transition">
                        Profile
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-center px-2.5 py-2 bg-slate-800 hover:bg-rose-600 text-slate-200 border border-slate-700 font-black uppercase text-[10px] tracking-wider transition">Sign Out</button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main content -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b-2 border-slate-900 px-4 sm:px-6 flex items-center justify-between gap-3 sticky top-0 z-30">
                <div class="flex items-center gap-3 min-w-0">
                    <button @click="sidebarOpen = true" aria-label="Open Menu" class="lg:hidden p-2 bg-white border-2 border-slate-900 shadow-[2px_2px_0px_0px_#0f172a] text-slate-900">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h1 class="text-base sm:text-lg font-black uppercase tracking-tight text-slate-900 truncate">@yield('page_title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <a href="{{ route('landing') }}" target="_blank" class="hidden sm:inline-block px-3 py-1.5 bg-slate-50 border-2 border-slate-900 text-[11px] font-black uppercase text-slate-800 hover:bg-slate-200">View Site</a>
                    @if(auth()->user()->isOrganizer())
                        <a href="{{ route('organizer.events.create') }}" class="px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white border-2 border-slate-900 shadow-[3px_3px_0px_0px_#0f172a] text-xs font-black uppercase tracking-wider">+ Create Event</a>
                    @endif
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
                @if(session('success'))
                    <div class="border-2 border-slate-900 bg-emerald-50 px-4 py-3 text-sm text-emerald-950 font-bold shadow-[4px_4px_0px_0px_#059669]">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="border-2 border-slate-900 bg-rose-50 px-4 py-3 text-sm text-rose-950 font-bold shadow-[4px_4px_0px_0px_#e11d48]">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="border-2 border-slate-900 bg-rose-50 px-4 py-3 text-sm text-rose-950 shadow-[4px_4px_0px_0px_#e11d48]">
                        <ul class="list-disc pl-5 space-y-1 font-bold">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>

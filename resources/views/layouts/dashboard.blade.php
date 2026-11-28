<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ \App\Models\Setting::getValue('site_name', 'EventFlow SaaS') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
    @stack('head')
</head>
<body class="bg-slate-100 text-slate-900 antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">
        <!-- Mobile backdrop -->
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-slate-900/50 z-40 lg:hidden"></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-slate-900 text-slate-100 flex flex-col transition-transform duration-200 lg:translate-x-0 shrink-0">
            <div class="h-16 px-5 flex items-center justify-between border-b border-slate-800">
                <a href="{{ auth()->user()->isSuperAdmin() ? route('admin.dashboard') : route('organizer.dashboard') }}" class="flex items-center gap-2.5 font-bold text-lg">
                    <span class="w-8 h-8 rounded-lg bg-indigo-500 text-white flex items-center justify-center text-xs font-black">EF</span>
                    <span>EventFlow</span>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white">&times;</button>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 text-sm overflow-y-auto">
                @if(auth()->user()->isSuperAdmin())
                    @php
                        $newInquiriesCount = \Illuminate\Support\Facades\Schema::hasTable('contact_inquiries')
                            ? \App\Models\ContactInquiry::where('status', 'new')->count()
                            : 0;
                    @endphp
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Super Admin</p>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">Overview & Revenue</a>
                    <a href="{{ route('admin.inquiries') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.inquiries*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Contact Inquiries</span>
                        @if($newInquiriesCount > 0)
                            <span class="px-2 py-0.5 rounded-full bg-emerald-500 text-white text-[10px] font-black">{{ $newInquiriesCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.plans') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.plans') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">Plans & '+' Pricing</a>
                    <a href="{{ route('admin.tenants') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.tenants') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">Organizers & Trials</a>
                    <a href="{{ route('admin.settings') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.settings') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">Razorpay, SMTP & Trial</a>
                    <a href="{{ route('admin.operations') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.operations') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">Coupons, Support & Logs</a>
                    <a href="{{ route('admin.profile') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.profile*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">My Admin Profile</a>
                @elseif(auth()->user()->isOrganizer())
                    @php $org = auth()->user()->organization; @endphp
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Organizer Portal</p>
                    <a href="{{ route('organizer.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('organizer.dashboard') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">Overview</a>
                    <a href="{{ route('organizer.events.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('organizer.events.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">My Events & Forms</a>
                    <a href="{{ route('organizer.leads.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('organizer.leads.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">Leads & No-Show Report</a>
                    <a href="{{ route('organizer.team.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('organizer.team.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">Gate Staff & Team</a>
                    <a href="{{ route('scanner.home') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-emerald-300 hover:bg-slate-800 font-medium">Open Gate QR Scanner</a>
                    <a href="{{ route('organizer.billing') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('organizer.billing*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">Plans, '+' Add-ons & Billing</a>
                    <a href="{{ route('organizer.settings') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('organizer.settings') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">Branding & Public URL</a>
                    <a href="{{ route('organizer.profile') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('organizer.profile*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">My Account Profile</a>
                    <a href="{{ route('organizer.support') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('organizer.support') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">Support Tickets</a>

                    @if($org)
                        <div class="pt-4 mt-4 border-t border-slate-800 px-3">
                            <p class="text-[11px] text-slate-400 uppercase font-semibold mb-1">Your Public Page</p>
                            <a href="{{ route('public.organizer', $org->slug) }}" target="_blank" class="text-xs text-indigo-400 hover:text-indigo-300 break-all underline">
                                /org/{{ $org->slug }}
                            </a>
                        </div>
                    @endif
                @else
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Team Portal</p>
                    @if(auth()->user()->canManageLeads())
                        <a href="{{ route('organizer.leads.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('organizer.leads.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">Assigned Event Leads</a>
                    @endif
                    <a href="{{ route('scanner.home') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-emerald-300 hover:bg-slate-800 font-medium">Open Gate QR Scanner</a>
                    <a href="{{ route('staff.profile') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('staff.profile*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">My Account Profile</a>
                @endif
            </nav>

            <div class="p-4 border-t border-slate-800 text-xs">
                <p class="font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                <p class="text-slate-400 truncate">{{ auth()->user()->email }}</p>
                <div class="mt-3 flex items-center gap-2">
                    <a href="{{ auth()->user()->isSuperAdmin() ? route('admin.profile') : (auth()->user()->isOrganizer() ? route('organizer.profile') : route('staff.profile')) }}"
                       class="flex-1 text-center px-2.5 py-1.5 rounded bg-indigo-600 hover:bg-indigo-500 text-white font-semibold transition">
                        Profile
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full text-center px-2.5 py-1.5 rounded bg-slate-800 hover:bg-rose-600 text-slate-200 transition">Sign Out</button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main content -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between sticky top-0 z-30">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg border border-slate-200 text-slate-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h1 class="text-lg font-bold text-slate-900 truncate">@yield('page_title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-3">
                    @if(auth()->user()->isOrganizer())
                        <a href="{{ route('organizer.events.create') }}" class="px-3.5 py-2 rounded-lg bg-indigo-600 text-white text-xs sm:text-sm font-semibold hover:bg-indigo-700 shadow-sm">+ Create Event</a>
                    @endif
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
                @if(session('success'))
                    <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-medium">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800 font-medium">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                        <ul class="list-disc pl-5 space-y-1">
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

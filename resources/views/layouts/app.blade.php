<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', \App\Models\Setting::getValue('site_name', 'EventFlow SaaS'))</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto !important; }
            *, *::before, *::after { animation-duration: 0.01ms !important; transition-duration: 0.01ms !important; }
        }
    </style>
    @stack('head')
</head>
<body id="top" class="bg-slate-50 text-slate-900 antialiased min-h-screen flex flex-col selection:bg-indigo-600 selection:text-white">
    @php $siteName = \App\Models\Setting::getValue('site_name', 'EventFlow SaaS'); @endphp

    <!-- SECTION 01: STICKY BRUTALIST HEADER & NAVIGATION -->
    <header x-data="{ mobileOpen: false }" class="bg-white border-b-2 border-slate-900 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
            <a href="{{ route('landing') }}" class="flex items-center gap-3 group shrink-0">
                <span class="w-11 h-11 bg-indigo-600 text-white border-2 border-slate-900 shadow-[3px_3px_0px_0px_#0f172a] group-hover:translate-x-[1px] group-hover:translate-y-[1px] group-hover:shadow-[2px_2px_0px_0px_#0f172a] transition-all flex items-center justify-center text-sm font-black tracking-tighter">
                    EF
                </span>
                <div class="leading-none">
                    <span class="block font-black text-lg sm:text-xl uppercase tracking-tight text-slate-900">{{ $siteName }}</span>
                    <span class="hidden sm:block text-[10px] font-bold uppercase tracking-widest text-indigo-600">Event Experience Platform</span>
                </div>
            </a>

            <nav aria-label="Primary Navigation" class="hidden xl:flex items-center gap-5 text-xs font-extrabold uppercase tracking-wider text-slate-800">
                <a href="{{ route('landing') }}#top" class="hover:text-indigo-600 transition {{ request()->routeIs('landing') ? 'text-indigo-600 underline decoration-2 underline-offset-4' : '' }}">Home</a>
                <a href="{{ route('landing') }}#about" class="hover:text-indigo-600 transition">About Us</a>
                <a href="{{ route('landing') }}#services" class="hover:text-indigo-600 transition">Our Services</a>
                <a href="{{ route('landing') }}#why-us" class="hover:text-indigo-600 transition">Why Choose Us</a>
                <a href="{{ route('landing') }}#portfolio" class="hover:text-indigo-600 transition">Our Work</a>
                <a href="{{ route('landing') }}#testimonials" class="hover:text-indigo-600 transition">Experiences</a>
                <a href="{{ route('contact.show') }}" class="hover:text-indigo-600 transition {{ request()->routeIs('contact.*') ? 'text-indigo-600 underline decoration-2 underline-offset-4' : '' }}">Contact Us</a>
            </nav>

            <div class="hidden md:flex items-center gap-3 shrink-0">
                @auth
                    @if(auth()->user()->isSuperAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2.5 bg-slate-900 text-white border-2 border-slate-900 text-xs font-black uppercase tracking-wider hover:bg-indigo-600 transition">Admin Panel</a>
                    @elseif(auth()->user()->isOrganizer())
                        <a href="{{ route('organizer.dashboard') }}" class="px-4 py-2.5 bg-indigo-600 text-white border-2 border-slate-900 shadow-[3px_3px_0px_0px_#0f172a] text-xs font-black uppercase tracking-wider hover:bg-indigo-700 transition">Dashboard</a>
                    @else
                        <a href="{{ route('scanner.home') }}" class="px-4 py-2.5 bg-emerald-600 text-white border-2 border-slate-900 shadow-[3px_3px_0px_0px_#0f172a] text-xs font-black uppercase tracking-wider">Open Scanner</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-3 py-2 text-xs font-extrabold uppercase tracking-wider text-slate-700 hover:text-rose-600">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-2 text-xs font-extrabold uppercase tracking-wider text-slate-900 hover:text-indigo-600">Sign In</a>
                    <a href="{{ route('contact.show') }}" class="px-4 py-2.5 bg-indigo-600 text-white border-2 border-slate-900 shadow-[4px_4px_0px_0px_#0f172a] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_0px_#0f172a] transition-all text-xs font-black uppercase tracking-wider">
                        Let's Plan Your Event
                    </a>
                @endauth
            </div>

            <!-- Mobile Hamburger -->
            <button type="button" @click="mobileOpen = !mobileOpen" aria-label="Toggle Menu"
                    class="xl:hidden p-2.5 bg-white border-2 border-slate-900 shadow-[3px_3px_0px_0px_#0f172a] text-slate-900">
                <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="mobileOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Mobile Drawer -->
        <div x-show="mobileOpen" x-cloak @click.away="mobileOpen = false" class="xl:hidden bg-white border-t-2 border-slate-900 px-4 py-5 space-y-3">
            <div class="grid grid-cols-2 gap-2 text-xs font-black uppercase tracking-wider">
                <a @click="mobileOpen=false" href="{{ route('landing') }}#top" class="p-3 border-2 border-slate-900 bg-slate-50 hover:bg-indigo-600 hover:text-white">Home</a>
                <a @click="mobileOpen=false" href="{{ route('landing') }}#about" class="p-3 border-2 border-slate-900 bg-slate-50 hover:bg-indigo-600 hover:text-white">About Us</a>
                <a @click="mobileOpen=false" href="{{ route('landing') }}#services" class="p-3 border-2 border-slate-900 bg-slate-50 hover:bg-indigo-600 hover:text-white">Our Services</a>
                <a @click="mobileOpen=false" href="{{ route('landing') }}#why-us" class="p-3 border-2 border-slate-900 bg-slate-50 hover:bg-indigo-600 hover:text-white">Why Choose Us</a>
                <a @click="mobileOpen=false" href="{{ route('landing') }}#portfolio" class="p-3 border-2 border-slate-900 bg-slate-50 hover:bg-indigo-600 hover:text-white">Our Work</a>
                <a @click="mobileOpen=false" href="{{ route('landing') }}#testimonials" class="p-3 border-2 border-slate-900 bg-slate-50 hover:bg-indigo-600 hover:text-white">Experiences</a>
                <a @click="mobileOpen=false" href="{{ route('landing') }}#pricing" class="p-3 border-2 border-slate-900 bg-slate-50 hover:bg-indigo-600 hover:text-white">Pricing</a>
                <a @click="mobileOpen=false" href="{{ route('contact.show') }}" class="p-3 border-2 border-slate-900 bg-slate-50 hover:bg-indigo-600 hover:text-white">Contact Us</a>
            </div>
            <div class="pt-2 flex flex-col gap-2">
                @auth
                    <a href="{{ auth()->user()->isSuperAdmin() ? route('admin.dashboard') : (auth()->user()->isOrganizer() ? route('organizer.dashboard') : route('scanner.home')) }}"
                       class="w-full text-center py-3 bg-indigo-600 text-white border-2 border-slate-900 font-black text-xs uppercase tracking-wider">Open Portal</a>
                @else
                    <a href="{{ route('contact.show') }}" class="w-full text-center py-3 bg-indigo-600 text-white border-2 border-slate-900 font-black text-xs uppercase tracking-wider">Let's Plan Your Event</a>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('login') }}" class="text-center py-2.5 bg-white border-2 border-slate-900 font-black text-xs uppercase">Sign In</a>
                        <a href="{{ route('register') }}" class="text-center py-2.5 bg-slate-900 text-white border-2 border-slate-900 font-black text-xs uppercase">Free Trial</a>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    @if(session('success') || session('error') || session('info'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            @if(session('success'))
                <div class="border-2 border-slate-900 bg-emerald-50 px-4 py-3 text-sm text-emerald-900 font-bold shadow-[4px_4px_0px_0px_#0f172a]">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="border-2 border-slate-900 bg-rose-50 px-4 py-3 text-sm text-rose-900 font-bold shadow-[4px_4px_0px_0px_#0f172a]">{{ session('error') }}</div>
            @endif
            @if(session('info'))
                <div class="border-2 border-slate-900 bg-indigo-50 px-4 py-3 text-sm text-indigo-900 font-bold shadow-[4px_4px_0px_0px_#0f172a]">{{ session('info') }}</div>
            @endif
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <!-- BRUTALIST FOOTER -->
    <footer class="bg-slate-950 text-white border-t-4 border-indigo-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid md:grid-cols-12 gap-10">
            <div class="md:col-span-5 space-y-4">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-3">
                    <span class="w-10 h-10 bg-indigo-600 text-white border-2 border-white flex items-center justify-center font-black text-sm">EF</span>
                    <span class="font-black text-xl uppercase tracking-tight">{{ $siteName }}</span>
                </a>
                <p class="text-sm text-slate-300 leading-relaxed max-w-md">
                    Multi-tenant Event Management, Branded Guest Registration, Signed QR Ticketing, Automated Pre-Event Reminders &amp; Live Gate Check-In SaaS.
                </p>
                <div class="flex flex-wrap gap-2 pt-2">
                    <a href="{{ route('register') }}" class="px-4 py-2 bg-indigo-600 text-white border-2 border-white text-xs font-black uppercase tracking-wider hover:bg-indigo-500">Start Free Trial</a>
                    <a href="{{ route('contact.show') }}" class="px-4 py-2 bg-white text-slate-900 border-2 border-white text-xs font-black uppercase tracking-wider hover:bg-slate-200">Contact Us</a>
                </div>
            </div>

            <div class="md:col-span-2 space-y-2.5 text-xs">
                <p class="font-black uppercase tracking-widest text-indigo-400 mb-3">Navigation</p>
                <a href="{{ route('landing') }}#top" class="block text-slate-300 hover:text-white font-bold">Home</a>
                <a href="{{ route('landing') }}#about" class="block text-slate-300 hover:text-white font-bold">About Us</a>
                <a href="{{ route('landing') }}#services" class="block text-slate-300 hover:text-white font-bold">Our Services</a>
                <a href="{{ route('landing') }}#why-us" class="block text-slate-300 hover:text-white font-bold">Why Choose Us</a>
                <a href="{{ route('landing') }}#portfolio" class="block text-slate-300 hover:text-white font-bold">Live Events</a>
                <a href="{{ route('landing') }}#pricing" class="block text-slate-300 hover:text-white font-bold">Pricing Plans</a>
            </div>

            <div class="md:col-span-2 space-y-2.5 text-xs">
                <p class="font-black uppercase tracking-widest text-indigo-400 mb-3">Portals</p>
                <a href="{{ route('login') }}" class="block text-slate-300 hover:text-white font-bold">Organizer / Admin Login</a>
                <a href="{{ route('register') }}" class="block text-slate-300 hover:text-white font-bold">Organizer Sign Up</a>
                <a href="{{ route('scanner.login') }}" class="block text-slate-300 hover:text-white font-bold">Gate Staff Scanner</a>
                <a href="{{ route('public.organizer', 'royal-events') }}" class="block text-slate-300 hover:text-white font-bold">Live Demo Portal</a>
                <a href="{{ route('contact.show') }}" class="block text-slate-300 hover:text-white font-bold">Plan Your Event</a>
            </div>

            <div class="md:col-span-3 space-y-2.5 text-xs">
                <p class="font-black uppercase tracking-widest text-indigo-400 mb-3">Event Desk</p>
                <p class="text-slate-300">Platform Inquiries &amp; Custom Enterprise Plans</p>
                <p class="font-bold text-white">{{ \App\Models\Setting::getValue('mail_from_address', 'Support via Contact Form') }}</p>
                <a href="{{ route('contact.show') }}" class="inline-block mt-2 underline font-bold text-emerald-400 hover:text-emerald-300">Open Contact Page &rarr;</a>
            </div>
        </div>
        <div class="border-t border-slate-800 py-5">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.</p>
                <div class="flex items-center gap-5 font-semibold">
                    <a href="{{ route('contact.show') }}" class="hover:text-white">Support &amp; Inquiries</a>
                    <a href="{{ route('scanner.login') }}" class="hover:text-white">Gate Check-In</a>
                </div>
            </div>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>

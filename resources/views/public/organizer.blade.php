@extends('layouts.app')

@section('title', $organization->name.' — Public Event Portal')

@section('content')
<div class="bg-slate-900 text-white relative overflow-hidden">
    @if($organization->banner_path)
        <img src="{{ asset('storage/'.$organization->banner_path) }}" alt="{{ $organization->name }}" class="w-full h-56 sm:h-72 object-cover opacity-40">
    @else
        <div class="w-full h-48 sm:h-60 bg-gradient-to-r from-indigo-900 via-slate-900 to-indigo-800"></div>
    @endif
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pb-8 -mt-16 relative z-10 flex flex-col sm:flex-row items-start sm:items-end gap-5">
        <div class="w-24 h-24 rounded-2xl bg-white text-indigo-700 font-black text-2xl flex items-center justify-center shadow-lg border-4 border-white overflow-hidden shrink-0">
            @if($organization->logo_path)
                <img src="{{ asset('storage/'.$organization->logo_path) }}" alt="{{ $organization->name }}" class="w-full h-full object-cover">
            @else
                {{ strtoupper(substr($organization->name, 0, 2)) }}
            @endif
        </div>
        <div class="flex-1">
            <span class="text-xs uppercase tracking-wider font-bold text-indigo-300">Official Organizer Portal</span>
            <h1 class="text-3xl font-extrabold">{{ $organization->name }}</h1>
            @if($organization->bio)
                <p class="text-sm text-slate-300 mt-1 max-w-2xl">{{ $organization->bio }}</p>
            @endif
        </div>
        <div class="text-xs text-slate-300 space-y-1">
            @if($organization->contact_email)<p>{{ $organization->contact_email }}</p>@endif
            @if($organization->contact_phone)<p>{{ $organization->contact_phone }}</p>@endif
        </div>
    </div>
</div>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h2 class="text-xl font-extrabold text-slate-900 mb-6">Live &amp; Upcoming Events ({{ $events->count() }})</h2>

    @if($events->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
            No public events are currently active for {{ $organization->name }}.
        </div>
    @else
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($events as $event)
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col justify-between">
                    <div>
                        @if($event->banner_path)
                            <img src="{{ asset('storage/'.$event->banner_path) }}" alt="{{ $event->title }}" class="w-full h-44 object-cover">
                        @else
                            <div class="w-full h-36 bg-gradient-to-br from-indigo-600 to-slate-800 p-5 flex items-end">
                                <span class="px-2.5 py-1 rounded-lg bg-white/20 text-white text-xs font-semibold">{{ $event->category }}</span>
                            </div>
                        @endif
                        <div class="p-5">
                            <p class="text-xs font-bold text-indigo-600 uppercase">{{ $event->event_start_at->format('d M Y • h:i A') }}</p>
                            <h3 class="text-lg font-extrabold text-slate-900 mt-1">{{ $event->title }}</h3>
                            <p class="text-xs text-slate-500 mt-1">{{ $event->venue_name }} @if($event->city), {{ $event->city }}@endif</p>
                            @if($event->description)
                                <p class="text-sm text-slate-600 mt-3 line-clamp-2">{{ $event->description }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="px-5 pb-5">
                        <a href="{{ route('public.event', ['slug' => $organization->slug, 'eventSlug' => $event->slug]) }}"
                           class="block w-full text-center py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm">
                            Register Now &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

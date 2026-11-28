@extends('layouts.app')

@section('title', $organization->name.' — Public Event Portal')

@section('content')
<div class="bg-slate-900 text-white border-b-4 border-slate-900 relative overflow-hidden">
    @if($organization->banner_path)
        <img src="{{ asset('storage/'.$organization->banner_path) }}" alt="{{ $organization->name }}" class="w-full h-56 sm:h-72 object-cover opacity-40">
    @else
        <div class="w-full h-44 sm:h-56 bg-indigo-950 border-b-2 border-indigo-600"></div>
    @endif
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pb-8 -mt-16 relative z-10 flex flex-col sm:flex-row items-start sm:items-end gap-5">
        <div class="w-24 h-24 bg-white text-indigo-700 font-black text-2xl flex items-center justify-center border-2 border-slate-900 shadow-[5px_5px_0px_0px_#4f46e5] overflow-hidden shrink-0">
            @if($organization->logo_path)
                <img src="{{ asset('storage/'.$organization->logo_path) }}" alt="{{ $organization->name }}" class="w-full h-full object-cover">
            @else
                {{ strtoupper(substr($organization->name, 0, 2)) }}
            @endif
        </div>
        <div class="flex-1">
            <span class="px-2.5 py-0.5 bg-indigo-600 border border-white text-[10px] uppercase tracking-widest font-black text-white">Official Organizer Portal</span>
            <h1 class="text-3xl sm:text-4xl font-black uppercase tracking-tight mt-2">{{ $organization->name }}</h1>
            @if($organization->bio)
                <p class="text-sm text-slate-300 mt-1 max-w-2xl font-medium">{{ $organization->bio }}</p>
            @endif
        </div>
        <div class="text-xs font-bold text-slate-200 space-y-1">
            @if($organization->contact_email)<p>{{ $organization->contact_email }}</p>@endif
            @if($organization->contact_phone)<p>{{ $organization->contact_phone }}</p>@endif
        </div>
    </div>
</div>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h2 class="text-2xl font-black uppercase tracking-tight text-slate-900 mb-6 pb-3 border-b-2 border-slate-900">Live &amp; Upcoming Events ({{ $events->count() }})</h2>

    @if($events->isEmpty())
        <div class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] p-10 text-center font-bold text-slate-500">
            No public events are currently active for {{ $organization->name }}.
        </div>
    @else
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($events as $event)
                <div class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] overflow-hidden flex flex-col justify-between">
                    <div>
                        @if($event->banner_path)
                            <img src="{{ asset('storage/'.$event->banner_path) }}" alt="{{ $event->title }}" loading="lazy" class="w-full h-44 object-cover border-b-2 border-slate-900">
                        @else
                            <div class="w-full h-36 bg-indigo-600 border-b-2 border-slate-900 p-5 flex items-end">
                                <span class="px-2.5 py-1 bg-slate-900 text-white border border-white text-[10px] font-black uppercase">{{ $event->category }}</span>
                            </div>
                        @endif
                        <div class="p-5">
                            <p class="text-xs font-black text-indigo-600 uppercase">{{ $event->event_start_at->format('d M Y • h:i A') }}</p>
                            <h3 class="text-lg font-black uppercase text-slate-900 mt-1">{{ $event->title }}</h3>
                            <p class="text-xs font-semibold text-slate-600 mt-1">{{ $event->venue_name }} @if($event->city), {{ $event->city }}@endif</p>
                            @if($event->description)
                                <p class="text-sm text-slate-600 mt-3 line-clamp-2">{{ $event->description }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="px-5 pb-5">
                        <a href="{{ route('public.event', ['slug' => $organization->slug, 'eventSlug' => $event->slug]) }}"
                           class="block w-full text-center py-3 bg-slate-900 hover:bg-indigo-600 text-white border-2 border-slate-900 font-black text-xs uppercase tracking-wider transition">
                            Register Now &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

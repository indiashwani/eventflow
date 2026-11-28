@extends('layouts.app')

@section('title', $event->title.' — '.$organization->name)

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-4 text-xs text-slate-500">
        <a href="{{ route('public.organizer', $organization->slug) }}" class="text-indigo-600 font-semibold hover:underline">&larr; {{ $organization->name }}</a>
        <span class="mx-2">/</span>
        <span>{{ $event->title }}</span>
    </div>

    <div class="grid lg:grid-cols-12 gap-8">
        <!-- Event Details -->
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                @if($event->banner_path)
                    <img src="{{ asset('storage/'.$event->banner_path) }}" alt="{{ $event->title }}" class="w-full h-64 object-cover">
                @else
                    <div class="w-full h-48 bg-gradient-to-r from-indigo-700 via-indigo-900 to-slate-900 p-8 flex flex-col justify-end text-white">
                        <span class="text-xs font-bold uppercase tracking-wider text-indigo-200">{{ $event->category }}</span>
                        <h1 class="text-2xl sm:text-3xl font-black mt-1">{{ $event->title }}</h1>
                    </div>
                @endif

                <div class="p-6 space-y-5">
                    @if($event->banner_path)
                        <div>
                            <span class="px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-bold">{{ $event->category }}</span>
                            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 mt-2">{{ $event->title }}</h1>
                        </div>
                    @endif

                    @if($event->status !== 'published')
                        <div class="rounded-xl bg-amber-50 border border-amber-200 p-3 text-sm font-semibold text-amber-800">
                            Event Status: {{ strtoupper($event->status) }}
                        </div>
                    @endif

                    <div class="grid sm:grid-cols-2 gap-4 bg-slate-50 rounded-xl p-4 border border-slate-200 text-sm">
                        <div>
                            <p class="text-xs font-bold uppercase text-slate-400">Date &amp; Time</p>
                            <p class="font-semibold text-slate-900 mt-0.5">{{ $event->event_start_at->format('D, d M Y • h:i A') }}</p>
                            @if($event->event_end_at)
                                <p class="text-xs text-slate-500">Ends: {{ $event->event_end_at->format('d M Y • h:i A') }}</p>
                            @endif
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase text-slate-400">Venue</p>
                            <p class="font-semibold text-slate-900 mt-0.5">{{ $event->venue_name }}</p>
                            <p class="text-xs text-slate-500">{{ trim(implode(', ', array_filter([$event->venue_address, $event->city, $event->state, $event->country]))) }}</p>
                            @if($event->venue_map_url)
                                <a href="{{ $event->venue_map_url }}" target="_blank" class="inline-block mt-1 text-xs font-bold text-indigo-600 hover:underline">Open Google Maps &rarr;</a>
                            @endif
                        </div>
                    </div>

                    @if($event->description)
                        <div>
                            <h3 class="font-bold text-slate-900 mb-2">About This Event</h3>
                            <p class="text-sm text-slate-600 whitespace-pre-line leading-relaxed">{{ $event->description }}</p>
                        </div>
                    @endif

                    <div class="pt-4 border-t border-slate-200 text-xs text-slate-500 flex flex-wrap gap-4">
                        <span>Organizer: <strong>{{ $organization->name }}</strong></span>
                        @if($event->contact_email)<span>Email: {{ $event->contact_email }}</span>@endif
                        @if($event->contact_phone)<span>Phone: {{ $event->contact_phone }}</span>@endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Dynamic Registration Form -->
        <div class="lg:col-span-5">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sticky top-24">
                <h2 class="text-xl font-extrabold text-slate-900">Guest Registration</h2>
                <p class="text-xs text-slate-500 mt-1">Complete the form below to request your digital QR invitation.</p>

                @if(!$event->isRegistrationOpen() || !$hasQuota)
                    <div class="mt-5 rounded-xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800 font-medium">
                        @if(!$hasQuota)
                            Registration capacity for this organizer is currently full.
                        @else
                            Registrations are currently closed for this event.
                        @endif
                    </div>
                @else
                    @if($errors->any())
                        <div class="mt-4 rounded-xl bg-rose-50 border border-rose-200 p-3 text-xs text-rose-700">
                            <ul class="list-disc pl-4 space-y-1">
                                @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('public.event.register', [$organization->slug, $event->slug]) }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                        @csrf
                        @foreach($schema as $field)
                            @php
                                $fid = $field['id'];
                                $isCore = in_array($fid, ['full_name', 'email', 'phone', 'company', 'designation', 'city'], true);
                                $inputName = $isCore ? $fid : "custom[{$fid}]";
                                $oldValue = $isCore ? old($fid) : old("custom.{$fid}");
                                $type = $field['type'] ?? 'text';
                                $req = !empty($field['required']);
                            @endphp
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    {{ $field['label'] }} @if($req)<span class="text-rose-500">*</span>@endif
                                </label>

                                @if($type === 'textarea')
                                    <textarea name="{{ $inputName }}" rows="3" {{ $req ? 'required' : '' }} placeholder="{{ $field['placeholder'] ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ $oldValue }}</textarea>
                                @elseif($type === 'select')
                                    <select name="{{ $inputName }}" {{ $req ? 'required' : '' }} class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                        <option value="">Select an option...</option>
                                        @foreach(($field['options'] ?? []) as $opt)
                                            <option value="{{ $opt }}" {{ $oldValue === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                @elseif($type === 'radio')
                                    <div class="space-y-1.5">
                                        @foreach(($field['options'] ?? []) as $opt)
                                            <label class="flex items-center gap-2 text-sm text-slate-700">
                                                <input type="radio" name="{{ $inputName }}" value="{{ $opt }}" {{ $req ? 'required' : '' }} {{ $oldValue === $opt ? 'checked' : '' }}>
                                                <span>{{ $opt }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                @elseif($type === 'checkbox')
                                    <div class="space-y-1.5">
                                        @foreach(($field['options'] ?? []) as $opt)
                                            <label class="flex items-center gap-2 text-sm text-slate-700">
                                                <input type="checkbox" name="{{ $inputName }}[]" value="{{ $opt }}">
                                                <span>{{ $opt }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                @elseif($type === 'file')
                                    <input type="file" name="{{ $inputName }}" {{ $req ? 'required' : '' }} class="w-full text-xs text-slate-600">
                                @else
                                    <input type="{{ in_array($type, ['email','tel','date','number']) ? $type : 'text' }}"
                                           name="{{ $inputName }}"
                                           value="{{ is_string($oldValue) ? $oldValue : '' }}"
                                           {{ $req ? 'required' : '' }}
                                           placeholder="{{ $field['placeholder'] ?? '' }}"
                                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                                @endif
                            </div>
                        @endforeach

                        @if(is_array($event->ticket_categories) && count($event->ticket_categories) > 1)
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Pass Category</label>
                                <select name="ticket_category" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                    @foreach($event->ticket_categories as $cat)
                                        <option value="{{ $cat }}">{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Profile Photo (Optional)</label>
                            <input type="file" name="photo" accept="image/*" class="w-full text-xs text-slate-500">
                        </div>

                        <label class="flex items-start gap-2 text-xs text-slate-600 pt-1">
                            <input type="checkbox" name="consent_accepted" value="1" required class="mt-0.5 rounded border-slate-300 text-indigo-600">
                            <span>{{ $event->privacy_consent_text ?: 'I agree to share my registration details for verification, reminders, and gate check-in.' }}</span>
                        </label>

                        <button type="submit" class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm shadow-sm">
                            Submit Registration
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

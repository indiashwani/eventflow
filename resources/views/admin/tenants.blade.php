@extends('layouts.dashboard')

@section('page_title', 'All Event Organizers & Trial Status')

@section('content')
<div class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-900 text-white text-[11px] font-black uppercase">
                <tr>
                    <th class="px-5 py-3.5">Organization &amp; Slug</th>
                    <th class="px-5 py-3.5">Owner</th>
                    <th class="px-5 py-3.5">Active Plan / Trial</th>
                    <th class="px-5 py-3.5">Usage</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y-2 divide-slate-200">
                @foreach($organizations as $org)
                    @php $sub = $org->activeSubscription; @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3.5">
                            <p class="font-black text-slate-900">{{ $org->name }}</p>
                            <a href="{{ route('public.organizer', $org->slug) }}" target="_blank" class="text-xs font-bold text-indigo-600 hover:underline">/org/{{ $org->slug }} &nearr;</a>
                        </td>
                        <td class="px-5 py-3.5 text-xs">
                            <p class="font-bold">{{ $org->owner?->name }}</p>
                            <p class="text-slate-600">{{ $org->owner?->email }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-xs">
                            @if($sub)
                                <span class="px-2 py-0.5 border border-slate-900 font-black uppercase text-[10px] {{ $sub->is_trial ? 'bg-amber-300 text-slate-950' : 'bg-indigo-600 text-white' }}">
                                    {{ $sub->plan?->name }}
                                </span>
                                <p class="text-slate-500 font-semibold mt-1">Ends {{ $sub->effectiveEndDate()?->format('d M Y') }}</p>
                            @else
                                <span class="text-rose-700 font-black uppercase text-[11px]">Expired / Purged</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-xs font-bold">
                            <p>{{ $org->events_count }} Events</p>
                            <p class="text-slate-600">{{ $org->registrations_count }} Registrations</p>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-0.5 border border-slate-900 text-[10px] font-black uppercase {{ $org->is_active ? 'bg-emerald-100 text-emerald-900' : 'bg-rose-100 text-rose-900' }}">
                                {{ $org->is_active ? 'ACTIVE' : 'SUSPENDED' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <form method="POST" action="{{ route('admin.tenants.toggle', $org) }}">
                                @csrf
                                <button class="px-3 py-1.5 border-2 border-slate-900 text-[11px] font-black uppercase {{ $org->is_active ? 'bg-rose-600 text-white' : 'bg-emerald-600 text-white' }}">
                                    {{ $org->is_active ? 'Suspend' : 'Activate' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t-2 border-slate-200">{{ $organizations->links() }}</div>
</div>
@endsection

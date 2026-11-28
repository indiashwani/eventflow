@extends('layouts.dashboard')

@section('page_title', 'All Event Organizers & Trial Status')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">Organization &amp; Slug</th>
                    <th class="px-5 py-3">Owner</th>
                    <th class="px-5 py-3">Active Plan / Trial</th>
                    <th class="px-5 py-3">Usage</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($organizations as $org)
                    @php $sub = $org->activeSubscription; @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3.5">
                            <p class="font-bold text-slate-900">{{ $org->name }}</p>
                            <a href="{{ route('public.organizer', $org->slug) }}" target="_blank" class="text-xs text-indigo-600 hover:underline">/org/{{ $org->slug }}</a>
                        </td>
                        <td class="px-5 py-3.5 text-xs">
                            <p class="font-semibold">{{ $org->owner?->name }}</p>
                            <p class="text-slate-500">{{ $org->owner?->email }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-xs">
                            @if($sub)
                                <span class="px-2 py-0.5 rounded-full font-bold {{ $sub->is_trial ? 'bg-amber-100 text-amber-800' : 'bg-indigo-100 text-indigo-800' }}">
                                    {{ $sub->plan?->name }}
                                </span>
                                <p class="text-slate-400 mt-1">Ends {{ $sub->effectiveEndDate()?->format('d M Y') }}</p>
                            @else
                                <span class="text-rose-600 font-bold">Expired / Purged</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-xs">
                            <p>{{ $org->events_count }} Events</p>
                            <p class="text-slate-500">{{ $org->registrations_count }} Registrations</p>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $org->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                {{ $org->is_active ? 'ACTIVE' : 'SUSPENDED' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <form method="POST" action="{{ route('admin.tenants.toggle', $org) }}">
                                @csrf
                                <button class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $org->is_active ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ $org->is_active ? 'Suspend' : 'Activate' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-slate-100">{{ $organizations->links() }}</div>
</div>
@endsection

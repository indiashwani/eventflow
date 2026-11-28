@extends('layouts.dashboard')

@section('page_title', 'Website Contact Inquiries')

@section('content')
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
    <a href="{{ route('admin.inquiries', ['status' => 'all']) }}" class="bg-white rounded-2xl border p-4 {{ $statusFilter === 'all' ? 'border-indigo-600 ring-2 ring-indigo-600/20' : 'border-slate-200' }}">
        <p class="text-xs font-semibold text-slate-500">All Inquiries</p>
        <p class="text-2xl font-black text-slate-900 mt-1">{{ $counts['all'] }}</p>
    </a>
    <a href="{{ route('admin.inquiries', ['status' => 'new']) }}" class="bg-emerald-50 rounded-2xl border p-4 {{ $statusFilter === 'new' ? 'border-emerald-600 ring-2 ring-emerald-600/20' : 'border-emerald-200' }}">
        <p class="text-xs font-semibold text-emerald-800">New Unread</p>
        <p class="text-2xl font-black text-emerald-900 mt-1">{{ $counts['new'] }}</p>
    </a>
    <a href="{{ route('admin.inquiries', ['status' => 'contacted']) }}" class="bg-amber-50 rounded-2xl border p-4 {{ $statusFilter === 'contacted' ? 'border-amber-600 ring-2 ring-amber-600/20' : 'border-amber-200' }}">
        <p class="text-xs font-semibold text-amber-800">Contacted</p>
        <p class="text-2xl font-black text-amber-900 mt-1">{{ $counts['contacted'] }}</p>
    </a>
    <a href="{{ route('admin.inquiries', ['status' => 'resolved']) }}" class="bg-slate-50 rounded-2xl border p-4 {{ $statusFilter === 'resolved' ? 'border-slate-900 ring-2 ring-slate-900/10' : 'border-slate-200' }}">
        <p class="text-xs font-semibold text-slate-600">Resolved</p>
        <p class="text-2xl font-black text-slate-900 mt-1">{{ $counts['resolved'] }}</p>
    </a>
</div>

<div class="space-y-4">
    @forelse($inquiries as $inq)
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $inq->status === 'new' ? 'bg-emerald-100 text-emerald-800' : ($inq->status === 'contacted' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700') }}">
                            {{ strtoupper($inq->status) }}
                        </span>
                        <span class="text-xs text-slate-400">From: {{ strtoupper($inq->source_page) }} &bull; {{ $inq->created_at->format('d M Y, h:i A') }}</span>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-900 mt-1">{{ $inq->name }}</h3>
                    <p class="text-xs text-slate-600">{{ $inq->email }} &bull; {{ $inq->phone }}</p>
                </div>
                <form method="POST" action="{{ route('admin.inquiries.destroy', $inq) }}" onsubmit="return confirm('Delete this inquiry?');">
                    @csrf @method('DELETE')
                    <button class="px-3 py-1.5 rounded-lg bg-rose-100 text-rose-700 text-xs font-bold hover:bg-rose-200">Delete</button>
                </form>
            </div>

            <div class="grid sm:grid-cols-3 gap-3 bg-slate-50 rounded-xl p-3 border border-slate-200 text-xs">
                <div><span class="text-slate-400 font-bold uppercase block">Event Type</span><span class="font-semibold">{{ $inq->event_type ?: '—' }}</span></div>
                <div><span class="text-slate-400 font-bold uppercase block">Preferred Date</span><span class="font-semibold">{{ $inq->event_date?->format('d M Y') ?? '—' }}</span></div>
                <div><span class="text-slate-400 font-bold uppercase block">Estimated Visitors</span><span class="font-semibold">{{ $inq->estimated_visitors ?: '—' }}</span></div>
            </div>

            <p class="text-sm text-slate-700 whitespace-pre-line bg-slate-50 rounded-xl p-4 border border-slate-100">{{ $inq->message }}</p>

            <form method="POST" action="{{ route('admin.inquiries.update', $inq) }}" class="flex flex-wrap items-center gap-3 pt-2">
                @csrf
                <select name="status" class="rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold">
                    <option value="new" {{ $inq->status === 'new' ? 'selected' : '' }}>NEW</option>
                    <option value="contacted" {{ $inq->status === 'contacted' ? 'selected' : '' }}>CONTACTED</option>
                    <option value="resolved" {{ $inq->status === 'resolved' ? 'selected' : '' }}>RESOLVED</option>
                </select>
                <input type="text" name="admin_notes" value="{{ $inq->admin_notes }}" placeholder="Add internal follow-up notes..." class="flex-1 min-w-[220px] rounded-xl border border-slate-300 px-3.5 py-2 text-xs">
                <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold">Save Status</button>
            </form>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
            No contact inquiries found.
        </div>
    @endforelse

    <div>{{ $inquiries->links() }}</div>
</div>
@endsection

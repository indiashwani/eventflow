@extends('layouts.dashboard')

@section('page_title', 'Website Contact Inquiries')

@section('content')
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
    <a href="{{ route('admin.inquiries', ['status' => 'all']) }}" class="border-2 border-slate-900 p-4 {{ $statusFilter === 'all' ? 'bg-indigo-600 text-white shadow-[4px_4px_0px_0px_#0f172a]' : 'bg-white hover:bg-slate-50' }}">
        <p class="text-[11px] font-black uppercase">All Inquiries</p>
        <p class="text-3xl font-black mt-1">{{ $counts['all'] }}</p>
    </a>
    <a href="{{ route('admin.inquiries', ['status' => 'new']) }}" class="border-2 border-slate-900 p-4 {{ $statusFilter === 'new' ? 'bg-emerald-600 text-white shadow-[4px_4px_0px_0px_#0f172a]' : 'bg-emerald-50 text-emerald-950 hover:bg-emerald-100' }}">
        <p class="text-[11px] font-black uppercase">New Unread</p>
        <p class="text-3xl font-black mt-1">{{ $counts['new'] }}</p>
    </a>
    <a href="{{ route('admin.inquiries', ['status' => 'contacted']) }}" class="border-2 border-slate-900 p-4 {{ $statusFilter === 'contacted' ? 'bg-amber-400 text-slate-950 shadow-[4px_4px_0px_0px_#0f172a]' : 'bg-amber-50 text-amber-950 hover:bg-amber-100' }}">
        <p class="text-[11px] font-black uppercase">Contacted</p>
        <p class="text-3xl font-black mt-1">{{ $counts['contacted'] }}</p>
    </a>
    <a href="{{ route('admin.inquiries', ['status' => 'resolved']) }}" class="border-2 border-slate-900 p-4 {{ $statusFilter === 'resolved' ? 'bg-slate-900 text-white shadow-[4px_4px_0px_0px_#4f46e5]' : 'bg-slate-100 text-slate-900 hover:bg-slate-200' }}">
        <p class="text-[11px] font-black uppercase">Resolved</p>
        <p class="text-3xl font-black mt-1">{{ $counts['resolved'] }}</p>
    </a>
</div>

<div class="space-y-5">
    @forelse($inquiries as $inq)
        <div class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] p-6 space-y-4">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 border border-slate-900 text-[10px] font-black uppercase {{ $inq->status === 'new' ? 'bg-emerald-600 text-white' : ($inq->status === 'contacted' ? 'bg-amber-400 text-slate-950' : 'bg-slate-200 text-slate-800') }}">
                            {{ strtoupper($inq->status) }}
                        </span>
                        <span class="text-xs font-bold text-slate-500">From: {{ strtoupper($inq->source_page) }} &bull; {{ $inq->created_at->format('d M Y, h:i A') }}</span>
                    </div>
                    <h3 class="text-xl font-black uppercase text-slate-900 mt-2">{{ $inq->name }}</h3>
                    <p class="text-xs font-bold text-indigo-700">{{ $inq->email }} &bull; {{ $inq->phone }}</p>
                </div>
                <form method="POST" action="{{ route('admin.inquiries.destroy', $inq) }}" onsubmit="return confirm('Delete this inquiry?');">
                    @csrf @method('DELETE')
                    <button class="px-3.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white border-2 border-slate-900 text-xs font-black uppercase">Delete</button>
                </form>
            </div>

            <div class="grid sm:grid-cols-3 gap-3 bg-slate-50 border-2 border-slate-900 p-3 text-xs">
                <div><span class="text-slate-500 font-black uppercase block">Event Type</span><span class="font-bold">{{ $inq->event_type ?: '—' }}</span></div>
                <div><span class="text-slate-500 font-black uppercase block">Preferred Date</span><span class="font-bold">{{ $inq->event_date?->format('d M Y') ?? '—' }}</span></div>
                <div><span class="text-slate-500 font-black uppercase block">Estimated Visitors</span><span class="font-bold">{{ $inq->estimated_visitors ?: '—' }}</span></div>
            </div>

            <p class="text-sm font-medium text-slate-800 whitespace-pre-line bg-slate-50 p-4 border-2 border-slate-200">{{ $inq->message }}</p>

            <form method="POST" action="{{ route('admin.inquiries.update', $inq) }}" class="flex flex-wrap items-center gap-3 pt-2">
                @csrf
                <select name="status" class="border-2 border-slate-900 bg-slate-50 px-3 py-2 text-xs font-black uppercase">
                    <option value="new" {{ $inq->status === 'new' ? 'selected' : '' }}>NEW</option>
                    <option value="contacted" {{ $inq->status === 'contacted' ? 'selected' : '' }}>CONTACTED</option>
                    <option value="resolved" {{ $inq->status === 'resolved' ? 'selected' : '' }}>RESOLVED</option>
                </select>
                <input type="text" name="admin_notes" value="{{ $inq->admin_notes }}" placeholder="Add internal follow-up notes..." class="flex-1 min-w-[200px] border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-xs font-semibold focus:bg-white">
                <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white border-2 border-slate-900 text-xs font-black uppercase">Save Status</button>
            </form>
        </div>
    @empty
        <div class="bg-white border-2 border-slate-900 p-10 text-center font-bold text-slate-500">
            No contact inquiries found.
        </div>
    @endforelse

    <div>{{ $inquiries->links() }}</div>
</div>
@endsection

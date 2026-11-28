@extends('layouts.app')

@section('title', $title)

@section('content')
<div class="bg-slate-50 min-h-[75vh] py-12 sm:py-16 px-4">
    <div class="max-w-lg mx-auto">
        <div class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] overflow-hidden">
            <div class="{{ $success ? 'bg-indigo-600' : 'bg-amber-500' }} border-b-2 border-slate-900 px-6 py-4 flex items-center justify-between gap-3">
                <span class="text-xs font-black uppercase tracking-widest {{ $success ? 'text-white' : 'text-slate-950' }}">
                    Approval Workflow
                </span>
                <span class="bg-slate-900 text-white text-[11px] font-mono font-bold px-2.5 py-0.5 uppercase tracking-wider">
                    {{ $success ? 'Completed' : 'Notice' }}
                </span>
            </div>

            <div class="p-6 sm:p-10 text-center">
                <div class="w-16 h-16 {{ $success ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }} border-2 border-slate-900 flex items-center justify-center mx-auto mb-6 shadow-[4px_4px_0px_0px_#0f172a]">
                    @if($success)
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="square" stroke-linejoin="miter" d="M5 13l4 4L19 7"/></svg>
                    @else
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="square" stroke-linejoin="miter" d="M12 9v4m0 4h.01M10.29 3.86l-7.5 13A1 1 0 003.65 18.5h16.7a1 1 0 00.86-1.5l-7.5-13a1 1 0 00-1.72 0z"/></svg>
                    @endif
                </div>

                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight uppercase mb-3">
                    {{ $title }}
                </h1>
                <p class="text-sm sm:text-base text-slate-700 leading-relaxed mb-8">
                    {{ $message }}
                </p>

                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ route('organizer.leads.index') }}" class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-black uppercase tracking-widest border-2 border-slate-900 shadow-[4px_4px_0px_0px_#0f172a] transition-colors">
                        Go to Leads Console
                    </a>
                    <a href="{{ route('landing') }}" class="inline-flex items-center justify-center px-6 py-3 bg-white hover:bg-slate-100 text-slate-900 text-xs font-black uppercase tracking-widest border-2 border-slate-900 transition-colors">
                        Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

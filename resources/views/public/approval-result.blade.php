@extends('layouts.app')

@section('title', $title.' — EventFlow')

@section('content')
<div class="max-w-lg mx-auto my-12 px-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8 text-center">
        <div class="w-14 h-14 rounded-2xl mx-auto flex items-center justify-center text-2xl font-black {{ $success ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
            {{ $success ? '✓' : '!' }}
        </div>
        <h2 class="text-2xl font-extrabold text-slate-900 mt-4">{{ $title }}</h2>
        <p class="text-sm text-slate-600 mt-2">{{ $message }}</p>
        <div class="mt-6">
            <a href="{{ route('organizer.leads.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-bold">Go to Organizer Dashboard</a>
        </div>
    </div>
</div>
@endsection

@extends('layouts.dashboard')

@section('page_title', 'Organization Branding & Public Page')

@section('content')
<div class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] p-6 sm:p-8 max-w-3xl">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6 pb-4 border-b-2 border-slate-200">
        <div>
            <h2 class="text-xl font-black uppercase tracking-tight text-slate-900">Branded Public Profile</h2>
            <p class="text-xs font-semibold text-slate-600 mt-1">Shareable URL: <a href="{{ route('public.organizer', $organization->slug) }}" target="_blank" class="text-indigo-600 font-black underline">{{ route('public.organizer', $organization->slug) }}</a></p>
        </div>
        <a href="{{ route('public.organizer', $organization->slug) }}" target="_blank" class="px-3.5 py-2 bg-slate-900 text-white border-2 border-slate-900 text-xs font-black uppercase">Preview &nearr;</a>
    </div>

    <form method="POST" action="{{ route('organizer.settings.update') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Organization Name</label>
                <input type="text" name="name" value="{{ old('name', $organization->name) }}" required class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold focus:bg-white">
            </div>
            <div>
                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Public Slug (/org/slug)</label>
                <input type="text" name="slug" value="{{ old('slug', $organization->slug) }}" required class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold focus:bg-white">
            </div>
        </div>
        <div>
            <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">About / Bio</label>
            <textarea name="bio" rows="3" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold focus:bg-white">{{ old('bio', $organization->bio) }}</textarea>
        </div>
        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Contact Email</label>
                <input type="email" name="contact_email" value="{{ old('contact_email', $organization->contact_email) }}" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold focus:bg-white">
            </div>
            <div>
                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Contact Phone</label>
                <input type="text" name="contact_phone" value="{{ old('contact_phone', $organization->contact_phone) }}" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold focus:bg-white">
            </div>
            <div>
                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Brand Color</label>
                <input type="color" name="brand_color" value="{{ old('brand_color', $organization->brand_color ?: '#4f46e5') }}" class="w-full h-11 border-2 border-slate-900 bg-white p-1">
            </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div class="border-2 border-slate-200 p-3 bg-slate-50">
                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Organization Logo</label>
                <input type="file" name="logo" accept="image/*" class="w-full text-xs font-semibold text-slate-700">
                @if($organization->logo_path)
                    <img src="{{ asset('storage/'.$organization->logo_path) }}" alt="Current Logo" class="mt-2 h-12 border-2 border-slate-900 bg-white p-1">
                @endif
            </div>
            <div class="border-2 border-slate-200 p-3 bg-slate-50">
                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Cover Banner</label>
                <input type="file" name="banner" accept="image/*" class="w-full text-xs font-semibold text-slate-700">
            </div>
        </div>

        <div class="pt-4 border-t-2 border-slate-200">
            <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-2.5">Registration Approval Mode</label>
            <div class="grid sm:grid-cols-2 gap-3">
                @php $mode = old('default_approval_mode', $organization->default_approval_mode ?: 'auto'); @endphp
                <label class="border-2 p-4 cursor-pointer flex items-start gap-2.5 {{ $mode === 'auto' ? 'border-slate-900 bg-indigo-50 shadow-[4px_4px_0px_0px_#4f46e5]' : 'border-slate-300 bg-white' }}">
                    <input type="radio" name="default_approval_mode" value="auto" {{ $mode === 'auto' ? 'checked' : '' }} class="mt-1 text-indigo-600">
                    <div>
                        <p class="text-sm font-black uppercase text-slate-900">Auto Approve (Default)</p>
                        <p class="text-xs text-slate-600 mt-1">Visitor receives Official QR Pass email immediately upon form submission. No "pending approval" email is sent.</p>
                    </div>
                </label>
                <label class="border-2 p-4 cursor-pointer flex items-start gap-2.5 {{ $mode === 'manual' ? 'border-slate-900 bg-indigo-50 shadow-[4px_4px_0px_0px_#4f46e5]' : 'border-slate-300 bg-white' }}">
                    <input type="radio" name="default_approval_mode" value="manual" {{ $mode === 'manual' ? 'checked' : '' }} class="mt-1 text-indigo-600">
                    <div>
                        <p class="text-sm font-black uppercase text-slate-900">Manual Approve</p>
                        <p class="text-xs text-slate-600 mt-1">Leads stay Pending. Organizer receives an approval request, and QR Pass is sent only after you click Approve.</p>
                    </div>
                </label>
            </div>
        </div>

        <button type="submit" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white border-2 border-slate-900 shadow-[4px_4px_0px_0px_#0f172a] font-black text-xs uppercase tracking-wider">Save Branding &amp; Settings</button>
    </form>
</div>
@endsection

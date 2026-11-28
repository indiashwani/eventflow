@extends('layouts.dashboard')

@section('page_title', 'My Account Profile')

@section('content')
<div class="max-w-3xl space-y-6">
    @if($user->isSuperAdmin())
        <div class="border-2 border-slate-900 bg-indigo-50 p-4 text-xs sm:text-sm text-indigo-950 font-semibold shadow-[4px_4px_0px_0px_#4f46e5]">
            <strong class="uppercase font-black">Super Admin Email Routing:</strong> All website Contact Us inquiries are automatically emailed to <strong>{{ $user->email }}</strong>. Updating your email below immediately updates where contact form inquiries are delivered.
        </div>
    @endif

    <div class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] p-6 sm:p-8">
        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-6 border-b-2 border-slate-200">
            <div>
                <h2 class="text-xl font-black uppercase tracking-tight text-slate-900">{{ $user->name }}</h2>
                <p class="text-xs font-semibold text-slate-500">{{ $user->email }}</p>
            </div>
            <span class="px-3 py-1 bg-slate-900 text-white border-2 border-slate-900 text-[11px] font-black uppercase tracking-wider">
                {{ str_replace('_', ' ', $user->role) }}
            </span>
        </div>

        <form method="POST" action="{{ $updateRoute }}" class="space-y-5">
            @csrf
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold focus:bg-white">
                </div>
                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="+91 98765 43210" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold focus:bg-white">
                </div>
            </div>

            <div>
                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Account Email Address *</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold focus:bg-white">
            </div>

            <div class="pt-5 border-t-2 border-slate-200 space-y-4">
                <div>
                    <h3 class="text-sm font-black uppercase text-slate-900">Change Password (Optional)</h3>
                    <p class="text-xs text-slate-500">Leave blank if you want to keep your current password.</p>
                </div>

                <div>
                    <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Current Password</label>
                    <input type="password" name="current_password" autocomplete="current-password" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold focus:bg-white">
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">New Password</label>
                        <input type="password" name="new_password" minlength="8" autocomplete="new-password" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold focus:bg-white">
                    </div>
                    <div>
                        <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Confirm New Password</label>
                        <input type="password" name="new_password_confirmation" minlength="8" autocomplete="new-password" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold focus:bg-white">
                    </div>
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white border-2 border-slate-900 shadow-[4px_4px_0px_0px_#0f172a] font-black text-xs uppercase tracking-wider">
                    Save Profile Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

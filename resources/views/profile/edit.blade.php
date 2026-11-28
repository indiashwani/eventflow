@extends('layouts.dashboard')

@section('page_title', 'My Account Profile')

@section('content')
<div class="max-w-3xl space-y-6">
    @if($user->isSuperAdmin())
        <div class="rounded-2xl bg-indigo-50 border border-indigo-200 p-4 text-xs sm:text-sm text-indigo-900">
            <strong>Super Admin Email Routing:</strong> All website Contact Us inquiries are automatically emailed to your Super Admin email address (<strong>{{ $user->email }}</strong>). Updating your email below immediately updates where contact form emails are delivered.
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-6 border-b border-slate-200">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">{{ $user->name }}</h2>
                <p class="text-xs text-slate-500">{{ $user->email }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-extrabold uppercase bg-slate-900 text-white">
                {{ str_replace('_', ' ', $user->role) }}
            </span>
        </div>

        <form method="POST" action="{{ $updateRoute }}" class="space-y-5">
            @csrf
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="+91 98765 43210" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Account Email Address *</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>

            <div class="pt-4 border-t border-slate-200 space-y-4">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Change Password (Optional)</h3>
                    <p class="text-xs text-slate-500">Leave blank if you want to keep your current password.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Current Password</label>
                    <input type="password" name="current_password" autocomplete="current-password" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">New Password</label>
                        <input type="password" name="new_password" minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Confirm New Password</label>
                        <input type="password" name="new_password_confirmation" minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    </div>
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm shadow-sm">
                    Save Profile Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

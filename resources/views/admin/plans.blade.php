@extends('layouts.dashboard')

@section('page_title', 'Subscription Plans & "+" Increment Pricing Manager')

@section('content')
<div class="space-y-6">
    @foreach($plans as $plan)
        <form method="POST" action="{{ route('admin.plans.update', $plan) }}" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            @csrf @method('PUT')
            <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <h3 class="text-lg font-extrabold text-slate-900">{{ $plan->name }}</h3>
                    @if($plan->is_trial)<span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-xs font-bold">TRIAL</span>@endif
                </div>
                <div class="flex items-center gap-4 text-xs font-semibold">
                    <label class="flex items-center gap-1.5"><input type="checkbox" name="is_active" value="1" {{ $plan->is_active ? 'checked' : '' }}> Active</label>
                    <label class="flex items-center gap-1.5"><input type="checkbox" name="is_featured" value="1" {{ $plan->is_featured ? 'checked' : '' }}> Featured</label>
                </div>
            </div>

            <div class="grid sm:grid-cols-4 lg:grid-cols-8 gap-3 text-xs">
                <div class="lg:col-span-2">
                    <label class="block font-bold text-slate-600 mb-1">Plan Name</label>
                    <input type="text" name="name" value="{{ $plan->name }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block font-bold text-slate-600 mb-1">Base Visitors</label>
                    <input type="number" name="base_visitor_limit" value="{{ $plan->base_visitor_limit }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block font-bold text-slate-600 mb-1">Base Price (&#8377;)</label>
                    <input type="number" step="0.01" name="base_price" value="{{ $plan->base_price }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block font-bold text-slate-600 mb-1">'+' Step Size</label>
                    <input type="number" name="increment_step" value="{{ $plan->increment_step }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block font-bold text-slate-600 mb-1">Discounted '+' Rate (&#8377;)</label>
                    <input type="number" step="0.01" name="addon_block_price" value="{{ $plan->addon_block_price }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block font-bold text-slate-600 mb-1">Team Limit</label>
                    <input type="number" name="max_team_members" value="{{ $plan->max_team_members }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block font-bold text-slate-600 mb-1">Validity (Days)</label>
                    <input type="number" name="validity_days" value="{{ $plan->validity_days }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
            </div>
            <input type="hidden" name="max_extra_blocks" value="{{ $plan->max_extra_blocks }}">

            <div class="flex justify-end">
                <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold">Update {{ $plan->name }}</button>
            </div>
        </form>
    @endforeach

    <!-- Create New Plan -->
    <form method="POST" action="{{ route('admin.plans.store') }}" class="bg-slate-900 text-white rounded-2xl p-6 space-y-4">
        @csrf
        <h3 class="text-lg font-extrabold">+ Add New Custom Tier</h3>
        <div class="grid sm:grid-cols-4 gap-3 text-xs text-slate-900">
            <input type="text" name="name" placeholder="Plan Name (e.g., Enterprise 5000)" required class="rounded-lg px-3 py-2">
            <input type="number" name="base_visitor_limit" placeholder="Base Visitors" required class="rounded-lg px-3 py-2">
            <input type="number" step="0.01" name="base_price" placeholder="Base Price ₹" required class="rounded-lg px-3 py-2">
            <input type="number" name="increment_step" placeholder="'+' Step Size" required class="rounded-lg px-3 py-2">
            <input type="number" step="0.01" name="addon_block_price" placeholder="Extra Block Price ₹" required class="rounded-lg px-3 py-2">
            <input type="number" name="max_extra_blocks" value="20" placeholder="Max Extra Blocks" required class="rounded-lg px-3 py-2">
            <input type="number" name="max_team_members" value="5" placeholder="Max Team Staff" required class="rounded-lg px-3 py-2">
            <input type="number" name="validity_days" value="30" placeholder="Validity Days" required class="rounded-lg px-3 py-2">
        </div>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-500 hover:bg-indigo-400 text-white text-xs font-bold">Create Plan Tier</button>
    </form>
</div>
@endsection

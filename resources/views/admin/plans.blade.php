@extends('layouts.dashboard')

@section('page_title', 'Subscription Plans & "+" Increment Pricing Manager')

@section('content')
<div class="space-y-6">
    @foreach($plans as $plan)
        <form method="POST" action="{{ route('admin.plans.update', $plan) }}" class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] p-6 space-y-4">
            @csrf @method('PUT')
            <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b-2 border-slate-200">
                <div class="flex items-center gap-3">
                    <h3 class="text-lg font-black uppercase text-slate-900">{{ $plan->name }}</h3>
                    @if($plan->is_trial)<span class="px-2.5 py-0.5 bg-amber-300 border border-slate-900 text-slate-950 text-[10px] font-black uppercase">TRIAL</span>@endif
                </div>
                <div class="flex items-center gap-4 text-xs font-black uppercase">
                    <label class="flex items-center gap-1.5"><input type="checkbox" name="is_active" value="1" {{ $plan->is_active ? 'checked' : '' }}> Active</label>
                    <label class="flex items-center gap-1.5"><input type="checkbox" name="is_featured" value="1" {{ $plan->is_featured ? 'checked' : '' }}> Featured</label>
                </div>
            </div>

            <div class="grid sm:grid-cols-4 lg:grid-cols-8 gap-3 text-xs">
                <div class="lg:col-span-2">
                    <label class="block font-black uppercase text-slate-700 mb-1">Plan Name</label>
                    <input type="text" name="name" value="{{ $plan->name }}" required class="w-full border-2 border-slate-900 bg-slate-50 px-3 py-2 font-semibold">
                </div>
                <div>
                    <label class="block font-black uppercase text-slate-700 mb-1">Base Visitors</label>
                    <input type="number" name="base_visitor_limit" value="{{ $plan->base_visitor_limit }}" required class="w-full border-2 border-slate-900 bg-slate-50 px-3 py-2 font-semibold">
                </div>
                <div>
                    <label class="block font-black uppercase text-slate-700 mb-1">Base Price (&#8377;)</label>
                    <input type="number" step="0.01" name="base_price" value="{{ $plan->base_price }}" required class="w-full border-2 border-slate-900 bg-slate-50 px-3 py-2 font-semibold">
                </div>
                <div>
                    <label class="block font-black uppercase text-slate-700 mb-1">'+' Step</label>
                    <input type="number" name="increment_step" value="{{ $plan->increment_step }}" required class="w-full border-2 border-slate-900 bg-slate-50 px-3 py-2 font-semibold">
                </div>
                <div>
                    <label class="block font-black uppercase text-slate-700 mb-1">'+' Rate (&#8377;)</label>
                    <input type="number" step="0.01" name="addon_block_price" value="{{ $plan->addon_block_price }}" required class="w-full border-2 border-slate-900 bg-slate-50 px-3 py-2 font-semibold">
                </div>
                <div>
                    <label class="block font-black uppercase text-slate-700 mb-1">Team Limit</label>
                    <input type="number" name="max_team_members" value="{{ $plan->max_team_members }}" required class="w-full border-2 border-slate-900 bg-slate-50 px-3 py-2 font-semibold">
                </div>
                <div>
                    <label class="block font-black uppercase text-slate-700 mb-1">Validity (Days)</label>
                    <input type="number" name="validity_days" value="{{ $plan->validity_days }}" required class="w-full border-2 border-slate-900 bg-slate-50 px-3 py-2 font-semibold">
                </div>
            </div>
            <input type="hidden" name="max_extra_blocks" value="{{ $plan->max_extra_blocks }}">

            <div class="flex justify-end">
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white border-2 border-slate-900 shadow-[3px_3px_0px_0px_#0f172a] text-xs font-black uppercase">Update {{ $plan->name }}</button>
            </div>
        </form>
    @endforeach

    <!-- Create New Plan -->
    <form method="POST" action="{{ route('admin.plans.store') }}" class="bg-slate-900 text-white border-2 border-slate-950 shadow-[6px_6px_0px_0px_#4f46e5] p-6 space-y-4">
        @csrf
        <h3 class="text-lg font-black uppercase">+ Add New Custom Tier</h3>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs text-slate-900">
            <input type="text" name="name" placeholder="Plan Name (e.g., Enterprise 5000)" required class="border-2 border-white px-3 py-2 font-semibold bg-white">
            <input type="number" name="base_visitor_limit" placeholder="Base Visitors" required class="border-2 border-white px-3 py-2 font-semibold bg-white">
            <input type="number" step="0.01" name="base_price" placeholder="Base Price ₹" required class="border-2 border-white px-3 py-2 font-semibold bg-white">
            <input type="number" name="increment_step" placeholder="'+' Step Size" required class="border-2 border-white px-3 py-2 font-semibold bg-white">
            <input type="number" step="0.01" name="addon_block_price" placeholder="Extra Block Price ₹" required class="border-2 border-white px-3 py-2 font-semibold bg-white">
            <input type="number" name="max_extra_blocks" value="20" placeholder="Max Extra Blocks" required class="border-2 border-white px-3 py-2 font-semibold bg-white">
            <input type="number" name="max_team_members" value="5" placeholder="Max Team Staff" required class="border-2 border-white px-3 py-2 font-semibold bg-white">
            <input type="number" name="validity_days" value="30" placeholder="Validity Days" required class="border-2 border-white px-3 py-2 font-semibold bg-white">
        </div>
        <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white border-2 border-white text-xs font-black uppercase">Create Plan Tier</button>
    </form>
</div>
@endsection

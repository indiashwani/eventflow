@extends('layouts.dashboard')

@section('page_title', 'Create New Event & Dynamic Form Builder')

@section('content')
<form method="POST" action="{{ route('organizer.events.store') }}" enctype="multipart/form-data"
      x-data="eventWizard(@js($defaultSchema))"
      @submit="syncSchema()"
      class="space-y-6">
    @csrf
    <input type="hidden" name="custom_form_schema_json" :value="JSON.stringify(fields)">

    <!-- Step Indicator -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap gap-2">
        <template x-for="(label, idx) in ['1. Basic Info', '2. Date & Venue', '3. Registration & Reminders', '4. Dynamic Form Builder']" :key="idx">
            <button type="button" @click="step = idx + 1"
                    :class="step === idx + 1 ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition" x-text="label"></button>
        </template>
    </div>

    <!-- Step 1 -->
    <div x-show="step === 1" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <h2 class="text-lg font-extrabold text-slate-900">Step 1: Basic Event Information</h2>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Event Name *</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="Business Conference 2027" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Event Category *</label>
                <select name="category" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Event Description</label>
            <textarea name="description" rows="4" placeholder="Describe the agenda, speakers, and highlights..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('description') }}</textarea>
        </div>
        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Contact Email</label>
                <input type="email" name="contact_email" value="{{ old('contact_email', $organization->contact_email) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Contact Number</label>
                <input type="text" name="contact_phone" value="{{ old('contact_phone', $organization->contact_phone) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Event Banner Image</label>
                <input type="file" name="banner" accept="image/*" class="w-full text-xs text-slate-600">
            </div>
        </div>
        <div class="flex justify-end">
            <button type="button" @click="step = 2" class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-bold">Next: Date &amp; Venue &rarr;</button>
        </div>
    </div>

    <!-- Step 2 -->
    <div x-show="step === 2" x-cloak class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <h2 class="text-lg font-extrabold text-slate-900">Step 2: Multi-Day Date, Time &amp; Venue</h2>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Event Start Date &amp; Time *</label>
                <input type="datetime-local" name="event_start_at" value="{{ old('event_start_at', now()->addDays(12)->format('Y-m-d\T10:00')) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Event End Date &amp; Time (Multi-Day Supported)</label>
                <input type="datetime-local" name="event_end_at" value="{{ old('event_end_at', now()->addDays(12)->format('Y-m-d\T18:00')) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Check-in Opening Time</label>
                <input type="text" name="checkin_opens_time" value="{{ old('checkin_opens_time', '08:30 AM') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Check-in Closing Time</label>
                <input type="text" name="checkin_closes_time" value="{{ old('checkin_closes_time', '06:00 PM') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Venue Name *</label>
                <input type="text" name="venue_name" value="{{ old('venue_name') }}" required placeholder="Business Convention Center" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Google Maps Location URL</label>
                <input type="url" name="venue_map_url" value="{{ old('venue_map_url') }}" placeholder="https://maps.google.com/?q=..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>
        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Street Address</label>
                <input type="text" name="venue_address" value="{{ old('venue_address') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">City</label>
                <input type="text" name="city" value="{{ old('city') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">State</label>
                <input type="text" name="state" value="{{ old('state') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>
        <div class="flex justify-between">
            <button type="button" @click="step = 1" class="px-4 py-2 rounded-xl bg-slate-100 text-sm font-bold">&larr; Back</button>
            <button type="button" @click="step = 3" class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-bold">Next: Registration &amp; Reminders &rarr;</button>
        </div>
    </div>

    <!-- Step 3 -->
    <div x-show="step === 3" x-cloak class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <h2 class="text-lg font-extrabold text-slate-900">Step 3: Registration, Gates &amp; Automated Reminders</h2>
        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Approval Mode</label>
                <select name="approval_mode" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="auto" {{ ($defaultApprovalMode ?? 'auto') === 'auto' ? 'selected' : '' }}>Automatic Approval + Instant QR (Default)</option>
                    <option value="manual" {{ ($defaultApprovalMode ?? 'auto') === 'manual' ? 'selected' : '' }}>Manual Approval</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Pre-Event Reminder Schedule</label>
                <select name="reminder_preference" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="both">10 Days + 5 Days + 3x 1-Day Before</option>
                    <option value="10_days">10 Days + 3x 1-Day Before</option>
                    <option value="5_days">5 Days + 3x 1-Day Before</option>
                    <option value="1_day_only">Only 3x 1-Day Before</option>
                    <option value="none">Disable Reminders</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Max Registrations (Optional)</label>
                <input type="number" name="max_registrations" min="1" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div class="grid sm:grid-cols-3 gap-4 bg-slate-50 p-4 rounded-xl border border-slate-200">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">1-Day Before Morning Slot</label>
                <input type="time" name="eve_morning" value="09:00" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">1-Day Before Afternoon Slot</label>
                <input type="time" name="eve_afternoon" value="14:00" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">1-Day Before Evening Slot</label>
                <input type="time" name="eve_evening" value="19:00" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Ticket Categories (comma separated)</label>
                <input type="text" name="ticket_categories_csv" value="General, VIP, Speaker, Sponsor" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Entry Gates (comma separated)</label>
                <input type="text" name="gates_csv" value="Main Gate, VIP Gate, Speaker Gate" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div class="flex flex-wrap gap-6 pt-2 text-sm">
            <label class="flex items-center gap-2"><input type="checkbox" name="require_visitor_email_verification" value="1"> <span>Require Visitor Email Verification First</span></label>
            <label class="flex items-center gap-2"><input type="checkbox" name="allow_multiple_registrations" value="1"> <span>Allow Duplicate Email/Phone</span></label>
        </div>

        <div class="flex justify-between">
            <button type="button" @click="step = 2" class="px-4 py-2 rounded-xl bg-slate-100 text-sm font-bold">&larr; Back</button>
            <button type="button" @click="step = 4" class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-bold">Next: Dynamic Form Builder &rarr;</button>
        </div>
    </div>

    <!-- Step 4: Dynamic Form Builder -->
    <div x-show="step === 4" x-cloak class="bg-white rounded-2xl border border-slate-200 p-6 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">Step 4: Dynamic Registration Form Builder</h2>
                <p class="text-xs text-slate-500">Reorder, rename, toggle required, or add custom questions (Dropdown, Radio, Checkbox, File Upload).</p>
            </div>
            <button type="button" @click="addField()" class="px-4 py-2 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-200 text-xs font-bold hover:bg-indigo-100">
                + Add Custom Field
            </button>
        </div>

        <div class="space-y-3">
            <template x-for="(field, index) in fields" :key="field.id">
                <div class="rounded-xl border border-slate-200 p-4 bg-slate-50 space-y-3">
                    <div class="grid sm:grid-cols-12 gap-3 items-center">
                        <div class="sm:col-span-4">
                            <label class="block text-[10px] font-bold uppercase text-slate-400">Field Label</label>
                            <input type="text" x-model="field.label" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm bg-white">
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-[10px] font-bold uppercase text-slate-400">Type</label>
                            <select x-model="field.type" :disabled="field.system" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm bg-white disabled:bg-slate-100">
                                <option value="text">Text</option>
                                <option value="email">Email</option>
                                <option value="tel">Mobile Number</option>
                                <option value="textarea">Text Area</option>
                                <option value="select">Dropdown</option>
                                <option value="radio">Radio Button</option>
                                <option value="checkbox">Checkbox (Multi)</option>
                                <option value="date">Date</option>
                                <option value="file">File Upload</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2 flex items-center gap-2 pt-4">
                            <input type="checkbox" x-model="field.required" :disabled="['full_name','email','phone'].includes(field.id)">
                            <span class="text-xs font-semibold">Required</span>
                        </div>
                        <div class="sm:col-span-3 flex items-center justify-end gap-1.5 pt-3">
                            <button type="button" @click="moveUp(index)" class="px-2 py-1 rounded bg-white border border-slate-300 text-xs">&uarr;</button>
                            <button type="button" @click="moveDown(index)" class="px-2 py-1 rounded bg-white border border-slate-300 text-xs">&darr;</button>
                            <button type="button" x-show="!['full_name','email','phone'].includes(field.id)" @click="fields.splice(index, 1)" class="px-2.5 py-1 rounded bg-rose-100 text-rose-700 text-xs font-bold">Delete</button>
                        </div>
                    </div>
                    <div x-show="['select','radio','checkbox'].includes(field.type)">
                        <label class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Options (comma separated)</label>
                        <input type="text"
                               :value="(field.options || []).join(', ')"
                               @input="field.options = $event.target.value.split(',').map(s => s.trim()).filter(Boolean)"
                               placeholder="Option A, Option B, Option C"
                               class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs bg-white">
                    </div>
                </div>
            </template>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-slate-200">
            <button type="button" @click="step = 3" class="px-4 py-2 rounded-xl bg-slate-100 text-sm font-bold">&larr; Back</button>
            <div class="flex items-center gap-3">
                <button type="submit" name="publish_action" value="draft" class="px-5 py-2.5 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-800 text-sm font-bold">Save as Draft</button>
                <button type="submit" name="publish_action" value="publish" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-sm">Publish Event &amp; Generate Link</button>
            </div>
        </div>
    </div>
</form>

<script>
function eventWizard(initialFields) {
    return {
        step: 1,
        fields: initialFields || [],
        addField() {
            this.fields.push({
                id: 'custom_' + Date.now(),
                label: 'Custom Question',
                type: 'text',
                required: false,
                system: false,
                options: []
            });
        },
        moveUp(i) {
            if (i <= 0) return;
            const item = this.fields.splice(i, 1)[0];
            this.fields.splice(i - 1, 0, item);
        },
        moveDown(i) {
            if (i >= this.fields.length - 1) return;
            const item = this.fields.splice(i, 1)[0];
            this.fields.splice(i + 1, 0, item);
        },
        syncSchema() {}
    }
}
</script>
@endsection

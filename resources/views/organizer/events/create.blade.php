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
    <div class="bg-white border-2 border-slate-900 shadow-[4px_4px_0px_0px_#0f172a] p-4 flex flex-wrap gap-2">
        <template x-for="(label, idx) in ['1. Basic Info', '2. Date & Venue', '3. Registration & Reminders', '4. Dynamic Form Builder']" :key="idx">
            <button type="button" @click="step = idx + 1"
                    :class="step === idx + 1 ? 'bg-indigo-600 text-white shadow-[3px_3px_0px_0px_#0f172a]' : 'bg-slate-100 text-slate-900 hover:bg-slate-200'"
                    class="px-4 py-2 border-2 border-slate-900 text-xs font-black uppercase transition" x-text="label"></button>
        </template>
    </div>

    <!-- Step 1 -->
    <div x-show="step === 1" class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] p-6 space-y-4">
        <h2 class="text-lg font-black uppercase text-slate-900 pb-3 border-b-2 border-slate-200">Step 1: Basic Event Information</h2>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">Event Name *</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="Business Conference 2027" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold focus:bg-white">
            </div>
            <div>
                <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">Event Category *</label>
                <select name="category" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold">
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">Event Description</label>
            <textarea name="description" rows="4" placeholder="Describe the agenda, speakers, and highlights..." class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold focus:bg-white">{{ old('description') }}</textarea>
        </div>
        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">Contact Email</label>
                <input type="email" name="contact_email" value="{{ old('contact_email', $organization->contact_email) }}" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-sm font-semibold">
            </div>
            <div>
                <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">Contact Number</label>
                <input type="text" name="contact_phone" value="{{ old('contact_phone', $organization->contact_phone) }}" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-sm font-semibold">
            </div>
            <div>
                <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">Event Banner Image</label>
                <input type="file" name="banner" accept="image/*" class="w-full text-xs font-semibold text-slate-700">
            </div>
        </div>
        <div class="flex justify-end pt-2">
            <button type="button" @click="step = 2" class="px-5 py-2.5 bg-indigo-600 text-white border-2 border-slate-900 shadow-[3px_3px_0px_0px_#0f172a] text-xs font-black uppercase">Next: Date &amp; Venue &rarr;</button>
        </div>
    </div>

    <!-- Step 2 -->
    <div x-show="step === 2" x-cloak class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] p-6 space-y-4">
        <h2 class="text-lg font-black uppercase text-slate-900 pb-3 border-b-2 border-slate-200">Step 2: Multi-Day Date, Time &amp; Venue</h2>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">Event Start Date &amp; Time *</label>
                <input type="datetime-local" name="event_start_at" value="{{ old('event_start_at', now()->addDays(12)->format('Y-m-d\T10:00')) }}" required class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-sm font-semibold">
            </div>
            <div>
                <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">Event End Date &amp; Time (Multi-Day)</label>
                <input type="datetime-local" name="event_end_at" value="{{ old('event_end_at', now()->addDays(12)->format('Y-m-d\T18:00')) }}" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-sm font-semibold">
            </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">Check-in Opening Time</label>
                <input type="text" name="checkin_opens_time" value="{{ old('checkin_opens_time', '08:30 AM') }}" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-sm font-semibold">
            </div>
            <div>
                <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">Check-in Closing Time</label>
                <input type="text" name="checkin_closes_time" value="{{ old('checkin_closes_time', '06:00 PM') }}" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-sm font-semibold">
            </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">Venue Name *</label>
                <input type="text" name="venue_name" value="{{ old('venue_name') }}" required placeholder="Business Convention Center" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-sm font-semibold">
            </div>
            <div>
                <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">Google Maps Location URL</label>
                <input type="url" name="venue_map_url" value="{{ old('venue_map_url') }}" placeholder="https://maps.google.com/?q=..." class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-sm font-semibold">
            </div>
        </div>
        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">Street Address</label>
                <input type="text" name="venue_address" value="{{ old('venue_address') }}" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-sm font-semibold">
            </div>
            <div>
                <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">City</label>
                <input type="text" name="city" value="{{ old('city') }}" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-sm font-semibold">
            </div>
            <div>
                <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">State</label>
                <input type="text" name="state" value="{{ old('state') }}" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-sm font-semibold">
            </div>
        </div>
        <div class="flex justify-between pt-2">
            <button type="button" @click="step = 1" class="px-4 py-2.5 bg-slate-100 border-2 border-slate-900 text-xs font-black uppercase">&larr; Back</button>
            <button type="button" @click="step = 3" class="px-5 py-2.5 bg-indigo-600 text-white border-2 border-slate-900 shadow-[3px_3px_0px_0px_#0f172a] text-xs font-black uppercase">Next: Registration &amp; Reminders &rarr;</button>
        </div>
    </div>

    <!-- Step 3 -->
    <div x-show="step === 3" x-cloak class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] p-6 space-y-4">
        <h2 class="text-lg font-black uppercase text-slate-900 pb-3 border-b-2 border-slate-200">Step 3: Registration, Gates &amp; Automated Reminders</h2>
        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">Approval Mode</label>
                <select name="approval_mode" class="w-full border-2 border-slate-900 bg-slate-50 px-3 py-2 text-sm font-semibold">
                    <option value="auto" {{ ($defaultApprovalMode ?? 'auto') === 'auto' ? 'selected' : '' }}>Automatic Approval + Instant QR (Default)</option>
                    <option value="manual" {{ ($defaultApprovalMode ?? 'auto') === 'manual' ? 'selected' : '' }}>Manual Approval</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">Pre-Event Reminder Schedule</label>
                <select name="reminder_preference" class="w-full border-2 border-slate-900 bg-slate-50 px-3 py-2 text-sm font-semibold">
                    <option value="both">10 Days + 5 Days + 3x 1-Day Before</option>
                    <option value="10_days">10 Days + 3x 1-Day Before</option>
                    <option value="5_days">5 Days + 3x 1-Day Before</option>
                    <option value="1_day_only">Only 3x 1-Day Before</option>
                    <option value="none">Disable Reminders</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">Max Registrations (Optional)</label>
                <input type="number" name="max_registrations" min="1" class="w-full border-2 border-slate-900 bg-slate-50 px-3 py-2 text-sm font-semibold">
            </div>
        </div>

        <div class="grid sm:grid-cols-3 gap-4 bg-slate-50 p-4 border-2 border-slate-900">
            <div>
                <label class="block text-xs font-black uppercase text-slate-900 mb-1">1-Day Before Morning Slot</label>
                <input type="time" name="eve_morning" value="09:00" class="w-full border-2 border-slate-900 bg-white px-3 py-2 text-sm font-semibold">
            </div>
            <div>
                <label class="block text-xs font-black uppercase text-slate-900 mb-1">1-Day Before Afternoon Slot</label>
                <input type="time" name="eve_afternoon" value="14:00" class="w-full border-2 border-slate-900 bg-white px-3 py-2 text-sm font-semibold">
            </div>
            <div>
                <label class="block text-xs font-black uppercase text-slate-900 mb-1">1-Day Before Evening Slot</label>
                <input type="time" name="eve_evening" value="19:00" class="w-full border-2 border-slate-900 bg-white px-3 py-2 text-sm font-semibold">
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">Ticket Categories (comma separated)</label>
                <input type="text" name="ticket_categories_csv" value="General, VIP, Speaker, Sponsor" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-sm font-semibold">
            </div>
            <div>
                <label class="block text-xs font-black uppercase text-slate-900 mb-1.5">Entry Gates (comma separated)</label>
                <input type="text" name="gates_csv" value="Main Gate, VIP Gate, Speaker Gate" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-sm font-semibold">
            </div>
        </div>

        <div class="flex flex-wrap gap-6 pt-2 text-xs font-bold">
            <label class="flex items-center gap-2"><input type="checkbox" name="require_visitor_email_verification" value="1"> <span>Require Visitor Email Verification First</span></label>
            <label class="flex items-center gap-2"><input type="checkbox" name="allow_multiple_registrations" value="1"> <span>Allow Duplicate Email/Phone</span></label>
        </div>

        <div class="flex justify-between pt-2">
            <button type="button" @click="step = 2" class="px-4 py-2.5 bg-slate-100 border-2 border-slate-900 text-xs font-black uppercase">&larr; Back</button>
            <button type="button" @click="step = 4" class="px-5 py-2.5 bg-indigo-600 text-white border-2 border-slate-900 shadow-[3px_3px_0px_0px_#0f172a] text-xs font-black uppercase">Next: Dynamic Form Builder &rarr;</button>
        </div>
    </div>

    <!-- Step 4: Dynamic Form Builder -->
    <div x-show="step === 4" x-cloak class="bg-white border-2 border-slate-900 shadow-[6px_6px_0px_0px_#0f172a] p-6 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b-2 border-slate-200">
            <div>
                <h2 class="text-lg font-black uppercase text-slate-900">Step 4: Dynamic Registration Form Builder</h2>
                <p class="text-xs font-semibold text-slate-500">Reorder, rename, toggle required, or add custom questions (Dropdown, Radio, Checkbox, File Upload).</p>
            </div>
            <button type="button" @click="addField()" class="px-4 py-2 bg-indigo-600 text-white border-2 border-slate-900 text-xs font-black uppercase hover:bg-indigo-700">
                + Add Custom Field
            </button>
        </div>

        <div class="space-y-3">
            <template x-for="(field, index) in fields" :key="field.id">
                <div class="border-2 border-slate-900 p-4 bg-slate-50 space-y-3">
                    <div class="grid sm:grid-cols-12 gap-3 items-center">
                        <div class="sm:col-span-4">
                            <label class="block text-[10px] font-black uppercase text-slate-500 mb-1">Field Label</label>
                            <input type="text" x-model="field.label" class="w-full border-2 border-slate-900 px-3 py-1.5 text-sm font-semibold bg-white">
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-[10px] font-black uppercase text-slate-500 mb-1">Type</label>
                            <select x-model="field.type" :disabled="field.system" class="w-full border-2 border-slate-900 px-2.5 py-1.5 text-sm font-semibold bg-white disabled:bg-slate-200">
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
                            <span class="text-xs font-black uppercase">Required</span>
                        </div>
                        <div class="sm:col-span-3 flex items-center justify-end gap-1.5 pt-3">
                            <button type="button" @click="moveUp(index)" class="px-2.5 py-1 bg-white border-2 border-slate-900 text-xs font-black">&uarr;</button>
                            <button type="button" @click="moveDown(index)" class="px-2.5 py-1 bg-white border-2 border-slate-900 text-xs font-black">&darr;</button>
                            <button type="button" x-show="!['full_name','email','phone'].includes(field.id)" @click="fields.splice(index, 1)" class="px-2.5 py-1 bg-rose-600 text-white border-2 border-slate-900 text-xs font-black uppercase">Delete</button>
                        </div>
                    </div>
                    <div x-show="['select','radio','checkbox'].includes(field.type)">
                        <label class="block text-[10px] font-black uppercase text-slate-500 mb-1">Options (comma separated)</label>
                        <input type="text"
                               :value="(field.options || []).join(', ')"
                               @input="field.options = $event.target.value.split(',').map(s => s.trim()).filter(Boolean)"
                               placeholder="Option A, Option B, Option C"
                               class="w-full border-2 border-slate-900 px-3 py-1.5 text-xs font-semibold bg-white">
                    </div>
                </div>
            </template>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t-2 border-slate-200">
            <button type="button" @click="step = 3" class="px-4 py-2.5 bg-slate-100 border-2 border-slate-900 text-xs font-black uppercase">&larr; Back</button>
            <div class="flex flex-wrap items-center gap-3">
                <button type="submit" name="publish_action" value="draft" class="px-5 py-2.5 bg-white hover:bg-slate-100 text-slate-900 border-2 border-slate-900 text-xs font-black uppercase">Save as Draft</button>
                <button type="submit" name="publish_action" value="publish" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white border-2 border-slate-900 shadow-[4px_4px_0px_0px_#0f172a] text-xs font-black uppercase">Publish Event &amp; Generate Link</button>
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

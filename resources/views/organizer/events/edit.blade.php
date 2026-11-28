@extends('layouts.dashboard')

@section('page_title', 'Edit Event: '.$event->title)

@section('content')
<form method="POST" action="{{ route('organizer.events.update', $event) }}" enctype="multipart/form-data"
      x-data="eventEditForm(@js($schema))"
      class="space-y-6">
    @csrf
    @method('PUT')
    <input type="hidden" name="custom_form_schema_json" :value="JSON.stringify(fields)">

    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-extrabold text-slate-900">Event Details &amp; Status</h2>
            <select name="status" class="rounded-xl border border-slate-300 px-3 py-1.5 text-xs font-bold">
                @foreach(['draft','published','postponed','cancelled','completed'] as $st)
                    <option value="{{ $st }}" {{ $event->status === $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Event Name</label>
                <input type="text" name="title" value="{{ old('title', $event->title) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Category</label>
                <select name="category" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ $event->category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $event->description) }}</textarea>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Start Date &amp; Time</label>
                <input type="datetime-local" name="event_start_at" value="{{ $event->event_start_at->format('Y-m-d\TH:i') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">End Date &amp; Time</label>
                <input type="datetime-local" name="event_end_at" value="{{ $event->event_end_at?->format('Y-m-d\TH:i') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Venue Name</label>
                <input type="text" name="venue_name" value="{{ old('venue_name', $event->venue_name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">City</label>
                <input type="text" name="city" value="{{ old('city', $event->city) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Google Maps URL</label>
                <input type="url" name="venue_map_url" value="{{ old('venue_map_url', $event->venue_map_url) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Approval Mode</label>
                <select name="approval_mode" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="manual" {{ $event->approval_mode === 'manual' ? 'selected' : '' }}>Manual Approval</option>
                    <option value="auto" {{ $event->approval_mode === 'auto' ? 'selected' : '' }}>Automatic Approval</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Reminder Schedule</label>
                <select name="reminder_preference" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    @foreach(['both' => '10 Days + 5 Days + 3x 1-Day Before', '10_days' => '10 Days + 3x 1-Day Before', '5_days' => '5 Days + 3x 1-Day Before', '1_day_only' => 'Only 3x 1-Day Before', 'none' => 'None'] as $val => $lbl)
                        <option value="{{ $val }}" {{ $event->reminder_preference === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Ticket Categories (CSV)</label>
                <input type="text" name="ticket_categories_csv" value="{{ implode(', ', $event->ticket_categories ?? ['General', 'VIP']) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Entry Gates (CSV)</label>
                <input type="text" name="gates_csv" value="{{ implode(', ', $event->gates ?? ['Main Gate']) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>

        <div class="flex flex-wrap gap-6 text-sm pt-1">
            <label class="flex items-center gap-2"><input type="checkbox" name="require_visitor_email_verification" value="1" {{ $event->require_visitor_email_verification ? 'checked' : '' }}> <span>Require Visitor Email Verification</span></label>
            <label class="flex items-center gap-2"><input type="checkbox" name="allow_multiple_registrations" value="1" {{ $event->allow_multiple_registrations ? 'checked' : '' }}> <span>Allow Duplicate Email/Phone</span></label>
        </div>
    </div>

    <!-- Form Builder -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-extrabold text-slate-900">Registration Form Fields</h2>
            <button type="button" @click="addField()" class="px-3.5 py-2 rounded-xl bg-indigo-50 text-indigo-700 text-xs font-bold">+ Add Field</button>
        </div>
        <div class="space-y-3">
            <template x-for="(field, index) in fields" :key="field.id">
                <div class="rounded-xl border border-slate-200 p-3 bg-slate-50 grid sm:grid-cols-12 gap-3 items-center">
                    <div class="sm:col-span-4"><input type="text" x-model="field.label" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm bg-white"></div>
                    <div class="sm:col-span-3">
                        <select x-model="field.type" :disabled="field.system" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm bg-white">
                            <option value="text">Text</option><option value="email">Email</option><option value="tel">Phone</option>
                            <option value="textarea">Textarea</option><option value="select">Dropdown</option><option value="radio">Radio</option>
                            <option value="checkbox">Checkbox</option><option value="date">Date</option><option value="file">File</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2 flex items-center gap-2"><input type="checkbox" x-model="field.required"><span class="text-xs">Required</span></div>
                    <div class="sm:col-span-3 flex justify-end gap-1">
                        <button type="button" @click="if(index>0){const x=fields.splice(index,1)[0];fields.splice(index-1,0,x)}" class="px-2 py-1 bg-white border rounded text-xs">&uarr;</button>
                        <button type="button" @click="if(index<fields.length-1){const x=fields.splice(index,1)[0];fields.splice(index+1,0,x)}" class="px-2 py-1 bg-white border rounded text-xs">&darr;</button>
                        <button type="button" x-show="!['full_name','email','phone'].includes(field.id)" @click="fields.splice(index, 1)" class="px-2 py-1 bg-rose-100 text-rose-700 rounded text-xs font-bold">Del</button>
                    </div>
                </div>
            </template>
        </div>
        <div class="flex justify-end gap-3 pt-3">
            <a href="{{ route('organizer.events.show', $event) }}" class="px-4 py-2.5 rounded-xl bg-slate-100 text-sm font-bold">Cancel</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold">Save Changes</button>
        </div>
    </div>
</form>

<script>
function eventEditForm(initial) {
    return {
        fields: initial || [],
        addField() {
            this.fields.push({ id: 'custom_' + Date.now(), label: 'Custom Field', type: 'text', required: false, system: false, options: [] });
        }
    }
}
</script>
@endsection

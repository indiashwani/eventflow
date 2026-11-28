<div x-data="{ submitting: false }" class="bg-white border-2 border-slate-900 shadow-[8px_8px_0px_0px_#0f172a] p-6 sm:p-8">
    @if(session('contact_success'))
        <div class="mb-6 border-2 border-slate-900 bg-emerald-50 p-4 text-sm font-bold text-emerald-900 shadow-[4px_4px_0px_0px_#059669]">
            {{ session('contact_success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 border-2 border-slate-900 bg-rose-50 p-4 text-xs font-bold text-rose-900">
            <ul class="list-disc pl-4 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('contact.store') }}" @submit="submitting = true" class="space-y-4">
        @csrf
        <input type="hidden" name="source_page" value="{{ $sourcePage ?? 'homepage' }}">
        <!-- Honeypot anti-spam -->
        <input type="text" name="website_hp" tabindex="-1" autocomplete="off" class="hidden">

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Full Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Rahul Sharma"
                       class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-3 text-sm font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-600">
            </div>
            <div>
                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Email Address *</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="rahul@company.com"
                       class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-3 text-sm font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-600">
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Phone Number *</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="+91 98765 43210"
                       class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-3 text-sm font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-600">
            </div>
            <div>
                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Event Type</label>
                <select name="event_type" class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-3 text-sm font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-600">
                    <option value="">Select Event Category...</option>
                    @foreach(($categories ?? \App\Models\Event::categories()) as $cat)
                        <option value="{{ $cat }}" {{ old('event_type', request('event_type')) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Preferred Event Date</label>
                <input type="date" name="event_date" value="{{ old('event_date') }}"
                       class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-3 text-sm font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-600">
            </div>
            <div>
                <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Estimated Visitors</label>
                <input type="text" name="estimated_visitors" value="{{ old('estimated_visitors') }}" placeholder="e.g. 500 - 2,000 Guests"
                       class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-3 text-sm font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-600">
            </div>
        </div>

        <div>
            <label class="block text-xs font-black uppercase tracking-wider text-slate-900 mb-1.5">Event Details &amp; Requirements *</label>
            <textarea name="message" rows="4" required placeholder="Tell us about your event, registration flow, QR check-in gates, or custom plan needs..."
                      class="w-full border-2 border-slate-900 bg-slate-50 px-3.5 py-3 text-sm font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-600">{{ old('message') }}</textarea>
        </div>

        <button type="submit" :disabled="submitting"
                class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-60 text-white border-2 border-slate-900 shadow-[5px_5px_0px_0px_#0f172a] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[3px_3px_0px_0px_#0f172a] transition-all font-black text-sm uppercase tracking-wider">
            <span x-show="!submitting">Let's Make It Unforgettable &rarr;</span>
            <span x-show="submitting" x-cloak>Sending Inquiry...</span>
        </button>
    </form>
</div>

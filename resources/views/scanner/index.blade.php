<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gate QR Scanner — {{ $event->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="bg-slate-950 text-white min-h-screen antialiased selection:bg-indigo-600" x-data="gateScanner()">

    <!-- High-Contrast Full-Screen Result Overlay Banner (3.5 seconds) -->
    <div x-show="banner.visible" x-cloak
         :class="{
            'bg-emerald-600': banner.color === 'green',
            'bg-amber-400 text-slate-950': banner.color === 'amber',
            'bg-rose-600': banner.color === 'red'
         }"
         class="fixed inset-x-0 top-0 z-50 p-6 shadow-[0px_8px_0px_0px_#020617] border-b-4 border-white transition-all">
        <div class="max-w-xl mx-auto text-center space-y-2">
            <p class="text-xs font-black uppercase tracking-widest opacity-90" x-text="banner.title"></p>
            <p class="text-2xl sm:text-3xl font-black uppercase" x-text="banner.visitor ? banner.visitor.full_name : 'ENTRY DENIED'"></p>
            <p class="text-sm font-extrabold" x-text="banner.message"></p>
            <template x-if="banner.visitor">
                <div class="pt-2 text-xs font-black uppercase flex flex-wrap justify-center gap-3">
                    <span x-text="'ID: ' + banner.visitor.reference_code"></span>
                    <span x-show="banner.visitor.company" x-text="'Company: ' + banner.visitor.company"></span>
                    <span x-text="'Category: ' + banner.visitor.ticket_category"></span>
                </div>
            </template>
            <button @click="banner.visible = false" class="mt-2 px-4 py-1.5 bg-slate-950 text-white border-2 border-white text-xs font-black uppercase">Dismiss</button>
        </div>
    </div>

    <!-- Top Brutalist Header -->
    <header class="bg-slate-900 border-b-2 border-white px-4 py-3 flex flex-wrap items-center justify-between gap-2">
        <div class="min-w-0">
            <p class="text-[10px] font-black uppercase tracking-widest text-emerald-400">Live Gate Scanner</p>
            <h1 class="text-sm font-black uppercase truncate">{{ $event->title }}</h1>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <select x-model="gateName" class="bg-slate-800 border-2 border-white text-xs font-black uppercase px-2.5 py-1.5">
                @foreach($gates as $g)
                    <option value="{{ $g }}">{{ $g }}</option>
                @endforeach
            </select>
            @if(auth()->user()->isOrganizer())
                <a href="{{ route('organizer.events.show', $event->id) }}" class="px-3 py-1.5 bg-white text-slate-900 border-2 border-white text-xs font-black uppercase">Exit</a>
            @else
                <a href="{{ route('staff.profile') }}" class="px-3 py-1.5 bg-indigo-600 text-white border-2 border-white text-xs font-black uppercase">Profile</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="px-3 py-1.5 bg-slate-800 border-2 border-white text-xs font-black uppercase">Logout</button></form>
            @endif
        </div>
    </header>

    <main class="max-w-xl mx-auto p-4 space-y-5">
        <!-- Live Synced Counters -->
        <div class="grid grid-cols-3 gap-3 text-center">
            <div class="bg-slate-900 border-2 border-white p-3">
                <p class="text-2xl sm:text-3xl font-black text-white" x-text="stats.approved"></p>
                <p class="text-[10px] text-slate-300 font-black uppercase">Approved</p>
            </div>
            <div class="bg-emerald-600 border-2 border-white p-3">
                <p class="text-2xl sm:text-3xl font-black text-white" x-text="stats.checked_in"></p>
                <p class="text-[10px] text-emerald-100 font-black uppercase">Present</p>
            </div>
            <div class="bg-indigo-600 border-2 border-white p-3">
                <p class="text-2xl sm:text-3xl font-black text-white" x-text="stats.remaining"></p>
                <p class="text-[10px] text-indigo-100 font-black uppercase">Remaining</p>
            </div>
        </div>

        <!-- Camera Viewfinder -->
        <div class="bg-slate-900 border-2 border-white shadow-[6px_6px_0px_0px_#4f46e5] p-4 space-y-3">
            <div id="qr-reader" class="w-full overflow-hidden bg-black border-2 border-slate-700 min-h-[260px]"></div>
            <div class="grid grid-cols-2 gap-2.5">
                <button type="button" @click="startCamera()" class="py-3 bg-emerald-600 hover:bg-emerald-500 border-2 border-white text-xs font-black uppercase tracking-wider">
                    Start / Restart Camera
                </button>
                <button type="button" @click="showManual = !showManual" class="py-3 bg-white text-slate-900 hover:bg-slate-200 border-2 border-white text-xs font-black uppercase tracking-wider">
                    Manual Search / ID
                </button>
            </div>
        </div>

        <!-- Manual Token or Visitor Search -->
        <div x-show="showManual" x-cloak class="bg-slate-900 border-2 border-white p-4 space-y-4">
            <form @submit.prevent="submitToken(manualToken); manualToken = ''" class="flex gap-2">
                <input type="text" x-model="manualToken" placeholder="Paste QR token or check-in URL..." class="flex-1 bg-slate-800 border-2 border-white px-3 py-2 text-xs font-semibold">
                <button type="submit" class="px-4 py-2 bg-indigo-600 border-2 border-white text-xs font-black uppercase">Verify</button>
            </form>

            <div class="border-t-2 border-slate-700 pt-3 space-y-2">
                <input type="text" x-model="searchQuery" @input.debounce.350ms="searchVisitors()" placeholder="Search visitor by Name, Phone, or EVT-ID..." class="w-full bg-slate-800 border-2 border-white px-3 py-2 text-xs font-semibold">
                <template x-for="v in searchResults" :key="v.id">
                    <div class="flex items-center justify-between bg-slate-800 border border-slate-600 p-3 text-xs">
                        <div>
                            <p class="font-black text-white" x-text="v.full_name"></p>
                            <p class="text-slate-300 font-semibold" x-text="v.reference_code + ' • ' + v.phone + ' • ' + v.status.toUpperCase()"></p>
                        </div>
                        <div>
                            <template x-if="v.status === 'approved' && !v.checked_in_at">
                                <button @click="manualCheckIn(v.id)" class="px-3 py-1.5 bg-emerald-600 border border-white font-black uppercase">Check-In</button>
                            </template>
                            <template x-if="v.checked_in_at">
                                <span class="px-2.5 py-1 bg-amber-400 text-slate-950 font-black uppercase" x-text="'In @ ' + v.checked_in_at"></span>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Live Multi-Staff Scan Feed -->
        <div class="bg-slate-900 border-2 border-white overflow-hidden">
            <div class="px-4 py-3 bg-slate-950 border-b-2 border-white flex items-center justify-between">
                <h2 class="text-xs font-black uppercase tracking-wider text-slate-200">Live Gate Feed (Auto-Synced)</h2>
                <span class="text-[10px] text-emerald-400 font-black uppercase">&#9679; LIVE</span>
            </div>
            <div class="divide-y divide-slate-800 max-h-64 overflow-y-auto">
                <template x-for="log in recentLogs" :key="log.id">
                    <div class="px-4 py-3 flex items-center justify-between gap-2 text-xs">
                        <div>
                            <p class="font-black text-white" x-text="log.visitor_name + ' (' + log.reference_code + ')'"></p>
                            <p class="text-[11px] text-slate-400 font-semibold" x-text="log.gate_name + ' • ' + log.scanner_name + ' • ' + log.scanned_at"></p>
                        </div>
                        <span class="px-2 py-0.5 border border-white text-[10px] font-black uppercase shrink-0"
                              :class="{
                                'bg-emerald-600 text-white': log.result === 'valid' || log.result === 'manual_checkin',
                                'bg-amber-400 text-slate-950': log.result === 'duplicate',
                                'bg-rose-600 text-white': log.result === 'invalid'
                              }"
                              x-text="log.result"></span>
                    </div>
                </template>
            </div>
        </div>
    </main>

    <script>
    function gateScanner() {
        return {
            eventId: {{ $event->id }},
            gateName: @js($assignedGate),
            stats: @js($stats),
            recentLogs: @js($recentLogs->map(fn($l) => [
                'id' => $l->id,
                'result' => $l->result,
                'message' => $l->message,
                'gate_name' => $l->gate_name,
                'visitor_name' => $l->registration?->full_name ?? 'Unknown',
                'reference_code' => $l->registration?->reference_code ?? 'N/A',
                'scanner_name' => $l->scanner?->name ?? 'System',
                'scanned_at' => $l->scanned_at->format('h:i:s A'),
            ])),
            banner: { visible: false, color: 'green', title: '', message: '', visitor: null },
            showManual: false,
            manualToken: '',
            searchQuery: '',
            searchResults: [],
            scannerInstance: null,
            busy: false,
            lastScanned: '',
            lastScannedAt: 0,

            init() {
                this.startCamera();
                setInterval(() => this.refreshStats(), 5000);
            },

            startCamera() {
                if (!window.Html5Qrcode) return;
                if (this.scannerInstance) {
                    this.scannerInstance.stop().catch(() => {}).finally(() => this.bootCamera());
                } else {
                    this.bootCamera();
                }
            },

            bootCamera() {
                this.scannerInstance = new Html5Qrcode('qr-reader');
                this.scannerInstance.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 240, height: 240 } },
                    (decodedText) => {
                        const now = Date.now();
                        if (decodedText === this.lastScanned && (now - this.lastScannedAt) < 3500) return;
                        this.lastScanned = decodedText;
                        this.lastScannedAt = now;
                        this.submitToken(decodedText);
                    },
                    () => {}
                ).catch(() => {});
            },

            async submitToken(token) {
                if (!token || this.busy) return;
                this.busy = true;
                try {
                    const res = await fetch('{{ route('api.scanner.verify') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ event_id: this.eventId, token: token, gate_name: this.gateName })
                    });
                    const data = await res.json();
                    this.showBanner(data);
                    if (data.stats) this.stats = data.stats;
                    this.refreshStats();
                } finally {
                    this.busy = false;
                }
            },

            async refreshStats() {
                const res = await fetch('{{ route('api.scanner.stats', $event->id) }}', { headers: { 'Accept': 'application/json' } });
                if (!res.ok) return;
                const data = await res.json();
                this.stats = data.stats;
                this.recentLogs = data.recent_logs;
            },

            async searchVisitors() {
                if (this.searchQuery.trim().length < 2) { this.searchResults = []; return; }
                const res = await fetch('{{ route('api.scanner.search', $event->id) }}?q=' + encodeURIComponent(this.searchQuery));
                const data = await res.json();
                this.searchResults = data.visitors || [];
            },

            async manualCheckIn(regId) {
                const reason = prompt('Enter reason for emergency manual check-in (e.g., QR email not loading):', 'Verified ID at gate');
                if (!reason) return;
                const res = await fetch('{{ route('api.scanner.manual', $event->id) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ registration_id: regId, reason: reason, gate_name: this.gateName })
                });
                const data = await res.json();
                this.showBanner(data);
                this.searchVisitors();
                this.refreshStats();
            },

            showBanner(data) {
                this.banner = {
                    visible: true,
                    color: data.banner || 'red',
                    title: data.title || 'SCAN RESULT',
                    message: data.message || '',
                    visitor: data.visitor || null
                };
                this.playTone(data.banner === 'green');
                clearTimeout(this._timer);
                this._timer = setTimeout(() => { this.banner.visible = false; }, 3500);
            },

            playTone(isSuccess) {
                try {
                    const ctx = new (window.AudioContext || window.webkitAudioContext)();
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.type = isSuccess ? 'sine' : 'sawtooth';
                    osc.frequency.value = isSuccess ? 880 : 220;
                    gain.gain.setValueAtTime(0.15, ctx.currentTime);
                    osc.start();
                    osc.stop(ctx.currentTime + (isSuccess ? 0.18 : 0.35));
                } catch (e) {}
            }
        }
    }
    </script>
</body>
</html>

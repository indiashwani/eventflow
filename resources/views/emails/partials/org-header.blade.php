@php
    $bgColor = $organization?->brand_color ?: '#1e1b4b';
    $orgName = $organization?->name ?: config('app.name', 'EventFlow');
    $logoDiskPath = ($organization?->logo_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($organization->logo_path))
        ? \Illuminate\Support\Facades\Storage::disk('public')->path($organization->logo_path)
        : null;
@endphp
<div style="background:{{ $bgColor }}; color:#ffffff; padding:24px; text-align:center;">
    @if($logoDiskPath && isset($message))
        <div style="margin:0 auto 10px;">
            <img src="{{ $message->embed($logoDiskPath) }}" alt="{{ $orgName }}" style="max-height:56px; max-width:180px; border-radius:10px; background:#ffffff; padding:4px; display:inline-block;">
        </div>
    @else
        <div style="width:48px; height:48px; line-height:48px; margin:0 auto 10px; border-radius:12px; background:rgba(255,255,255,0.18); color:#ffffff; font-weight:bold; font-size:18px; display:inline-block;">
            {{ strtoupper(substr($orgName, 0, 2)) }}
        </div>
    @endif
    <p style="margin:0; font-size:13px; font-weight:bold; color:#e2e8f0; letter-spacing:0.5px;">{{ $orgName }}</p>
    @if(!empty($subtitle))
        <p style="margin:6px 0 0; font-size:11px; letter-spacing:1.8px; text-transform:uppercase; color:#c7d2fe;">{{ $subtitle }}</p>
    @endif
    @if(!empty($title))
        <h1 style="margin:6px 0 0; font-size:21px; color:#ffffff;">{{ $title }}</h1>
    @endif
</div>

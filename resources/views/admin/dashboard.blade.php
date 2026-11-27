@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="d-flex align-items-end justify-content-between mb-3">
    <div>
        <span class="d-block mb-1" style="color:#e4b59e;font-size:10px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase">GhostBook Control</span>
        <h1 class="fs-4 fw-bold text-white mb-0">Dashboard Overview</h1>
    </div>
    <a href="{{ route('admin.monetization.index') }}" class="btn btn-sm btn-crimson rounded-pill px-3">
        <i class="bi bi-currency-dollar me-1"></i>Revenue
    </a>
</div>

<section class="gb-card mb-3 overflow-hidden"
         style="background:radial-gradient(circle at 90% 10%,rgba(198,93,85,.28),transparent 30%),linear-gradient(135deg,#211219,#17171d)">
    <div class="p-4 d-flex align-items-center justify-content-between gap-3">
        <div>
            <span style="color:#A1A1AA;font-size:11px">Total revenue</span>
            <h2 class="fw-bold text-white mb-1" style="font-size:34px">${{ number_format($stats['payment_revenue'] + $stats['donations'] + $stats['sponsor_revenue'], 2) }}</h2>
            <small style="color:#86efac"><i class="bi bi-arrow-up-right me-1"></i>Monetization overview</small>
        </div>
        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
             style="width:68px;height:68px;background:rgba(198,93,85,.18);border:1px solid rgba(255,117,143,.18)">
            <i class="bi bi-wallet2 fs-3" style="color:#e4b59e"></i>
        </div>
    </div>
</section>

<div class="row g-2 mb-4">
    @php
        $cards = [
            ['Users', $stats['total_users'], 'bi-people-fill', '#60a5fa'],
            ['Stories', $stats['total_stories'], 'bi-journal-richtext', '#f87171'],
            ['Subscribers', $stats['active_subscribers'], 'bi-gem', '#c4b5fd'],
            ['Active Ads', $stats['active_ads'], 'bi-badge-ad-fill', '#86efac'],
            ['Favourites', $stats['total_favourites'], 'bi-heart-fill', '#fb7185'],
            ['Premium Plans', $stats['membership_plans'], 'bi-stars', '#fbbf24'],
        ];
    @endphp

    @foreach($cards as [$label, $value, $icon, $color])
        <div class="col-6">
            <div class="gb-card p-3 h-100" style="background:linear-gradient(145deg,#202029,#19191f)">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width:38px;height:38px;background:{{ $color }}18;color:{{ $color }}">
                        <i class="bi {{ $icon }}"></i>
                    </div>
                    <i class="bi bi-three-dots-vertical" style="color:#656572"></i>
                </div>
                <h3 class="fw-bold text-white mb-1">{{ number_format($value) }}</h3>
                <small style="color:#A1A1AA">{{ $label }}</small>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-2 mb-4">
    <div class="col-6"><div class="gb-card p-3 h-100"><div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-eye" style="color:#60a5fa"></i><small style="color:#A1A1AA">Ad impressions</small></div><h4 class="fw-bold text-white mb-0">{{ number_format($stats['ad_impressions']) }}</h4></div></div>
    <div class="col-6"><div class="gb-card p-3 h-100"><div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-cursor" style="color:#86efac"></i><small style="color:#A1A1AA">Ad clicks</small></div><h4 class="fw-bold text-white mb-0">{{ number_format($stats['ad_clicks']) }}</h4></div></div>
    <div class="col-6"><div class="gb-card p-3 h-100"><div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-gift" style="color:#fbbf24"></i><small style="color:#A1A1AA">Donations</small></div><h4 class="fw-bold text-white mb-0">${{ number_format($stats['donations'], 2) }}</h4></div></div>
    <div class="col-6"><div class="gb-card p-3 h-100"><div class="d-flex align-items-center gap-2 mb-2"><i class="bi bi-megaphone" style="color:#fb7185"></i><small style="color:#A1A1AA">Sponsors</small></div><h4 class="fw-bold text-white mb-0">${{ number_format($stats['sponsor_revenue'], 2) }}</h4></div></div>
</div>

<section class="gb-card overflow-hidden mb-3">
    <div class="p-3 d-flex align-items-center justify-content-between border-bottom border-secondary border-opacity-25">
        <div>
            <span style="color:#e4b59e;font-size:9px;font-weight:800;letter-spacing:1.2px">LATEST</span>
            <h2 class="fs-6 fw-bold text-white mb-0">Recent Stories</h2>
        </div>
        <a href="{{ route('admin.stories.create') }}" class="btn btn-sm btn-crimson rounded-pill"><i class="bi bi-plus-lg me-1"></i>Add Story</a>
    </div>

    <div class="p-2">
        @forelse($recentStories as $story)
            <a href="{{ route('admin.stories.edit', $story) }}" class="d-flex align-items-center gap-3 p-2 text-decoration-none rounded-3 admin-story-row">
                @if($story->cover_image)
                    <img src="{{ asset('storage/' . $story->cover_image) }}" alt="{{ $story->title }}" class="rounded-3 object-fit-cover flex-shrink-0" style="width:52px;height:52px">
                @else
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:52px;height:52px;background:linear-gradient(135deg,#271319,#141418);color:#e4b59e"><i class="bi bi-journal-richtext"></i></div>
                @endif
                <div class="flex-grow-1 overflow-hidden">
                    <h3 class="fw-semibold text-white mb-1 text-truncate" style="font-size:14px">{{ $story->title }}</h3>
                    <div class="d-flex align-items-center gap-1 flex-wrap">
                        <small style="color:#A1A1AA">{{ $story->category->name }}</small>
                        @if($story->is_premium)<span class="badge rounded-pill" style="background:rgba(198,93,85,.22);color:#e4b59e;font-size:8px">Premium</span>@endif
                        @if($story->audio_file)<span class="badge rounded-pill" style="background:rgba(124,58,237,.22);color:#c4b5fd;font-size:8px">Audio</span>@endif
                    </div>
                </div>
                <span class="badge rounded-pill flex-shrink-0 {{ $story->is_published ? 'bg-success' : 'bg-secondary' }}" style="font-size:9px">{{ $story->is_published ? 'Live' : 'Draft' }}</span>
            </a>
        @empty
            <div class="p-4 text-center text-secondary">No stories available.</div>
        @endforelse
    </div>
</section>

<div class="row g-2 mb-3">
    <div class="col-6"><a href="{{ route('admin.stories.index') }}" class="gb-card p-3 d-flex align-items-center justify-content-between text-decoration-none h-100"><span class="text-white fw-semibold"><i class="bi bi-journal-text me-2 text-danger"></i>Stories</span><i class="bi bi-chevron-right text-secondary"></i></a></div>
    <div class="col-6"><a href="{{ route('admin.ads.index') }}" class="gb-card p-3 d-flex align-items-center justify-content-between text-decoration-none h-100"><span class="text-white fw-semibold"><i class="bi bi-badge-ad me-2 text-info"></i>Ads</span><i class="bi bi-chevron-right text-secondary"></i></a></div>
</div>

@push('styles')
<style>
.admin-story-row{transition:.18s ease}
.admin-story-row:active{background:rgba(255,255,255,.04);transform:scale(.985)}
@media(max-width:420px){.gb-card h2[style*="34px"]{font-size:28px!important}}
</style>
@endpush
@endsection
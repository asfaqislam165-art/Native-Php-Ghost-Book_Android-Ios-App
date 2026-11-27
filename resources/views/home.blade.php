@extends('layouts.ghostbook')

@section('title', 'GhostBook - Stories After Dark')

@section('content')
<!-- Hero Section -->
<section class="gb-card home-hero p-4 mb-3 position-relative overflow-hidden">
    <div class="position-absolute rounded-circle"
         style="width: 150px; height: 150px; right: -72px; bottom: -82px; border: 1px solid rgba(217,183,121,0.14); box-shadow: 0 0 60px rgba(198,93,85,0.16);"></div>

    <img src="{{ asset('Image/1.avif') }}" alt=""
         class="position-absolute h-100 object-fit-cover hero-ghost-image"
         style="right:0;bottom:0;width:72%;opacity:.38;filter:grayscale(25%) contrast(115%);mask-image:linear-gradient(to right,transparent 0%,rgba(0,0,0,.15) 18%,#000 58%,#000 100%);-webkit-mask-image:linear-gradient(to right,transparent 0%,rgba(0,0,0,.15) 18%,#000 58%,#000 100%);">
    <div class="position-absolute h-100"
         style="right:0;bottom:0;width:72%;background:linear-gradient(90deg,#201d22 0%,transparent 60%,rgba(198,93,85,.12) 100%),linear-gradient(180deg,transparent 50%,rgba(18,17,21,.42) 100%);"></div>

    <div class="home-hero-content">
        <span class="badge rounded-pill mb-3 px-3 py-2"
              style="background-color: rgba(217, 183, 121, 0.14); color: #e8c992; font-size: 10px; letter-spacing: 1.5px;">
            <i class="bi bi-moon-stars-fill me-1"></i> MIDNIGHT ARCHIVE
        </span>
        <h1 class="home-hero-title fw-bold mb-2 text-white">
            GhostBook<br><span>Stories after dark</span>
        </h1>
        <p class="mb-4" style="color: #d0c4bd; font-size: 14px; line-height: 1.7; max-width: 350px;">
            A handpicked archive of haunted places, quiet warnings, and stories best read after midnight.
        </p>
        <a href="#collections" class="btn btn-crimson px-4 py-2 d-inline-flex align-items-center gap-2">
            <i class="bi bi-book-half"></i>
            <span>Explore stories</span>
        </a>
    </div>
</section>

<!-- Advertisement -->
<section class="mb-4" aria-label="Advertisement">
    <div class="d-flex align-items-center justify-content-between mb-2 px-1">
        <span style="font-size: 9px; letter-spacing: 1.8px; color: #83838F; text-transform: uppercase;">Sponsored</span>
    </div>

    @if($activeAd)
        <a href="{{ route('advertisements.click', $activeAd) }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none d-block">
            <div class="gb-card sponsor-card overflow-hidden">
                @if(($activeAd->media_type ?? 'image') === 'video' && $activeAd->banner_video)
                    <video src="{{ asset('storage/' . $activeAd->banner_video) }}"
                           class="w-100 object-fit-cover sponsor-media"
                           autoplay muted loop playsinline preload="metadata"
                           poster="{{ $activeAd->banner_image ? asset('storage/' . $activeAd->banner_image) : '' }}">
                    </video>
                @endif
                <div class="sponsor-copy d-flex align-items-center justify-content-between gap-3"
                     style="background: linear-gradient(90deg, #1B1B22, #26161b);">
                    <div>
                        <div class="sponsor-brand fw-bold text-white">{{ $activeAd->brand_name }}</div>
                        @if($activeAd->tagline)
                            <div class="sponsor-tagline" style="color: #A1A1AA;">{{ $activeAd->tagline }}</div>
                        @endif
                    </div>
                    @if(($activeAd->media_type ?? 'image') !== 'video' && $activeAd->banner_image)
                        <img src="{{ asset('storage/' . $activeAd->banner_image) }}" alt="{{ $activeAd->brand_name }}"
                             class="sponsor-inline-image">
                    @endif
                    <span class="btn btn-sm btn-crimson sponsor-visit flex-shrink-0">Visit</span>
                </div>
            </div>
        </a>
    @else
        <div class="gb-card p-2 d-flex align-items-center gap-2"
             style="background: linear-gradient(90deg, #201d22, #292126); border-style: dashed; border-color: rgba(198,93,85,0.36);">
            <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                 style="width: 36px; height: 36px; background-color: rgba(217,183,121,0.14); color: #d9b779;">
                <i class="bi bi-megaphone-fill"></i>
            </div>
            <div>
                <div class="fw-semibold text-white" style="font-size: 12px;">GhostBook Spotlight</div>
                <div style="color: #A1A1AA; font-size: 10px;">Advertise a horror book, podcast, or brand here.</div>
            </div>
        </div>
    @endif
</section>

<!-- Premium Membership -->
<section class="mb-4" aria-label="Premium Membership">
    <div class="d-flex align-items-end justify-content-between mb-3 px-1">
        <div>
            <span style="color:#d9b779;font-size:10px;font-weight:700;letter-spacing:1.5px;">GO PREMIUM</span>
            <h2 class="fw-bold fs-5 text-white mb-0">Unlock every shadow</h2>
        </div>
        @auth
            <span class="badge rounded-pill px-2 py-1" style="background:#272730;color:#A1A1AA">
                {{ strtoupper(auth()->user()->membership_tier ?? 'free') }}
            </span>
        @endauth
    </div>

    <div class="d-flex flex-column gap-2">
        @forelse($membershipPlans as $plan)
            <article class="gb-card p-3 d-flex align-items-center justify-content-between gap-3"
                     style="background:linear-gradient(135deg,rgba(198,93,85,.14),rgba(32,29,34,.98) 72%)">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:46px;height:46px;background:{{ $plan->slug === 'ultimate' ? 'linear-gradient(135deg,#7c3aed,#4c1d95)' : 'linear-gradient(135deg,#c65d55,#71332f)' }}">
                        <i class="bi {{ $plan->slug === 'ultimate' ? 'bi-stars' : 'bi-gem' }} text-white"></i>
                    </div>
                    <div>
                        <strong class="text-white d-block">{{ $plan->name }}</strong>
                        <small style="color:#A1A1AA">
                            ${{ number_format($plan->monthly_price_usd, 2) }}/month
                            @if($plan->yearly_price_usd) · ${{ number_format($plan->yearly_price_usd, 2) }}/year @endif
                        </small>
                    </div>
                </div>
                @auth
                    @if((auth()->user()->membership_tier ?? 'free') === $plan->slug)
                        <span class="badge rounded-pill bg-danger flex-shrink-0">Current</span>
                    @else
                        <a href="{{ route('account.index') }}" class="btn btn-sm btn-crimson px-3 flex-shrink-0">Upgrade</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-crimson px-3 flex-shrink-0">Join</a>
                @endauth
            </article>
        @empty
            <div class="gb-card p-3 text-secondary">Premium plans are coming soon.</div>
        @endforelse
    </div>
</section>

<!-- Story Collections -->
<section id="collections" class="mb-3">
    <div class="d-flex align-items-end justify-content-between mb-3 px-1">
        <div>
            <span style="color:#d9b779; font-size:10px; font-weight:700; letter-spacing:1.5px;">DISCOVER</span>
            <h2 class="fw-bold fs-5 text-white mb-0">Choose your nightmare</h2>
        </div>
    </div>

    <div class="gb-collections-grid">
        <a href="{{ route('stories.special') }}" class="text-decoration-none d-block">
            <article class="gb-card overflow-hidden">
                @if($specialCategory->cover_image)
                    <img src="{{ asset('storage/' . $specialCategory->cover_image) }}" alt="{{ $specialCategory->name }}"
                         class="w-100 object-fit-cover gb-media" style="aspect-ratio: 16 / 7;">
                @else
                    <div class="w-100 d-flex align-items-center justify-content-between px-4"
                         style="height: 132px; background: radial-gradient(circle at 25% 50%, rgba(198,93,85,0.28), transparent 28%), linear-gradient(135deg, #342226 0%, #201d22 100%);">
                        <div class="d-flex align-items-center justify-content-center rounded-circle"
                             style="width:72px;height:72px;background:rgba(255,255,255,.05);border:1px solid rgba(217,183,121,.18)">
                            <i class="bi bi-fire" style="font-size: 36px; color: #d9b779;"></i>
                        </div>
                        <span class="badge rounded-pill px-3 py-2" style="background:rgba(198,93,85,.24); color:#e4b59e; font-size:9px;">FEATURED</span>
                    </div>
                @endif
                <div class="p-3 d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <h3 class="fw-bold fs-5 text-white mb-1">{{ $specialCategory->name }}</h3>
                        <p class="mb-0" style="color: #A1A1AA; font-size: 12px; line-height:1.5;">
                            {{ $specialCategory->description ?? 'Deep, haunting paranormal tales.' }}
                        </p>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:38px;height:38px;background:#25252d;color:#fff">
                        <i class="bi bi-arrow-right"></i>
                    </div>
                </div>
            </article>
        </a>

        <a href="{{ route('stories.simple') }}" class="text-decoration-none d-block">
            <article class="gb-card overflow-hidden">
                @if($simpleCategory->cover_image)
                    <img src="{{ asset('storage/' . $simpleCategory->cover_image) }}" alt="{{ $simpleCategory->name }}"
                         class="w-100 object-fit-cover gb-media" style="aspect-ratio: 16 / 7;">
                @else
                    <div class="simple-ghost-art">
                        <div class="simple-ghost-art-label">Short reads.<br>Long chills.</div>
                        <svg class="simple-ghost-figure" viewBox="0 0 112 128" role="img" aria-label="A friendly little ghost">
                            <defs>
                                <linearGradient id="ghost-body" x1="0" x2="1" y1="0" y2="1">
                                    <stop offset="0" stop-color="#fff5e6"/>
                                    <stop offset="1" stop-color="#cbb9aa"/>
                                </linearGradient>
                                <radialGradient id="ghost-glow">
                                    <stop offset="0" stop-color="#d9b779" stop-opacity=".42"/>
                                    <stop offset="1" stop-color="#d9b779" stop-opacity="0"/>
                                </radialGradient>
                            </defs>
                            <ellipse cx="57" cy="112" rx="35" ry="8" fill="#08080a" opacity=".38"/>
                            <circle cx="57" cy="62" r="52" fill="url(#ghost-glow)"/>
                            <path d="M56 17c-17 0-30 14-30 31v48c0 5 4 6 8 3l8-6 10 7c3 2 6 2 9 0l10-7 8 6c4 3 8 2 8-3V48c0-17-13-31-31-31Z" fill="url(#ghost-body)" stroke="#fff9ef" stroke-opacity=".72" stroke-width="2"/>
                            <path d="M37 92c7 3 13 3 19 0m4 0c6 3 12 3 18 0" fill="none" stroke="#b09b8c" stroke-linecap="round" stroke-width="2" opacity=".65"/>
                            <ellipse cx="46" cy="57" rx="3.5" ry="5" fill="#342b31"/>
                            <ellipse cx="67" cy="57" rx="3.5" ry="5" fill="#342b31"/>
                            <path d="M53 68c2 2 5 2 7 0" fill="none" stroke="#9d625c" stroke-linecap="round" stroke-width="2"/>
                            <circle cx="37" cy="67" r="4" fill="#d58c80" opacity=".42"/>
                            <circle cx="76" cy="67" r="4" fill="#d58c80" opacity=".42"/>
                            <path d="m22 38 2 5 5 2-5 2-2 5-2-5-5-2 5-2 2-5Zm69 22 1.5 3.5L96 65l-3.5 1.5L91 70l-1.5-3.5L86 65l3.5-1.5L91 60Z" fill="#e7c98e" opacity=".86"/>
                        </svg>
                    </div>
                @endif
                <div class="p-3 d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <h3 class="fw-bold fs-5 text-white mb-1">{{ $simpleCategory->name }}</h3>
                        <p class="mb-0" style="color: #A1A1AA; font-size: 12px; line-height:1.5;">
                            {{ $simpleCategory->description ?? 'Short midnight horror stories.' }}
                        </p>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:38px;height:38px;background:#25252d;color:#fff">
                        <i class="bi bi-arrow-right"></i>
                    </div>
                </div>
            </article>
        </a>

        <a href="{{ route('stories.premium') }}" class="text-decoration-none d-block">
            <article class="gb-card overflow-hidden">
                <div class="w-100 d-flex align-items-center justify-content-between px-4"
                     style="height: 132px; background: radial-gradient(circle at 25% 50%, rgba(124,58,237,0.28), transparent 28%), linear-gradient(135deg, #261d36 0%, #201d22 100%);">
                    <div class="d-flex align-items-center justify-content-center rounded-circle"
                         style="width:72px;height:72px;background:rgba(255,255,255,.05);border:1px solid rgba(217,183,121,.18)">
                        <i class="bi bi-gem" style="font-size: 32px; color: #d9b779;"></i>
                    </div>
                    <span class="badge rounded-pill px-3 py-2" style="background:rgba(124,58,237,.24); color:#d8c6ff; font-size:9px;">MEMBER EXCLUSIVE</span>
                </div>
                <div class="p-3 d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <h3 class="fw-bold fs-5 text-white mb-1">Premium Stories</h3>
                        <p class="mb-0" style="color: #A1A1AA; font-size: 12px; line-height:1.5;">
                            Exclusive tales for Premium and Ultimate members.
                        </p>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:38px;height:38px;background:#25252d;color:#fff">
                        <i class="bi bi-arrow-right"></i>
                    </div>
                </div>
            </article>
        </a>
    </div>
</section>
@endsection

@push('styles')
<style>
    @media (max-width: 420px) {
        section.gb-card img.hero-ghost-image {
            width: 64% !important;
            opacity: .32 !important;
        }
    }
</style>
@endpush
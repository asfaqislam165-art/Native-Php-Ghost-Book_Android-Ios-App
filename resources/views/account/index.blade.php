@extends('layouts.ghostbook')

@section('title', 'Account - GhostBook')

@section('content')
<div class="gb-card p-4 text-center mb-3">
    @if($user->avatar)
        <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}"
             class="rounded-circle object-fit-cover mx-auto mb-3  border-2 border-danger"
             style="width: min(84px, 24vw); height: min(84px, 24vw);">
    @else
        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white mx-auto mb-3"
             style="width: min(84px, 24vw); height: min(84px, 24vw); background: linear-gradient(135deg, #C65D55, #71332f); font-size: calc(30px + 1vw);">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
    @endif

    <h1 class="fw-bold fs-5 text-white mb-1">{{ $user->name }}</h1>
    <p class="mb-2" style="color: #A1A1AA; font-size: 13px;">{{ $user->email }}</p>
    <span class="badge rounded-pill px-3 py-1"
          style="background-color: {{ $user->membership_tier === 'ultimate' ? '#7c3aed' : ($user->membership_tier === 'premium' ? '#C65D55' : '#272730') }};">
        {{ strtoupper($user->membership_tier ?? 'free') }} MEMBER
    </span>
</div>

<div class="gb-card p-3 mb-3">
    <div class="d-flex align-items-end justify-content-between mb-3">
        <div>
            <span style="color:#d9b779;font-size:10px;font-weight:700;letter-spacing:1.5px;">MEMBERSHIP</span>
            <h2 class="fw-bold fs-5 text-white mb-0">Choose your access</h2>
        </div>
        <span class="badge rounded-pill bg-dark border border-secondary">{{ $purchasedStoriesCount }} owned · {{ $plans->count() }} plans</span>
    </div>

    <div class="d-flex flex-column gap-2">
        @foreach($plans as $plan)
            <div class="gb-card p-3 d-flex align-items-center justify-content-between gap-3">
                <div>
                    <strong class="text-white">{{ $plan->name }}</strong>
                    @if($plan->yearly_price_usd)
                        <small class="d-block" style="color:#A1A1AA">${{ number_format($plan->monthly_price_usd, 2) }}/month · ${{ number_format($plan->yearly_price_usd, 2) }}/year</small>
                    @else
                        <small class="d-block" style="color:#A1A1AA">${{ number_format($plan->monthly_price_usd, 2) }}/month</small>
                    @endif
                </div>
                @if(($user->membership_tier ?? 'free') === $plan->slug)
                    <span class="badge rounded-pill bg-danger">Current</span>
                @else
                    @if($plan->slug !== 'free')
                        <form action="{{ route('payments.checkout', $plan) }}" method="POST" class="d-flex flex-column gap-1 align-items-end">
                            @csrf
                            <select name="billing" class="form-select form-select-sm" style="width:auto">
                                <option value="monthly">Monthly</option>
                                @if($plan->yearly_price_usd)<option value="yearly">Yearly</option>@endif
                            </select>
                            <select name="provider" class="form-select form-select-sm" style="width:auto" required>
                                <option value="bank-transfer">Bank Transfer</option>
                                <option value="paypal">PayPal</option>
                                <option value="stripe">Stripe</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-crimson px-3">Pay</button>
                        </form>
                    @endif
                @endif
            </div>
        @endforeach
    </div>
</div>

<div class="gb-card overflow-hidden mb-3">
    @if($user->isAdmin())
        <a href="{{ route('admin.dashboard') }}"
           class="d-flex align-items-center justify-content-between p-3 text-decoration-none border-bottom border-secondary border-opacity-10">
            <div class="d-flex align-items-center gap-3 text-white">
                <i class="bi bi-speedometer2" style="color: #C65D55; font-size: 18px;"></i>
                <span class="fw-semibold">Admin Control Panel</span>
            </div>
            <i class="bi bi-chevron-right" style="color: #A1A1AA;"></i>
        </a>
    @endif

    <a href="{{ route('favourites.index') }}"
       class="d-flex align-items-center justify-content-between p-3 text-decoration-none border-bottom border-secondary border-opacity-10">
        <div class="d-flex align-items-center gap-3 text-white">
            <i class="bi bi-bookmark-heart-fill" style="color: #C65D55; font-size: 18px;"></i>
            <span>Favourite Stories</span>
        </div>
        <span class="badge rounded-pill bg-secondary">{{ $favouritesCount }}</span>
    </a>

    <a href="{{ route('offline.library') }}"
       class="d-flex align-items-center justify-content-between p-3 text-decoration-none border-bottom border-secondary border-opacity-10">
        <div class="d-flex align-items-center gap-3 text-white">
            <i class="bi bi-cloud-check-fill" style="color: #e4b59e; font-size: 18px;"></i>
            <span>Offline Library</span>
        </div>
        <i class="bi bi-chevron-right" style="color: #A1A1AA;"></i>
    </a>

    <a href="{{ route('settings.index') }}"
       class="d-flex align-items-center justify-content-between p-3 text-decoration-none border-bottom border-secondary border-opacity-10">
        <div class="d-flex align-items-center gap-3 text-white">
            <i class="bi bi-gear-fill" style="color: #A1A1AA; font-size: 18px;"></i>
            <span>Edit Profile & Security</span>
        </div>
        <i class="bi bi-chevron-right" style="color: #A1A1AA;"></i>
    </a>

    <a href="{{ route('privacy') }}"
       class="d-flex align-items-center justify-content-between p-3 text-decoration-none">
        <div class="d-flex align-items-center gap-3 text-white">
            <i class="bi bi-shield-lock-fill" style="color: #A1A1AA; font-size: 18px;"></i>
            <span>Privacy Policy</span>
        </div>
        <i class="bi bi-chevron-right" style="color: #A1A1AA;"></i>
    </a>
</div>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="btn w-100 py-3 fw-semibold rounded-4"
            style="background-color: #261519; color: #e4b59e; border: 1px solid rgba(198,93,85,0.35);">
        <i class="bi bi-box-arrow-right me-2"></i>Logout
    </button>
</form>
@endsection
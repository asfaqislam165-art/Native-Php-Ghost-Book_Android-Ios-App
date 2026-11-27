@extends('layouts.admin')

@section('title', 'Monetization - GhostBook')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <h1 class="fs-4 fw-bold mb-0">Monetization</h1>
    <span class="badge rounded-pill bg-success">USD</span>
</div>

<div class="row g-2 mb-4">
    <div class="col-6"><div class="admin-card p-3"><small class="text-secondary">Total Revenue</small><h3 class="fw-bold mb-0 mt-1">${{ number_format($revenue['total'], 2) }}</h3></div></div>
    <div class="col-6"><div class="admin-card p-3"><small class="text-secondary">Subscriptions</small><h3 class="fw-bold mb-0 mt-1">${{ number_format($revenue['subscriptions'], 2) }}</h3></div></div>
    <div class="col-6"><div class="admin-card p-3"><small class="text-secondary">Story Sales</small><h3 class="fw-bold mb-0 mt-1">${{ number_format($revenue['story_sales'], 2) }}</h3></div></div>
    <div class="col-6"><div class="admin-card p-3"><small class="text-secondary">Donations</small><h3 class="fw-bold mb-0 mt-1">${{ number_format($revenue['donations'], 2) }}</h3></div></div>
    <div class="col-6"><div class="admin-card p-3"><small class="text-secondary">Sponsored Revenue</small><h3 class="fw-bold mb-0 mt-1">${{ number_format($revenue['sponsors'], 2) }}</h3></div></div>
    <div class="col-6"><div class="admin-card p-3"><small class="text-secondary">Active Subscribers</small><h3 class="fw-bold mb-0 mt-1">{{ $revenue['active_subscribers'] }}</h3></div></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-6">
        <div class="admin-card p-3">
            <h2 class="fs-6 fw-bold mb-3">Advertisement & Affiliate Tracking</h2>
            <div class="d-flex justify-content-between border-bottom border-secondary border-opacity-25 py-2"><span>Ad impressions</span><strong>{{ number_format($revenue['ad_impressions']) }}</strong></div>
            <div class="d-flex justify-content-between border-bottom border-secondary border-opacity-25 py-2"><span>Ad clicks</span><strong>{{ number_format($revenue['ad_clicks']) }}</strong></div>
            <div class="d-flex justify-content-between py-2"><span>Affiliate clicks</span><strong>{{ number_format($revenue['affiliate_clicks']) }}</strong></div>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="admin-card p-3">
            <h2 class="fs-6 fw-bold mb-3">Add Membership Plan</h2>
            <form action="{{ route('admin.monetization.plans.store') }}" method="POST">
                @csrf
                <div class="mb-2"><input type="text" name="name" class="form-control" placeholder="Plan name" required></div>
                <div class="mb-2"><input type="text" name="slug" class="form-control" placeholder="premium or ultimate" required></div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><input type="number" name="monthly_price_usd" class="form-control" step="0.01" min="0" placeholder="Monthly USD" required></div>
                    <div class="col-6"><input type="number" name="yearly_price_usd" class="form-control" step="0.01" min="0" placeholder="Yearly USD"></div>
                </div>
                <input type="hidden" name="duration_days" value="30">
                <div class="mb-2"><textarea name="benefits" class="form-control" rows="3" placeholder="Benefits — one per line"></textarea></div>
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="planActive" checked><label class="form-check-label" for="planActive">Active</label></div>
                <button type="submit" class="btn btn-crimson w-100">Add Plan</button>
            </form>
        </div>
    </div>
</div>

<div class="admin-card p-3 mb-4">
    <h2 class="fs-6 fw-bold mb-3">Membership Plans</h2>
    @forelse($plans as $plan)
        <div class="d-flex align-items-center justify-content-between gap-3 border-bottom border-secondary border-opacity-25 py-3">
            <div><strong>{{ $plan->name }}</strong><small class="d-block text-secondary">${{ number_format($plan->monthly_price_usd, 2) }}/month · {{ $plan->duration_days }} days</small></div>
            <span class="badge {{ $plan->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $plan->is_active ? 'Active' : 'Inactive' }}</span>
        </div>
    @empty
        <p class="text-secondary mb-0">No membership plans have been created yet.</p>
    @endforelse
</div>

<div class="admin-card p-3">
    <h2 class="fs-6 fw-bold mb-3">Recent Payment Transactions</h2>
    @forelse($revenue['transactions'] as $transaction)
        <div class="d-flex align-items-center justify-content-between gap-3 border-bottom border-secondary border-opacity-25 py-2">
            <div><strong class="d-block text-uppercase">{{ $transaction->provider }}</strong><small class="text-secondary">{{ $transaction->type }} · {{ $transaction->provider_transaction_id }}</small></div>
            <div class="text-end"><strong>${{ number_format($transaction->amount, 2) }}</strong><small class="d-block text-secondary">{{ $transaction->status }}</small></div>
        </div>
    @empty
        <p class="text-secondary mb-0">No payment transactions yet.</p>
    @endforelse
</div>
@endsection

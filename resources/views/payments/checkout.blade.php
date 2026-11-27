@extends('layouts.ghostbook')

@section('title', 'Checkout - GhostBook')

@section('content')
<div class="gb-card p-4 mb-3">
    <span class="badge rounded-pill mb-2 px-3 py-2" style="background:rgba(198,93,85,.25);color:#e4b59e">SECURE CHECKOUT</span>
    <h1 class="fw-bold fs-4 text-white mb-1">{{ $plan->name }} Membership</h1>
    <p style="color:#A1A1AA">{{ ucfirst($billing) }} billing in USD</p>

    <div class="d-flex align-items-center justify-content-between p-3 rounded-3 mb-3" style="background:#15151b;border:1px solid rgba(255,255,255,.08)">
        <span class="text-white">Amount due</span>
        <strong class="fs-4 text-white">${{ number_format($amount, 2) }}</strong>
    </div>

    @if($method->slug === 'bank-transfer')
        <div class="mb-3 p-3 rounded-3" style="background:#15151b">
            <h2 class="fs-6 fw-bold text-white mb-2"><i class="bi bi-bank me-2 text-danger"></i>Bank Transfer Details</h2>
            @if($method->account_name)<div class="d-flex justify-content-between py-1"><span style="color:#A1A1AA">Account name</span><strong class="text-white text-end">{{ $method->account_name }}</strong></div>@endif
            @if($method->account_number)<div class="d-flex justify-content-between py-1"><span style="color:#A1A1AA">Account number</span><strong class="text-white text-end">{{ $method->account_number }}</strong></div>@endif
            @if($method->bank_name)<div class="d-flex justify-content-between py-1"><span style="color:#A1A1AA">Bank</span><strong class="text-white text-end">{{ $method->bank_name }}</strong></div>@endif
            @if($method->routing_number)<div class="d-flex justify-content-between py-1"><span style="color:#A1A1AA">Routing / Sort code</span><strong class="text-white text-end">{{ $method->routing_number }}</strong></div>@endif
            @if($method->swift_code)<div class="d-flex justify-content-between py-1"><span style="color:#A1A1AA">SWIFT / IBAN</span><strong class="text-white text-end">{{ $method->swift_code }}</strong></div>@endif
            <div class="d-flex justify-content-between py-1"><span style="color:#A1A1AA">Reference</span><strong class="text-white">{{ $transaction->provider_transaction_id }}</strong></div>
            <small class="d-block mt-2 text-secondary">Use this reference exactly when sending your transfer.</small>
        </div>

        <form action="{{ route('payments.bank-transfer', $transaction) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3"><label class="form-label">Your Name</label><input type="text" name="sender_name" class="form-control gb-input" required></div>
            <div class="mb-3"><label class="form-label">Transfer Reference</label><input type="text" name="reference" value="{{ $transaction->provider_transaction_id }}" class="form-control gb-input" required></div>
            <div class="mb-3"><label class="form-label">Payment Proof (Optional)</label><input type="file" name="proof" accept="image/jpeg,image/png,image/webp" class="form-control gb-input"></div>
            <button type="submit" class="btn btn-crimson w-100 py-3">Submit for Verification</button>
        </form>
    @elseif($method->slug === 'paypal')
        <div class="text-center p-3 rounded-3 mb-3" style="background:#15151b">
            <i class="bi bi-paypal fs-1 text-primary"></i>
            <p class="mt-2 mb-3" style="color:#A1A1AA">Pay ${{ number_format($amount, 2) }} USD with PayPal.</p>
            @if($method->paypal_link)
                <a href="{{ $method->paypal_link }}" target="_blank" rel="noopener noreferrer" class="btn btn-crimson w-100 py-3"><i class="bi bi-paypal me-2"></i>Pay with PayPal</a>
            @elseif($method->paypal_email)
                <a href="mailto:{{ $method->paypal_email }}?subject=GhostBook {{ $plan->name }} Payment&body=Reference: {{ $transaction->provider_transaction_id }}" class="btn btn-crimson w-100 py-3">Contact PayPal: {{ $method->paypal_email }}</a>
            @else
                <div class="alert alert-warning mb-0">PayPal payment link has not been configured by the admin.</div>
            @endif
        </div>
    @else
        <div class="text-center p-4 rounded-3" style="background:#15151b">
            <i class="bi bi-credit-card-2-front fs-1 text-white"></i>
            <h2 class="fs-6 text-white mt-3">Stripe Checkout</h2>
            <p style="color:#A1A1AA">Stripe API credentials must be configured before online card payments are enabled.</p>
        </div>
    @endif
</div>
@endsection

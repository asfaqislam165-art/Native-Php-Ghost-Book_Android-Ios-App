@extends('layouts.admin')

@section('title', 'Payments - GhostBook')

@section('content')
<h1 class="fs-4 fw-bold mb-3">Payment Methods & Transactions</h1>

<div class="row g-2 mb-4">
    @foreach($methods as $method)
        <div class="col-12 col-md-4">
            <div class="admin-card p-3">
                <form action="{{ route('admin.payments.methods.update', $method) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <strong class="text-white"><i class="bi {{ $method->slug === 'stripe' ? 'bi-credit-card-2-front' : ($method->slug === 'paypal' ? 'bi-paypal' : 'bi-bank') }} me-2"></i>{{ $method->name }}</strong>
                        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" value="1" @checked($method->is_active)></div>
                    </div>
                    @if($method->slug === 'paypal')
                        <input type="email" name="paypal_email" value="{{ $method->paypal_email }}" class="form-control mb-2" placeholder="PayPal email">
                        <input type="url" name="paypal_link" value="{{ $method->paypal_link }}" class="form-control mb-2" placeholder="PayPal payment link">
                    @elseif($method->slug === 'bank-transfer')
                        <input type="text" name="account_name" value="{{ $method->account_name }}" class="form-control mb-2" placeholder="Account name">
                        <input type="text" name="account_number" value="{{ $method->account_number }}" class="form-control mb-2" placeholder="Account number / IBAN">
                        <input type="text" name="bank_name" value="{{ $method->bank_name }}" class="form-control mb-2" placeholder="Bank name">
                        <input type="text" name="routing_number" value="{{ $method->routing_number }}" class="form-control mb-2" placeholder="Routing / sort code">
                        <input type="text" name="swift_code" value="{{ $method->swift_code }}" class="form-control mb-2" placeholder="SWIFT / BIC">
                    @else
                        <div class="alert alert-secondary py-2 mb-2">Configure Stripe API keys on the server before activation.</div>
                    @endif
                    <textarea name="instructions" class="form-control mb-2" rows="2" placeholder="Payment instructions">{{ $method->instructions }}</textarea>
                    <button type="submit" class="btn btn-sm btn-crimson w-100">Save {{ $method->name }}</button>
                </form>
            </div>
        </div>
    @endforeach
</div>

<div class="admin-card p-3">
    <h2 class="fs-6 fw-bold mb-3">Transactions</h2>
    @forelse($transactions as $payment)
        <div class="d-flex align-items-center justify-content-between gap-3 border-bottom border-secondary border-opacity-25 py-3">
            <div>
                <strong class="text-white text-uppercase d-block">{{ $payment->provider }}</strong>
                <small class="text-secondary">{{ $payment->user?->name }} · {{ $payment->provider_transaction_id }}</small>
            </div>
            <div class="text-end">
                <strong>${{ number_format($payment->amount, 2) }}</strong>
                <small class="d-block text-secondary">{{ $payment->status }}</small>
                @if($payment->status === 'awaiting_verification')
                    <a href="{{ route('admin.payments.verify', $payment) }}" class="btn btn-sm btn-crimson mt-2">Verify</a>
                @endif
            </div>
        </div>
    @empty
        <p class="text-secondary mb-0">No payments yet.</p>
    @endforelse
    <div class="mt-3">{{ $transactions->links('pagination::bootstrap-5') }}</div>
</div>
@endsection

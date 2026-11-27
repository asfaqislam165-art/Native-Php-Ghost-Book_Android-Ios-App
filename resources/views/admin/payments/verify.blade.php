@extends('layouts.admin')

@section('title', 'Verify Payment - GhostBook')

@section('content')
<h1 class="fs-4 fw-bold mb-3">Verify Bank Payment</h1>
<div class="admin-card p-4">
    <div class="d-flex justify-content-between mb-3"><span class="text-secondary">Reference</span><strong>{{ $payment->provider_transaction_id }}</strong></div>
    <div class="d-flex justify-content-between mb-3"><span class="text-secondary">Customer</span><strong>{{ $payment->user?->name }}</strong></div>
    <div class="d-flex justify-content-between mb-3"><span class="text-secondary">Amount</span><strong>${{ number_format($payment->amount, 2) }} USD</strong></div>
    @if(isset($payment->metadata['sender_name']))<div class="d-flex justify-content-between mb-3"><span class="text-secondary">Sender</span><strong>{{ $payment->metadata['sender_name'] }}</strong></div>@endif
    @if(!empty($payment->metadata['proof_path']))
        <img src="{{ asset('storage/' . $payment->metadata['proof_path']) }}" alt="Payment proof" class="w-100 rounded-3 mb-3" style="max-height:320px;object-fit:contain;background:#111116">
    @endif
    <form action="{{ route('admin.payments.approve', $payment) }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-crimson w-100 py-3"><i class="bi bi-check-circle me-2"></i>Approve and Activate Membership</button>
    </form>
</div>
@endsection

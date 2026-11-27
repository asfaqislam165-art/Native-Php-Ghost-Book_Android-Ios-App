@extends('layouts.ghostbook')

@section('title', 'Premium Story - GhostBook')

@section('content')
<div class="gb-card p-4 text-center mt-4">
    <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
         style="width:72px;height:72px;background:rgba(198,93,85,.18);color:#e4b59e">
        <i class="bi bi-lock-fill fs-3"></i>
    </div>
    <span class="badge rounded-pill mb-2 px-3 py-2" style="background:rgba(198,93,85,.25);color:#e4b59e">PREMIUM STORY</span>
    <h1 class="fw-bold fs-4 text-white mb-2">{{ $story->title }}</h1>
    <p class="mb-4" style="color:#A1A1AA">Unlock this horror story with a Premium or Ultimate membership.</p>
    @guest
        <a href="{{ route('login') }}" class="btn btn-crimson w-100 py-3">Sign in to unlock</a>
    @else
        <a href="{{ route('account.index') }}" class="btn btn-crimson w-100 py-3">View membership</a>
    @endguest
    @if($story->price_usd)
        <small class="d-block mt-3 text-secondary">Available individually for ${{ number_format($story->price_usd, 2) }} USD</small>
        <form action="{{ route('payments.checkout.story', $story) }}" method="POST" class="mt-3 d-flex flex-column gap-2">
            @csrf
            <select name="provider" class="form-select" required>
                <option value="bank-transfer">Bank Transfer — ${{ number_format($story->price_usd, 2) }} USD</option>
                <option value="paypal">PayPal — ${{ number_format($story->price_usd, 2) }} USD</option>
                <option value="stripe">Stripe — ${{ number_format($story->price_usd, 2) }} USD</option>
            </select>
            <button type="submit" class="btn btn-crimson w-100 py-3">Buy this story</button>
        </form>
    @endif
</div>
@endsection

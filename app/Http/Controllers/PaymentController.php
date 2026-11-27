<?php

namespace App\Http\Controllers;

use App\Models\MembershipPlan;
use App\Models\PaymentMethod;
use App\Models\PaymentTransaction;
use App\Models\Story;
use App\Models\StoryPurchase;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function checkout(Request $request, MembershipPlan $plan)
    {
        $validated = $request->validate([
            'provider' => ['required', 'in:stripe,paypal,bank-transfer'],
            'billing' => ['required', 'in:monthly,yearly'],
        ]);

        $method = PaymentMethod::where('slug', $validated['provider'])->where('is_active', true)->firstOrFail();
        $amount = $validated['billing'] === 'yearly'
            ? ($plan->yearly_price_usd ?? $plan->monthly_price_usd * 12)
            : $plan->monthly_price_usd;

        $reference = 'GB-'.Str::upper(Str::random(10));

        $transaction = PaymentTransaction::create([
            'user_id' => $request->user()->id,
            'provider' => $method->slug,
            'provider_transaction_id' => $reference,
            'type' => 'subscription',
            'currency' => 'USD',
            'amount' => $amount,
            'status' => $method->slug === 'stripe' ? 'pending' : 'pending',
            'metadata' => ['plan_id' => $plan->id, 'billing' => $validated['billing']],
        ]);

        $billing = $validated['billing'];

        return view('payments.checkout', compact('plan', 'method', 'amount', 'billing', 'transaction'));
    }

    public function checkoutStory(Request $request, Story $story)
    {
        abort_unless($story->is_premium, 404);

        $validated = $request->validate([
            'provider' => ['required', 'in:stripe,paypal,bank-transfer'],
        ]);

        $method = PaymentMethod::where('slug', $validated['provider'])->where('is_active', true)->firstOrFail();
        $amount = $story->price_usd ?? 0;

        if ($amount <= 0) {
            return back()->with('error', 'This story does not have an individual purchase price.');
        }

        $reference = 'GB-'.Str::upper(Str::random(10));
        $transaction = PaymentTransaction::create([
            'user_id' => $request->user()->id,
            'provider' => $method->slug,
            'provider_transaction_id' => $reference,
            'type' => 'story_purchase',
            'currency' => 'USD',
            'amount' => $amount,
            'status' => 'pending',
            'metadata' => ['story_id' => $story->id],
        ]);

        $plan = (object) ['name' => $story->title, 'id' => $story->id];
        $billing = 'one-time';

        return view('payments.checkout', compact('plan', 'method', 'amount', 'billing', 'transaction'));
    }

    public function bankTransfer(Request $request, PaymentTransaction $transaction)
    {
        abort_unless($transaction->user_id === $request->user()->id, 403);
        abort_unless($transaction->provider === 'bank-transfer', 404);

        $validated = $request->validate([
            'sender_name' => ['required', 'string', 'max:255'],
            'reference' => ['required', 'string', 'max:255'],
            'proof' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $proofPath = null;
        if ($request->hasFile('proof')) {
            $proofPath = $request->file('proof')->store('payment-proofs', 'public');
        }

        $transaction->update([
            'status' => 'awaiting_verification',
            'metadata' => array_merge($transaction->metadata ?? [], [
                'sender_name' => $validated['sender_name'],
                'sender_reference' => $validated['reference'],
                'proof_path' => $proofPath,
            ]),
        ]);

        return redirect()->route('account.index')->with('success', 'Bank transfer submitted for verification.');
    }

    public function approve(Request $request, PaymentTransaction $transaction)
    {
        abort_unless($request->user()->isAdmin(), 403);
        abort_unless($transaction->status === 'awaiting_verification', 404);

        $transaction->update(['status' => 'completed']);

        $metadata = $transaction->metadata ?? [];
        $plan = MembershipPlan::find($metadata['plan_id'] ?? null);

        if ($transaction->type === 'story_purchase' && isset($metadata['story_id'])) {
            StoryPurchase::create([
                'user_id' => $transaction->user_id,
                'story_id' => $metadata['story_id'],
                'payment_transaction_id' => $transaction->id,
            ]);
        }

        if ($plan) {
            $days = ($metadata['billing'] ?? 'monthly') === 'yearly' ? 365 : $plan->duration_days;
            Subscription::create([
                'user_id' => $transaction->user_id,
                'membership_plan_id' => $plan->id,
                'provider' => $transaction->provider,
                'provider_subscription_id' => $transaction->provider_transaction_id,
                'status' => 'active',
                'starts_at' => now(),
                'ends_at' => now()->addDays($days),
            ]);

            $transaction->user->update([
                'membership_tier' => $plan->slug,
                'membership_expires_at' => now()->addDays($days),
            ]);
        }

        return back()->with('success', 'Payment verified and membership activated.');
    }

    public function index()
    {
        $transactions = PaymentTransaction::with('user')->latest()->paginate(20);
        $methods = PaymentMethod::orderBy('name')->get();

        return view('admin.payments.index', compact('transactions', 'methods'));
    }

    public function verify(PaymentTransaction $payment)
    {
        abort_unless($payment->status === 'awaiting_verification', 404);

        return view('admin.payments.verify', compact('payment'));
    }

    public function updateMethod(Request $request, PaymentMethod $method)
    {
        abort_unless($request->user()->isAdmin(), 403);

        $validated = $request->validate([
            'instructions' => ['nullable', 'string', 'max:2000'],
            'account_name' => ['nullable', 'string', 'max:255'],
            'account_number' => ['nullable', 'string', 'max:255'],
            'bank_name' => ['nullable', 'string', 'max:255'],
            'routing_number' => ['nullable', 'string', 'max:255'],
            'swift_code' => ['nullable', 'string', 'max:255'],
            'paypal_email' => ['nullable', 'email', 'max:255'],
            'paypal_link' => ['nullable', 'url', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $method->update(array_merge($validated, ['is_active' => $request->boolean('is_active')]));

        return back()->with('success', $method->name.' payment settings updated.');
    }
}

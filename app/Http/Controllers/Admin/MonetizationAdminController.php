<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdEvent;
use App\Models\AffiliateProduct;
use App\Models\Donation;
use App\Models\MembershipPlan;
use App\Models\PaymentTransaction;
use App\Models\SponsoredCampaign;
use App\Models\Subscription;
use Illuminate\Http\Request;

class MonetizationAdminController extends Controller
{
    public function index()
    {
        $plans = MembershipPlan::latest()->get();

        $revenue = [
            'total' => PaymentTransaction::where('status', 'completed')->sum('amount')
                + Donation::where('status', 'completed')->sum('amount')
                + SponsoredCampaign::sum('campaign_revenue'),
            'subscriptions' => PaymentTransaction::where('status', 'completed')->where('type', 'subscription')->sum('amount'),
            'story_sales' => PaymentTransaction::where('status', 'completed')->where('type', 'story_purchase')->sum('amount'),
            'donations' => Donation::where('status', 'completed')->sum('amount'),
            'sponsors' => SponsoredCampaign::sum('campaign_revenue'),
            'ad_impressions' => AdEvent::where('event_type', 'impression')->count(),
            'ad_clicks' => AdEvent::where('event_type', 'click')->count(),
            'affiliate_clicks' => AffiliateProduct::sum('click_count'),
            'active_subscribers' => Subscription::where('status', 'active')->where(function ($query) {
                $query->whereNull('ends_at')->orWhere('ends_at', '>', now());
            })->count(),
            'transactions' => PaymentTransaction::latest()->limit(20)->get(),
        ];

        return view('admin.monetization.index', compact('plans', 'revenue'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:membership_plans,slug'],
            'monthly_price_usd' => ['required', 'numeric', 'min:0'],
            'yearly_price_usd' => ['nullable', 'numeric', 'min:0'],
            'duration_days' => ['required', 'integer', 'min:1'],
            'benefits' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        MembershipPlan::create([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'monthly_price_usd' => $validated['monthly_price_usd'],
            'yearly_price_usd' => $validated['yearly_price_usd'] ?? null,
            'duration_days' => $validated['duration_days'],
            'benefits' => $validated['benefits'] ? array_filter(array_map('trim', preg_split('/\R/', $validated['benefits']))) : [],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Membership plan created.');
    }
}

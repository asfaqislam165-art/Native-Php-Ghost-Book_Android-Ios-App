<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdEvent;
use App\Models\Advertisement;
use App\Models\Category;
use App\Models\Donation;
use App\Models\Favourite;
use App\Models\MembershipPlan;
use App\Models\PaymentTransaction;
use App\Models\SponsoredCampaign;
use App\Models\Story;
use App\Models\Subscription;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $specialCat = Category::where('slug', 'special-ghost-stories')->first();
        $simpleCat = Category::where('slug', 'simple-ghost-stories')->first();

        $stats = [
            'total_users' => User::count(),
            'total_stories' => Story::count(),
            'special_stories' => $specialCat ? Story::where('category_id', $specialCat->id)->count() : 0,
            'simple_stories' => $simpleCat ? Story::where('category_id', $simpleCat->id)->count() : 0,
            'total_favourites' => Favourite::count(),
            'active_ads' => Advertisement::where('is_active', true)->count(),
            'membership_plans' => MembershipPlan::where('is_active', true)->count(),
            'active_subscribers' => Subscription::where('status', 'active')->count(),
            'payment_revenue' => PaymentTransaction::where('status', 'completed')->sum('amount'),
            'donations' => Donation::where('status', 'completed')->sum('amount'),
            'sponsor_revenue' => SponsoredCampaign::sum('campaign_revenue'),
            'ad_impressions' => AdEvent::where('event_type', 'impression')->count(),
            'ad_clicks' => AdEvent::where('event_type', 'click')->count(),
        ];

        $recentStories = Story::with('category')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentStories'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\AdEvent;
use App\Models\Advertisement;
use App\Models\Category;
use App\Models\MembershipPlan;

class HomeController extends Controller
{
    public function index()
    {
        $specialCategory = Category::firstOrCreate(
            ['slug' => 'special-ghost-stories'],
            [
                'name' => 'Special Ghost Stories',
                'description' => 'Curated long-form paranormal encounters, haunted mansions, and psychological dread.',
            ]
        );

        $simpleCategory = Category::firstOrCreate(
            ['slug' => 'simple-ghost-stories'],
            [
                'name' => 'Simple Ghost Stories',
                'description' => 'Short, chilling midnight tales and sudden spectral whispers.',
            ]
        );

        $activeAd = Advertisement::where('is_active', true)->latest()->first();

        if ($activeAd) {
            AdEvent::create([
                'advertisement_id' => $activeAd->id,
                'user_id' => auth()->id(),
                'event_type' => 'impression',
                'placement' => 'home',
                'ip_hash' => hash('sha256', request()->ip()),
                'user_agent' => request()->userAgent(),
            ]);
        }

        $membershipPlans = MembershipPlan::where('is_active', true)
            ->whereIn('slug', ['premium', 'ultimate'])
            ->orderBy('monthly_price_usd')
            ->get();

        return view('home', compact('specialCategory', 'simpleCategory', 'activeAd', 'membershipPlans'));
    }

    public function privacy()
    {
        return view('privacy');
    }

    public function offlineLibrary()
    {
        return view('offline-library');
    }

    public function trackAdClick(Advertisement $advertisement)
    {
        AdEvent::create([
            'advertisement_id' => $advertisement->id,
            'user_id' => auth()->id(),
            'event_type' => 'click',
            'placement' => 'home',
            'ip_hash' => hash('sha256', request()->ip()),
            'user_agent' => request()->userAgent(),
        ]);

        return redirect()->away($advertisement->destination_url);
    }
}

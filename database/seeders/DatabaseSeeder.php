<?php

namespace Database\Seeders;

use App\Models\MembershipPlan;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::updateOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User']
        );

        MembershipPlan::updateOrCreate(
            ['slug' => 'free'],
            ['name' => 'Free', 'monthly_price_usd' => 0, 'yearly_price_usd' => 0, 'duration_days' => 36500, 'benefits' => ['Free story access', 'Advertisements'], 'is_active' => true]
        );

        MembershipPlan::updateOrCreate(
            ['slug' => 'premium'],
            ['name' => 'Premium', 'monthly_price_usd' => 4.99, 'yearly_price_usd' => 49.99, 'duration_days' => 30, 'benefits' => ['Ad-free reading', 'Premium stories'], 'is_active' => true]
        );

        MembershipPlan::updateOrCreate(
            ['slug' => 'ultimate'],
            ['name' => 'Ultimate', 'monthly_price_usd' => 8.99, 'yearly_price_usd' => 89.99, 'duration_days' => 30, 'benefits' => ['Premium stories', 'Exclusive audio', 'Exclusive content'], 'is_active' => true]
        );

        PaymentMethod::updateOrCreate(
            ['slug' => 'stripe'],
            ['name' => 'Stripe', 'instructions' => 'Secure card checkout powered by Stripe.', 'is_active' => false]
        );

        PaymentMethod::updateOrCreate(
            ['slug' => 'paypal'],
            ['name' => 'PayPal', 'instructions' => 'Pay securely with PayPal.', 'is_active' => true]
        );

        PaymentMethod::updateOrCreate(
            ['slug' => 'bank-transfer'],
            ['name' => 'Bank Transfer', 'instructions' => 'Transfer USD and send your reference to the admin for verification.', 'is_active' => true]
        );
    }
}

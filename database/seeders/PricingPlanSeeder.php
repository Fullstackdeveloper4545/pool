<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PricingPlan;

class PricingPlanSeeder extends Seeder
{
    public function run(): void
    {
        PricingPlan::create([
            'name' => 'Free',
            'price' => 0,
            'billing' => 'forever',
            'features' => [
                '3 pool designs per month',
                'Basic 3D visualization',
                'Watermarked AI renders',
                'Community templates',
            ],
        ]);

        PricingPlan::create([
            'name' => 'Pro',
            'price' => 29,
            'billing' => 'month',
            'tag' => 'most_popular',
            'features' => [
                'Unlimited pool designs',
                'HD 3D visualization',
                'Unwatermarked AI renders',
                'Premium templates',
                'Priority rendering',
            ],
        ]);

        PricingPlan::create([
            'name' => 'Business',
            'price' => 99,
            'billing' => 'month',
            'features' => [
                'Everything in Pro',
                'Commercial rights',
                'Team collaboration',
                'API access',
                'Dedicated support',
            ],
        ]);
    }
}

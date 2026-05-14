<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SubscriptionPlan;

class SubscriptionPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans = [
            [
                'name' => '12 Sessions / Month',
                'price' => 800.00,
                'duration' => 'monthly',
                'sessions' => 12,
                'description' => 'Perfect for regular gym-goers who want to maintain their fitness routine with 12 sessions per month.',
                'is_active' => true,
            ],
            [
                'name' => 'Monthly Unlimited',
                'price' => 1100.00,
                'duration' => 'monthly',
                'sessions' => null, // unlimited
                'description' => 'Unlimited access to all gym facilities and classes for the entire month.',
                'is_active' => true,
            ],
            [
                'name' => 'Yearly',
                'price' => 12000.00,
                'duration' => 'yearly',
                'sessions' => null, // unlimited
                'description' => 'Best value! Unlimited access for a full year with significant savings.',
                'is_active' => true,
            ],
            [
                'name' => 'Personal Training Package',
                'price' => 2000.00,
                'duration' => 'monthly',
                'sessions' => 8,
                'description' => '8 personal training sessions per month with our certified trainers.',
                'is_active' => true,
            ],
            [
                'name' => 'Weekend Warrior',
                'price' => 400.00,
                'duration' => 'monthly',
                'sessions' => 8, // 2 sessions per weekend
                'description' => 'Perfect for busy professionals. 8 weekend sessions per month.',
                'is_active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::firstOrCreate([
                'name' => $plan['name']
            ], $plan);
        }
    }
}

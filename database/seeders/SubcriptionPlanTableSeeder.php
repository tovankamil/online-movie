<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SubscriptionPlans;

class SubcriptionPlanTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        $subscriptionsPlans = [
            [
            'name'=>'basic',
            'price'=>20000,
            'active_period_in_months'=>3,
            'feature' => json_encode(['feature1','feature2'])
            ],
             [
            'name'=>'basic',
            'price'=>20000,
            'active_period_in_months'=>3,
            'feature' => json_encode(['feature1','feature2'])
            ],
        ];
        SubscriptionPlans::insert($subscriptionsPlans);

    }
}

<?php
namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run()
    {
        Plan::insert([
            [
                'name' => 'Free',
                'price' => 0,
                'staff_limit' => 2,
                'client_limit' => 10,
                'is_active' => true,
            ],
            [
                'name' => 'Pro',
                'price' => 999,
                'staff_limit' => 10,
                'client_limit' => 100,
                'is_active' => true,
            ],
        ]);
    }
}

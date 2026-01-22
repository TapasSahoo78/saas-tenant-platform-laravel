<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\TenantUser;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Subscription;
use Carbon\Carbon;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $org = Organization::create([
            'name' => 'Acme Corp',
            'subdomain' => 'acme',
            'is_active' => true,
        ]);

        Subscription::create([
            'organization_id' => $org->id,
            'plan_id' => 1,
            'starts_at' => Carbon::now(),
            'ends_at' => Carbon::now()->addDays(14),
            'is_active' => true,
        ]);

        TenantUser::create([
            'tenant_id' => $org->id,
            'name' => 'Org Owner',
            'email' => 'owner@acme.com',
            'password' => Hash::make('password'),
        ]);
    }
}

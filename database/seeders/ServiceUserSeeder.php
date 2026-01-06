<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;  // This is the correct import

class ServiceUserSeeder extends Seeder
{
    public function run()
    {
        // 1. Create or find a responsable user
        $responsable = User::firstOrCreate(
            ['email' => 'responsable@example.com'],
            [
                'name' => 'Admin Responsable',
                'type' => 'responsable',
                'service' => 'AA',
                'password' => bcrypt('password'),
                // Add other required fields
            ]
        );

        // 2. Ensure services exist
        DB::table('services')->insertOrIgnore([
            ['nomService' => 'AA'],
            ['nomService' => 'Comptabilité'],
        ]);

        // 3. Get service IDs
        $serviceIds = DB::table('services')
            ->whereIn('nomService', ['AA', 'Comptabilité'])
            ->pluck('id')
            ->toArray();

        // 4. Attach services to responsable
        $responsable->services()->sync($serviceIds);

        $this->command->info("Success! Responsable now has access to AA and Comptabilité.");
    }
}
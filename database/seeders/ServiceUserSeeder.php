<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
class ServiceUserSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ManagementDemoSeeder::class);
    }
}

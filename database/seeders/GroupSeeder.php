<?php

namespace Database\Seeders;

use App\Models\Group;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Group::query()->firstOrCreate(['slug' => Group::USER], ['name' => 'Utilisateur']);
        Group::query()->firstOrCreate(['slug' => Group::ADMIN], ['name' => 'Admin']);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ── Administrator ─────────────────────────────────────────────
        $adminRole = Role::where('name', 'Administrator')->first();

        User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'role_id'  => $adminRole?->id ?? 1,
                'name'     => 'Administrator',
                'password' => Hash::make('password'),
            ]
        );

        // ── Default User (for the user dashboard) ─────────────────────
        $userRole = Role::where('name', 'User')->first();

        User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'role_id'  => $userRole?->id ?? 2,
                'name'     => 'Demo User',
                'password' => Hash::make('password'),
            ]
        );
    }
}

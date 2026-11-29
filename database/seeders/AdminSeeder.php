<?php

namespace Database\Seeders;

use App\Laravel\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Idempotent: safe to run multiple times without creating duplicate accounts.
     */
    public function run(): void
    {
        Admin::firstOrCreate(
            ['email' => 'admin@articleweb.com'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('Admin123!'),
            ]
        );
    }
}

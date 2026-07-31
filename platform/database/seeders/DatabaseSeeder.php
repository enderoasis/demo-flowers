<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        User::query()->updateOrCreate(
            ['email' => env('INTERNAL_ADMIN_EMAIL', 'admin@demo-flowers.local')],
            [
                'name' => env('INTERNAL_ADMIN_NAME', 'Mission Control Admin'),
                'password' => env('INTERNAL_ADMIN_PASSWORD', 'password'),
                'role' => 'internal_admin',
                'tenant_id' => null,
            ]
        );
    }
}

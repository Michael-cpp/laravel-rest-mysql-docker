<?php

namespace Database\Seeders;

use App\Models\Goods;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with local development data.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'test@test.com'],
            ['name' => 'Test User', 'password' => 'admin'],
        );

        Goods::factory(50)->create();
    }
}

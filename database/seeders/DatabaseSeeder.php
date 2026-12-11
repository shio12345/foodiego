<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Seed demo data only on a fresh database so redeploys don't
        // overwrite production data or fail on unique constraints.
        if (User::query()->exists()) {
            return;
        }

        $this->call([
            UserSeeder::class,
            MenuSeeder::class,
        ]);
    }
}

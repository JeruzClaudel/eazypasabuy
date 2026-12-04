<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Clean slate: wipe all domain data, then seed the admin account.
     *
     * Run with:  php artisan db:seed
     * Or fresh:  php artisan migrate:fresh --seed
     */
    public function run(): void
    {
        $this->call([
            CleanSlateSeeder::class,
            AdminSeeder::class,
        ]);
    }
}

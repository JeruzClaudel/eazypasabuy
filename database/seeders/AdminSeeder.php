<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Ensures the administrator account exists.
 * Idempotent — safe to run multiple times.
 *
 * Default credentials (change immediately after first login):
 *   Username : admin
 *   Password : admin12345
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (! User::where('role', 'admin')->exists()) {
            User::create([
                'username'      => 'admin',
                'facebook_name' => 'Pasabuy Administrator',
                'password'      => 'admin12345',
                'role'          => 'admin',
            ]);

            $this->command->info('Admin account created: username=admin / password=admin12345');
            $this->command->warn('Change this password immediately after your first login!');
        } else {
            $this->command->info('Admin account already exists — skipped.');
        }
    }
}

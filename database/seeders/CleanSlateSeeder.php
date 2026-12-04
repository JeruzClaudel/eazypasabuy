<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Wipes all domain tables in FK-safe order.
 * Safe to run on a live database — it will not error if tables are empty.
 */
class CleanSlateSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        DB::table('purchase_transactions')->truncate();
        DB::table('cart_items')->truncate();
        DB::table('carts')->truncate();
        DB::table('products')->truncate();
        DB::table('pasabuy_sessions')->truncate();

        // Remove all customers; keep admin accounts
        DB::table('users')->where('role', 'customer')->delete();

        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $this->command->info('All domain data wiped. Only admin accounts remain.');
    }
}

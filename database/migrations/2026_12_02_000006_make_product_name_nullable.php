<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('product_name', 255)->nullable()->change();
        });
    }

    public function down(): void
    {
        // Restore NOT NULL, filling any NULL names first
        \Illuminate\Support\Facades\DB::table('products')
            ->whereNull('product_name')
            ->update(['product_name' => 'Unnamed Product']);

        Schema::table('products', function (Blueprint $table) {
            $table->string('product_name', 255)->nullable(false)->change();
        });
    }
};

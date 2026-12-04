<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasabuy_session_id')->constrained('pasabuy_sessions');
            $table->string('product_name');
            $table->text('description')->nullable();
            $table->string('image')->nullable(); // path relative to storage
            $table->decimal('original_price', 10, 2); // admin-only
            $table->decimal('pasabuy_price', 10, 2);
            $table->unsignedInteger('available_quantity')->nullable(); // null = no stock limit
            $table->string('status', 20)->default('available'); // available|sold_out
            // Price snapshots: frozen when the session is closed/archived
            $table->decimal('original_price_snapshot', 10, 2)->nullable();
            $table->decimal('pasabuy_price_snapshot', 10, 2)->nullable();
            $table->timestamp('snapshot_at')->nullable();
            $table->timestamps();

            $table->index('pasabuy_session_id');
            $table->index('product_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

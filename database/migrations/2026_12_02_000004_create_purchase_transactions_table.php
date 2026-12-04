<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasabuy_session_id')->constrained('pasabuy_sessions');
            $table->foreignId('product_id')->constrained('products');
            $table->unsignedInteger('quantity_purchased');
            $table->decimal('original_unit_cost', 10, 2); // cost at time of purchase
            $table->decimal('total_purchase_cost', 10, 2);
            $table->text('remarks')->nullable();
            $table->foreignId('recorded_by')->constrained('users');
            $table->dateTime('purchased_at');
            $table->timestamps();

            $table->index(['pasabuy_session_id', 'product_id']);
            $table->index('purchased_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_transactions');
    }
};

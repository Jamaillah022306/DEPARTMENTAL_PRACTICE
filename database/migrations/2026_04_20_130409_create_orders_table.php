<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rice_item_id')->constrained('rice_items')->onDelete('cascade');
            $table->decimal('quantity_kg', 10, 2);          // Quantity in kilograms
            $table->decimal('price_per_kg', 10, 2);         // Snapshot of price at time of order
            $table->decimal('total_amount', 10, 2);         // quantity × price
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rice_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');                         // e.g. Jasmine, Brown, Dinorado
            $table->decimal('price_per_kg', 10, 2);         // Price per kilogram
            $table->decimal('stock_quantity', 10, 2);       // Stock in kg
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rice_items');
    }
};

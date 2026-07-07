<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
             $table->id();
             $table->foreignId('cart_id')->constrained()->cascadeOnDelete();
             $table->foreignId('product_id')->constrained()->cascadeOnDele();
             $table->unsignedInteger('quantity')->default(1);
             $table->decimal('price', 10, 2);
             $table->decimal('discount', 5, 2)->default(0);
             $table->decimal('total', 10, 2);
             $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
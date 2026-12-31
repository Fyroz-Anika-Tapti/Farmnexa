<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wishlist_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('product_id', 191);
            $table->string('name', 150);
            $table->string('category', 100)->nullable();
            $table->decimal('price', 14, 2)->default(0);
            $table->decimal('stock', 14, 3)->default(0);
            $table->string('unit', 30)->nullable();
            $table->string('image', 255)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlist_items');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('poultry_prices', function (Blueprint $table) {
            $table->id();
            $table->string('bird_type', 60);
            $table->date('price_date');
            $table->decimal('price_per_kg', 14, 2)->default(0);
            $table->decimal('price_per_piece', 14, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['bird_type', 'price_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poultry_prices');
    }
};
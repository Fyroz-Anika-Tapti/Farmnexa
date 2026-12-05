<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('egg_prices', function (Blueprint $table) {
            $table->id();
            $table->string('egg_type', 60);
            $table->date('price_date');
            $table->decimal('rate_per_tray', 14, 2)->default(0);
            $table->decimal('rate_per_dozen', 14, 2)->default(0);
            $table->decimal('rate_per_piece', 14, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['egg_type', 'price_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('egg_prices');
    }
};
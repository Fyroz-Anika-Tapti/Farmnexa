<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shed_lease_animals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agreement_id')->constrained('shed_lease_agreements')->onDelete('cascade');
            $table->string('animal_code', 60);
            $table->string('animal_type', 50)->default('cattle');
            $table->decimal('estimated_value', 14, 2)->default(0);
            $table->decimal('sale_price', 14, 2)->nullable();
            $table->date('sale_date')->nullable();
            $table->string('status', 30)->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shed_lease_animals');
    }
};
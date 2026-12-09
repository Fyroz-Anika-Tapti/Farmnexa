<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shed_lease_agreements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained('farms')->onDelete('cascade');
            $table->string('owner_name', 150);
            $table->string('owner_phone', 30)->nullable();
            $table->text('owner_address')->nullable();
            $table->date('agreement_date');
            $table->decimal('percentage_rate', 5, 2)->default(20);
            $table->decimal('provisional_fixed_cost', 14, 2)->default(0);
            $table->integer('total_animals')->default(0);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('status', 30)->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shed_lease_agreements');
    }
};
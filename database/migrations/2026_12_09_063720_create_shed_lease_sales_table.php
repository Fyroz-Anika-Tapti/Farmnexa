<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shed_lease_sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agreement_id')->constrained('shed_lease_agreements')->onDelete('cascade');
            $table->foreignId('lease_animal_id')->constrained('shed_lease_animals')->onDelete('cascade');
            $table->date('sale_date');
            $table->decimal('sale_amount', 14, 2);
            $table->decimal('percentage_rate', 5, 2);
            $table->decimal('actual_expense', 14, 2)->default(0);
            $table->decimal('profit_share', 14, 2)->default(0);
            $table->decimal('fixed_cost_paid', 14, 2)->default(0);
            $table->decimal('owner_share', 14, 2)->default(0);
            $table->decimal('paid_to_owner', 14, 2)->default(0);
            $table->string('status', 30)->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shed_lease_sales');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shed_lease_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lease_animal_id')->constrained('shed_lease_animals')->onDelete('cascade');
            $table->date('expense_date');
            $table->string('expense_type', 50);
            $table->decimal('amount', 14, 2);
            $table->text('description')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shed_lease_expenses');
    }
};
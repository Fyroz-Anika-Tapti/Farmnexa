<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cost_centre_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cost_centre_id')->constrained('cost_centres')->onDelete('cascade');
            $table->foreignId('farm_id')->nullable()->constrained('farms')->onDelete('set null');
            $table->date('expense_date');
            $table->string('expense_type', 50);
            $table->decimal('amount', 14, 2);
            $table->text('description')->nullable();
            $table->string('reference_no', 100)->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cost_centre_expenses');
    }
};
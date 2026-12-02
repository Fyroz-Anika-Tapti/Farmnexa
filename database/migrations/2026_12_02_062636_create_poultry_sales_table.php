<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('poultry_sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('poultry_batches')->onDelete('restrict');
            $table->foreignId('farm_id')->nullable()->constrained('farms')->onDelete('set null');
            $table->foreignId('cost_centre_id')->nullable()->constrained('cost_centres')->onDelete('set null');
            $table->string('sale_number', 50)->unique();
            $table->date('sale_date');
            $table->string('sale_type', 20)->default('kg'); // kg or piece
            $table->decimal('quantity', 12, 3);
            $table->decimal('unit_price', 14, 2);
            $table->decimal('total_amount', 14, 2);
            $table->decimal('paid_amount', 14, 2)->default(0);
            $table->decimal('due_amount', 14, 2)->default(0);
            $table->string('customer_name', 150)->nullable();
            $table->string('customer_phone', 30)->nullable();
            $table->string('status', 30)->default('paid');
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poultry_sales');
    }
};
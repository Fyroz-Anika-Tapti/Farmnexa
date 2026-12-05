<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('egg_sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->nullable()->constrained('poultry_batches')->onDelete('set null');
            $table->foreignId('farm_id')->nullable()->constrained('farms')->onDelete('set null');
            $table->foreignId('cost_centre_id')->nullable()->constrained('cost_centres')->onDelete('set null');
            $table->string('sale_number', 50)->unique();
            $table->string('egg_type', 60);
            $table->date('sale_date');
            $table->string('sale_unit', 20)->default('tray'); // tray, dozen, piece
            $table->decimal('quantity', 12, 2);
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
        Schema::dropIfExists('egg_sales');
    }
};
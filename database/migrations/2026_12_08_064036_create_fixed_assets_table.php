<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fixed_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained('farms')->onDelete('cascade');
            $table->foreignId('cost_centre_id')->nullable()->constrained('cost_centres')->onDelete('set null');
            $table->string('asset_code', 50)->unique();
            $table->string('asset_name', 150);
            $table->string('asset_type', 50); // Land, Building, Vehicle, Equipment, Furniture
            $table->date('purchase_date');
            $table->decimal('purchase_cost', 14, 2);
            $table->decimal('salvage_value', 14, 2)->default(0);
            $table->integer('useful_life_years')->default(10);
            $table->decimal('depreciation_rate', 5, 2)->default(10);
            $table->decimal('current_value', 14, 2);
            $table->text('description')->nullable();
            $table->string('status', 30)->default('active'); // active, disposed, sold
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fixed_assets');
    }
};
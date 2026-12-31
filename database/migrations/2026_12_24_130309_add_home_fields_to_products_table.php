<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('image_url')->nullable()->after('description');
            $table->string('home_badge', 50)->nullable()->after('image_url');
            $table->string('home_type', 50)->default('All Products')->after('home_badge');
            $table->boolean('is_featured')->default(false)->after('home_type');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['image_url', 'home_badge', 'home_type', 'is_featured']);
        });
    }
};

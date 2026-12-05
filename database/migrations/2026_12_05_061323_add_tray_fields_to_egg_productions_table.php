<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('egg_productions', function (Blueprint $table) {
        $table->string('egg_type', 60)->nullable()->after('batch_id');
        $table->integer('tray_count')->default(0)->after('produced_eggs');
        $table->integer('eggs_per_tray')->default(30)->after('tray_count');
    });
}

public function down(): void
{
    Schema::table('egg_productions', function (Blueprint $table) {
        $table->dropColumn(['egg_type', 'tray_count', 'eggs_per_tray']);
    });
}
};

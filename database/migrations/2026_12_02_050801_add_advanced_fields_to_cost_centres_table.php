<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cost_centres', function (Blueprint $table) {
            $table->string('centre_type', 50)->default('Operational')->after('centre_name');
            $table->decimal('monthly_budget', 14, 2)->default(0)->after('centre_type');
            $table->string('responsible_person', 150)->nullable()->after('monthly_budget');
            $table->string('budget_period', 20)->default('monthly')->after('responsible_person');
        });
    }

    public function down(): void
    {
        Schema::table('cost_centres', function (Blueprint $table) {
            $table->dropColumn(['centre_type', 'monthly_budget', 'responsible_person', 'budget_period']);
        });
    }
};
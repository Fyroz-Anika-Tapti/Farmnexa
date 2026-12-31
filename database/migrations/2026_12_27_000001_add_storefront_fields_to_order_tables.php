<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
        });

        Schema::table('sales_invoices', function (Blueprint $table) {
            $table->string('order_status', 30)->default('Order Placed')->after('status');
            $table->decimal('shipping_amount', 14, 2)->default(0)->after('discount_amount');
            $table->string('payment_method', 30)->default('Cash on Delivery')->after('notes');
            $table->text('shipping_address')->nullable()->after('payment_method');
            $table->string('customer_phone', 30)->nullable()->after('shipping_address');
        });

        DB::statement('ALTER TABLE sales_invoice_lines MODIFY product_id BIGINT UNSIGNED NULL');

        Schema::table('sales_invoice_lines', function (Blueprint $table) {
            $table->string('product_name', 150)->nullable()->after('product_id');
            $table->string('product_image', 255)->nullable()->after('product_name');
            $table->string('product_unit', 20)->nullable()->after('product_image');
            $table->string('product_type', 30)->nullable()->after('product_unit');
        });

        Schema::create('sales_invoice_status_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sales_invoice_id')->constrained('sales_invoices')->cascadeOnDelete();
            $table->string('status', 30);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_invoice_status_history');

        Schema::table('sales_invoice_lines', function (Blueprint $table) {
            $table->dropColumn(['product_name', 'product_image', 'product_unit', 'product_type']);
        });

        DB::statement('ALTER TABLE sales_invoice_lines MODIFY product_id BIGINT UNSIGNED NOT NULL');

        Schema::table('sales_invoices', function (Blueprint $table) {
            $table->dropColumn([
                'order_status',
                'shipping_amount',
                'payment_method',
                'shipping_address',
                'customer_phone',
            ]);
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};

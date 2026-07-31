<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('delivery_method', 40)->nullable()->after('customer_phone');
            $table->string('payment_method', 40)->nullable()->after('delivery_method');
            $table->string('delivery_address')->nullable()->after('payment_method');
            $table->string('coupon_code', 60)->nullable()->after('delivery_address');
            $table->decimal('discount_amount', 12, 2)->default(0)->after('total_price');
            $table->decimal('final_total', 12, 2)->default(0)->after('discount_amount');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'delivery_method',
                'payment_method',
                'delivery_address',
                'coupon_code',
                'discount_amount',
                'final_total',
            ]);
        });
    }
};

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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('customer_name');
            $table->string('postal')->nullable()->after('phone');
            $table->string('street')->nullable()->after('postal');
            $table->string('detail')->nullable()->after('street');
            $table->text('shipping_address')->nullable()->after('product_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['phone', 'postal', 'street', 'detail', 'shipping_address']);
        });
    }
};

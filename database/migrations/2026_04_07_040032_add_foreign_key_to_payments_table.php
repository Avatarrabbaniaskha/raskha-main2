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
        Schema::table('payments', function (Blueprint $table) {
            // Ubah order_id menjadi unsigned integer untuk foreign key
            $table->unsignedBigInteger('order_id')->change();
            // Tambahkan foreign key constraint
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Hapus foreign key constraint
            $table->dropForeign(['order_id']);
            // Kembalikan ke string nullable
            $table->string('order_id')->nullable()->change();
        });
    }
};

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
        Schema::create('peek_up_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_purchase_infos_id')->references('id')->on('product_purchase_infos')->onDelete('cascade');
            $table->foreignId('delivery_man_id')->references('id')->on('delivery_mens')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peek_up_orders');
    }
};

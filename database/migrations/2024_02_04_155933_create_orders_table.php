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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->integer('product_purchase_info_id');
            $table->double('total_amount')->default(0.00);
            $table->tinyInteger('payment_type')->comment('0 => Cash On Delivery, 1 => Payment Online');
            $table->tinyInteger('payment_status')->default('0')->comment('0 => Payment Incomplete, 1 => Payment Completed');
            $table->integer('gateway_id')->nullable();
            $table->tinyInteger('status')->default('0')->comment('0 => pending, 1 => processing, 2 => on_shipping, 3 => ship, 4 => completed, 5 => cancel, 6 => Return');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

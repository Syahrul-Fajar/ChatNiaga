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
        Schema::create('product_purchase_infos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('shipping_information_id')->nullable();
            $table->unsignedBigInteger('billing_information_id')->nullable();
            $table->unsignedBigInteger('delivery_man_id')->nullable();
            $table->string('order_number');
            $table->string('order_type')->default('ONLINE_STORE')->comment('ONLINE_STORE = Order from Online Store, IN_STORE = Order from In Store / POS');
            $table->float('sub_total');
            $table->float('shipping_charge');
            $table->float('delivery_man_charge');
            $table->float('total');
            $table->string('delivery_otp')->nullable();
            $table->datetime('otp_send_time')->nullable();
            $table->string('country_name')->nullable();
            $table->string('country_iso_code')->nullable();
            $table->string('ip_address')->nullable();
            $table->tinyInteger('status')->comment('0 => Unpaid, 1 => Paid');;
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_purchase_infos');
    }
};

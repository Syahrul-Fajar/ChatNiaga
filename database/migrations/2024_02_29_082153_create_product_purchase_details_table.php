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
        Schema::create('product_purchase_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_purchase_infos_id');
            $table->unsignedBigInteger('vendor_id');
            $table->string('variants_id');
            $table->unsignedBigInteger('product_id');
            $table->string('product_name');
            $table->double('price');
            $table->integer('quantity');
            $table->string('variants');
            $table->string('image');
            $table->string('status')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_purchase_details');
    }
};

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
        Schema::create('product_prices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->string('variant_name')->nullable();
            $table->text('variants')->nullable();
            $table->string('qty')->default(0);
            $table->decimal('price', 11, 2)->nullable();
            $table->decimal('compare_price', 11, 2)->nullable();
            $table->decimal('cost_per_item',11,2)->nullable();
            $table->decimal('profit',11,2)->nullable();
            $table->decimal('margin',11,2)->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Foreign key constraints
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_prices');
    }
};





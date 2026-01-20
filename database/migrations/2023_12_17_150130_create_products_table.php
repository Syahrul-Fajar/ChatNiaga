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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('subcategory_id');
            $table->unsignedBigInteger('vendor_id')->nullable();
            $table->string('title');
            $table->string('page_title')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->longText('meta_description')->nullable();
            $table->string('meta_image')->nullable();
            $table->string('meta_image_Driver')->nullable();
            $table->string('slug')->nullable();
            $table->longText('description')->nullable();
            $table->decimal('price', 11, 2)->nullable();
            $table->decimal('compare_price', 11, 2)->nullable();
            $table->decimal('cost_per_item',11,2)->nullable();
            $table->integer('shipping_charge')->default(0);
            $table->integer('tax')->default(0);
            $table->integer('vat')->default(0);
            $table->tinyInteger('home_style_one')->default(0);
            $table->tinyInteger('home_style_two')->default(0);
            $table->tinyInteger('home_style_three')->default(0);
            $table->tinyInteger('in_featured')->default(0)->comment('0=Inactive, 1=Active');
            $table->tinyInteger('in_new_arrival')->default(0)->comment('0=Inactive, 1=Active');
            $table->tinyInteger('in_best_selling')->default(0)->comment('0=Inactive, 1=Active');
            $table->tinyInteger('in_special')->default(0)->comment('0=Inactive, 1=Active');
            $table->tinyInteger('in_trending')->default(0)->comment('0=Inactive, 1=Active');
            $table->tinyInteger('in_week_deal')->default(0)->comment('0=Inactive, 1=Active');
            $table->tinyInteger('status')->default(true);
            $table->timestamps();
            $table->softDeletes();

            // Foreign key constraints
            $table->foreign('category_id')->references('id')->on('product_categories');
            $table->foreign('subcategory_id')->references('id')->on('product_subcategories');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};




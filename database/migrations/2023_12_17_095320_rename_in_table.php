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
        Schema::table('table', function (Blueprint $table) {
            //
        });

        Schema::rename('categories', 'product_categories');
        Schema::rename('subcategories', 'product_subcategories');
        Schema::rename('subcategory_details', 'product_subcategory_details');

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::rename('product_categories','categories');
        Schema::rename('product_subcategories','subcategories');
        Schema::rename('product_subcategory_details','subcategory_details');

    }
};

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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->nullable();
            $table->text('category_image')->nullable();
            $table->text('category_image_driver')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->tinyInteger('home_style_one')->default(0);
            $table->tinyInteger('home_style_two')->default(0);
            $table->tinyInteger('home_style_three')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};

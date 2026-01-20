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
        Schema::create('gateways', function (Blueprint $table) {
            $table->id();
            $table->string('code')->default('None');
            $table->string('name')->default('None');
            $table->integer('sort_by')->default(1);
            $table->string('image')->nullable();
            $table->string('driver')->nullable();
            $table->tinyInteger('status')->default(1)->comment('1: active, 0: inactive');
            $table->text('parameters')->nullable();
            $table->text('currencies')->nullable();
            $table->text('extra_parameters')->nullable();
            $table->string('supported_currency')->nullable();
            $table->text('receivable_currencies')->nullable();
            $table->text('description')->nullable();
            $table->tinyInteger('currency_type')->default(1);
            $table->tinyInteger('is_sandbox')->default(0);
            $table->enum('environment')->default('live');
            $table->tinyInteger('is_manual')->default(1);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gateways');
    }
};

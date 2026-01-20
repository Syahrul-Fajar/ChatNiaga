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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->integer('transactional_id')->nullable();
            $table->string('transactional_type')->nullable();
            $table->integer('user_id')->nullable();
            $table->integer('delivery_man_id')->nullable();
            $table->double('amount')->nullable();
            $table->string('balance')->nullable();
            $table->decimal('charge')->default(0.00);
            $table->string('trx_type')->nullable();
            $table->string('remarks')->default('None');
            $table->string('trx_id')->default('None');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};

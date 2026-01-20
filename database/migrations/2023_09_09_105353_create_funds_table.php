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
        Schema::create('funds', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('gateway_id')->nullable();
            $table->unsignedBigInteger('fundable_id')->nullable();
            $table->string('fundable_type')->default('None');
            $table->string('gateway_currency')->nullable();
            $table->decimal('amount', 18, 8)->default(0.00000000);
            $table->decimal('charge', 18, 8)->default(0.00000000);
            $table->decimal('percentage_charge', 18, 8)->default(0.00000000);
            $table->decimal('fixed_charge', 18, 8)->default(0.00000000);
            $table->decimal('final_amount', 18, 8)->default(0.00000000);
            $table->decimal('payable_amount_base_currency', 18, 8)->default(0.00000000);
            $table->decimal('btc_amount', 18, 8)->nullable();
            $table->string('btc_wallet')->nullable();
            $table->string('transaction')->nullable();
            $table->tinyInteger('status')->default(0)->comment('1=> Complete, 2=> Pending, 3 => Cancel, 4=> failed');
            $table->text('detail')->nullable();
            $table->text('feedback')->nullable();
            $table->string('validation_token')->nullable();
            $table->string('referenceno')->nullable();
            $table->string('reason')->nullable();
            $table->text('information')->nullable();
            $table->text('api_response')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('funds');
    }
};

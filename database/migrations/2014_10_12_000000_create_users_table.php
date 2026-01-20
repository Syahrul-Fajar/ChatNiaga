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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('firstname')->nullable();
            $table->string('lastname')->nullable();
            $table->string('username')->nullable();
            $table->integer('referral_id')->nullable();
            $table->integer('language_id')->nullable();
            $table->string('country_code')->nullable();
            $table->string('country')->nullable();
            $table->string('email')->nullable();
            $table->string('phone_code')->nullable();
            $table->string('phone')->nullable();
            $table->double('balance', 11, 2)->default('0.00');
            $table->string('image')->nullable();
            $table->string('image_driver')->nullable();
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('zip_code')->nullable();
            $table->text('address_one')->nullable();
            $table->text('address_two')->nullable();
            $table->string('provider')->nullable();
            $table->string('provider_id')->nullable();
            $table->tinyInteger('status')->default('1');
            $table->tinyInteger('customer_type')->default('0')->comment('0 => Customer, 1 => Saller');
            $table->tinyInteger('identity_verify')->default('0')->comment('0 => Not Applied, 1=> Applied, 2=> Approved, 3 => Rejected');
            $table->tinyInteger('address_verify')->default('0')->comment('0 => Not Applied, 1=> Applied, 2=> Approved, 3 => Rejected');
            $table->tinyInteger('two_fa')->default('0');
            $table->tinyInteger('two_fa_verify')->default('1');
            $table->string('two_fa_code')->nullable();
            $table->tinyInteger('email_verification')->default('1');
            $table->tinyInteger('sms_verification')->default('1');
            $table->string('verify_code')->nullable();
            $table->datetime('sent_at')->nullable();
            $table->datetime('last_login')->nullable();
            $table->datetime('last_seen')->nullable();
            $table->string('time_zone')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};

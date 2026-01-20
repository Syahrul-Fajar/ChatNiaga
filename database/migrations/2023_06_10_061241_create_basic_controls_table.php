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
        Schema::create('basic_controls', function (Blueprint $table) {
            $table->id();
            $table->string('theme')->nullable();
            $table->string('site_title')->nullable();
            $table->string('home_style')->default('layout_1');
            $table->string('product_list_page_style')->default('style_1');
            $table->string('product_details_page_style')->default('style_1');
            $table->string('blog_style')->default('blog_list_view');
            $table->string('primary_color')->nullable();
            $table->string('secondary_color')->nullable();
            $table->string('time_zone')->nullable();
            $table->string('base_currency')->nullable();
            $table->string('currency_symbol')->nullable();
            $table->string('admin_prefix')->nullable();
            $table->string('is_currency_position')->default('left')->comment('left, right');
            $table->tinyInteger('has_space_between_currency_and_amount')->default(0);
            $table->tinyInteger('is_force_ssl')->default(0);
            $table->integer('refund_time')->default(0);
            $table->float('refund_charge')->default(0.00);
            $table->tinyInteger('delivery_otp_verification')->default(0)->comment('0 => inactive, 1 => active');
            $table->integer('delivery_charge')->nullable();
            $table->tinyInteger('discount_wheel')->default(0)->comment('0 => inactive, 1 => active');
            $table->integer('discount_wheel_time')->default(1);
            $table->tinyInteger('is_maintenance_mode')->default(0);
            $table->integer('paginate')->nullable();
            $table->tinyInteger('strong_password')->default(0);
            $table->tinyInteger('registration')->default(0);
            $table->integer('fraction_number')->nullable();
            $table->string('sender_email')->nullable();
            $table->string('sender_email_name')->nullable();
            $table->text('email_description')->nullable();
            $table->tinyInteger('push_notification')->default(0);
            $table->tinyInteger('in_app_notification')->default(0)->comment('0 => inactive, 1 => active');
            $table->tinyInteger('email_notification')->default(0);
            $table->tinyInteger('email_verification')->default(0);
            $table->tinyInteger('sms_notification')->default(0);
            $table->tinyInteger('sms_verification')->default(0);
            $table->string('tawk_id')->nullable();
            $table->tinyInteger('tawk_status')->default(0);
            $table->tinyInteger('fb_messenger_status')->default(0);
            $table->string('fb_app_id')->nullable();
            $table->string('fb_page_id')->nullable();
            $table->tinyInteger('manual_recaptcha')->default(0)->comment('0 => inactive, 1 => active');
            $table->tinyInteger('google_recaptcha')->default(0)->comment('0 => inactive, 1 => active');
            $table->tinyInteger('recaptcha_admin_login')->default(0)->comment('0 => inactive, 1 => active');
            $table->tinyInteger('reCaptcha_status_login')->default(0)->comment('0 => inactive, 1 => active');
            $table->tinyInteger('reCaptcha_status_registration')->default(0)->comment('0 => inactive, 1 => active');
            $table->string('measurement_id')->nullable();
            $table->tinyInteger('analytic_status')->nullable();
            $table->tinyInteger('error_log')->nullable();
            $table->tinyInteger('is_active_cron_notification')->nullable();
            $table->string('logo')->nullable();
            $table->string('logo_driver')->nullable();
            $table->string('favicon')->nullable();
            $table->string('favicon_driver')->nullable();
            $table->string('admin_logo')->nullable();
            $table->string('admin_logo_driver')->nullable();
            $table->string('admin_dark_mode_logo')->nullable();
            $table->string('admin_dark_mode_logo_driver')->nullable();
            $table->string('currency_layer_access_key')->nullable();
            $table->string('currency_layer_auto_update_at')->nullable();
            $table->string('currency_layer_auto_update')->nullable();
            $table->string('coin_market_cap_app_key')->nullable();
            $table->string('coin_market_cap_auto_update_at')->default('None');
            $table->tinyInteger('coin_market_cap_auto_update')->nullable();
            $table->tinyInteger('automatic_payout_permission')->default(0);
            $table->string('date_time_format')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('basic_controls');
    }
};

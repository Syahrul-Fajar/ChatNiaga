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
        Schema::create('fb_track_view_contents', function (Blueprint $table) {
            $table->id();
            $table->string('user_id')->nullable();
            $table->string('client_ip_address')->nullable();
            $table->string('client_user_agent')->nullable();
            $table->string('fbtrace_id')->nullable();
            $table->string('fbc', 255)->nullable();
            $table->string('fbp', 255)->nullable();
            $table->string('event_id', 255)->nullable();
            $table->string('event_name', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fb_track_view_contents');
    }
};

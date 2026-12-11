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
        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('class_name')->nullable();
            $table->string('logo')->nullable();
            $table->longText('api_key')->nullable();
            $table->longText('api_secret')->nullable();
            $table->string('live_api_url')->nullable();
            $table->string('test_api_url')->nullable();
            $table->string('ref_prefix')->nullable();
            $table->boolean('test_mode')->default(false);
            $table->boolean('active')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_gateways');
    }
};

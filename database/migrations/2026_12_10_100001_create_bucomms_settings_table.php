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
        Schema::create('bucomms_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('enabled')->default(true);
            $table->string('base_url')->nullable();
            $table->string('auth_url')->nullable();
            $table->string('email')->nullable();
            $table->text('password')->nullable();
            $table->string('device_name')->default('transcript-portal');
            $table->unsignedBigInteger('office_position_id')->nullable();
            $table->unsignedBigInteger('memo_template_id')->nullable();
            $table->string('default_to')->nullable();
            $table->string('priority')->default('normal');
            $table->unsignedInteger('timeout')->default(15);
            $table->unsignedInteger('status_cache_ttl')->default(30);
            $table->timestamp('last_tested_at')->nullable();
            $table->string('last_test_status')->nullable();
            $table->text('last_test_message')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bucomms_settings');
    }
};

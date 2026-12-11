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
        Schema::create('transcript_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->smallInteger('accessible_by');
            $table->longText('description')->nullable();
            $table->longText('message_template')->nullable();
            $table->string('estimated_time')->nullable();
            $table->boolean('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transcript_types');
    }
};

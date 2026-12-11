<?php

use App\Models\PaymentType;
use App\Models\TranscriptType;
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
        Schema::create('transcript_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(TranscriptType::class);
            $table->foreignIdFor(PaymentType::class);
            $table->boolean('active')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transcript_payments');
    }
};

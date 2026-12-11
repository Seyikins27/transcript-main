<?php

use App\Models\PaymentType;
use App\Models\PaymentTypePrice;
use App\Models\TranscriptRequest;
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
        Schema::create('transcript_fee_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(TranscriptRequest::class)->nullable()->constrained()->references('id')->onDelete('cascade');
            $table->foreignIdFor(PaymentType::class)->nullable()->constrained()->references('id')->onDelete('cascade');
            $table->foreignIdFor(PaymentTypePrice::class)->nullable()->constrained()->references('id')->onDelete('cascade');
            $table->string('currency')->nullable();
            $table->bigInteger('amount_paid')->nullable();
            $table->string('reference')->nullable(); 
            $table->string('transRef')->nullable();      
            $table->smallInteger('status')->default(0);    
            $table->timestamp('paid_at')->nullable();
            $table->dateTime('expires_at')->nullable(); 
            $table->timestamps();
            // Index for quick lookup of active payments
           // New (explicitly naming the index under 64 characters):
           $table->index(['transcript_request_id', 'payment_type_id', 'expires_at'], 'tfp_req_type_expires_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transcript_fee_payments');
    }
};

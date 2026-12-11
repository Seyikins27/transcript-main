<?php

use App\Models\CredoPaymentHistory;
use App\Models\PaymentGateway;
use App\Models\PaymentType;
use App\Models\TranscriptRequest;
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
        Schema::create('payment_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(TranscriptRequest::class)->nullable()->constrained()->references('id')->onDelete('cascade');
            $table->foreignIdFor(PaymentGateway::class)->nullable()->constrained()->references('id')->onDelete('cascade');
            $table->string('transRef')->nullable()->unique();
            $table->string('reference')->nullable();
            $table->bigInteger('debited_amount')->nullable();
            $table->bigInteger('trans_amount');
            $table->bigInteger('transaction_fee')->nullable();
            $table->bigInteger('settlement_amount')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('payment_method_type')->nullable();
            $table->bigInteger('amount_to_be_paid')->nullable();
            $table->string('currency')->nullable();
            $table->longText('message')->nullable();
            $table->dateTime('transaction_date')->nullable();
            $table->json('fees_paid')->nullable();
            $table->json('other_fees')->nullable();
            $table->boolean('status')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_histories');
    }
};

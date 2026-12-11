<?php

use App\Models\PaymentGateway;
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
        Schema::create('payment_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignIdFor(TranscriptRequest::class)->nullable()->constrained()->references('id')->onDelete('cascade');
            $table->foreignIdFor(PaymentGateway::class,'provider_id')->nullable()->constrained()->references('id')->onDelete('cascade');
            $table->bigInteger('amount')->nullable();
            $table->bigInteger('amount_paid')->nullable();
            $table->string('payment_reference')->nullable();
            $table->string('response')->nullable();
            $table->longText('meta_info')->nullable();  
            $table->dateTime('transaction_date')->nullable();
            $table->string('currency')->nullable();
            $table->boolean('verified')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_logs');
    }
};

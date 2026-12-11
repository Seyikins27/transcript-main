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
        Schema::create('transcript_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('tracking_id')->unique();
            $table->foreignId('requester_id')->constrained('requesters')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('transcript_type_id')->constrained('transcript_types')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('courier_agent_id')->nullable()->constrained('courier_agents')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('transcript_id')->nullable();
            $table->string('request_log');
            $table->string('destination_name');
            $table->string('destination_address');
            $table->string('destination_email');
            $table->string('transaction_reference')->nullable();
            $table->smallInteger('delivery_method');
            $table->string('amount_payable');
            $table->string('amount_paid')->nullable();
            $table->string('payment_date')->nullbale();
            $table->text('response');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transcript_requests');
    }
};

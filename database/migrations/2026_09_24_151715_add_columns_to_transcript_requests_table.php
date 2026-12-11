<?php

use App\Models\PaymentGateway;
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
        Schema::table('transcript_requests', function (Blueprint $table){
            $table->foreignIdFor(PaymentGateway::class,'provider_id')->nullable()->constrained()->references('id')->onDelete('cascade');
            $table->string('currency')->nullable();
            $table->bigInteger('exchange_rate')->nullable();
            $table->json('other_fees')->nullable();
            $table->boolean('usd_payment')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transcript_requests', function (Blueprint $table) {
            //
        });
    }
};

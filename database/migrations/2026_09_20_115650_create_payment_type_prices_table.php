<?php

use App\Models\Currency;
use App\Models\PaymentType;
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
        Schema::create('payment_type_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(PaymentType::class)->nullable()->constrained()->references('id')->onDelete('cascade');
            $table->foreignIdFor(Currency::class)->nullable()->constrained()->references('id')->onDelete('cascade');           
            $table->bigInteger('amount');
            $table->timestamps();
            $table->unique(['payment_type_id', 'currency_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_type_prices');
    }
};

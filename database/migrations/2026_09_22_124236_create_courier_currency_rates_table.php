<?php

use App\Models\CourierPrice;
use App\Models\Currency;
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
        Schema::create('courier_currency_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(CourierPrice::class)->nullable()->constrained()->references('id')->onDelete('cascade');
            $table->foreignIdFor(Currency::class)->nullable()->constrained()->references('id')->onDelete('cascade');
            $table->string('price')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courier_currency_rates');
    }
};

<?php

use App\Models\Currency;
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
        Schema::create('transcript_type_prices', function (Blueprint $table) {
            $table->id(); 
            $table->foreignIdFor(TranscriptType::class)->nullable()->constrained()->references('id')->onDelete('cascade');
            $table->foreignIdFor(Currency::class)->nullable()->constrained()->references('id')->onDelete('cascade');           
            $table->bigInteger('amount');
            $table->timestamps();
            $table->unique(['transcript_type_id', 'currency_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transcript_type_prices');
    }
};

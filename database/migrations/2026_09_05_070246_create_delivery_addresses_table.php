<?php

use App\Models\Country;
use App\Models\Requester;
use App\Models\State;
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
        Schema::create('delivery_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Requester::class)->nullable()->constrained()->references('id')->onDelete('cascade');
            $table->foreignIdFor(Country::class)->nullable()->constrained()->references('id')->onDelete('cascade');
            $table->foreignIdFor(State::class)->nullable()->constrained()->references('id')->onDelete('cascade');
            $table->string('city')->nullable();
             $table->string('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('postal')->nullable();
            $table->longText('additional_information')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_addresses');
    }
};

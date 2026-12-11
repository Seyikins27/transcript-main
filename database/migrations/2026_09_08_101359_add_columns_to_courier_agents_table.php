<?php

use App\Models\Country;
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
        Schema::table('courier_agents', function (Blueprint $table) {
          $table->foreignIdFor(Country::class)->nullable()->constrained()->references('id')->onDelete('cascade');
          $table->foreignIdFor(State::class)->nullable()->constrained()->references('id')->onDelete('cascade');
          $table->string('verification_code')->nullable();
          $table->string('city')->nullable();
          $table->date('verification_code_expires_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courier_agents', function (Blueprint $table) {
            //
        });
    }
};

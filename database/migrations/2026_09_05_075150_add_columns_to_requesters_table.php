<?php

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
        Schema::table('requesters', function (Blueprint $table) {
            $table->foreignIdFor(State::class,'residence_state_id')->nullable()->constrained()->references('id')->onDelete('cascade');
            $table->dropForeign(['state_id']); 
            $table->foreignId('state_id')->nullable()->change();
            $table->foreign('state_id')->references('id')->on('states')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('requester', function (Blueprint $table) {
            //
        });
    }
};

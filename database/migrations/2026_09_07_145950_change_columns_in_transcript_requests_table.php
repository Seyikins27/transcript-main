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
        Schema::table('transcript_requests', function (Blueprint $table) {
            $table->dropColumn('transcript_id');
            $table->dropColumn('request_log');
            $table->dropColumn('amount_payable');
            $table->dropColumn('verified_complete');
            $table->string('destination_city')->nullable();
            $table->bigInteger('tracking_id')->nullable()->change();
            $table->string('destination_name')->nullable()->change();
            $table->string('destination_address')->nullable()->change();
            $table->string('destination_address')->nullable()->change();
            $table->string('destination_email')->nullable()->change();
            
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

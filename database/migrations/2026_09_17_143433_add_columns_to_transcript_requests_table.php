<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // DB::table('transcript_requests')
        //     ->whereNull('tracking_id')
        //     ->orWhere('tracking_id', '')
        //     ->update(['tracking_id' => time()]);

        // 2. Safely modify the column type and enforce not null
        Schema::table('transcript_requests', function (Blueprint $table) {
            $table->string('tracking_id')->nullable()->change();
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

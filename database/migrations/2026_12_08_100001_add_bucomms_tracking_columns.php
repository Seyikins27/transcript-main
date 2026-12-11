<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transcript_requests', function (Blueprint $table) {
            $table->string('bucomms_memo_id')->nullable()->index()->after('tracking_id');
            $table->unsignedBigInteger('bucomms_template_id')->nullable()->after('bucomms_memo_id');
            $table->string('bucomms_status')->nullable()->after('bucomms_template_id');
            $table->string('bucomms_status_label')->nullable()->after('bucomms_status');
            $table->json('bucomms_tracking_data')->nullable()->after('bucomms_status_label');
            $table->timestamp('bucomms_synced_at')->nullable()->after('bucomms_tracking_data');
            $table->text('bucomms_sync_error')->nullable()->after('bucomms_synced_at');
        });

        Schema::table('transcript_types', function (Blueprint $table) {
            $table->unsignedBigInteger('bucomms_template_id')->nullable()->after('message_template');
        });
    }

    public function down(): void
    {
        Schema::table('transcript_requests', function (Blueprint $table) {
            $table->dropColumn([
                'bucomms_memo_id',
                'bucomms_template_id',
                'bucomms_status',
                'bucomms_status_label',
                'bucomms_tracking_data',
                'bucomms_synced_at',
                'bucomms_sync_error',
            ]);
        });

        Schema::table('transcript_types', function (Blueprint $table) {
            $table->dropColumn('bucomms_template_id');
        });
    }
};

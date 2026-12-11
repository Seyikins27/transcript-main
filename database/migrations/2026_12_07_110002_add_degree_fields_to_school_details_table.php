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
        Schema::table('school_details', function (Blueprint $table) {
            $table->string('degree_type')->default('undergraduate')->after('program_id');
            $table->string('matric_number')->nullable()->after('degree_type');
            $table->boolean('is_primary')->default(true)->after('department');
            $table->string('verification_status')->default('pending')->after('is_primary');
            $table->timestamp('verified_at')->nullable()->after('verification_status');
            $table->foreignId('verified_by')->nullable()->after('verified_at')->constrained('users')->nullOnDelete();
            $table->text('verification_notes')->nullable()->after('verified_by');
        });

        Schema::table('transcript_requests', function (Blueprint $table) {
            $table->foreignId('school_detail_id')->nullable()->after('requester_id')->constrained('school_details')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transcript_requests', function (Blueprint $table) {
            $table->dropForeign(['school_detail_id']);
            $table->dropColumn('school_detail_id');
        });

        Schema::table('school_details', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);
            $table->dropColumn([
                'degree_type',
                'matric_number',
                'is_primary',
                'verification_status',
                'verified_at',
                'verified_by',
                'verification_notes',
            ]);
        });
    }
};

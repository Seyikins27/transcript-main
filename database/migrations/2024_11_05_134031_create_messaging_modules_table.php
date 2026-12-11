<?php

use App\Models\TranscriptRequest;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('messaging_modules', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(TranscriptRequest::class);
            $table->string('title');
            $table->string('sender');
            $table->string('receiver');
            $table->longText('message');
            $table->boolean('read')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messaging_modules');
    }
};

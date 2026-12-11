<?php

use App\Models\Profession;
use App\Models\ProfessionCategory;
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
        Schema::create('professional_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requester_id')->constrained('requesters')->cascadeOnDelete()->cascadeOnUpdate();
            // $table->foreignId('profession_category_id')->constrained('profession_categories')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignIdFor(ProfessionCategory::class)->nullable()->constrained()->references('id')->onDelete('cascade');
            $table->foreignIdFor(Profession::class)->nullable()->constrained()->references('id')->onDelete('cascade');
            $table->string('office_address')->nullable();
            $table->string('designation')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('professional_details');
    }
};

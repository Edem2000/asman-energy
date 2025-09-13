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
        Schema::create('eyecsite_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('reports')->cascadeOnDelete(); // 1:1

            $table->foreignId('photo_media_id')->constrained('media')->restrictOnDelete();
            $table->foreignId('video_media_id')->constrained('media')->restrictOnDelete();
            $table->foreignId('docx_media_id')->constrained('media')->restrictOnDelete();
            $table->foreignId('xlsx_media_id')->constrained('media')->restrictOnDelete();

            $table->foreignId('output_media_id')->nullable()->constrained('media')->nullOnDelete();

            $table->decimal('score', 5, 2)->nullable();
            $table->json('metrics')->nullable();

            $table->timestamps();
            $table->unique('report_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eyecsite_reports');
    }
};

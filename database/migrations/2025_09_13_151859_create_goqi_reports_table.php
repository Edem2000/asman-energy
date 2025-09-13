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
        Schema::create('goqi_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('reports')->cascadeOnDelete(); // 1:1

            $table->foreignId('image_media_id')->constrained('media')->restrictOnDelete();
            $table->foreignId('video1_media_id')->constrained('media')->restrictOnDelete();
            $table->foreignId('video2_media_id')->constrained('media')->restrictOnDelete();
            $table->foreignId('csv_media_id')->constrained('media')->restrictOnDelete();

            $table->foreignId('output_pdf_media_id')->nullable()->constrained('media')->nullOnDelete();

            // быстрые агрегаты/оценка (опционально)
            $table->unsignedInteger('rows_count')->default(0);
            $table->decimal('score', 5, 2)->nullable();

            $table->timestamps();
            $table->unique('report_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goqi_reports');
    }
};

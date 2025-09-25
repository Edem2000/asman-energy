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
        Schema::create('media', function (Blueprint $table) {
            $table->id();


            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('company_id')->nullable()->constrained('companies')->cascadeOnDelete();
            $table->foreignId('report_id')->nullable()->constrained('reports')->cascadeOnDelete();
            $table->foreignId('facility_id')->nullable()->constrained('facilities')->cascadeOnDelete();

            $table->string('disk')->default('public');
            $table->string('path');
            $table->string('original_name')->nullable();
            $table->string('mime')->nullable();
            $table->unsignedBigInteger('size')->nullable();

            $table->boolean('is_attached')->default(false)->index();
            $table->timestamp('attached_at')->nullable()->index();
            $table->timestamp('expires_at')->nullable()->index();

            // Не делаем уникальность по checksum, чтобы один и тот же файл мог
            // существовать отдельно у разных владельцев (по требованиям).
            $table->string('checksum', 64)->nullable()->index();

            $table->json('meta')->nullable(); // width/height и т.п.
            $table->timestamps();

            $table->index(['report_id']);
            $table->index(['facility_id']);
            $table->index(['company_id']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};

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
        Schema::create('ldar_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('reports')->cascadeOnDelete();

            // базовые поля по ремонтам/утечкам
            $table->unsignedInteger('leaks_found')->default(0);
            $table->unsignedInteger('leaks_fixed')->default(0);
            $table->decimal('total_cost', 12, 2)->nullable();
            $table->date('work_date')->nullable();
            $table->date('next_inspection_date')->nullable();

            $table->string('contractor', 255)->nullable();
            $table->json('technicians')->nullable();     // ["Иванов", "Петров"]
            $table->json('materials_used')->nullable();  // [{name, qty, unit, cost}]
            $table->text('notes')->nullable();           // общие примечания

            $table->timestamps();
            $table->unique('report_id');
            $table->index(['work_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ldar_reports');
    }
};

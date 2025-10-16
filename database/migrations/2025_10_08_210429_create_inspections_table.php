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
        Schema::create('inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('facility_id')->constrained('facilities')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnUpdate()->restrictOnDelete();

            $table->dateTime('scheduled_at'); // Asia/Tashkent
            $table->string('status', 16)->default('planned'); // planned|due|done|overdue|canceled

            $table->foreignId('assigned_by')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->text('notes')->nullable();

            $table->foreignId('report_id')->nullable()->constrained('reports')->nullOnDelete();
            $table->dateTime('completed_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id','facility_id','unit_id','status','scheduled_at'], 'inspections_filter_idx');
            $table->index(['unit_id','status','scheduled_at'], 'inspections_match_idx');
        });

        Schema::create('inspection_assignees', function (Blueprint $t) {
            $t->foreignId('inspection_id')->constrained('inspections')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->primary(['inspection_id','user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inspection_assignees');
        Schema::dropIfExists('inspections');
    }
};

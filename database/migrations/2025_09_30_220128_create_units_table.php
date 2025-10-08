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
        Schema::create('units', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')->constrained('companies')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('facility_id')->constrained('facilities')->cascadeOnUpdate()->restrictOnDelete();

            $table->string('code', 64)->unique();
            $table->string('name', 255);
            $table->text('description')->nullable();

            $table->string('type', 32);   // boiler | pipeline | tank | valve | other
            $table->string('state', 32); // active | maintenance | inactive | decommissioned

            $table->date('installation_date')->nullable();
            $table->string('material', 128)->nullable();

            $table->decimal('max_leakage_speed_value', 10, 3)->nullable();
            $table->string('max_leakage_speed_unit', 16)->nullable(); // l_min | g_s | ...
            $table->decimal('max_methane_level_value', 10, 3)->nullable();
            $table->string('max_methane_level_unit', 16)->nullable(); // ppm | %vol

            $table->string('photo_url', 1024)->nullable();

            $table->foreignId('created_by')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'facility_id', 'type', 'status'], 'units_filter_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};

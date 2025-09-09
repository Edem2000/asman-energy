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
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->enum('type', ['pipeline', 'reservoir', 'equipment']);
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->text('description')->nullable();
            $table->string('photo')->nullable();
            $table->string('location');
            $table->string('coordinates')->nullable();
            $table->date('installation_date');
            $table->string('material')->nullable();

            $table->decimal('max_leakage_speed', 10, 2);
            $table->decimal('max_methane_level', 10, 2);

            $table->string('state')->default('active');
            $table->foreignId('created_by')->nullable()->constrained('users');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facilities');
    }
};

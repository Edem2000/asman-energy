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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('facility_id')->constrained('facilities')->cascadeOnDelete();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('author_id')->constrained('users')->restrictOnDelete();

            $table->string('type', 32)->index();
            $table->string('state', 16)->index();
            $table->timestamp('reported_at');

            $table->timestamps();


            $table->string('code');

            $table->string('title', 255)->nullable();
            $table->text('summary')->nullable();
            $table->json('payload')->nullable();
            $table->unsignedInteger('media_count')->default(0);
            $table->text('reject_reason')->nullable();


            $table->unique(['company_id','code']);
            $table->index(['company_id','facility_id','reported_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};

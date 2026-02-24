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
        Schema::create('job_measurements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained('plumbing_jobs')->cascadeOnDelete();
            $table->string('key');
            $table->string('value');
            $table->string('unit')->nullable();
            $table->timestamps();
            $table->index(['job_id', 'key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_measurements');
    }
};

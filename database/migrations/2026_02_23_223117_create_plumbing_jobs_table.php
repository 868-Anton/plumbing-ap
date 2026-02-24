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
        Schema::create('plumbing_jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('technician_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // JobType enum: kitchen_repipe, leak_repair, fixture_install
            $table->string('status')->default('draft'); // JobStatus enum
            $table->date('start_date')->nullable();
            $table->unsignedTinyInteger('duration_days')->nullable();
            $table->unsignedInteger('budget')->nullable(); // stored in cents
            $table->text('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plumbing_jobs');
    }
};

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
        Schema::create('job_intakes', function (Blueprint $table) {
            $table->id();
            $table->uuid('session_id');
            $table->foreignId('job_id')->nullable()->constrained('plumbing_jobs')->nullOnDelete();
            $table->json('raw_payload');              // everything OpenClaw sent, unmodified
            $table->string('response_status');        // ok, incomplete, error
            $table->unsignedTinyInteger('attempt_number')->default(1);
            $table->timestamps();

            $table->index('session_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_intakes');
    }
};

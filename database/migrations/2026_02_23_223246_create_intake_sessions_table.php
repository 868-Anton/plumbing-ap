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
        Schema::create('intake_sessions', function (Blueprint $table) {
            $table->id();
            $table->uuid('session_id')->unique();
            $table->string('whatsapp_number');
            $table->foreignId('technician_id')->nullable()->constrained()->nullOnDelete();
            $table->json('partial_data')->nullable();   // what's been collected so far
            $table->json('missing_fields')->nullable(); // what's still outstanding
            $table->unsignedTinyInteger('attempt_count')->default(0);
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
            $table->index('whatsapp_number');
            $table->index('resolved_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('intake_sessions');
    }
};

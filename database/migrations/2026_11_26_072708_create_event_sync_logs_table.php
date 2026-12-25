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
        Schema::create('event_sync_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_source_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('trigger', ['scheduled', 'manual'])->default('manual');
            $table->enum('status', ['running', 'success', 'failed'])->default('running');
            $table->unsignedInteger('imported_count')->default(0);
            $table->text('error_summary')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();

            $table->index(['event_source_id', 'started_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_sync_logs');
    }
};

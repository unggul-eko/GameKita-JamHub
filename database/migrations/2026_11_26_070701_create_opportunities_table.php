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
        Schema::create('opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('category', ['game_jam', 'competition', 'workshop', 'volunteer']);
            $table->enum('source_type', ['internal', 'external'])->default('internal');
            $table->enum('participation_mode', ['individual', 'team', 'both'])->default('team');
            $table->enum('status', ['draft', 'pending_verification', 'published', 'registration_closed', 'completed', 'archived', 'cancelled'])->default('draft');
            $table->string('organizer')->nullable();
            $table->text('description');
            $table->text('eligibility')->nullable();
            $table->string('format')->nullable();
            $table->string('location')->nullable();
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->dateTime('registration_deadline')->nullable();
            $table->string('registration_url', 2048)->nullable();
            $table->string('source_name')->nullable();
            $table->string('source_url', 2048)->nullable();
            $table->string('source_identifier')->nullable();
            $table->boolean('verified')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'category']);
            $table->index(['registration_deadline']);
            $table->unique(['source_name', 'source_identifier']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('opportunities');
    }
};

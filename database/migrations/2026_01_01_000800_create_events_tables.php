<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('type', 30)->default('seminar')->index();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('speaker')->nullable();
            $table->string('speaker_affiliation')->nullable();
            $table->string('mode', 20)->default('offline')->index();
            $table->string('location')->nullable();
            $table->string('meeting_url', 2048)->nullable();
            $table->string('poster_path')->nullable();
            $table->dateTime('starts_at')->index();
            $table->dateTime('ends_at');
            $table->dateTime('registration_deadline')->nullable();
            $table->unsignedInteger('capacity')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('event_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('status', 20)->default('registered')->index();
            $table->string('registration_code', 40)->nullable()->unique();
            $table->text('notes')->nullable();
            $table->timestamp('registered_at')->useCurrent();
            $table->timestamp('attended_at')->nullable();
            $table->timestamps();
            $table->unique(['event_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_registrations');
        Schema::dropIfExists('events');
    }
};

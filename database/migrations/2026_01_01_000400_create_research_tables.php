<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('research_ideas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('background')->nullable();
            $table->text('problem')->nullable();
            $table->text('objective')->nullable();
            $table->text('novelty')->nullable();
            $table->string('keywords')->nullable();
            $table->string('field', 120)->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->text('review_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('research_proposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_idea_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->text('abstract')->nullable();
            $table->longText('content')->nullable();
            $table->string('status', 30)->default('draft')->index();
            $table->text('review_notes')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('research_proposal_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_proposal_id')->constrained()->cascadeOnDelete();
            $table->string('key', 60);
            $table->string('title');
            $table->longText('content')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->unique(['research_proposal_id', 'key']);
        });

        Schema::create('research_projects', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('title');
            $table->foreignId('leader_id')->constrained('users')->restrictOnDelete();
            $table->text('description')->nullable();
            $table->string('field', 120)->nullable();
            $table->string('status', 30)->default('planning')->index();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->unsignedTinyInteger('progress')->default(0);
            $table->string('funding_source')->nullable();
            $table->decimal('budget', 15, 2)->nullable();
            $table->timestamps();
        });

        Schema::create('research_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role', 40)->default('member');
            $table->timestamps();
            $table->unique(['research_project_id', 'user_id']);
        });

        Schema::create('research_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('assignee_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('due_at')->nullable();
            $table->string('status', 30)->default('todo');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('research_milestones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_project_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->date('due_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->string('status', 30)->default('pending');
            $table->timestamps();
        });

        Schema::create('research_references', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('authors')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('journal')->nullable();
            $table->string('doi')->nullable();
            $table->string('url', 2048)->nullable();
            $table->string('source', 120)->nullable();
            $table->string('category', 60)->nullable();
            $table->text('notes')->nullable();
            $table->date('accessed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('research_datasets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_project_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('owner_id')->constrained('users')->restrictOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('category', 80)->nullable();
            $table->string('source')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('method')->nullable();
            $table->string('license', 80)->default('private');
            $table->string('access_level', 20)->default('private')->index();
            $table->string('file_path')->nullable();
            $table->timestamps();
        });

        Schema::create('research_publications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('type', 40)->default('journal');
            $table->string('authors')->nullable();
            $table->text('abstract')->nullable();
            $table->string('keywords')->nullable();
            $table->string('doi')->nullable();
            $table->string('journal')->nullable();
            $table->string('status', 30)->default('draft')->index();
            $table->string('file_path')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('research_innovations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('problem')->nullable();
            $table->text('solution')->nullable();
            $table->text('target_users')->nullable();
            $table->string('status', 30)->default('idea')->index();
            $table->text('description')->nullable();
            $table->text('potential')->nullable();
            $table->string('hki_number')->nullable();
            $table->timestamps();
        });

        Schema::create('research_opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->string('title');
            $table->string('type', 40)->default('grant');
            $table->string('organizer')->nullable();
            $table->text('description')->nullable();
            $table->text('requirements')->nullable();
            $table->date('deadline')->nullable();
            $table->string('source_url', 2048)->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('research_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('action', 60);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('research_activity_logs');
        Schema::dropIfExists('research_opportunities');
        Schema::dropIfExists('research_innovations');
        Schema::dropIfExists('research_publications');
        Schema::dropIfExists('research_datasets');
        Schema::dropIfExists('research_references');
        Schema::dropIfExists('research_milestones');
        Schema::dropIfExists('research_tasks');
        Schema::dropIfExists('research_members');
        Schema::dropIfExists('research_projects');
        Schema::dropIfExists('research_proposal_sections');
        Schema::dropIfExists('research_proposals');
        Schema::dropIfExists('research_ideas');
    }
};

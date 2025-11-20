<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Communities (e.g., "National", "St. Andrew", "Education")
        Schema::create('communities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('icon')->nullable(); // e.g., 'map-pin', 'book'
            $table->timestamps();
        });

        // 2. Posts (The "Tweets")
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('community_id')->nullable()->constrained()->onDelete('set null');
            $table->text('content');
            $table->string('type')->default('discussion'); // discussion, official_alert, town_hall
            $table->json('ai_context')->nullable(); // Stores AI analysis/tags
            $table->timestamps();
        });

        // 3. Comments (Threaded discussions)
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade'); // Nullable for AI Agents
            $table->foreignId('post_id')->constrained()->onDelete('cascade');
            $table->text('content');
            $table->boolean('is_ai_generated')->default(false);
            $table->string('ai_agent_type')->nullable(); // e.g., 'fact_checker', 'policy_translator'
            $table->timestamps();
        });
        
        // 4. Votes (Likes/Endorsements)
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->morphs('votable'); // Can vote on Posts or Comments
            $table->enum('type', ['up', 'down', 'endorse'])->default('up');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('votes');
        Schema::dropIfExists('comments');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('communities');
    }
};
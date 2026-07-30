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
        // Projects table
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->default('Web App'); // Machine Learning, Web App, Backend API, etc.
            $table->text('summary')->nullable();
            $table->text('description')->nullable();
            $table->text('overview')->nullable();
            $table->text('problem')->nullable();
            $table->text('solution')->nullable();
            $table->json('features')->nullable(); // Array of strings
            $table->json('tech_stack')->nullable(); // Array of strings/objects
            $table->text('architecture_details')->nullable();
            $table->text('development_process')->nullable();
            $table->text('challenges')->nullable();
            $table->text('lessons_learned')->nullable();
            $table->string('github_url')->nullable();
            $table->string('demo_url')->nullable();
            $table->string('status')->default('Completed'); // Completed, In Production, In Progress
            $table->string('completion_date')->nullable(); // e.g. "June 2025"
            $table->boolean('is_featured')->default(false);
            $table->unsignedBigInteger('views_count')->default(0);
            $table->string('thumbnail')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // Project Gallery Images
        Schema::create('project_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->string('image_path');
            $table->string('caption')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // Skills
        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category'); // Programming, Framework, Database, Machine Learning, Tools
            $table->integer('proficiency')->default(90); // 1-100 percentage
            $table->text('icon_svg')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // Experiences (Work & Education Timeline)
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->string('position');
            $table->string('company');
            $table->string('company_logo')->nullable();
            $table->string('location')->nullable();
            $table->string('start_date');
            $table->string('end_date')->default('Present');
            $table->boolean('is_current')->default(false);
            $table->json('description')->nullable(); // Array of responsibility bullet points
            $table->string('type')->default('work'); // 'work' or 'education'
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // Certificates
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('issuer');
            $table->string('issue_year');
            $table->string('image')->nullable();
            $table->string('credential_url')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // Contact Messages
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('subject')->nullable();
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        // Site Settings
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->longText('value')->nullable();
            $table->timestamps();
        });

        // Visitor Logs
        Schema::create('visitor_logs', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address')->nullable();
            $table->string('page_url')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });

        // Analytics Metrics
        Schema::create('analytics_metrics', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->unsignedBigInteger('value')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('analytics_metrics');
        Schema::dropIfExists('visitor_logs');
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('experiences');
        Schema::dropIfExists('skills');
        Schema::dropIfExists('project_images');
        Schema::dropIfExists('projects');
    }
};

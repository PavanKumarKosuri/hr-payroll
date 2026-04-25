<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recruitment_openings', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignId('hiring_manager_employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->string('title');
            $table->string('employment_type')->default('full-time');
            $table->unsignedSmallInteger('openings')->default(1);
            $table->enum('status', ['open', 'interviewing', 'offer', 'closed'])->default('open');
            $table->date('target_start_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('onboarding_tasks', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignId('assigned_to_employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->string('title');
            $table->string('task_type')->default('general');
            $table->date('due_date')->nullable();
            $table->enum('status', ['pending', 'in_progress', 'completed'])->default('pending');
            $table->timestamp('completed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('performance_reviews', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignId('reviewer_employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->string('review_period');
            $table->date('review_date');
            $table->decimal('attendance_score', 5, 2)->nullable();
            $table->decimal('goal_score', 5, 2)->nullable();
            $table->decimal('behavior_score', 5, 2)->nullable();
            $table->decimal('overall_score', 5, 2)->nullable();
            $table->enum('status', ['draft', 'submitted', 'acknowledged'])->default('submitted');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_reviews');
        Schema::dropIfExists('onboarding_tasks');
        Schema::dropIfExists('recruitment_openings');
    }
};
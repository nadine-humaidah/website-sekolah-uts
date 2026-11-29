<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classrooms', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('classroom_id')->nullable()->after('role')->constrained()->nullOnDelete();
            $table->string('nisn', 10)->nullable()->unique()->after('classroom_id');
        });

        Schema::create('class_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('subject');
            $table->unsignedTinyInteger('weekday');
            $table->time('starts_at');
            $table->time('ends_at');
            $table->string('room')->nullable();
            $table->timestamps();
            $table->index(['classroom_id', 'weekday', 'starts_at']);
        });

        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_schedule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('attendance_date');
            $table->string('status', 20);
            $table->string('note')->nullable();
            $table->timestamps();
            $table->unique(['class_schedule_id', 'student_id', 'attendance_date'], 'attendance_unique_student_schedule_date');
        });

        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('subject');
            $table->unsignedTinyInteger('semester');
            $table->string('academic_year', 9);
            $table->decimal('score', 5, 2);
            $table->timestamps();
            $table->unique(['student_id', 'subject', 'semester', 'academic_year'], 'grades_student_subject_term_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
        Schema::dropIfExists('attendance_records');
        Schema::dropIfExists('class_schedules');

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['nisn']);
            $table->dropConstrainedForeignId('classroom_id');
            $table->dropColumn('nisn');
        });

        Schema::dropIfExists('classrooms');
    }
};

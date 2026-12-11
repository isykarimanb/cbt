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
        Schema::table('examinations', function (Blueprint $table) {
            $table->index(['classroom_id', 'status', 'start_at', 'end_at'], 'idx_exam_classroom_schedule');
            $table->index(['teacher_id', 'status'], 'idx_exam_teacher_status');
        });

        Schema::table('assignments', function (Blueprint $table) {
            $table->index(['classroom_id', 'status', 'due_date'], 'idx_assign_classroom_due');
            $table->index(['teacher_id', 'status'], 'idx_assign_teacher_status');
        });

        Schema::table('learning_materials', function (Blueprint $table) {
            $table->index(['classroom_id', 'is_published'], 'idx_materials_classroom_pub');
            $table->index(['teacher_id', 'is_published'], 'idx_materials_teacher_pub');
        });

        Schema::table('exam_attempts', function (Blueprint $table) {
            $table->index(['examination_id', 'student_id', 'status'], 'idx_attempt_exam_student_status');
        });

        Schema::table('assignment_submissions', function (Blueprint $table) {
            $table->index(['assignment_id', 'student_id', 'status'], 'idx_sub_assign_student_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('examinations', function (Blueprint $table) {
            $table->dropIndex('idx_exam_classroom_schedule');
            $table->dropIndex('idx_exam_teacher_status');
        });

        Schema::table('assignments', function (Blueprint $table) {
            $table->dropIndex('idx_assign_classroom_due');
            $table->dropIndex('idx_assign_teacher_status');
        });

        Schema::table('learning_materials', function (Blueprint $table) {
            $table->dropIndex('idx_materials_classroom_pub');
            $table->dropIndex('idx_materials_teacher_pub');
        });

        Schema::table('exam_attempts', function (Blueprint $table) {
            $table->dropIndex('idx_attempt_exam_student_status');
        });

        Schema::table('assignment_submissions', function (Blueprint $table) {
            $table->dropIndex('idx_sub_assign_student_status');
        });
    }
};


<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->index(['student_id', 'quiz_id', 'created_at'], 'quiz_attempts_student_quiz_created_index');
            $table->index(['quiz_id', 'student_id', 'score'], 'quiz_attempts_quiz_student_score_index');
        });

        Schema::table('answers', function (Blueprint $table) {
            $table->index(['quiz_attempt_id', 'question_id', 'is_correct'], 'answers_attempt_question_correct_index');
        });

        Schema::table('materials', function (Blueprint $table) {
            $table->index(['course_id', 'competency_id', 'created_at'], 'materials_course_competency_created_index');
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->index(['quiz_id', 'competency_id'], 'questions_quiz_competency_index');
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->index(['lecturer_id', 'name'], 'courses_lecturer_name_index');
        });

        Schema::table('quizzes', function (Blueprint $table) {
            $table->index(['course_id', 'created_at'], 'quizzes_course_created_index');
        });
    }

    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropIndex('quizzes_course_created_index');
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropIndex('courses_lecturer_name_index');
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->dropIndex('questions_quiz_competency_index');
        });

        Schema::table('materials', function (Blueprint $table) {
            $table->dropIndex('materials_course_competency_created_index');
        });

        Schema::table('answers', function (Blueprint $table) {
            $table->dropIndex('answers_attempt_question_correct_index');
        });

        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->dropIndex('quiz_attempts_student_quiz_created_index');
            $table->dropIndex('quiz_attempts_quiz_student_score_index');
        });
    }
};

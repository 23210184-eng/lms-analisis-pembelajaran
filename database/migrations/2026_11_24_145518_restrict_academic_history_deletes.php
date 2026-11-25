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
        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['lecturer_id']);
            $table->foreign('lecturer_id')->references('id')->on('users')->restrictOnDelete();
        });

        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropForeign(['student_id']);
            $table->dropForeign(['course_id']);
            $table->foreign('student_id')->references('id')->on('users')->restrictOnDelete();
            $table->foreign('course_id')->references('id')->on('courses')->restrictOnDelete();
        });

        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->dropForeign(['student_id']);
            $table->dropForeign(['quiz_id']);
            $table->foreign('student_id')->references('id')->on('users')->restrictOnDelete();
            $table->foreign('quiz_id')->references('id')->on('quizzes')->restrictOnDelete();
        });

        Schema::table('answers', function (Blueprint $table) {
            $table->dropForeign(['quiz_attempt_id']);
            $table->dropForeign(['question_id']);
            $table->dropForeign(['option_id']);
            $table->foreign('quiz_attempt_id')->references('id')->on('quiz_attempts')->restrictOnDelete();
            $table->foreign('question_id')->references('id')->on('questions')->restrictOnDelete();
            $table->foreign('option_id')->references('id')->on('options')->restrictOnDelete();
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->dropForeign(['competency_id']);
            $table->foreign('competency_id')->references('id')->on('competencies')->restrictOnDelete();
        });

        Schema::table('materials', function (Blueprint $table) {
            $table->dropForeign(['competency_id']);
            $table->foreign('competency_id')->references('id')->on('competencies')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['lecturer_id']);
            $table->foreign('lecturer_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropForeign(['student_id']);
            $table->dropForeign(['course_id']);
            $table->foreign('student_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('course_id')->references('id')->on('courses')->cascadeOnDelete();
        });

        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->dropForeign(['student_id']);
            $table->dropForeign(['quiz_id']);
            $table->foreign('student_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('quiz_id')->references('id')->on('quizzes')->cascadeOnDelete();
        });

        Schema::table('answers', function (Blueprint $table) {
            $table->dropForeign(['quiz_attempt_id']);
            $table->dropForeign(['question_id']);
            $table->dropForeign(['option_id']);
            $table->foreign('quiz_attempt_id')->references('id')->on('quiz_attempts')->cascadeOnDelete();
            $table->foreign('question_id')->references('id')->on('questions')->cascadeOnDelete();
            $table->foreign('option_id')->references('id')->on('options')->cascadeOnDelete();
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->dropForeign(['competency_id']);
            $table->foreign('competency_id')->references('id')->on('competencies')->cascadeOnDelete();
        });

        Schema::table('materials', function (Blueprint $table) {
            $table->dropForeign(['competency_id']);
            $table->foreign('competency_id')->references('id')->on('competencies')->cascadeOnDelete();
        });
    }
};

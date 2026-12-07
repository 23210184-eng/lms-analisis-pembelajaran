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
    Schema::create('courses', function (Blueprint $table) {
        $table->id();
        $table->string('code');
        $table->string('name');
        $table->timestamps();
    });

    Schema::create('topics', function (Blueprint $table) {
        $table->id();
        $table->foreignId('course_id')->constrained()->cascadeOnDelete();
        $table->string('title');
        $table->unsignedSmallInteger('order')->default(1);
        $table->timestamps();
    });

    Schema::create('materials', function (Blueprint $table) {
        $table->id();
        $table->foreignId('topic_id')->constrained()->cascadeOnDelete();
        $table->string('title');
        $table->string('type')->default('pdf');
        $table->timestamps();
    });

    Schema::create('assignments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('course_id')->constrained()->cascadeOnDelete();
        $table->string('title');
        $table->dateTime('due_date');
        $table->timestamps();
    });

    Schema::create('quiz_attempts', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('topic_id')->constrained()->cascadeOnDelete();
        $table->unsignedTinyInteger('score');
        $table->timestamps();
    });

    Schema::create('enrollments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('course_id')->constrained()->cascadeOnDelete();
        $table->unique(['user_id', 'course_id']);
        $table->timestamps();
    });

    // Baris ada = materi sudah diselesaikan mahasiswa
    Schema::create('material_progress', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('material_id')->constrained()->cascadeOnDelete();
        $table->unique(['user_id', 'material_id']);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('material_progress');
    Schema::dropIfExists('enrollments');
    Schema::dropIfExists('quiz_attempts');
    Schema::dropIfExists('assignments');
    Schema::dropIfExists('materials');
    Schema::dropIfExists('topics');
    Schema::dropIfExists('courses');
}
};
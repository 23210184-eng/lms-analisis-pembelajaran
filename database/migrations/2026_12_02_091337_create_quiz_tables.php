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
    Schema::create('questions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('topic_id')->constrained()->cascadeOnDelete();
        $table->text('text');
        $table->timestamps();
    });

    Schema::create('choices', function (Blueprint $table) {
        $table->id();
        $table->foreignId('question_id')->constrained()->cascadeOnDelete();
        $table->string('text');
        $table->boolean('is_correct')->default(false);
        $table->timestamps();
    });

    Schema::create('quiz_answers', function (Blueprint $table) {
        $table->id();
        $table->foreignId('quiz_attempt_id')->constrained()->cascadeOnDelete();
        $table->foreignId('question_id')->constrained()->cascadeOnDelete();
        $table->foreignId('choice_id')->nullable()->constrained()->nullOnDelete();
        $table->boolean('is_correct')->default(false);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('quiz_answers');
    Schema::dropIfExists('choices');
    Schema::dropIfExists('questions');
}
};


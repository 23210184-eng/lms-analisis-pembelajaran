<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $duplicate = DB::table('answers')
            ->selectRaw('quiz_attempt_id, question_id, COUNT(*) as answer_count')
            ->groupBy('quiz_attempt_id', 'question_id')
            ->havingRaw('COUNT(*) > 1')
            ->first();

        if ($duplicate !== null) {
            throw new RuntimeException(
                'Cannot add the answer uniqueness constraint: attempt '.$duplicate->quiz_attempt_id
                .' has multiple answers for question '.$duplicate->question_id.'.'
            );
        }

        Schema::table('answers', function (Blueprint $table) {
            $table->unique(['quiz_attempt_id', 'question_id'], 'answers_attempt_question_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('answers', function (Blueprint $table) {
            $table->dropUnique('answers_attempt_question_unique');
        });
    }
};

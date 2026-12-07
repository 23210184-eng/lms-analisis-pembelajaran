<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recommendation_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('course_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('topic_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('topic_title');
            $table->string('course_title')->nullable();

            $table->unsignedTinyInteger('priority')->default(1);
            $table->string('priority_label', 20)->default('Rendah');

            $table->text('reason')->nullable();
            $table->json('steps')->nullable();

            $table->string('status', 20)->default('pending');
            $table->timestamp('completed_at')->nullable();

            $table->string('fingerprint', 64);

            $table->timestamps();

            $table->unique(['user_id', 'fingerprint']);
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recommendation_histories');
    }
};
